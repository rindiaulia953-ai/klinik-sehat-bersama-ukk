<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Obat;
use App\Models\StokBatch;
use App\Models\PenyerahanObat;
use App\Models\PenyerahanDetail;
use App\Models\BeliDiLuar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenyerahanObatController extends Controller
{
    public function index()
    {
        // Ambil antrian yang statusnya 'menunggu_obat'
        $antrians = Antrian::with(['pasien', 'poli'])
            ->where('status', 'menunggu_obat')
            ->orderBy('updated_at', 'asc')
            ->get();

        return view('petugas.penyerahan-index', compact('antrians'));
    }

    public function show(Antrian $antrian)
    {
        // Pastikan statusnya benar
        if ($antrian->status !== 'menunggu_obat') {
            return redirect()->route('petugas.penyerahan.index')->with('error', 'Status antrian tidak valid.');
        }

        $antrian->load(['pasien', 'poli', 'resep.details.obat']);
        $resep = $antrian->resep;

        $dataObat = [];
        if ($resep) {
            foreach ($resep->details as $detail) {
                $obat = $detail->obat;
                
                // Hitung total stok dari batch yang BELUM kedaluwarsa
                $totalStok = StokBatch::where('obat_id', $obat->id)
                    ->where('tanggal_kedaluwarsa', '>=', Carbon::today())
                    ->sum('jumlah');

                $hargaTerisi = !is_null($obat->harga_jual);

                // Tentukan status penyerahan
                $statusPenyerahan = 'Akan diserahkan';
                if ($totalStok < $detail->jumlah) {
                    $statusPenyerahan = 'Beli di luar: stok kurang';
                } elseif (!$hargaTerisi) {
                    $statusPenyerahan = 'Beli di luar: harga belum terisi';
                }

                $dataObat[] = (object) [
                    'detail_id' => $detail->id,
                    'nama' => $obat->nama,
                    'jumlah_resep' => $detail->jumlah,
                    'satuan' => $obat->satuan,
                    'total_stok' => $totalStok,
                    'harga_jual' => $obat->harga_jual,
                    'status' => $statusPenyerahan,
                ];
            }
        }

        return view('petugas.penyerahan-show', compact('antrian', 'resep', 'dataObat'));
    }

    public function store(Request $request, Antrian $antrian)
    {
        if ($antrian->status !== 'menunggu_obat') {
            return back()->with('error', 'Antrian ini sudah diproses.');
        }

        DB::beginTransaction();
        try {
            // 1. Buat Header Penyerahan
            $penyerahan = PenyerahanObat::create([
                'antrian_id' => $antrian->id,
                'petugas_id' => auth()->id(),
            ]);

            $resep = $antrian->resep;

            // 2. Jika ada resep, proses FEFO
            if ($resep) {
                foreach ($resep->details as $detail) {
                    $obat = $detail->obat;
                    $jumlahDiminta = $detail->jumlah;

                    // Cek Stok (Batch belum kedaluwarsa)
                    $batches = StokBatch::where('obat_id', $obat->id)
                        ->where('tanggal_kedaluwarsa', '>=', Carbon::today())
                        ->where('jumlah', '>', 0)
                        ->orderBy('tanggal_kedaluwarsa', 'asc') // FEFO
                        ->lockForUpdate() // Hindari race condition
                        ->get();

                    $totalStok = $batches->sum('jumlah');
                    $hargaTerisi = !is_null($obat->harga_jual);

                    // ATURAN: Jika stok kurang ATAU harga kosong -> Beli di Luar
                    if ($totalStok < $jumlahDiminta || !$hargaTerisi) {
                        BeliDiLuar::create([
                            'penyerahan_id' => $penyerahan->id,
                            'obat_id' => $obat->id,
                            'jumlah' => $jumlahDiminta,
                        ]);
                        continue; // Lanjut ke obat berikutnya
                    }

                    // ATURAN: Stok cukup -> Lakukan FEFO
                    $sisaDiminta = $jumlahDiminta;
                    foreach ($batches as $batch) {
                        if ($sisaDiminta <= 0) break;

                        $diambil = min($sisaDiminta, $batch->jumlah);
                        
                        // Kurangi stok batch
                        $batch->decrement('jumlah', $diambil);
                        
                        // Catat detail penyerahan (snapshot harga)
                        PenyerahanDetail::create([
                            'penyerahan_id' => $penyerahan->id,
                            'obat_id' => $obat->id,
                            'stok_batch_id' => $batch->id,
                            'jumlah' => $diambil,
                            'harga_satuan' => $obat->harga_jual,
                        ]);

                        $sisaDiminta -= $diambil;
                    }
                }
            }

            // 3. Ubah status antrian menjadi Selesai
            $antrian->update(['status' => 'selesai']);

            DB::commit();

            return redirect()->route('petugas.penyerahan.struk', $antrian->id)->with('success', 'Obat berhasil diserahkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function struk(Antrian $antrian)
    {
        $antrian->load(['pasien', 'poli', 'penyerahan.penyerahanDetails.obat', 'penyerahan.beliDiLuars.obat']);
        $penyerahan = $antrian->penyerahan;

        // Hitung Total
        $totalObat = 0;
        if ($penyerahan) {
            $totalObat = $penyerahan->penyerahanDetails->sum(function ($d) {
                return $d->jumlah * $d->harga_satuan;
            });
        }

        $totalKonsultasi = $antrian->biaya_konsultasi;
        $totalAkhir = $totalKonsultasi + $totalObat;

        return view('petugas.struk', compact('antrian', 'penyerahan', 'totalObat', 'totalKonsultasi', 'totalAkhir'));
    }
}
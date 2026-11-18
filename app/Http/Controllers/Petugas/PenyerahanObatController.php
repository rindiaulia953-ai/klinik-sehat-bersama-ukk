<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Obat;
use App\Models\StokBatch;
use App\Models\PenyerahanObat;
use App\Models\PenyerahanDetail;
use App\Models\BeliDiLuar;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenyerahanObatController extends Controller
{
    public function index()
    {
        $antrians = Antrian::with(['pasien', 'poli'])
            ->where('status', 'menunggu_obat')
            ->orderBy('updated_at', 'asc')
            ->get();

        return view('petugas.penyerahan-index', compact('antrians'));
    }

    public function show(Antrian $antrian)
    {
        if ($antrian->status !== 'menunggu_obat') {
            return redirect()->route('petugas.penyerahan.index')->with('error', 'Status antrian tidak valid.');
        }

        $antrian->load(['pasien', 'poli', 'resep.details.obat']);
        $resep = $antrian->resep;

        $dataObat = [];
        if ($resep) {
            foreach ($resep->details as $detail) {
                $obat = $detail->obat;
                
                // Ambil batch yang valid (belum expired, stok > 0), urutkan FEFO
                $batches = StokBatch::where('obat_id', $obat->id)
                    ->where('tanggal_kedaluwarsa', '>=', Carbon::today())
                    ->where('jumlah', '>', 0)
                    ->orderBy('tanggal_kedaluwarsa', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();

                $totalStok = $batches->sum('jumlah');
                $hargaTerisi = !is_null($obat->harga_jual);

                $statusPenyerahan = 'Akan diserahkan';

                if ($totalStok < $detail->jumlah) {
                    $statusPenyerahan = 'Beli di luar: stok kurang';
                } elseif (!$hargaTerisi) {
                    $statusPenyerahan = 'Beli di luar: harga belum terisi';
                }

                $alokasi = [];
                if ($statusPenyerahan === 'Akan diserahkan') {
                    $sisa = $detail->jumlah;
                    foreach ($batches as $batch) {
                        if ($sisa === 0) {
                            break;
                        }

                        $jumlahAmbil = min($sisa, $batch->jumlah);
                        $alokasi[] = "{$batch->nomor_batch} x {$jumlahAmbil}";
                        $sisa -= $jumlahAmbil;
                    }
                }

                $dataObat[] = (object) [
                    'nama' => $obat->nama,
                    'jumlah_resep' => $detail->jumlah,
                    'satuan' => $obat->satuan,
                    'total_stok' => $totalStok,
                    'harga_jual' => $obat->harga_jual,
                    'status' => $statusPenyerahan,
                    'batches' => $batches,
                    'alokasi' => $alokasi,
                ];
            }
        }

        return view('petugas.penyerahan-show', compact('antrian', 'resep', 'dataObat'));
    }

    public function store(Antrian $antrian)
    {
        if ($antrian->status !== 'menunggu_obat') {
            return back()->with('error', 'Antrian ini sudah diproses.');
        }

        DB::beginTransaction();
        try {
            $antrian = Antrian::whereKey($antrian->id)->lockForUpdate()->firstOrFail();
            if ($antrian->status !== 'menunggu_obat') {
                throw new \RuntimeException('Antrian ini sudah diproses.');
            }

            $penyerahan = PenyerahanObat::create([
                'antrian_id' => $antrian->id,
                'petugas_id' => auth()->id(),
            ]);

            $antrian->load('resep.details.obat');
            $resep = $antrian->resep;

            if ($resep) {
                foreach ($resep->details as $detail) {
                    $obat = $detail->obat;
                    $jumlahDiminta = $detail->jumlah;

                    $batches = StokBatch::where('obat_id', $obat->id)
                        ->whereDate('tanggal_kedaluwarsa', '>=', Carbon::today())
                        ->where('jumlah', '>', 0)
                        ->orderBy('tanggal_kedaluwarsa')
                        ->orderBy('id')
                        ->lockForUpdate()
                        ->get();
                    $totalStok = $batches->sum('jumlah');
                    $hargaTerisi = !is_null($obat->harga_jual);

                    // ATURAN: Beli di Luar
                    if ($totalStok < $jumlahDiminta || !$hargaTerisi) {
                        BeliDiLuar::create([
                            'penyerahan_id' => $penyerahan->id,
                            'obat_id' => $obat->id,
                            'jumlah' => $jumlahDiminta,
                        ]);
                        continue;
                    }

                    $sisa = $jumlahDiminta;
                    foreach ($batches as $batch) {
                        if ($sisa === 0) {
                            break;
                        }

                        $qty = min($sisa, $batch->jumlah);
                        $batch->decrement('jumlah', $qty);
                        PenyerahanDetail::create([
                            'penyerahan_id' => $penyerahan->id,
                            'obat_id' => $obat->id,
                            'stok_batch_id' => $batch->id,
                            'jumlah' => $qty,
                            'harga_satuan' => $obat->harga_jual,
                        ]);
                        $sisa -= $qty;
                    }

                    if ($sisa > 0) {
                        throw new \RuntimeException("Stok {$obat->nama} tidak mencukupi saat penyerahan.");
                    }
                }
            }

            $antrian->update(['status' => 'selesai']);

            DB::commit();
            return redirect()->route('petugas.penyerahan.struk', $antrian->id)->with('success', 'Obat berhasil diserahkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyerahkan obat: ' . $e->getMessage())->withInput();
        }
    }

    public function struk(Antrian $antrian)
    {
        abort_unless($antrian->status === 'selesai', 404);

        $antrian->load(['pasien', 'poli', 'penyerahan.penyerahanDetails.obat', 'penyerahan.beliDiLuars.obat']);
        $penyerahan = $antrian->penyerahan;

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
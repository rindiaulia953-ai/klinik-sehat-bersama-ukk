<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Services\PusatFarmasiService;
use Illuminate\Http\Request;
use Carbon\Carbon; // Wajib ditambahkan untuk fitur stok

class ObatController extends Controller
{
    // 1. Halaman Harga Jual Obat
    public function index()
    {
        $obats = Obat::orderBy('kode')->get();
        return view('petugas.obat-index', compact('obats'));
    }

    // 2. Proses Ubah Harga Jual
    public function update(Request $request, Obat $obat)
    {
        $request->validate([
            'harga_jual' => ['required', 'numeric', 'min:1'],
        ], [
            'harga_jual.min' => 'Harga jual tidak boleh negatif atau nol.',
        ]);

        $obat->update([
            'harga_jual' => $request->harga_jual
        ]);

        return back()->with('success', "Harga jual untuk {$obat->nama} berhasil diperbarui.");
    }

    // 3. Sinkronisasi API Pusat Farmasi
    public function sync(PusatFarmasiService $pusatFarmasi)
    {
        $dataAcuan = $pusatFarmasi->getObatAcuan();

        if (empty($dataAcuan)) {
            return back()->with('error', 'Gagal sinkronisasi. Layanan Pusat Farmasi tidak dapat dihubungi atau API Key salah. (Sistem tetap berjalan normal).');
        }

        $updatedCount = 0;

        foreach ($dataAcuan as $acuan) {
            $kodeApi = $acuan['kode'] ?? null;
            $hargaApi = $acuan['harga'] ?? $acuan['harga_acuan'] ?? null;

            if ($kodeApi && $hargaApi) {
                $obat = Obat::where('kode', $kodeApi)->first();
                
                if ($obat && is_null($obat->harga_jual)) {
                    $obat->update(['harga_jual' => $hargaApi]);
                    $updatedCount++;
                }
            }
        }

        return back()->with('success', "Sinkronisasi berhasil. {$updatedCount} harga obat telah diisi dari Pusat Farmasi.");
    }

    // 4. Halaman Stok Obat (FITUR BARU)
    public function stok()
    {
        // Ambil semua obat beserta batch-nya, urutkan batch dari yang paling cepat kedaluwarsa (FEFO)
        $obats = Obat::with(['stokBatches' => function ($query) {
            $query->orderBy('tanggal_kedaluwarsa', 'asc');
        }])->orderBy('nama')->get();

        return view('petugas.stok-obat', compact('obats'));
    }
}
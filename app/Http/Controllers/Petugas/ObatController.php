<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Services\PusatFarmasiService;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        // Ambil semua obat
        $obats = Obat::orderBy('kode')->get();
        return view('petugas.obat-index', compact('obats'));
    }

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

    public function sync(PusatFarmasiService $pusatFarmasi)
    {
        $dataAcuan = $pusatFarmasi->getObatAcuan();

        // Jika array kosong, berarti API mati atau API Key salah
        if (empty($dataAcuan)) {
            return back()->with('error', 'Gagal sinkronisasi. Layanan Pusat Farmasi tidak dapat dihubungi atau API Key salah. (Sistem tetap berjalan normal).');
        }

        $updatedCount = 0;

        foreach ($dataAcuan as $acuan) {
            // Sesuaikan key array ini ('kode', 'harga') dengan bentuk JSON dari API Pusat Farmasi
            $kodeApi = $acuan['kode'] ?? null;
            $hargaApi = $acuan['harga'] ?? $acuan['harga_acuan'] ?? null;

            if ($kodeApi && $hargaApi) {
                $obat = Obat::where('kode', $kodeApi)->first();
                
                // ATURAN: Hanya isi jika harga_jual masih null (belum terisi)
                if ($obat && is_null($obat->harga_jual)) {
                    $obat->update(['harga_jual' => $hargaApi]);
                    $updatedCount++;
                }
            }
        }

        return back()->with('success', "Sinkronisasi berhasil. {$updatedCount} harga obat telah diisi dari Pusat Farmasi.");
    }
}
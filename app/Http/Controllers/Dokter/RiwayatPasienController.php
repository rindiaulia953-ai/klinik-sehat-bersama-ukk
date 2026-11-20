<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\Antrian;
use Illuminate\Http\Request;

class RiwayatPasienController extends Controller
{
    public function index(Request $request)
    {
        $dokter = auth()->user();
        $search = $request->query('search');

        // Ambil pasien yang PERNAH memiliki antrian di poli dokter ini
        $pasiens = Pasien::whereHas('antrians', function ($query) use ($dokter) {
            $query->where('poli_id', $dokter->poli_id);
        })
        ->when($search, function ($query, $search) {
            return $query->where(function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('no_rm', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        })
        ->orderBy('nama', 'asc')
        ->paginate(10); // Gunakan pagination agar rapi

        return view('dokter.riwayat-index', compact('pasiens', 'search'));
    }

    public function show(Pasien $pasien)
    {
        $dokter = auth()->user();

        // Ambil riwayat kunjungan pasien HANYA di poli dokter ini
        $antrians = Antrian::with(['poli', 'resep.details.obat'])
            ->where('pasien_id', $pasien->id)
            ->where('poli_id', $dokter->poli_id)
            ->where('status', 'selesai') // Hanya tampilkan yang sudah selesai
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('dokter.riwayat-show', compact('pasien', 'antrians'));
    }
}
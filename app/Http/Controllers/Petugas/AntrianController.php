<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Pasien;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AntrianController extends Controller
{
        public function index(Request $request)
    {
        $tanggal = Carbon::today();
        $filterPoli = $request->query('poli_id');
        
        // TAMBAHAN: Tangkap ID pasien dari URL
        $selectedPasienId = $request->query('pasien_id'); 

        $antrians = Antrian::with(['pasien', 'poli'])
            ->where('tanggal', $tanggal)
            ->where('status', '!=', 'menunggu_obat')
            ->when($filterPoli, function ($query, $filterPoli) {
                return $query->where('poli_id', $filterPoli);
            })
            ->orderBy('poli_id')
            ->orderBy('nomor_antrian')
            ->get();

        $antrianObat = Antrian::with(['pasien', 'poli'])
            ->where('tanggal', $tanggal)
            ->where('status', 'menunggu_obat')
            ->when($filterPoli, function ($query, $filterPoli) {
                return $query->where('poli_id', $filterPoli);
            })
            ->orderBy('poli_id')
            ->orderBy('nomor_antrian')
            ->get();

        $polis = Poli::all();
        $pasiens = Pasien::orderBy('nama')->get(); 

        // Kirim $selectedPasienId ke view
        return view('petugas.antrian-index', compact('antrians', 'antrianObat', 'polis', 'pasiens', 'filterPoli', 'tanggal', 'selectedPasienId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pasien_id' => ['required', 'exists:pasiens,id'],
            'poli_id' => ['required', 'exists:polis,id'],
            'jenis_pasien' => ['required', 'in:umum,bpjs'],
        ]);

        $tanggal = Carbon::today();

        // ATURAN: Satu pasien hanya boleh punya 1 antrian aktif per hari
        $antrianAktif = Antrian::where('pasien_id', $request->pasien_id)
            ->where('tanggal', $tanggal)
            ->whereIn('status', Antrian::STATUS_AKTIF)
            ->first();

        if ($antrianAktif) {
            $poliAktif = $antrianAktif->poli->nama;
            $statusAktif = ucwords(str_replace('_', ' ', $antrianAktif->status));

            return back()->withErrors([
                'error_antrian' => "Pasien masih memiliki antrian aktif hari ini ({$antrianAktif->nomor_antrian}, {$poliAktif}) dengan status {$statusAktif}."
            ])->withInput();
        }

        DB::transaction(function () use ($request, $tanggal) {
            $poli = Poli::findOrFail($request->poli_id);
            
            // Generate Nomor Antrian (misal: U-001, G-001)
            $countToday = Antrian::where('poli_id', $poli->id)
                ->where('tanggal', $tanggal)
                ->count();
            
            $nomorUrut = str_pad($countToday + 1, 3, '0', STR_PAD_LEFT);
            $nomorAntrian = $poli->kode . '-' . $nomorUrut;

            // Tentukan biaya konsultasi
            $biaya = ($request->jenis_pasien === 'bpjs') ? 0 : $poli->biaya_konsultasi;

            Antrian::create([
                'pasien_id' => $request->pasien_id,
                'poli_id' => $request->poli_id,
                'nomor_antrian' => $nomorAntrian,
                'tanggal' => $tanggal,
                'jenis_pasien' => $request->jenis_pasien,
                'biaya_konsultasi' => $biaya,
                'status' => 'menunggu',
            ]);
        });

        return redirect()->route('petugas.antrian.index')->with('success', 'Antrian berhasil dibuat.');
    }

    public function batal(Antrian $antrian)
    {
        // ATURAN: Hanya bisa batal jika status masih 'menunggu'
        if ($antrian->status !== 'menunggu') {
            return back()->with('error', 'Antrian tidak dapat dibatalkan karena sudah diproses dokter.');
        }

        $antrian->update(['status' => 'batal']);
        return redirect()->route('petugas.antrian.index')->with('success', 'Antrian berhasil dibatalkan.');
    }
}
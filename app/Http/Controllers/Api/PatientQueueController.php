<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PatientQueueController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->role === 'pasien' && $user->pasien, 403, 'Akses hanya untuk pasien.');

        $antrians = Antrian::with('poli')
            ->where('pasien_id', $user->pasien->id)
            ->whereDate('tanggal', Carbon::today())
            ->orderByDesc('id')
            ->get();

        $antrianAktif = $antrians->first(
            fn (Antrian $antrian) => in_array($antrian->status, Antrian::STATUS_AKTIF, true)
        );
        $antrianTerakhir = $antrians->first();

        return response()->json([
            'tanggal' => Carbon::today()->toDateString(),
            'bisa_mendaftar_antrian_baru' => $antrianAktif === null,
            'antrian_aktif' => $antrianAktif ? $this->formatAntrian($antrianAktif) : null,
            'antrian_terakhir' => $antrianTerakhir ? $this->formatAntrian($antrianTerakhir) : null,
            'antrian_terakhir_selesai' => $antrianTerakhir
                ? in_array($antrianTerakhir->status, ['selesai', 'batal'], true)
                : null,
            'antrian_hari_ini' => $antrians->map(fn (Antrian $antrian) => $this->formatAntrian($antrian))->values(),
        ]);
    }

    private function formatAntrian(Antrian $antrian): array
    {
        return [
            'nomor_antrian' => $antrian->nomor_antrian,
            'poli' => $antrian->poli->nama,
            'tanggal' => $antrian->tanggal->toDateString(),
            'status' => $antrian->status,
            'status_label' => ucwords(str_replace('_', ' ', $antrian->status)),
            'selesai' => $antrian->status === 'selesai',
        ];
    }
}

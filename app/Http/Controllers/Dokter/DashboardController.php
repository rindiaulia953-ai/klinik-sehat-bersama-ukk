<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Obat;
use App\Models\Resep;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $dokter = $request->user();
        $tanggal = Carbon::today();

        $antrians = Antrian::with('pasien')
            ->where('poli_id', $dokter->poli_id)
            ->whereDate('tanggal', $tanggal)
            ->whereIn('status', ['menunggu', 'diperiksa', 'menunggu_obat', 'selesai'])
            ->orderBy('id')
            ->get();

        return view('dokter.dashboard', [
            'antrians' => $antrians,
            'poli' => $dokter->poli,
            'tanggal' => $tanggal,
        ]);
    }

    public function mulaiPeriksa(Request $request, Antrian $antrian)
    {
        $this->ensureAntrianDokter($request, $antrian);

        $updated = Antrian::whereKey($antrian->id)
            ->where('poli_id', $request->user()->poli_id)
            ->where('status', 'menunggu')
            ->update([
                'status' => 'diperiksa',
                'dokter_id' => $request->user()->id,
            ]);

        if (!$updated) {
            return back()->with('error', 'Antrian ini sudah diproses atau tidak dapat diperiksa.');
        }

        return redirect()->route('dokter.pemeriksaan.show', $antrian);
    }

    public function pemeriksaan(Request $request, Antrian $antrian)
    {
        $this->ensureAntrianDokter($request, $antrian);

        abort_unless(
            $antrian->status === 'diperiksa' && $antrian->dokter_id === $request->user()->id,
            404
        );

        $antrian->load(['pasien', 'poli', 'resep.details.obat']);
        $obats = Obat::orderBy('nama')->get();

        return view('dokter.pemeriksaan', compact('antrian', 'obats'));
    }

    public function simpanPemeriksaan(Request $request, Antrian $antrian)
    {
        $this->ensureAntrianDokter($request, $antrian);

        abort_unless(
            $antrian->status === 'diperiksa' && $antrian->dokter_id === $request->user()->id,
            404
        );

        $data = $request->validate([
            'diagnosis' => ['required', 'string'],
            'obat' => ['nullable', 'array'],
            'obat.*.obat_id' => ['required', 'integer', 'distinct', 'exists:obats,id'],
            'obat.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($data, $antrian, $request) {
            $antrian = Antrian::whereKey($antrian->id)->lockForUpdate()->firstOrFail();
            abort_unless(
                $antrian->poli_id === $request->user()->poli_id
                    && $antrian->status === 'diperiksa'
                    && $antrian->dokter_id === $request->user()->id,
                404
            );

            $resep = Resep::updateOrCreate(
                ['antrian_id' => $antrian->id],
                ['dokter_id' => $request->user()->id, 'catatan' => $data['diagnosis']]
            );
            $resep->details()->delete();

            foreach ($data['obat'] ?? [] as $item) {
                $resep->details()->create($item);
            }

            $antrian->update([
                'status' => empty($data['obat']) ? 'selesai' : 'menunggu_obat',
            ]);
        });

        $message = empty($data['obat'])
            ? 'Pemeriksaan selesai.'
            : 'Pemeriksaan selesai. Pasien menunggu penyerahan obat.';

        return redirect()->route('dokter.dashboard')->with('success', $message);
    }

    private function ensureAntrianDokter(Request $request, Antrian $antrian): void
    {
        abort_unless(
            $request->user()->poli_id
                && $antrian->poli_id === $request->user()->poli_id
                && $antrian->tanggal->isToday(),
            404
        );
    }
}

<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\Obat;
use App\Models\Poli;
use App\Models\PenyerahanDetail;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Default periode: Awal bulan ini sampai hari ini
        $startDate = $request->query('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('end_date', Carbon::now()->format('Y-m-d'));

        // 1. Laporan Kunjungan (Jumlah pasien selesai per poli)
        $kunjungan = Antrian::select('poli_id', DB::raw('count(*) as total'))
            ->where('status', 'selesai')
            ->whereDate('tanggal', '>=', $startDate)
            ->whereDate('tanggal', '<=', $endDate)
            ->groupBy('poli_id')
            ->with('poli')
            ->get();

        // 2. Laporan Pendapatan
        // a. Total Pendapatan Konsultasi
        $totalKonsultasi = Antrian::where('status', 'selesai')
            ->whereDate('tanggal', '>=', $startDate)
            ->whereDate('tanggal', '<=', $endDate)
            ->sum('biaya_konsultasi');

        // b. Total Pendapatan Obat (Menggunakan snapshot harga_satuan di penyerahan_details)
        $totalObat = PenyerahanDetail::whereHas('penyerahan.antrian', function ($query) use ($startDate, $endDate) {
            $query->where('status', 'selesai')
                  ->whereDate('tanggal', '>=', $startDate)
                  ->whereDate('tanggal', '<=', $endDate);
        })->sum(DB::raw('jumlah * harga_satuan'));

        $totalPendapatan = $totalKonsultasi + $totalObat;

        // 3. Obat paling banyak diserahkan selama periode laporan
        $obatTerbanyak = PenyerahanDetail::select(
            'obat_id',
            DB::raw('SUM(penyerahan_details.jumlah) as total_keluar')
        )
            ->whereHas('penyerahan.antrian', function ($query) use ($startDate, $endDate) {
                $query->where('status', 'selesai')
                    ->whereDate('tanggal', '>=', $startDate)
                    ->whereDate('tanggal', '<=', $endDate);
            })
            ->with('obat')
            ->groupBy('obat_id')
            ->orderByDesc('total_keluar')
            ->orderBy('obat_id')
            ->get();

        // 4. Laporan Stok Obat (Stok saat ini dari batch yang belum kedaluwarsa)
        $stokObat = Obat::withSum(['stokBatches as total_stok' => function ($query) {
            $query->where('tanggal_kedaluwarsa', '>=', Carbon::today());
        }], 'jumlah')->orderBy('nama')->get();

        return view('dokter.laporan-index', compact(
            'startDate', 
            'endDate', 
            'kunjungan', 
            'totalKonsultasi', 
            'totalObat', 
            'totalPendapatan',
            'obatTerbanyak',
            'stokObat'
        ));
    }
}
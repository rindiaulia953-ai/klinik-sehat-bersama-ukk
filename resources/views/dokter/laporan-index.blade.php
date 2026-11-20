@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Laporan Klinik</h1>
</div>

<!-- Filter Periode -->
<div class="card report-filter">
    <form action="{{ route('dokter.laporan.index') }}" method="GET" class="report-filter-form">
        <div class="form-group">
            <label>Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" required>
        </div>
        <div class="form-group">
            <label>Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Terapkan Filter</button>
    </form>
</div>

<div class="report-columns">
    
    <!-- KOLOM KIRI -->
    <div class="report-column">
        <!-- Laporan Kunjungan -->
        <section class="report-section">
        <h2 class="section-heading">Laporan Kunjungan per Poli</h2>
        <div class="report-table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Poli</th>
                    <th>Jumlah Pasien (Selesai)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kunjungan as $k)
                <tr>
                    <td>{{ $k->poli->nama }}</td>
                    <td class="numeric">{{ $k->total }} Pasien</td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="empty-state">Tidak ada kunjungan selesai pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        </section>

        <!-- Laporan Pendapatan -->
        <section class="report-section">
        <h2 class="section-heading">Laporan Pendapatan</h2>
        <div class="report-table-wrap">
        <table>
            <tbody>
                <tr>
                    <td class="report-total-label">Total Biaya Konsultasi</td>
                    <td class="money">Rp {{ number_format($totalKonsultasi, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="report-total-label">Total Biaya Obat (Diserahkan)</td>
                    <td class="money">Rp {{ number_format($totalObat, 0, ',', '.') }}</td>
                </tr>
                <tr class="report-total-row">
                    <td>TOTAL PENDAPATAN</td>
                    <td class="money">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>
        </div>
        <p class="report-note">*Pendapatan dihitung dari kunjungan berstatus Selesai pada periode ini.</p>
        </section>
    </div>

    <!-- KOLOM KANAN -->
    <div class="report-column">
        <!-- Laporan Stok Obat -->
        <section class="report-section">
        <h2 class="section-heading">Laporan Stok Obat (Saat Ini)</h2>
        <div class="report-table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Obat</th>
                        <th>Satuan</th>
                        <th>Sisa Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stokObat as $o)
                    <tr>
                        <td>{{ $o->nama }}</td>
                        <td>{{ $o->satuan }}</td>
                        <td class="{{ $o->total_stok < 10 ? 'stock-low' : 'stock-value' }} numeric">
                            {{ $o->total_stok ?? 0 }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        </section>

        <!-- Laporan Obat Keluar -->
        <section class="report-section">
        <h2 class="section-heading">Obat Paling Banyak Keluar per Periode</h2>
        <div class="report-table-wrap">
            <table class="report-medication-table">
                <thead>
                    <tr>
                        <th>Peringkat</th>
                        <th>Nama Obat</th>
                        <th>Satuan</th>
                        <th>Jumlah Keluar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($obatTerbanyak as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->obat->nama }}</td>
                        <td>{{ $item->obat->satuan }}</td>
                        <td>{{ $item->total_keluar }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="empty-state">Tidak ada obat yang diserahkan pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        </section>
    </div>

</div>
@endsection
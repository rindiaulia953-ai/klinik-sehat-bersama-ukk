@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Laporan Klinik</h1>
</div>

<!-- Filter Periode -->
<div style="background: #fafafa; padding: 15px; border: 1px solid #ddd; border-radius: 6px; margin-bottom: 24px;">
    <form action="{{ route('dokter.laporan.index') }}" method="GET" style="display: flex; gap: 15px; align-items: flex-end;">
        <div>
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
        </div>
        <div>
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
        </div>
        <button type="submit" class="btn btn-dark">Terapkan Filter</button>
    </form>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
    
    <!-- KOLOM KIRI -->
    <div>
        <!-- Laporan Kunjungan -->
        <h2 style="font-size: 16px; margin-bottom: 15px;">Laporan Kunjungan per Poli</h2>
        <table style="margin-bottom: 24px;">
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
                    <td>{{ $k->total }} Pasien</td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" style="text-align: center;">Tidak ada kunjungan selesai pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Laporan Pendapatan -->
        <h2 style="font-size: 16px; margin-bottom: 15px;">Laporan Pendapatan</h2>
        <table>
            <tbody>
                <tr>
                    <td style="background: #fafafa; font-weight: bold; width: 60%;">Total Biaya Konsultasi</td>
                    <td>Rp {{ number_format($totalKonsultasi, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="background: #fafafa; font-weight: bold;">Total Biaya Obat (Diserahkan)</td>
                    <td>Rp {{ number_format($totalObat, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="background: #e0e0e0; font-weight: bold; font-size: 15px;">TOTAL PENDAPATAN</td>
                    <td style="background: #e0e0e0; font-weight: bold; font-size: 15px;">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>
        <p style="font-size: 11px; color: #666; margin-top: 10px;">*Pendapatan dihitung dari kunjungan berstatus Selesai pada periode ini.</p>
    </div>

    <!-- KOLOM KANAN -->
    <div>
        <!-- Laporan Stok Obat -->
        <h2 style="font-size: 16px; margin-bottom: 15px;">Laporan Stok Obat (Saat Ini)</h2>
        <div style="max-height: 500px; overflow-y: auto;">
            <table>
                <thead style="position: sticky; top: 0; background: #f5f5f5;">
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
                        <td style="{{ $o->total_stok < 10 ? 'color: red; font-weight: bold;' : '' }}">
                            {{ $o->total_stok ?? 0 }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Laporan Obat Keluar -->
        <h2 style="font-size: 16px; margin: 24px 0 15px;">Obat Paling Banyak Keluar per Periode</h2>
        <div style="max-height: 400px; overflow-y: auto;">
            <table>
                <thead style="position: sticky; top: 0; background: #f5f5f5;">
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
                        <td colspan="4" style="text-align: center;">Tidak ada obat yang diserahkan pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
@extends('layouts.app')

@section('content')
@if(session('success'))
    <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
        {{ session('error') }}
    </div>
@endif

<div class="page-header queue-page-header">
    <h1 class="page-title">Antrian {{ $poli?->nama ?? 'Poli' }}</h1>
    <div class="queue-date">Tanggal: {{ $tanggal->format('d/m/Y') }}</div>
</div>

<div class="queue-table-wrap">
    <table class="queue-table">
        <thead>
            <tr>
                <th>No Antrian</th>
                <th>No RM</th>
                <th>Nama Pasien</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($antrians as $antrian)
                <tr>
                    <td>{{ $antrian->nomor_antrian }}</td>
                    <td>{{ $antrian->pasien->no_rm }}</td>
                    <td>{{ $antrian->pasien->nama }}</td>
                    <td>
                        <span class="badge">{{ ucwords(str_replace('_', ' ', $antrian->status)) }}</span>
                    </td>
                    <td>
                        <div class="btn-group">
                            @if($antrian->status === 'menunggu')
                                <form action="{{ route('dokter.antrian.mulai-periksa', $antrian) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-dark">Mulai Periksa</button>
                                </form>
                            @elseif($antrian->status === 'diperiksa')
                                <a href="{{ route('dokter.pemeriksaan.show', $antrian) }}" class="btn btn-dark">Buka Pemeriksaan</a>
                            @endif
                            <button type="button" class="btn">Riwayat</button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="queue-empty">Belum ada antrian hari ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<style>
    .queue-page-header { margin-bottom: 20px; }
    .queue-page-header .page-title { font-size: 24px; }
    .queue-date { font-size: 14px; font-weight: bold; color: #666; }
    .queue-table-wrap { overflow-x: auto; border: 1px solid #999; border-radius: 5px; }
    .queue-table { min-width: 700px; border-collapse: separate; border-spacing: 0; }
    .queue-table th,
    .queue-table td { border: 0; border-right: 1px solid #ccc; padding: 10px 13px; }
    .queue-table th:last-child,
    .queue-table td:last-child { border-right: 0; }
    .queue-table th { background: #e0e0e0; }
    .queue-table tbody tr:not(:last-child) td { border-bottom: 1px solid #999; }
    .queue-table .queue-empty { text-align: center; }
    .queue-table .btn-group { flex-wrap: wrap; }
</style>
@endsection

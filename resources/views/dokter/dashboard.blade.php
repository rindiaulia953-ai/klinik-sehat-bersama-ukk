@extends('layouts.app')

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-error">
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
                        <span class="badge status-{{ $antrian->status }}">{{ ucwords(str_replace('_', ' ', $antrian->status)) }}</span>
                    </td>
                    <td>
                        <div class="btn-group">
                            @if($antrian->status === 'menunggu')
                                <form action="{{ route('dokter.antrian.mulai-periksa', $antrian) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">Mulai Periksa</button>
                                </form>
                            @elseif($antrian->status === 'diperiksa')
                                <a href="{{ route('dokter.pemeriksaan.show', $antrian) }}" class="btn btn-primary">Buka Pemeriksaan</a>
                            @endif
                            <a href="{{ route('dokter.riwayat.show', $antrian->pasien_id) }}" class="btn btn-secondary">Riwayat</a>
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

@endsection

@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Antrian Penyerahan Obat</h1>
</div>

@if(session('error'))
    <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
        {{ session('error') }}
    </div>
@endif

<table>
    <thead>
        <tr>
            <th>No Antrian</th>
            <th>No RM</th>
            <th>Nama Pasien</th>
            <th>Poli</th>
            <th>Jenis Pasien</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($antrians as $a)
        <tr>
            <td><strong>{{ $a->nomor_antrian }}</strong></td>
            <td>{{ $a->pasien->no_rm }}</td>
            <td>{{ $a->pasien->nama }}</td>
            <td>{{ $a->poli->nama }}</td>
            <td>{{ strtoupper($a->jenis_pasien) }}</td>
            <td><span class="badge">Menunggu Obat</span></td>
            <td>
                <a href="{{ route('petugas.penyerahan.show', $a->id) }}" class="btn btn-dark">Serahkan Obat</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="text-align: center;">Tidak ada antrian obat saat ini.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
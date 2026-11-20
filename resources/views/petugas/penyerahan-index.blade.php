@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Antrian Penyerahan Obat</h1>
</div>

@if(session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif

<div class="table-wrap">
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
            <td><span class="badge status-menunggu_obat">Menunggu Obat</span></td>
            <td>
                <a href="{{ route('petugas.penyerahan.show', $a->id) }}" class="btn btn-primary">Serahkan Obat</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="empty-state">Tidak ada antrian obat saat ini.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection
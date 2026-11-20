@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Pasien</h1>
    <a href="{{ route('petugas.pasien.create') }}" class="btn btn-dark">+ Pasien Baru</a>
</div>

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

<form action="{{ route('petugas.dashboard') }}" method="GET" class="search-container">
    <div class="form-group">
        <label>Cari Pasien</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="Ketik nama atau NIK...">
    </div>
    <div class="search-actions">
        <button type="submit" class="btn btn-primary">Cari</button>
    </div>
</form>

<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>No RM</th>
            <th>Nama</th>
            <th>NIK</th>
            <th>Tgl Lahir</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pasiens as $p)
        <tr>
            <td>{{ $p->no_rm }}</td>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->nik }}</td>
            <td>{{ \Carbon\Carbon::parse($p->tanggal_lahir)->format('d/m/Y') }}</td>
            <td>
                <div class="btn-group">
                    <a href="{{ route('petugas.pasien.edit', $p->id) }}" class="btn btn-small">Ubah</a>
                    <a href="{{ route('petugas.antrian.index', ['pasien_id' => $p->id]) }}" class="btn btn-primary btn-small">Buat Antrian</a>
                    
                    @if($p->user_id)
                        <form action="{{ route('petugas.pasien.reset-password', $p->id) }}" method="POST" onsubmit="return confirm('Reset password akun pasien ini?')" class="inline-form">
                            @csrf
                            <button type="submit" class="btn btn-small">Reset Password</button>
                        </form>
                    @else
                        <form action="{{ route('petugas.pasien.buat-akun', $p->id) }}" method="POST" onsubmit="return confirm('Buatkan akun APK untuk pasien ini?')" class="inline-form">
                            @csrf
                            <button type="submit" class="btn btn-small">Buat Akun</button>
                        </form>
                    @endif
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="empty-state">Data pasien tidak ditemukan.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection
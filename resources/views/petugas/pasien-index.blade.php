@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Pasien</h1>
    <a href="{{ route('petugas.pasien.create') }}" class="btn btn-dark">+ Pasien Baru</a>
</div>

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

<form action="{{ route('petugas.dashboard') }}" method="GET" class="search-container">
    <div>
        <label style="font-size: 12px; font-weight: bold; display: block; margin-bottom: 5px;">Cari Pasien</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="Ketik nama atau NIK...">
    </div>
    <div style="display: flex; align-items: flex-end;">
        <button type="submit" class="btn">Cari</button>
    </div>
</form>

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
                    <a href="{{ route('petugas.pasien.edit', $p->id) }}" class="btn">Ubah</a>
                    <a href="{{ route('petugas.antrian.index', ['pasien_id' => $p->id]) }}" class="btn btn-dark">Buat Antrian</a>
                    
                    @if($p->user_id)
                        <form action="{{ route('petugas.pasien.reset-password', $p->id) }}" method="POST" onsubmit="return confirm('Reset password akun pasien ini?')">
                            @csrf
                            <button type="submit" class="btn">Reset Password</button>
                        </form>
                    @else
                        <form action="{{ route('petugas.pasien.buat-akun', $p->id) }}" method="POST" onsubmit="return confirm('Buatkan akun APK untuk pasien ini?')">
                            @csrf
                            <button type="submit" class="btn">Buat Akun</button>
                        </form>
                    @endif
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align: center;">Data pasien tidak ditemukan.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
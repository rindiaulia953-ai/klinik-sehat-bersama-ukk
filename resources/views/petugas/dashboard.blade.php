@extends('layouts.app')

@section('content')
<h1 class="page-title page-heading">Pasien</h1>

<div class="search-container">
    <div class="form-group">
        <label>Cari Pasien</label>
        <input type="text" placeholder="Ketik nama atau NIK...">
    </div>
    <div class="search-actions">
        <button class="btn btn-primary">Cari</button>
    </div>
</div>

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
                    <button class="btn">Ubah</button>
                    <button class="btn">Buat Antrian</button>
                    @if($p->user_id)
                        <button class="btn">Reset Password</button>
                    @else
                        <button class="btn">Buat Akun</button>
                    @endif
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="empty-state">Belum ada data pasien.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection
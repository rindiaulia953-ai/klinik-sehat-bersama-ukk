@extends('layouts.app')

@section('content')
<h1 class="page-title" style="margin-bottom: 20px;">Pasien</h1>

<div class="search-container">
    <div>
        <label style="font-size: 12px; font-weight: bold; display: block; margin-bottom: 5px;">Cari Pasien</label>
        <input type="text" placeholder="Ketik nama atau NIK...">
    </div>
    <div style="display: flex; align-items: flex-end;">
        <button class="btn">Cari</button>
    </div>
</div>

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
            <td colspan="5" style="text-align: center;">Belum ada data pasien.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
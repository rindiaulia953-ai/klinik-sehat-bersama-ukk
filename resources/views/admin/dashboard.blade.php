@extends('layouts.app')

@section('content')

<div class="page-header">
    <h1 class="page-title">Kelola Akun Petugas & Dokter</h1>
    <a href="{{ route('admin.staff.create') }}" class="btn btn-dark">+ Tambah Akun</a>
</div>

<table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>Username</th>
            <th>Peran</th>
            <th>Poli</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($staff as $s)
        <tr>
            <td>{{ $s->name }}</td>
            <td>{{ $s->username }}</td>
            <td>{{ ucfirst($s->role) }}</td>
            <td>{{ $s->poli ? $s->poli->nama : '-' }}</td>
            <td>
                <span class="badge">{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</span>
            </td>
            <td>
                <div class="btn-group">
                    <button class="btn">Ubah</button>
                    <button class="btn">Reset Password</button>
                    @if($s->is_active)
                        <button class="btn">Nonaktifkan</button>
                    @endif
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align: center;">Belum ada data staf.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
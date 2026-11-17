@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Riwayat Pasien</h1>
</div>

<form action="{{ route('dokter.riwayat.index') }}" method="GET" class="search-container">
    <div>
        <label style="font-size: 12px; font-weight: bold; display: block; margin-bottom: 5px;">Cari Pasien</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="Ketik nama, No RM, atau NIK...">
    </div>
    <div style="display: flex; align-items: flex-end;">
        <button type="submit" class="btn">Cari</button>
    </div>
</form>

<table>
    <thead>
        <tr>
            <th>No RM</th>
            <th>Nama Pasien</th>
            <th>NIK</th>
            <th>Jenis Pasien</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pasiens as $p)
        <tr>
            <td>{{ $p->no_rm }}</td>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->nik }}</td>
            <td>{{ strtoupper($p->jenis_pasien) }}</td>
            <td>
                <a href="{{ route('dokter.riwayat.show', $p->id) }}" class="btn btn-dark">Lihat Riwayat</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align: center;">Belum ada data pasien di poli Anda.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- Pagination -->
<div style="margin-top: 20px;">
    {{ $pasiens->links() }}
</div>
@endsection
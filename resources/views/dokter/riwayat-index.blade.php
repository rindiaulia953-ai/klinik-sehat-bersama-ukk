@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Riwayat Pasien</h1>
</div>

<form action="{{ route('dokter.riwayat.index') }}" method="GET" class="search-container">
    <div class="form-group">
        <label>Cari Pasien</label>
        <input type="text" name="search" value="{{ $search }}" placeholder="Ketik nama, No RM, atau NIK...">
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
                <a href="{{ route('dokter.riwayat.show', $p->id) }}" class="btn btn-primary">Lihat Riwayat</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="empty-state">Belum ada data pasien di poli Anda.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

<!-- Pagination -->
<div class="pagination">
    {{ $pasiens->links() }}
</div>
@endsection
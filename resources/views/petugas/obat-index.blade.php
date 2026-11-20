@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Harga Jual Obat</h1>
    <form action="{{ route('petugas.obat.sync') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-dark" onclick="return confirm('Sinkronisasi harga obat kosong dari Pusat Farmasi?')">
            Sinkronisasi Pusat Farmasi
        </button>
    </form>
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

<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Obat</th>
            <th>Satuan</th>
            <th>Harga Jual</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($obats as $o)
        <tr>
            <td>{{ $o->kode }}</td>
            <td>{{ $o->nama }}</td>
            <td>{{ $o->satuan }}</td>
            <td class="money">
                @if($o->harga_jual)
                    Rp {{ number_format($o->harga_jual, 0, ',', '.') }}
                @else
                    <span class="text-danger"><em>Belum terisi</em></span>
                @endif
            </td>
            <td>
                @if($o->harga_jual)
                    <span class="badge badge-success">Aktif</span>
                @else
                    <span class="badge badge-danger">Butuh Harga</span>
                @endif
            </td>
            <td>
                <!-- Form Ubah Harga Inline -->
                <form action="{{ route('petugas.obat.update', $o->id) }}" method="POST" class="price-form">
                    @csrf
                    <input type="number" name="harga_jual" value="{{ $o->harga_jual }}" placeholder="Harga (Rp)" class="price-input" required min="1">
                    <button type="submit" class="btn btn-primary btn-small">Ubah</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="empty-state">Belum ada data obat.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection
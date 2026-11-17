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
    <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
        {{ session('error') }}
    </div>
@endif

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
            <td>
                @if($o->harga_jual)
                    Rp {{ number_format($o->harga_jual, 0, ',', '.') }}
                @else
                    <span style="color: red; font-style: italic;">Belum terisi</span>
                @endif
            </td>
            <td>
                @if($o->harga_jual)
                    <span class="badge" style="color: green; border-color: green;">Aktif</span>
                @else
                    <span class="badge" style="color: red; border-color: red;">Butuh Harga</span>
                @endif
            </td>
            <td>
                <!-- Form Ubah Harga Inline -->
                <form action="{{ route('petugas.obat.update', $o->id) }}" method="POST" style="display: flex; gap: 5px;">
                    @csrf
                    <input type="number" name="harga_jual" value="{{ $o->harga_jual }}" placeholder="Harga (Rp)" style="padding: 4px 8px; border: 1px solid #ccc; border-radius: 4px; width: 120px;" required min="1">
                    <button type="submit" class="btn">Ubah</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align: center;">Belum ada data obat.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
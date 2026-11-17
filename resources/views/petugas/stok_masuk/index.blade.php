@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Stok Masuk</h1>
</div>

@if(session('success'))
    <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
        {{ session('success') }}
    </div>
@endif

<!-- Form Input Stok Masuk -->
<div style="background: #fafafa; padding: 20px; border: 1px solid #ddd; border-radius: 6px; margin-bottom: 24px; max-width: 800px;">
    <h2 style="font-size: 16px; margin-bottom: 15px;">Catat Batch Baru</h2>
    
    <form action="{{ route('petugas.stok-masuk.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            
            <div>
                <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Pilih Obat</label>
                <select name="obat_id" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                    <option value="">-- Pilih Obat --</option>
                    @foreach($obats as $obat)
                        <option value="{{ $obat->id }}" {{ old('obat_id') == $obat->id ? 'selected' : '' }}>{{ $obat->nama }} ({{ $obat->satuan }})</option>
                    @endforeach
                </select>
                @error('obat_id') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Nomor Batch</label>
                <input type="text" name="nomor_batch" value="{{ old('nomor_batch') }}" placeholder="Contoh: BATCH-001" style="width: 100%; padding: 8px; border: 1px solid {{ $errors->has('nomor_batch') ? 'red' : '#ccc' }}; border-radius: 4px;" required>
                @error('nomor_batch') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Tanggal Kedaluwarsa</label>
                <input type="date" name="tanggal_kedaluwarsa" value="{{ old('tanggal_kedaluwarsa') }}" style="width: 100%; padding: 8px; border: 1px solid {{ $errors->has('tanggal_kedaluwarsa') ? 'red' : '#ccc' }}; border-radius: 4px;" required>
                @error('tanggal_kedaluwarsa') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Jumlah Masuk</label>
                <input type="number" name="jumlah" value="{{ old('jumlah') }}" min="1" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                @error('jumlah') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
            </div>

            <div style="grid-column: span 2;">
                <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Nomor Faktur / PO (Opsional)</label>
                <input type="text" name="nomor_faktur" value="{{ old('nomor_faktur') }}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
            </div>

        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-dark">Simpan Stok</button>
        </div>
    </form>
</div>

<!-- Tabel Riwayat Batch -->
<h2 style="font-size: 16px; margin-bottom: 15px;">Riwayat Batch di Sistem</h2>
<table>
    <thead>
        <tr>
            <th>Nama Obat</th>
            <th>No. Batch</th>
            <th>Tgl Kedaluwarsa</th>
            <th>Jumlah</th>
            <th>No. Faktur</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($batches as $b)
        <tr>
            <td>{{ $b->obat->nama }}</td>
            <td>{{ $b->nomor_batch }}</td>
            <td>{{ \Carbon\Carbon::parse($b->tanggal_kedaluwarsa)->format('d/m/Y') }}</td>
            <td>{{ $b->jumlah }}</td>
            <td>{{ $b->nomor_faktur ?? '-' }}</td>
            <td>
                @if(\Carbon\Carbon::parse($b->tanggal_kedaluwarsa)->isPast())
                    <span class="badge" style="color: red; border-color: red;">Kedaluwarsa</span>
                @else
                    <span class="badge" style="color: green; border-color: green;">Aman</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align: center;">Belum ada data batch obat.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
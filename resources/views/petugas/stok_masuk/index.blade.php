@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Stok Masuk</h1>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<!-- Form Input Stok Masuk -->
<div class="card stock-form-card">
    <h2 class="section-heading">Catat Batch Baru</h2>
    
    <form action="{{ route('petugas.stok-masuk.store') }}" method="POST" class="form-stack">
        @csrf
        <div class="form-grid">
            
            <div class="form-group">
                <label>Pilih Obat</label>
                <select name="obat_id" required>
                    <option value="">-- Pilih Obat --</option>
                    @foreach($obats as $obat)
                        <option value="{{ $obat->id }}" {{ old('obat_id') == $obat->id ? 'selected' : '' }}>{{ $obat->nama }} ({{ $obat->satuan }})</option>
                    @endforeach
                </select>
                @error('obat_id') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Nomor Batch</label>
                <input type="text" name="nomor_batch" value="{{ old('nomor_batch') }}" placeholder="Contoh: BATCH-001" required>
                @error('nomor_batch') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Tanggal Kedaluwarsa</label>
                <input type="date" name="tanggal_kedaluwarsa" value="{{ old('tanggal_kedaluwarsa') }}" required>
                @error('tanggal_kedaluwarsa') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Jumlah Masuk</label>
                <input type="number" name="jumlah" value="{{ old('jumlah') }}" min="1" required>
                @error('jumlah') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group span-2">
                <label>Nomor Faktur / PO (Opsional)</label>
                <input type="text" name="nomor_faktur" value="{{ old('nomor_faktur') }}">
            </div>

        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Simpan Stok</button>
        </div>
    </form>
</div>

<!-- Tabel Riwayat Batch -->
<h2 class="section-heading">Riwayat Batch di Sistem</h2>
<div class="table-wrap">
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
                    <span class="badge badge-expired">Kedaluwarsa</span>
                @else
                    <span class="badge badge-safe">Aman</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="empty-state">Belum ada data batch obat.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection
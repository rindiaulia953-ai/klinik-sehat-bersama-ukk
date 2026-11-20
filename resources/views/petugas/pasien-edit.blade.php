@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Ubah Data Pasien</h1>
</div>

<div class="card narrow-card">
    <form action="{{ route('petugas.pasien.update', $pasien->id) }}" method="POST" class="form-stack">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Nomor RM</label>
            <input type="text" value="{{ $pasien->no_rm }}" class="readonly-input" disabled>
        </div>

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama', $pasien->nama) }}" required>
            @error('nama') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>NIK (16 digit angka)</label>
            <input type="text" name="nik" value="{{ old('nik', $pasien->nik) }}" maxlength="16" required>
            @error('nik') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}" required>
            @error('tanggal_lahir') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Jenis Pasien Bawaan</label>
            <select name="jenis_pasien" required>
                <option value="umum" {{ old('jenis_pasien', $pasien->jenis_pasien) == 'umum' ? 'selected' : '' }}>Umum</option>
                <option value="bpjs" {{ old('jenis_pasien', $pasien->jenis_pasien) == 'bpjs' ? 'selected' : '' }}>BPJS</option>
            </select>
            @error('jenis_pasien') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('petugas.dashboard') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
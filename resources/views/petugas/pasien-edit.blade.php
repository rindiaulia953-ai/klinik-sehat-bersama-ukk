@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Ubah Data Pasien</h1>
</div>

<div style="max-width: 500px;">
    <form action="{{ route('petugas.pasien.update', $pasien->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Nomor RM</label>
            <input type="text" value="{{ $pasien->no_rm }}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; background-color: #f5f5f5;" disabled>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama', $pasien->nama) }}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
            @error('nama') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">NIK (16 digit angka)</label>
            <input type="text" name="nik" value="{{ old('nik', $pasien->nik) }}" maxlength="16" style="width: 100%; padding: 8px; border: 1px solid {{ $errors->has('nik') ? 'red' : '#ccc' }}; border-radius: 4px;" required>
            @error('nik') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
            @error('tanggal_lahir') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Jenis Pasien Bawaan</label>
            <select name="jenis_pasien" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                <option value="umum" {{ old('jenis_pasien', $pasien->jenis_pasien) == 'umum' ? 'selected' : '' }}>Umum</option>
                <option value="bpjs" {{ old('jenis_pasien', $pasien->jenis_pasien) == 'bpjs' ? 'selected' : '' }}>BPJS</option>
            </select>
            @error('jenis_pasien') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-dark">Simpan</button>
            <a href="{{ route('petugas.dashboard') }}" class="btn">Batal</a>
        </div>
    </form>
</div>
@endsection
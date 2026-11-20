@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Tambah Akun Staf</h1>
</div>

<div class="card narrow-card">
    <form action="{{ route('admin.staff.store') }}" method="POST" class="form-stack">
        @csrf
        
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="{{ old('username') }}" required>
            @error('username') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Peran</label>
            <select name="role" id="role" required onchange="togglePoli()">
                <option value="">-- Pilih Peran --</option>
                <option value="dokter" {{ old('role') == 'dokter' ? 'selected' : '' }}>Dokter</option>
                <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
            </select>
            @error('role') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group poli-container" id="poli-container">
            <label>Poli (khusus Dokter)</label>
            <select name="poli_id">
                <option value="">-- Pilih Poli --</option>
                @foreach($polis as $poli)
                    <option value="{{ $poli->id }}" {{ old('poli_id') == $poli->id ? 'selected' : '' }}>{{ $poli->nama }}</option>
                @endforeach
            </select>
            @error('poli_id') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Password Sementara</label>
            <input type="text" name="password" required>
            @error('password') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
    // Fungsi untuk menampilkan/menyembunyikan dropdown Poli berdasarkan peran yang dipilih
    function togglePoli() {
        var role = document.getElementById('role').value;
        var poliContainer = document.getElementById('poli-container');
        if (role === 'dokter') {
            poliContainer.style.display = 'block';
        } else {
            poliContainer.style.display = 'none';
        }
    }
    // Jalankan saat halaman dimuat (untuk menangani old input jika ada error validasi)
    togglePoli();
</script>
@endsection
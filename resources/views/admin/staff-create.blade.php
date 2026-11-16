@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Tambah Akun Staf</h1>
</div>

<div style="max-width: 500px;">
    <form action="{{ route('admin.staff.store') }}" method="POST">
        @csrf
        
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
            @error('name') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Username</label>
            <input type="text" name="username" value="{{ old('username') }}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
            @error('username') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Peran</label>
            <select name="role" id="role" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required onchange="togglePoli()">
                <option value="">-- Pilih Peran --</option>
                <option value="dokter" {{ old('role') == 'dokter' ? 'selected' : '' }}>Dokter</option>
                <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
            </select>
            @error('role') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 15px; display: none;" id="poli-container">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Poli (khusus Dokter)</label>
            <select name="poli_id" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="">-- Pilih Poli --</option>
                @foreach($polis as $poli)
                    <option value="{{ $poli->id }}" {{ old('poli_id') == $poli->id ? 'selected' : '' }}>{{ $poli->nama }}</option>
                @endforeach
            </select>
            @error('poli_id') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Password Sementara</label>
            <input type="text" name="password" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
            @error('password') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-dark">Simpan</button>
            <a href="{{ route('admin.dashboard') }}" class="btn">Batal</a>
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
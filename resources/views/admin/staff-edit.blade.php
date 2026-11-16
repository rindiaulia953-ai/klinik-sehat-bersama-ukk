@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Ubah Akun Staf</h1>
</div>

<div style="max-width: 500px;">
    <form action="{{ route('admin.staff.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
            @error('name') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Username</label>
            <input type="text" name="username" value="{{ old('username', $user->username) }}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
            @error('username') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Peran</label>
            <select name="role" id="role" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required onchange="togglePoli()">
                <option value="dokter" {{ old('role', $user->role) == 'dokter' ? 'selected' : '' }}>Dokter</option>
                <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas</option>
            </select>
            @error('role') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 25px; display: none;" id="poli-container">
            <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Poli (khusus Dokter)</label>
            <select name="poli_id" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="">-- Pilih Poli --</option>
                @foreach($polis as $poli)
                    <option value="{{ $poli->id }}" {{ old('poli_id', $user->poli_id) == $poli->id ? 'selected' : '' }}>{{ $poli->nama }}</option>
                @endforeach
            </select>
            @error('poli_id') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-dark">Simpan</button>
            <a href="{{ route('admin.dashboard') }}" class="btn">Batal</a>
        </div>
    </form>
</div>

<script>
    function togglePoli() {
        var role = document.getElementById('role').value;
        var poliContainer = document.getElementById('poli-container');
        poliContainer.style.display = (role === 'dokter') ? 'block' : 'none';
    }
    togglePoli();
</script>
@endsection
@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Ubah Akun Staf</h1>
</div>

<div class="card narrow-card">
    <form action="{{ route('admin.staff.update', $user->id) }}" method="POST" class="form-stack">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="{{ old('username', $user->username) }}" required>
            @error('username') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Peran</label>
            <select name="role" id="role" required onchange="togglePoli()">
                <option value="dokter" {{ old('role', $user->role) == 'dokter' ? 'selected' : '' }}>Dokter</option>
                <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas</option>
            </select>
            @error('role') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group poli-container" id="poli-container">
            <label>Poli (khusus Dokter)</label>
            <select name="poli_id">
                <option value="">-- Pilih Poli --</option>
                @foreach($polis as $poli)
                    <option value="{{ $poli->id }}" {{ old('poli_id', $user->poli_id) == $poli->id ? 'selected' : '' }}>{{ $poli->nama }}</option>
                @endforeach
            </select>
            @error('poli_id') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Batal</a>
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
@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Kelola Akun Petugas & Dokter</h1>
    <a href="{{ route('admin.staff.create') }}" class="btn btn-dark">+ Tambah Akun</a>
</div>

<!-- Tampilkan pesan sukses jika ada -->
@if(session('success'))
    <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
        {{ session('success') }}
    </div>
@endif

<table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>Username</th>
            <th>Peran</th>
            <th>Poli</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($staff as $s)
        <tr>
            <td>{{ $s->name }}</td>
            <td>{{ $s->username }}</td>
            <td>{{ ucfirst($s->role) }}</td>
            <td>{{ $s->poli ? $s->poli->nama : '-' }}</td>
            <td>
                <span class="badge">{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</span>
            </td>
            <td>
                <div class="btn-group">
                    <!-- Tombol Ubah -->
                    <a href="{{ route('admin.staff.edit', $s->id) }}" class="btn">Ubah</a>
                    
                    <!-- Tombol Reset Password -->
                    <button class="btn" onclick="openResetModal({{ $s->id }}, '{{ $s->name }}')">Reset Password</button>
                    
                    <!-- Tombol Nonaktifkan (hanya muncul jika status Aktif) -->
                    @if($s->is_active)
                        <button class="btn" onclick="openNonaktifModal({{ $s->id }}, '{{ $s->name }}')">Nonaktifkan</button>
                    @endif
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align: center;">Belum ada data staf.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- ================= MODAL RESET PASSWORD ================= -->
<div class="modal-overlay" id="modal-reset">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Reset Password: <span id="reset-name"></span></div>
            <button class="modal-close" onclick="closeModal('modal-reset')">&times;</button>
        </div>
        <form id="reset-form" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Password Sementara Baru</label>
                <input type="text" name="password" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required minlength="8">
            </div>
            <div class="btn-group">
                <button type="submit" class="btn btn-dark">Reset Password</button>
                <button type="button" class="btn" onclick="closeModal('modal-reset')">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= MODAL NONAKTIFKAN ================= -->
<div class="modal-overlay" id="modal-nonaktif">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Nonaktifkan akun <span id="nonaktif-name"></span>?</div>
            <button class="modal-close" onclick="closeModal('modal-nonaktif')">&times;</button>
        </div>
        <p style="font-size: 13px; margin-bottom: 20px; color: #555;">
            Akun tidak dapat login lagi setelah dinonaktifkan. Data akan tetap tersimpan.
        </p>
        <form id="nonaktif-form" method="POST">
            @csrf
            <div class="btn-group">
                <button type="submit" class="btn btn-dark">Nonaktifkan</button>
                <button type="button" class="btn" onclick="closeModal('modal-nonaktif')">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= STYLE & SCRIPT MODAL ================= -->
<style>
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); z-index: 1000; align-items: center; justify-content: center; }
    .modal-box { background: #fff; padding: 24px; border-radius: 6px; width: 450px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
    .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
    .modal-title { font-size: 16px; font-weight: bold; }
    .modal-close { background: none; border: none; font-size: 24px; cursor: pointer; color: #666; }
    .modal-close:hover { color: #000; }
</style>

<script>
    function openResetModal(id, name) {
        document.getElementById('reset-name').innerText = name;
        document.getElementById('reset-form').action = '/admin/staff/' + id + '/reset-password';
        document.getElementById('modal-reset').style.display = 'flex';
    }

    function openNonaktifModal(id, name) {
        document.getElementById('nonaktif-name').innerText = name;
        document.getElementById('nonaktif-form').action = '/admin/staff/' + id + '/deactivate';
        document.getElementById('modal-nonaktif').style.display = 'flex';
    }

    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }
</script>
@endsection
@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Kelola Akun Petugas & Dokter</h1>
    <a href="{{ route('admin.staff.create') }}" class="btn btn-dark">+ Tambah Akun</a>
</div>

<!-- Tampilkan pesan sukses jika ada -->
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="table-wrap">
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
                <span class="badge {{ $s->is_active ? 'badge-success' : 'badge-danger' }}">{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</span>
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
            <td colspan="6" class="empty-state">Belum ada data staf.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

<!-- ================= MODAL RESET PASSWORD ================= -->
<div class="modal-overlay" id="modal-reset">
    <div class="modal-box modal-box-small">
        <div class="modal-header">
            <div class="modal-title">Reset Password: <span id="reset-name"></span></div>
            <button class="modal-close" onclick="closeModal('modal-reset')">&times;</button>
        </div>
        <form id="reset-form" method="POST" class="form-stack">
            @csrf
            <div class="form-group">
                <label>Password Sementara Baru</label>
                <input type="text" name="password" required minlength="8">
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
    <div class="modal-box modal-box-small">
        <div class="modal-header">
            <div class="modal-title">Nonaktifkan akun <span id="nonaktif-name"></span>?</div>
            <button class="modal-close" onclick="closeModal('modal-nonaktif')">&times;</button>
        </div>
        <p class="modal-description">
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
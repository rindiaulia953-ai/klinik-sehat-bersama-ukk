@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Antrian Hari Ini</h1>
    <button class="btn btn-dark" onclick="openModal()">+ Buat Antrian</button>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif

<!-- Filter & Tanggal -->
<div class="queue-toolbar">
    <form action="{{ route('petugas.antrian.index') }}" method="GET" class="queue-filter">
        <label>Filter Poli</label>
        <select name="poli_id" onchange="this.form.submit()">
            <option value="">Semua Poli</option>
            @foreach($polis as $poli)
                <option value="{{ $poli->id }}" {{ $filterPoli == $poli->id ? 'selected' : '' }}>{{ $poli->nama }}</option>
            @endforeach
        </select>
    </form>
    <div class="queue-date">
        Tanggal: {{ $tanggal->format('d/m/Y') }}
    </div>
</div>

<section class="queue-section">
<h2 class="section-heading">Antrian Saat Ini</h2>
<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>No Antrian</th>
            <th>No RM</th>
            <th>Nama Pasien</th>
            <th>Poli</th>
            <th>Jenis Pasien</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($antrians as $a)
        <tr>
            <td><strong>{{ $a->nomor_antrian }}</strong></td>
            <td>{{ $a->pasien->no_rm }}</td>
            <td>{{ $a->pasien->nama }}</td>
            <td>{{ $a->poli->nama }}</td>
            <td>{{ strtoupper($a->jenis_pasien) }}</td>
            <td>
                <span class="badge status-{{ $a->status }}">{{ ucwords(str_replace('_', ' ', $a->status)) }}</span>
            </td>
            <td>
                <div class="btn-group">
                    @if($a->status === 'menunggu')
                        <form action="{{ route('petugas.antrian.batal', $a->id) }}" method="POST" onsubmit="return confirm('Batalkan antrian ini?')">
                            @csrf
                            <button type="submit" class="btn">Batal</button>
                        </form>
                    @elseif($a->status === 'menunggu_obat')
                        <a href="{{ route('petugas.penyerahan.show', $a->id) }}" class="btn btn-dark">Serahkan Obat</a>
                    @endif
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="empty-state">Belum ada antrian hari ini.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
</section>

<section class="queue-section">
<h2 class="section-heading">Antrian Penyerahan Obat</h2>
<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>No Antrian</th>
            <th>No RM</th>
            <th>Nama Pasien</th>
            <th>Poli</th>
            <th>Jenis Pasien</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($antrianObat as $a)
        <tr>
            <td><strong>{{ $a->nomor_antrian }}</strong></td>
            <td>{{ $a->pasien->no_rm }}</td>
            <td>{{ $a->pasien->nama }}</td>
            <td>{{ $a->poli->nama }}</td>
            <td>{{ strtoupper($a->jenis_pasien) }}</td>
            <td><span class="badge status-menunggu_obat">Menunggu Obat</span></td>
            <td>
                <a href="{{ route('petugas.penyerahan.show', $a->id) }}" class="btn btn-dark">Serahkan Obat</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="empty-state">Tidak ada pasien yang menunggu penyerahan obat.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
</section>

<!-- ================= MODAL BUAT ANTRIAN ================= -->
<div class="modal-overlay" id="modal-antrian">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Buat Antrian</div>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        
        <form action="{{ route('petugas.antrian.store') }}" method="POST" class="form-stack">
            @csrf
            
            <!-- Error Antrian Aktif (Halaman 17) -->
            @if($errors->has('error_antrian'))
                <div class="alert alert-error">
                    {{ $errors->first('error_antrian') }}
                </div>
            @endif

            <div class="form-group">
                <label>Pasien (nama atau NIK)</label>
                <select name="pasien_id" required>
                    <option value="">-- Pilih Pasien --</option>
                    @foreach($pasiens as $p)
                        <option value="{{ $p->id }}" {{ old('pasien_id', $selectedPasienId) == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }} ({{ $p->no_rm }})
                        </option>
                    @endforeach
                </select>
                @error('pasien_id') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="queue-form-grid">
                <div class="form-group">
                    <label>Poli</label>
                    <select name="poli_id" id="poli_id" required onchange="updateNomorAntrian()">
                        <option value="">-- Pilih Poli --</option>
                        @foreach($polis as $poli)
                            <option value="{{ $poli->id }}" data-kode="{{ $poli->kode }}" {{ old('poli_id') == $poli->id ? 'selected' : '' }}>{{ $poli->nama }}</option>
                        @endforeach
                    </select>
                    @error('poli_id') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Jenis Pasien</label>
                    <select name="jenis_pasien" required>
                        <option value="umum" {{ old('jenis_pasien') == 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="bpjs" {{ old('jenis_pasien') == 'bpjs' ? 'selected' : '' }}>BPJS</option>
                    </select>
                    @error('jenis_pasien') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Nomor Antrian</label>
                <input type="text" id="preview_nomor" value="Otomatis" class="readonly-input" disabled>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Buat Antrian</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Cek jika ada error validasi ATAU ada kiriman selectedPasienId dari halaman pasien
    @if($errors->any() || $selectedPasienId)
        document.addEventListener('DOMContentLoaded', function() {
            var modal = document.getElementById('modal-antrian');
            if(modal) modal.style.display = 'flex';
            
            // Panggil fungsi update nomor antrian agar preview muncul
            updateNomorAntrian(); 
        });
    @endif

    function openModal() {
        var modal = document.getElementById('modal-antrian');
        if(modal) modal.style.display = 'flex';
    }

    function closeModal() {
        var modal = document.getElementById('modal-antrian');
        if(modal) modal.style.display = 'none';
    }

    function updateNomorAntrian() {
        var select = document.getElementById('poli_id');
        if(!select) return;
        var selectedOption = select.options[select.selectedIndex];
        var kode = selectedOption.getAttribute('data-kode');
        
        var preview = document.getElementById('preview_nomor');
        if(preview) {
            if(kode) {
                preview.value = kode + '-XXX (Otomatis)';
            } else {
                preview.value = 'Otomatis';
            }
        }
    }
</script>
@endsection
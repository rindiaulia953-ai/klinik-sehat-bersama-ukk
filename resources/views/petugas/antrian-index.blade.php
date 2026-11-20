@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Antrian Hari Ini</h1>
    <button class="btn btn-dark" onclick="openModal()">+ Buat Antrian</button>
</div>

@if(session('success'))
    <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
        {{ session('error') }}
    </div>
@endif

<!-- Filter & Tanggal -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
    <form action="{{ route('petugas.antrian.index') }}" method="GET" style="display: flex; align-items: center; gap: 10px;">
        <label style="font-size: 13px; font-weight: bold;">Filter Poli</label>
        <select name="poli_id" onchange="this.form.submit()" style="padding: 6px; border: 1px solid #ccc; border-radius: 4px; font-size: 13px;">
            <option value="">Semua Poli</option>
            @foreach($polis as $poli)
                <option value="{{ $poli->id }}" {{ $filterPoli == $poli->id ? 'selected' : '' }}>{{ $poli->nama }}</option>
            @endforeach
        </select>
    </form>
    <div style="font-size: 13px; font-weight: bold;">
        Tanggal: {{ $tanggal->format('d/m/Y') }}
    </div>
</div>

<h2 style="font-size: 17px; margin: 20px 0 10px;">Antrian Saat Ini</h2>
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
                <span class="badge">{{ ucwords(str_replace('_', ' ', $a->status)) }}</span>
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
            <td colspan="7" style="text-align: center;">Belum ada antrian hari ini.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<h2 style="font-size: 17px; margin: 24px 0 10px;">Antrian Penyerahan Obat</h2>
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
            <td><span class="badge">Menunggu Obat</span></td>
            <td>
                <a href="{{ route('petugas.penyerahan.show', $a->id) }}" class="btn btn-dark">Serahkan Obat</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="text-align: center;">Tidak ada pasien yang menunggu penyerahan obat.</td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- ================= MODAL BUAT ANTRIAN ================= -->
<div class="modal-overlay" id="modal-antrian">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Buat Antrian</div>
            <button class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        
        <form action="{{ route('petugas.antrian.store') }}" method="POST">
            @csrf
            
            <!-- Error Antrian Aktif (Halaman 17) -->
            @if($errors->has('error_antrian'))
                <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 12px; border: 1px solid #f87171;">
                    {{ $errors->first('error_antrian') }}
                </div>
            @endif

            <div style="margin-bottom: 15px;">
                <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Pasien (nama atau NIK)</label>
                <select name="pasien_id" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                    <option value="">-- Pilih Pasien --</option>
                    @foreach($pasiens as $p)
                        <option value="{{ $p->id }}" {{ old('pasien_id', $selectedPasienId) == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }} ({{ $p->no_rm }})
                        </option>
                    @endforeach
                </select>
                @error('pasien_id') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
            </div>

            <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                <div style="flex: 1;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Poli</label>
                    <select name="poli_id" id="poli_id" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required onchange="updateNomorAntrian()">
                        <option value="">-- Pilih Poli --</option>
                        @foreach($polis as $poli)
                            <option value="{{ $poli->id }}" data-kode="{{ $poli->kode }}" {{ old('poli_id') == $poli->id ? 'selected' : '' }}>{{ $poli->nama }}</option>
                        @endforeach
                    </select>
                    @error('poli_id') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
                </div>
                <div style="flex: 1;">
                    <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Jenis Pasien</label>
                    <select name="jenis_pasien" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                        <option value="umum" {{ old('jenis_pasien') == 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="bpjs" {{ old('jenis_pasien') == 'bpjs' ? 'selected' : '' }}>BPJS</option>
                    </select>
                    @error('jenis_pasien') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px;">Nomor Antrian</label>
                <input type="text" id="preview_nomor" value="Otomatis" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; background-color: #f5f5f5;" disabled>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-dark">Buat Antrian</button>
                <button type="button" class="btn" onclick="closeModal()">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- Style Modal -->
<style>
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); z-index: 1000; align-items: center; justify-content: center; }
    .modal-box { background: #fff; padding: 24px; border-radius: 6px; width: 500px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
    .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
    .modal-title { font-size: 16px; font-weight: bold; }
    .modal-close { background: none; border: none; font-size: 24px; cursor: pointer; color: #666; }
    .modal-close:hover { color: #000; }
</style>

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
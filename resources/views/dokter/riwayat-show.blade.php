@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Detail Riwayat: {{ $pasien->nama }} ({{ $pasien->no_rm }})</h1>
    <a href="{{ route('dokter.riwayat.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
</div>

<div class="card mb-4">
    <div class="patient-summary-grid">
        <div><strong>Nama Lengkap:</strong> {{ $pasien->nama }}</div>
        <div><strong>Tanggal Lahir:</strong> {{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('d/m/Y') }}</div>
        <div><strong>NIK:</strong> {{ $pasien->nik }}</div>
        <div><strong>Jenis Pasien Bawaan:</strong> {{ strtoupper($pasien->jenis_pasien) }}</div>
    </div>
</div>

<h2 class="section-heading">Rekam Jejak Kunjungan</h2>

@forelse($antrians as $antrian)
    <div class="visit-card">
        <!-- Header Kunjungan -->
        <div class="visit-header">
            <span>Tanggal: {{ \Carbon\Carbon::parse($antrian->tanggal)->format('d/m/Y') }}</span>
            <span>Poli: {{ $antrian->poli->nama }}</span>
            <span>No. Antrian: {{ $antrian->nomor_antrian }}</span>
        </div>
        
        <!-- Body Kunjungan -->
        <div class="visit-body">
            <div class="visit-note">
                <strong>Catatan / Diagnosis Dokter:</strong><br>
                <span class="visit-note-text">{{ $antrian->resep ? $antrian->resep->catatan : 'Tidak ada catatan.' }}</span>
            </div>
            
            <div>
                <strong>Resep Obat:</strong>
                @if($antrian->resep && $antrian->resep->details->count() > 0)
                    <ul class="visit-prescription-list">
                        @foreach($antrian->resep->details as $detail)
                            <li>{{ $detail->obat->nama }} - {{ $detail->jumlah }} {{ $detail->obat->satuan }}</li>
                        @endforeach
                    </ul>
                @else
                    <span class="visit-no-prescription">Tidak ada resep obat.</span>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="history-empty">
        Pasien ini belum memiliki riwayat kunjungan yang selesai di poli Anda.
    </div>
@endforelse
@endsection
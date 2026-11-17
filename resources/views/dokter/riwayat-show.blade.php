@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Detail Riwayat: {{ $pasien->nama }} ({{ $pasien->no_rm }})</h1>
    <a href="{{ route('dokter.riwayat.index') }}" class="btn">Kembali ke Daftar</a>
</div>

<div style="background: #fafafa; padding: 15px; border: 1px solid #ddd; border-radius: 6px; margin-bottom: 24px;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; font-size: 13px;">
        <div><strong>Nama Lengkap:</strong> {{ $pasien->nama }}</div>
        <div><strong>Tanggal Lahir:</strong> {{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('d/m/Y') }}</div>
        <div><strong>NIK:</strong> {{ $pasien->nik }}</div>
        <div><strong>Jenis Pasien Bawaan:</strong> {{ strtoupper($pasien->jenis_pasien) }}</div>
    </div>
</div>

<h2 style="font-size: 16px; margin-bottom: 15px;">Rekam Jejak Kunjungan</h2>

@forelse($antrians as $antrian)
    <div style="border: 1px solid #ccc; border-radius: 6px; margin-bottom: 15px; overflow: hidden;">
        <!-- Header Kunjungan -->
        <div style="background: #f0f0f0; padding: 10px 15px; display: flex; justify-content: space-between; font-size: 13px; font-weight: bold; border-bottom: 1px solid #ccc;">
            <span>Tanggal: {{ \Carbon\Carbon::parse($antrian->tanggal)->format('d/m/Y') }}</span>
            <span>Poli: {{ $antrian->poli->nama }}</span>
            <span>No. Antrian: {{ $antrian->nomor_antrian }}</span>
        </div>
        
        <!-- Body Kunjungan -->
        <div style="padding: 15px; font-size: 13px;">
            <div style="margin-bottom: 10px;">
                <strong>Catatan / Diagnosis Dokter:</strong><br>
                <span style="color: #444;">{{ $antrian->resep ? $antrian->resep->catatan : 'Tidak ada catatan.' }}</span>
            </div>
            
            <div>
                <strong>Resep Obat:</strong>
                @if($antrian->resep && $antrian->resep->details->count() > 0)
                    <ul style="margin-top: 5px; padding-left: 20px; color: #444;">
                        @foreach($antrian->resep->details as $detail)
                            <li>{{ $detail->obat->nama }} - {{ $detail->jumlah }} {{ $detail->obat->satuan }}</li>
                        @endforeach
                    </ul>
                @else
                    <span style="color: #444;">Tidak ada resep obat.</span>
                @endif
            </div>
        </div>
    </div>
@empty
    <div style="border: 1px dashed #ccc; padding: 30px; text-align: center; color: #666;">
        Pasien ini belum memiliki riwayat kunjungan yang selesai di poli Anda.
    </div>
@endforelse
@endsection
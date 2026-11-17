@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Struk Kunjungan</h1>
</div>

@if(session('success'))
    <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
        {{ session('success') }}
    </div>
@endif

<div style="border: 1px solid #ccc; padding: 20px; max-width: 500px; background: #fff;">
    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">Klinik Sehat Bersama</h2>
        <p style="margin: 5px 0 0; font-size: 13px; color: #666;">Struk Pembayaran</p>
    </div>
    
    <hr style="border: 0; border-top: 1px dashed #ccc; margin-bottom: 15px;">
    
    <div style="font-size: 13px; margin-bottom: 15px; line-height: 1.6;">
        <div style="display: flex; justify-content: space-between;"><span>No. RM</span> <span>{{ $antrian->pasien->no_rm }}</span></div>
        <div style="display: flex; justify-content: space-between;"><span>Nama</span> <span>{{ $antrian->pasien->nama }}</span></div>
        <div style="display: flex; justify-content: space-between;"><span>Tanggal</span> <span>{{ \Carbon\Carbon::parse($antrian->tanggal)->format('d/m/Y') }}</span></div>
        <div style="display: flex; justify-content: space-between;"><span>Poli</span> <span>{{ $antrian->poli->nama }}</span></div>
        <div style="display: flex; justify-content: space-between;"><span>Jenis</span> <span>{{ strtoupper($antrian->jenis_pasien) }}</span></div>
    </div>

    <hr style="border: 0; border-top: 1px dashed #ccc; margin-bottom: 15px;">

    <div style="font-size: 13px; margin-bottom: 15px;">
        <div style="display: flex; justify-content: space-between; font-weight: bold; margin-bottom: 5px;">
            <span>Konsultasi ({{ $antrian->poli->nama }})</span>
            <span>Rp{{ number_format($totalKonsultasi, 0, ',', '.') }}</span>
        </div>
        
        @if($penyerahan)
            @foreach($penyerahan->penyerahanDetails as $d)
            <div style="display: flex; justify-content: space-between; margin-bottom: 3px;">
                <span>{{ $d->obat->nama }} ({{ $d->jumlah }}x)</span>
                <span>Rp{{ number_format($d->jumlah * $d->harga_satuan, 0, ',', '.') }}</span>
            </div>
            @endforeach

            @foreach($penyerahan->beliDiLuars as $b)
            <div style="display: flex; justify-content: space-between; margin-bottom: 3px; color: #991b1b;">
                <span>{{ $b->obat->nama }} ({{ $b->jumlah }})</span>
                <span>Beli di Luar</span>
            </div>
            @endforeach
        @endif
    </div>

    <hr style="border: 0; border-top: 1px dashed #ccc; margin-bottom: 15px;">

    <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 16px;">
        <span>TOTAL</span>
        <span>Rp{{ number_format($totalAkhir, 0, ',', '.') }}</span>
    </div>
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('petugas.penyerahan.index') }}" class="btn">Kembali ke Daftar Antrian</a>
    <button onclick="window.print()" class="btn btn-dark">Cetak Struk</button>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Struk Kunjungan</h1>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="receipt-card">
    <div class="receipt-header">
        <h2 class="receipt-brand">Klinik Sehat Bersama</h2>
        <p class="receipt-subtitle">Struk Pembayaran</p>
    </div>
    
    <hr class="receipt-divider">
    
    <div class="receipt-meta">
        <div class="receipt-row"><span>No. RM</span> <span>{{ $antrian->pasien->no_rm }}</span></div>
        <div class="receipt-row"><span>Nama</span> <span>{{ $antrian->pasien->nama }}</span></div>
        <div class="receipt-row"><span>Tanggal</span> <span>{{ \Carbon\Carbon::parse($antrian->tanggal)->format('d/m/Y') }}</span></div>
        <div class="receipt-row"><span>Poli</span> <span>{{ $antrian->poli->nama }}</span></div>
        <div class="receipt-row"><span>Jenis</span> <span>{{ strtoupper($antrian->jenis_pasien) }}</span></div>
    </div>

    <hr class="receipt-divider">

    <div class="receipt-items">
        <div class="receipt-row">
            <span>Konsultasi ({{ $antrian->poli->nama }})</span>
            <span>Rp{{ number_format($totalKonsultasi, 0, ',', '.') }}</span>
        </div>
        
        @if($penyerahan)
            @foreach($penyerahan->penyerahanDetails as $d)
            <div class="receipt-row">
                <span>{{ $d->obat->nama }} ({{ $d->jumlah }}x)</span>
                <span>Rp{{ number_format($d->jumlah * $d->harga_satuan, 0, ',', '.') }}</span>
            </div>
            @endforeach

            @foreach($penyerahan->beliDiLuars as $b)
            <div class="receipt-row receipt-bought-out">
                <span>{{ $b->obat->nama }} ({{ $b->jumlah }})</span>
                <span>Beli di Luar</span>
            </div>
            @endforeach
        @endif
    </div>

    <hr class="receipt-divider">

    <div class="receipt-row receipt-total">
        <span>TOTAL</span>
        <span>Rp{{ number_format($totalAkhir, 0, ',', '.') }}</span>
    </div>
</div>

<div class="btn-group receipt-actions no-print">
    <a href="{{ route('petugas.penyerahan.index') }}" class="btn btn-secondary">Kembali ke Daftar Antrian</a>
    <button onclick="window.print()" class="btn btn-primary">Cetak Struk</button>
</div>
@endsection
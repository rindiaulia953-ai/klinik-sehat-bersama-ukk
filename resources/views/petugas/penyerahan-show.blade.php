@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Penyerahan Obat</h1>
</div>

@if(session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif
@if($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Info Pasien -->
<table class="info-table">
    <tbody>
        <tr><td>No Antrian</td><td>{{ $antrian->nomor_antrian }}</td></tr>
        <tr><td>No RM</td><td>{{ $antrian->pasien->no_rm }}</td></tr>
        <tr><td>Nama Pasien</td><td>{{ $antrian->pasien->nama }}</td></tr>
        <tr><td>Poli</td><td>{{ $antrian->poli->nama }}</td></tr>
        <tr><td>Jenis Pasien</td><td>{{ strtoupper($antrian->jenis_pasien) }}</td></tr>
    </tbody>
</table>

<h2 class="section-heading">Resep</h2>

@if(!$resep)
    <div class="empty-state panel-muted mb-4">
        Kunjungan ini tanpa resep.
    </div>
    <form action="{{ route('petugas.penyerahan.store', $antrian->id) }}" method="POST">
        @csrf
        <div class="btn-group">
            <button type="submit" class="btn btn-primary">Selesaikan Kunjungan</button>
            <a href="{{ route('petugas.penyerahan.index') }}" class="btn btn-secondary">Kembali ke Antrian</a>
        </div>
    </form>
@else
    <form action="{{ route('petugas.penyerahan.store', $antrian->id) }}" method="POST">
        @csrf

        @foreach($dataObat as $d)
        <div class="medicine-card">
            <!-- Header Obat -->
            <div class="medicine-card-header">
                <div class="medicine-summary">
                    <strong>{{ $d->nama }}</strong> - Diminta: {{ $d->jumlah_resep }} {{ $d->satuan }}
                    @if($d->harga_jual)
                        <span class="medicine-price">(Harga: Rp {{ number_format($d->harga_jual, 0, ',', '.') }})</span>
                    @else
                        <span class="medicine-price medicine-price-missing">(Harga belum terisi)</span>
                    @endif
                </div>
                <div>
                    @if(str_contains($d->status, 'Beli di luar'))
                        <span class="badge badge-beli-luar">{{ $d->status }}</span>
                    @else
                        <span class="badge badge-success">
                            Akan diambil: {{ implode(', ', $d->alokasi) }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Tabel Batch (Hanya muncul jika bukan Beli di Luar) -->
            @if(!str_contains($d->status, 'Beli di luar'))
            <div class="medicine-card-body">
                <p>
                    Informasi batch yang tersedia. Sistem akan memilih batch berdasarkan FEFO saat penyerahan.
                </p>
                <table class="table-compact">
                    <thead>
                        <tr>
                            <th>No. Batch</th>
                            <th>Tgl Expired</th>
                            <th>Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($d->batches as $b)
                        <tr>
                            <td>{{ $b->nomor_batch }}</td>
                            <td>{{ \Carbon\Carbon::parse($b->tanggal_kedaluwarsa)->format('d/m/Y') }}</td>
                            <td>{{ $b->jumlah }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
        @endforeach

        <div class="btn-group section-spaced">
            <button type="submit" class="btn btn-primary">Serahkan Obat & Selesaikan</button>
            <a href="{{ route('petugas.penyerahan.index') }}" class="btn btn-secondary">Kembali ke Antrian</a>
        </div>
    </form>
@endif
@endsection
@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Penyerahan Obat</h1>
    <a href="{{ route('petugas.antrian.index') }}" class="btn">Kembali ke Antrian</a>
</div>

@if(session('error'))
    <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
        {{ session('error') }}
    </div>
@endif

<div style="margin-bottom: 20px; font-size: 13px;">
    <strong>Pasien:</strong> {{ $antrian->pasien->nama }} ({{ $antrian->pasien->no_rm }})<br>
    <strong>Poli:</strong> {{ $antrian->poli->nama }}<br>
    <strong>Nomor Antrian:</strong> {{ $antrian->nomor_antrian }}
</div>

<h2 style="font-size: 16px; margin-bottom: 12px;">Obat Resep</h2>
<table style="margin-bottom: 20px;">
    <thead>
        <tr>
            <th>Nama Obat</th>
            <th>Jumlah</th>
            <th>Stok Tersedia</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($dataObat as $obat)
            <tr>
                <td>{{ $obat->nama }}</td>
                <td>{{ $obat->jumlah_resep }} {{ $obat->satuan }}</td>
                <td>{{ $obat->total_stok }} {{ $obat->satuan }}</td>
                <td>{{ $obat->status }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align: center;">Tidak ada obat yang diresepkan.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<form action="{{ route('petugas.penyerahan.store', $antrian->id) }}" method="POST" onsubmit="return confirm('Proses penyerahan obat untuk pasien ini?')">
    @csrf
    <button type="submit" class="btn btn-dark">Proses Penyerahan</button>
</form>
@endsection

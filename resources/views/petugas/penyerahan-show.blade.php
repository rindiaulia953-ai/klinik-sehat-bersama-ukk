@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Penyerahan Obat</h1>
</div>

@if(session('error'))
    <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
        {{ session('error') }}
    </div>
@endif
@if($errors->any())
    <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
        <ul style="margin-left: 18px;">
            @foreach($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Info Pasien -->
<table style="margin-bottom: 24px;">
    <tbody>
        <tr><td style="background: #fafafa; font-weight: bold; width: 150px;">No Antrian</td><td>{{ $antrian->nomor_antrian }}</td></tr>
        <tr><td style="background: #fafafa; font-weight: bold;">No RM</td><td>{{ $antrian->pasien->no_rm }}</td></tr>
        <tr><td style="background: #fafafa; font-weight: bold;">Nama Pasien</td><td>{{ $antrian->pasien->nama }}</td></tr>
        <tr><td style="background: #fafafa; font-weight: bold;">Poli</td><td>{{ $antrian->poli->nama }}</td></tr>
        <tr><td style="background: #fafafa; font-weight: bold;">Jenis Pasien</td><td>{{ strtoupper($antrian->jenis_pasien) }}</td></tr>
    </tbody>
</table>

<h2 style="font-size: 16px; margin-bottom: 15px;">Resep</h2>

@if(!$resep)
    <div style="border: 1px dashed #ccc; padding: 30px; text-align: center; color: #666; margin-bottom: 20px;">
        Kunjungan ini tanpa resep.
    </div>
    <form action="{{ route('petugas.penyerahan.store', $antrian->id) }}" method="POST">
        @csrf
        <div class="btn-group">
            <button type="submit" class="btn btn-dark">Selesaikan Kunjungan</button>
            <a href="{{ route('petugas.penyerahan.index') }}" class="btn">Kembali ke Antrian</a>
        </div>
    </form>
@else
    <form action="{{ route('petugas.penyerahan.store', $antrian->id) }}" method="POST">
        @csrf

        @foreach($dataObat as $d)
        <div style="border: 1px solid #ccc; margin-bottom: 15px; border-radius: 6px; overflow: hidden;">
            <!-- Header Obat -->
            <div style="background: #f9f9f9; padding: 12px; border-bottom: 1px solid #ccc; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <strong>{{ $d->nama }}</strong> - Diminta: {{ $d->jumlah_resep }} {{ $d->satuan }}
                    @if($d->harga_jual)
                        <span style="margin-left: 10px; font-size: 12px; color: #666;">(Harga: Rp {{ number_format($d->harga_jual, 0, ',', '.') }})</span>
                    @else
                        <span style="margin-left: 10px; font-size: 12px; color: red;">(Harga belum terisi)</span>
                    @endif
                </div>
                <div>
                    @if(str_contains($d->status, 'Beli di luar'))
                        <span class="badge" style="color: red; border-color: red;">{{ $d->status }}</span>
                    @else
                        <span class="badge" style="color: green; border-color: green;">Akan diserahkan</span>
                    @endif
                </div>
            </div>

            <!-- Tabel Batch (Hanya muncul jika bukan Beli di Luar) -->
            @if(!str_contains($d->status, 'Beli di luar'))
            <div style="padding: 12px;">
                <p style="font-size: 12px; margin-bottom: 8px; color: #666;">
                    Pilih batch yang akan diambil (otomatis FEFO, bisa diubah manual):
                </p>
                <table style="font-size: 12px; width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="padding: 6px; border: 1px solid #ddd; background: #fafafa;">No. Batch</th>
                            <th style="padding: 6px; border: 1px solid #ddd; background: #fafafa;">Tgl Expired</th>
                            <th style="padding: 6px; border: 1px solid #ddd; background: #fafafa;">Sisa Stok</th>
                            <th style="padding: 6px; border: 1px solid #ddd; background: #fafafa; width: 100px;">Jumlah Ambil</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($d->batches as $b)
                        <tr>
                            <td style="padding: 6px; border: 1px solid #ddd;">{{ $b->nomor_batch }}</td>
                            <td style="padding: 6px; border: 1px solid #ddd;">{{ \Carbon\Carbon::parse($b->tanggal_kedaluwarsa)->format('d/m/Y') }}</td>
                            <td style="padding: 6px; border: 1px solid #ddd;">{{ $b->jumlah }}</td>
                            <td style="padding: 6px; border: 1px solid #ddd;">
                                <input type="number"
                                       name="batches[{{ $d->detail_id }}][{{ $b->id }}]"
                                       value="{{ old('batches.' . $d->detail_id . '.' . $b->id, $d->fefoDistribution[$b->id] ?? 0) }}"
                                       min="0" max="{{ $b->jumlah }}"
                                       style="width: 80px; padding: 4px; border: 1px solid #ccc; border-radius: 4px;">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
        @endforeach

        <div class="btn-group" style="margin-top: 20px;">
            <button type="submit" class="btn btn-dark">Serahkan Obat & Selesaikan</button>
            <a href="{{ route('petugas.penyerahan.index') }}" class="btn">Kembali ke Antrian</a>
        </div>
    </form>
@endif
@endsection
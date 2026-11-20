@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Stok Obat</h1>
</div>

<div class="alert alert-info">
    <strong>Informasi:</strong> Total stok di bawah ini hanya dihitung dari batch yang <strong>belum kedaluwarsa</strong>. Klik "Lihat Batch" untuk melihat rincian tanggal kedaluwarsa.
</div>

<div class="table-wrap">
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Obat</th>
            <th>Satuan</th>
            <th>Total Stok Aktif</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($obats as $o)
            @php
                $stokAktif = $o->stokBatches->filter(function ($batch) {
                    return \Carbon\Carbon::parse($batch->tanggal_kedaluwarsa)->greaterThanOrEqualTo(today());
                })->sum('jumlah');

                $hampirKedaluwarsa = $o->stokBatches->contains(function ($batch) {
                    $tanggalKedaluwarsa = \Carbon\Carbon::parse($batch->tanggal_kedaluwarsa);

                    return $batch->jumlah > 0
                        && $tanggalKedaluwarsa->greaterThanOrEqualTo(today())
                        && $tanggalKedaluwarsa->lessThanOrEqualTo(today()->addDays(30));
                });
            @endphp
        <tr>
            <td>{{ $o->kode }}</td>
            <td>{{ $o->nama }}</td>
            <td>{{ $o->satuan }}</td>
            <td class="{{ $stokAktif <= 10 ? 'stock-low' : 'stock-value' }} numeric">
                {{ $stokAktif }}
            </td>
            <td>
                @if($stokAktif == 0)
                    <span class="badge badge-danger">Habis</span>
                @elseif($hampirKedaluwarsa)
                    <!-- Penanda Fitur O1 -->
                    <span class="badge badge-near-expiry">Hampir Kedaluwarsa</span>
                @else
                    <span class="badge badge-safe">Aman</span>
                @endif
            </td>
            <td>
                <button class="btn" onclick="openBatchModal({{ $o->id }})">Lihat Batch</button>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="empty-state">Belum ada data obat.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

@foreach($obats as $o)
    <div class="modal-overlay" id="modal-batch-{{ $o->id }}">
        <div class="modal-box modal-box-wide">
            <div class="modal-header">
                <div class="modal-title">Detail Batch: {{ $o->nama }}</div>
                <button class="modal-close" onclick="closeBatchModal({{ $o->id }})">&times;</button>
            </div>

            <div class="table-wrap">
            <table class="table-compact">
                <thead>
                    <tr>
                        <th>No. Batch</th>
                        <th>Tgl Kedaluwarsa</th>
                        <th>Sisa Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($o->stokBatches as $batch)
                        @php
                            $tglExp = \Carbon\Carbon::parse($batch->tanggal_kedaluwarsa);
                            $isExpired = $tglExp->lessThan(today());
                            $isNearExpiry = !$isExpired && $tglExp->lessThanOrEqualTo(today()->addDays(30));
                        @endphp
                        <tr>
                            <td>{{ $batch->nomor_batch }}</td>
                            <td>{{ $tglExp->format('d/m/Y') }}</td>
                            <td>{{ $batch->jumlah }}</td>
                            <td>
                                @if($isExpired)
                                    <span class="badge badge-expired">Kedaluwarsa</span>
                                @elseif($isNearExpiry)
                                    <span class="badge badge-near-expiry">Hampir Exp</span>
                                @else
                                    <span class="badge badge-safe">Aman</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">Belum ada batch untuk obat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>

            <div class="btn-group modal-actions">
                <button class="btn btn-secondary" onclick="closeBatchModal({{ $o->id }})">Tutup</button>
            </div>
        </div>
    </div>
@endforeach

<script>
    function openBatchModal(id) {
        document.getElementById('modal-batch-' + id).style.display = 'flex';
    }

    function closeBatchModal(id) {
        document.getElementById('modal-batch-' + id).style.display = 'none';
    }
</script>
@endsection
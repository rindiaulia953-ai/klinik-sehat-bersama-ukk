@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Stok Obat</h1>
</div>

<div style="background: #e0f2fe; color: #0369a1; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 13px; border: 1px solid #bae6fd;">
    <strong>Informasi:</strong> Total stok di bawah ini hanya dihitung dari batch yang <strong>belum kedaluwarsa</strong>. Klik "Lihat Batch" untuk melihat rincian tanggal kedaluwarsa.
</div>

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
            <td style="{{ $stokAktif <= 10 ? 'color: red; font-weight: bold;' : 'font-weight: bold;' }}">
                {{ $stokAktif }}
            </td>
            <td>
                @if($stokAktif == 0)
                    <span class="badge" style="color: red; border-color: red;">Habis</span>
                @elseif($hampirKedaluwarsa)
                    <!-- Penanda Fitur O1 -->
                    <span class="badge" style="color: #d97706; border-color: #d97706;">Hampir Kedaluwarsa</span>
                @else
                    <span class="badge" style="color: green; border-color: green;">Aman</span>
                @endif
            </td>
            <td>
                <button class="btn" onclick="openBatchModal({{ $o->id }})">Lihat Batch</button>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align: center;">Belum ada data obat.</td>
        </tr>
        @endforelse
    </tbody>
</table>

@foreach($obats as $o)
    <div class="modal-overlay" id="modal-batch-{{ $o->id }}">
        <div class="modal-box">
            <div class="modal-header">
                <div class="modal-title">Detail Batch: {{ $o->nama }}</div>
                <button class="modal-close" onclick="closeBatchModal({{ $o->id }})">&times;</button>
            </div>

            <table style="font-size: 12px;">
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
                                    <span style="color: red; font-weight: bold;">Kedaluwarsa</span>
                                @elseif($isNearExpiry)
                                    <span style="color: #d97706; font-weight: bold;">Hampir Exp</span>
                                @else
                                    <span style="color: green;">Aman</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center;">Belum ada batch untuk obat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div style="margin-top: 20px; text-align: right;">
                <button class="btn" onclick="closeBatchModal({{ $o->id }})">Tutup</button>
            </div>
        </div>
    </div>
@endforeach

<!-- Style Modal -->
<style>
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); z-index: 1000; align-items: center; justify-content: center; }
    .modal-box { background: #fff; padding: 24px; border-radius: 6px; width: 600px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); max-height: 80vh; overflow-y: auto; }
    .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
    .modal-title { font-size: 16px; font-weight: bold; }
    .modal-close { background: none; border: none; font-size: 24px; cursor: pointer; color: #666; }
</style>

<script>
    function openBatchModal(id) {
        document.getElementById('modal-batch-' + id).style.display = 'flex';
    }

    function closeBatchModal(id) {
        document.getElementById('modal-batch-' + id).style.display = 'none';
    }
</script>
@endsection
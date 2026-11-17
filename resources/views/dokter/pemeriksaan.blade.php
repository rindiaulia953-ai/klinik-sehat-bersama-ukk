@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Pemeriksaan</h1>
</div>

@if($errors->any())
    <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px;">
        Periksa kembali diagnosis dan data obat yang dimasukkan.
    </div>
@endif

<section class="exam-summary">
    <div><span>No Antrian</span><strong>{{ $antrian->nomor_antrian }}</strong></div>
    <div><span>No RM</span><strong>{{ $antrian->pasien->no_rm }}</strong></div>
    <div><span>Nama Pasien</span><strong>{{ $antrian->pasien->nama }}</strong></div>
    <div><span>Tgl Lahir</span><strong>{{ $antrian->pasien->tanggal_lahir?->format('d/m/Y') ?? '-' }}</strong></div>
    <div><span>Poli</span><strong>{{ $antrian->poli->nama }}</strong></div>
    <div><span>Status</span><strong>{{ ucwords(str_replace('_', ' ', $antrian->status)) }}</strong></div>
</section>

<form action="{{ route('dokter.pemeriksaan.store', $antrian) }}" method="POST" id="exam-form">
    @csrf
    <div class="exam-field">
        <label for="diagnosis">Diagnosis</label>
        <textarea id="diagnosis" name="diagnosis" required>{{ old('diagnosis', $antrian->resep?->catatan) }}</textarea>
        @error('diagnosis')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    <div class="prescription-heading">
        <h2>Resep</h2>
        <button type="button" class="btn" id="add-medicine">+ Tambah Obat</button>
    </div>

    <div class="medicine-labels">
        <strong>Obat</strong>
        <strong>Jumlah</strong>
        <span></span>
        <span></span>
    </div>
    <div id="medicine-list">
        @php
            $existingMedicineRows = $antrian->resep?->details?->map(
                fn ($detail) => ['obat_id' => $detail->obat_id, 'jumlah' => $detail->jumlah]
            )?->all() ?? [];
            $medicineRows = old('obat', $existingMedicineRows);
        @endphp
        @foreach($medicineRows as $index => $medicine)
            <div class="medicine-row">
                <select name="obat[{{ $index }}][obat_id]" aria-label="Obat">
                    <option value="">-- Pilih Obat --</option>
                    @foreach($obats as $obat)
                        <option value="{{ $obat->id }}" {{ ($medicine['obat_id'] ?? '') == $obat->id ? 'selected' : '' }}>
                            {{ $obat->nama }}
                        </option>
                    @endforeach
                </select>
                <input type="number" name="obat[{{ $index }}][jumlah]" value="{{ $medicine['jumlah'] ?? 1 }}" min="1" aria-label="Jumlah">
                <span class="medicine-unit">{{ $obats->firstWhere('id', $medicine['obat_id'] ?? null)?->satuan ?? '' }}</span>
                <button type="button" class="btn remove-medicine">Hapus</button>
            </div>
        @endforeach
    </div>

    <p class="stock-note">Dokter tetap dapat meresepkan obat yang stoknya kurang; stok diperiksa saat penyerahan.</p>

    <div class="exam-actions">
        <button type="submit" class="btn btn-dark">Simpan &amp; Selesai Periksa</button>
        <button type="button" class="btn">Riwayat Pasien</button>
        <a href="{{ route('dokter.dashboard') }}" class="btn">Kembali ke Antrian</a>
    </div>
</form>

<template id="medicine-row-template">
    <div class="medicine-row">
        <select aria-label="Obat">
            <option value="">-- Pilih Obat --</option>
            @foreach($obats as $obat)
                <option value="{{ $obat->id }}" data-satuan="{{ $obat->satuan }}">{{ $obat->nama }}</option>
            @endforeach
        </select>
        <input type="number" value="1" min="1" aria-label="Jumlah">
        <span class="medicine-unit"></span>
        <button type="button" class="btn remove-medicine">Hapus</button>
    </div>
</template>

<style>
    .exam-summary { display: grid; grid-template-columns: repeat(6, minmax(100px, 1fr)); gap: 18px; padding: 20px; margin-bottom: 22px; background: #f1f1f1; border: 1px solid #999; border-radius: 5px; }
    .exam-summary div { display: flex; flex-direction: column; gap: 7px; }
    .exam-summary span { color: #666; font-size: 12px; }
    .exam-summary strong { font-size: 14px; }
    .exam-field { margin-bottom: 18px; }
    .exam-field label, .medicine-labels { display: block; margin-bottom: 5px; font-size: 13px; font-weight: bold; }
    .exam-field textarea { width: 100%; min-height: 110px; padding: 10px; border: 1px solid #999; border-radius: 4px; resize: vertical; font: inherit; }
    .field-error { color: #991b1b; }
    .prescription-heading { display: flex; justify-content: space-between; align-items: center; margin: 10px 0; }
    .prescription-heading h2 { font-size: 16px; }
    .medicine-labels, .medicine-row { display: grid; grid-template-columns: minmax(220px, 2fr) minmax(90px, .45fr) 70px 80px; gap: 12px; align-items: center; }
    .medicine-labels { margin-bottom: 5px; }
    .medicine-row { margin-bottom: 12px; }
    .medicine-row select, .medicine-row input { width: 100%; padding: 10px; border: 1px solid #999; border-radius: 4px; background: #fff; font: inherit; }
    .medicine-unit, .stock-note { color: #777; font-size: 13px; }
    .stock-note { margin: 28px 0 20px; }
    .exam-actions { display: flex; gap: 10px; flex-wrap: wrap; }
    @media (max-width: 900px) { .exam-summary { grid-template-columns: repeat(3, minmax(100px, 1fr)); } }
    @media (max-width: 600px) { .exam-summary { grid-template-columns: repeat(2, minmax(100px, 1fr)); } .medicine-labels { display: none; } .medicine-row { grid-template-columns: 1fr 90px; } .medicine-unit { display: none; } }
</style>

<script>
    (function () {
        const list = document.getElementById('medicine-list');
        const template = document.getElementById('medicine-row-template');
        let nextIndex = {{ count($medicineRows) }};

        document.getElementById('add-medicine').addEventListener('click', function () {
            const row = template.content.firstElementChild.cloneNode(true);
            row.querySelector('select').name = `obat[${nextIndex}][obat_id]`;
            row.querySelector('input').name = `obat[${nextIndex}][jumlah]`;
            nextIndex++;
            list.appendChild(row);
        });

        list.addEventListener('click', function (event) {
            if (event.target.matches('.remove-medicine')) {
                event.target.closest('.medicine-row').remove();
            }
        });

        list.addEventListener('change', function (event) {
            if (event.target.matches('select')) {
                const option = event.target.selectedOptions[0];
                event.target.closest('.medicine-row').querySelector('.medicine-unit').textContent =
                    option.dataset.satuan || '';
            }
        });
    })();
</script>
@endsection

@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Pemeriksaan</h1>
</div>

@if($errors->any())
    <div class="alert alert-error">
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

<form action="{{ route('dokter.pemeriksaan.store', $antrian) }}" method="POST" id="exam-form" class="card">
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
        <button type="button" class="btn btn-secondary" id="add-medicine">+ Tambah Obat</button>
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
                <button type="button" class="btn btn-danger btn-small remove-medicine">Hapus</button>
            </div>
        @endforeach
    </div>

    <p class="stock-note">Dokter tetap dapat meresepkan obat yang stoknya kurang; stok diperiksa saat penyerahan.</p>

    <div class="exam-actions">
        <button type="submit" class="btn btn-primary">Simpan &amp; Selesai Periksa</button>
        <button type="button" class="btn btn-secondary">Riwayat Pasien</button>
        <a href="{{ route('dokter.dashboard') }}" class="btn btn-secondary">Kembali ke Antrian</a>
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
        <button type="button" class="btn btn-danger btn-small remove-medicine">Hapus</button>
    </div>
</template>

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

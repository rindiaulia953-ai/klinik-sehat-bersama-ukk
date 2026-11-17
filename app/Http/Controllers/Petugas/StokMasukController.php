<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\StokBatch;
use Illuminate\Http\Request;

class StokMasukController extends Controller
{
    public function index()
    {
        // ambil data obat untuk drop down
        $obats = Obat::orderBy('nama')->get();

        // ambil riwayat stok masuk (batch), urutkan dari yang terbaru
        $batches = StokBatch::with('obat')->orderBy('created_at', 'desc')->get();

        return view('petugas.stok_masuk.index', compact('obats', 'batches'));
    }

    public function store(Request $request)
    {
        //validasi aturan bisnis
        $request->validate([
            'obat_id' => ['required', 'exists:obats,id'],
            'nomor_batch' => ['required', 'string', 'max:50', 'unique:stok_batches,nomor_batch'],
            'tanggal_kedaluwarsa' => ['required', 'date', 'after_or_equal:today'], //tolak jika hari ini
            'jumlah' => ['required', 'integer', 'min:1'],
            'nomor_faktur' => ['nullable', 'string', 'max:50'],
        ],[
            'nomor_batch.unique' => 'Nomor batch ini sudah terdaftar di sistem.',
            'tanggal_kedaluwarsa.after_or_equal' => 'Batch yang sudah kedaluwarsa tidak boleh dicatat sebagai stok masuk baru.',
            'jumlah.min' => 'Jumlah stok minimal 1.',
        ]);

        StokBatch::create([
            'obat_id' => $request->obat_id,
            'nomor_batch' => $request->nomor_batch,
            'tanggal_kedaluwarsa' => $request->tanggal_kedaluwarsa,
            'jumlah' => $request->jumlah,
            'nomor_faktur' => $request->nomor_faktur,
        ]);

        return redirect()->route('petugas.stok-masuk.index')->with('success', 'Stok masuk berhasil dicatat.');
    }
}

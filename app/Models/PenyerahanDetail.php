<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenyerahanDetail extends Model
{
    protected $fillable = [
        'penyerahan_id',
        'obat_id',
        'stok_batch_id',
        'jumlah',
        'harga_satuan',
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }
    public function penyerahan()
{
    return $this->belongsTo(PenyerahanObat::class, 'penyerahan_id');
}
}

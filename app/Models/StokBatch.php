<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokBatch extends Model
{
    protected $fillable = [
        'obat_id',
        'nomor_batch',
        'tanggal_kedaluwarsa',
        'jumlah',
        'nomor_faktur',
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $fillable = ['kode', 'nama', 'satuan', 'harga_jual'];
    public function stokBatches()
{
    return $this->hasMany(StokBatch::class);
}
}


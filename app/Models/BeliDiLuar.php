<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeliDiLuar extends Model
{
    protected $fillable = ['penyerahan_id', 'obat_id', 'jumlah'];

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }
}

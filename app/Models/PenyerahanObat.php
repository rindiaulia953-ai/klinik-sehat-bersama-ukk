<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenyerahanObat extends Model
{
    protected $fillable = ['antrian_id', 'petugas_id'];

    public function penyerahanDetails()
    {
        return $this->hasMany(PenyerahanDetail::class, 'penyerahan_id');
    }

    public function beliDiLuars()
    {
        return $this->hasMany(BeliDiLuar::class, 'penyerahan_id');
    }
    public function antrian()
{
    return $this->belongsTo(Antrian::class);
}
}

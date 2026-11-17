<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $fillable = ['antrian_id', 'dokter_id', 'catatan'];

    public function antrian()
    {
        return $this->belongsTo(Antrian::class);
    }

    public function dokter()
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }

    public function details()
    {
        return $this->hasMany(ResepDetail::class);
    }
}

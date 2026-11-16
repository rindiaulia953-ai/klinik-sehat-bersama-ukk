<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $fillable=[
        'no_rm','nik','nama','tanggal_lahir','jenis_pasien','alamat','no_telepon','user_id',
    ];

    protected $casts=['tanggal_lahir'=>'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function antrians()
    {
        return $this->hasMany(Antrian::class);
    }

    /**no rm otomatis */
    protected static function booted(): void
    {
        static::creating(function(pasien $pasien){
            if (empty($pasien->no_rm)){
                $last = static::orderByDesc('id')->lockForUpdate()->first();
                $next = $last ? ((int) substr($last->no_rm,3))+ 1 : 1;
                $pasien->no_rm = 'RM-'.str_pad($next,6,'0',STR_PAD_LEFT);
            }
        });
    }
}

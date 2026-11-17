<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    protected $fillable=[
    'pasien_id','poli_id','nomor_antrian','tanggal','jenis_pasien','biaya_konsultasi','status','dokter_id',
    ];

    protected $casts=[
        'tanggal'=>'date',
        'biaya_konsultasi'=>'decimal:2',
    ];

    public const STATUS_AKTIF = ['menunggu', 'diperiksa', 'menunggu_obat'];
    public const STATUS_AKRIF = self::STATUS_AKTIF;

    public function pasien() {return $this->belongsTo(Pasien::class);}
    public function poli() {return $this->belongsTo(Poli::class);}
    public function dokter() {return $this->belongsTo(User::class,'dokter_id');}
    public function resep() {return $this->hasOne(Resep::class);}
    public function penyerahan() {return $this->hasOne(PenyerahanObat::class);
    }
}

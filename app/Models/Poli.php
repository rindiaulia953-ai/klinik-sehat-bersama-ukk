<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
   protected $fillable=['nama','kode','biaya_konsultasi'];
   protected $casts=['biaya_konsultasi'=>'decimal:2'];
   public function dokters(){return $this->hasMany(User::class,'poli_id');}
}

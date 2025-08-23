<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    use HasFactory;
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function peminjamanPrasarana()
    {
    return $this->hasMany(PeminjamanPrasarana::class);
    }
    public function peminjamanSarana()
    {
    return $this->hasMany(PeminjamanSarana::class);
    }

    public function Sarana()
    {
    return $this->hasMany(Sarana::class);
    }
       public function jadwalPerkuliahan()
       {
       return $this->hasMany(JadwalPerkuliahan::class);
       }
           public function inventarisir()
           {
           return $this->hasMany(Inventarisir::class);
           }

   public function perbaikan()
   {
   return $this->hasMany(Perbaikan::class);
   }
}

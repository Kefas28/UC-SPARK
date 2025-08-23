<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruang extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function kampus()
    {
        return $this->belongsTo(Kampus::class);
    }

    public function gedung()
    {
        return $this->belongsTo(Gedung::class);
    }

    public function PeminjamanPrasarana()
    {
        return $this->hasMany(PeminjamanPrasarana::class);
    }
    public function JadwalPerkuliahan()
    {
        return $this->hasMany(JadwalPerkuliahan::class);
    }
    public function sarana()
    {
        return $this->hasMany(Sarana::class);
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

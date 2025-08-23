<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventarisir extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function user()
    {
    return $this->belongsTo(User::class);
    }
    public function ruang()
    {
    return $this->belongsTo(Ruang::class);
    }

    public function sarana()
    {
    return $this->belongsTo(Sarana::class);
    }
    public function periode()
    {
    return $this->belongsTo(Periode::class);
    }

    public function perbaikan()
    {
    return $this->hasMany(Perbaikan::class);
    }
    public function hilang()
    {
    return $this->hasMany(Hilang::class);
    }
    public function tidakDigunakan()
    {
    return $this->hasMany(TidakDigunakan::class);
    }

}

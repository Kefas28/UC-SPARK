<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perbaikan extends Model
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

    public function inventarisir()
    {
    return $this->belongsTo(Inventarisir::class);
    }

}

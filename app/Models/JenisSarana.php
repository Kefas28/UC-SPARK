<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisSarana extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function kategoriSarana()
    {
    return $this->belongsTo(KategoriSarana::class);
    }
    public function sarana()
    {
    return $this->hasMany(Sarana::class);
    }
}

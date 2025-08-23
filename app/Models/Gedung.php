<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gedung extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function kampus()
    {
        return $this->belongsTo(Kampus::class);
    }
    public function ruang()
    {
        return $this->hasMany(Ruang::class);
    }

}

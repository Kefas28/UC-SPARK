<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Saran extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'judul', 'isi', 'kategori', 'status', 'respon'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

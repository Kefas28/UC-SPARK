<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hilang extends Model
{

    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

     public function sarana()
     {
     return $this->belongsTo(Sarana::class);
     }
     public function inventarisir()
     {
     return $this->belongsTo(Inventarisir::class);
     }
}

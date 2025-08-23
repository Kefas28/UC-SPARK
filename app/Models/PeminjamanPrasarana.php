<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanPrasarana extends Model
{
        use HasFactory;

        protected $guarded = ['id', 'created_at', 'updated_at'];

           public function Ruang()
           {
           return $this->belongsTo(Ruang::class);
           }
           public function User()
           {
           return $this->belongsTo(User::class);
           }
           public function periode()
           {
           return $this->belongsTo(Periode::class);
           }


}

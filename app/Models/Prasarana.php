<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prasarana extends Model
{
        use HasFactory;

        protected $guarded = ['id', 'created_at', 'updated_at'];


        public function sarana()
        {
        return $this->hasMany(Sarana::class);
        }
}

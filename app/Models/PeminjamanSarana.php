<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanSarana extends Model
{
        use HasFactory;

        protected $guarded = ['id', 'created_at', 'updated_at', 'status_peminjaman'];

        // Tambahkan ini untuk memastikan field enum bisa diisi
        protected $casts = [
            'status_verifikasi' => 'string',
            'status_peminjaman' => 'string'
        ];

        public function sarana()
        {
        return $this->belongsTo(Sarana::class);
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

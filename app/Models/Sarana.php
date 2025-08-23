<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sarana extends Model
{
        use HasFactory;

        protected $guarded = ['id', 'created_at', 'updated_at'];

        public function ruang()
        {
        return $this->belongsTo(Ruang::class);
        }
        public function jenisSarana()
        {
        return $this->belongsTo(JenisSarana::class);
        }
        public function periode()
        {
        return $this->belongsTo(Periode::class);
        }
            public function inventarisir()
            {
            return $this->hasMany(Inventarisir::class);
            }
            public function perbaikan()
            {
            return $this->hasMany(Perbaikan::class);
            }

      public function tidakDigunakan()
      {
      return $this->hasOne(TidakDigunakan::class, 'sarana_id');
      }
      public function hilang()
      {
      return $this->hasOne(Hilang::class, 'sarana_id');
      }


}

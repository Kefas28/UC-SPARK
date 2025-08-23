<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPerkuliahan extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function ruang()
    {
    return $this->belongsTo(Ruang::class);

    }
    public function user()
    {
    return $this->belongsTo(Ruang::class);

    }
    public function periode()
    {
    return $this->belongsTo(Periode::class);
    }


}

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
    'name', 'password', 'role', 'status','nip', 'nim', 'nidn',
    ];

    protected $hidden = [
    'password', 'remember_token',
    ];
    public function peminjamanPrasarana()
    {
    return $this->hasMany(PeminjamanPrasarana::class);
    }
    public function peminjamanSarana()
    {
    return $this->hasMany(PeminjamanSarana::class);
    }
    public function jadwalPerkuliahan()
    {
    return $this->hasMany(JadwalPerkuliahan::class);
    }
    public function inventarisir()
    {
    return $this->hasMany(Inventarisir::class);
    }
    public function perbaikan()
    {
    return $this->hasMany(Perbaikan::class);
    }
    
}

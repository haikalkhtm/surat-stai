<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'username', 'ttl', 'alamat', 'angkatan', 'program_study',
        'kode_prodi', 'keterangan', 'role', 'password','email'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function pengajuanSurats()
    {
        return $this->hasMany(PengajuanSurat::class);
    }

    public function persetujuanSurats()
    {
        return $this->hasMany(PersetujuanSurat::class, 'approver_id');
    }

    public function tandaTangan()
    {
        return $this->hasOne(TandaTangan::class);
    }
}
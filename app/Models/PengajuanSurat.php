<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanSurat extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jenis_surat_id',
        'nomor_surat',
        'tanggal_pengajuan',
        'keperluan',
        'data_tambahan',
        'file_pendukung',
        'file_surat_jadi',
        'status',
        'catatan_penolakan'
    ];

    protected $casts = [
        'data_tambahan' => 'array',
        'tanggal_pengajuan' => 'date',
    ];

    // Tambahkan 'user_id' dan 'id' secara eksplisit
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Tambahkan 'jenis_surat_id' dan 'id' secara eksplisit
    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_surat_id', 'id');
    }

    public function persetujuan()
    {
        return $this->hasMany(PersetujuanSurat::class, 'pengajuan_surat_id', 'id');
    }
}
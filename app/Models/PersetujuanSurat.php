<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersetujuanSurat extends Model
{
    use HasFactory;

    protected $fillable = [
        'pengajuan_surat_id',
        'approver_id',
        'role_approver',
        'status',
        'catatan',
        'tanggal_persetujuan'
    ];

    protected $casts = [
        'tanggal_persetujuan' => 'datetime',
    ];

    public function pengajuanSurat()
    {
        return $this->belongsTo(PengajuanSurat::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
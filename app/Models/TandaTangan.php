<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TandaTangan extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'file_tanda_tangan','file_qr_code'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
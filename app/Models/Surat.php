<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    // ⚠️ KOLOM YANG BOLEH DIISI MASS-ASSIGNMENT (WAJIB!)
    protected $fillable = [
        'user_id',
        'jenis_surat',
        'keperluan',
        'lokasi',        // ← Tambahkan jika form punya field lokasi
        'file_path',     // ← Tambahkan jika ada upload file
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
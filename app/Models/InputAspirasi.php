<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    protected $table = 'input_aspirasis';
    protected $primaryKey = 'id_pelaporan';
    protected $guarded = [];

    // 1. Relasi ke Tabel Siswa (BARU - Tambahkan ini!)
    public function siswa() {
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }

    // 2. Relasi ke Tabel Kategori
    public function kategori() {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    // 3. Relasi ke Tabel Aspirasi (Status & Feedback)
    public function aspirasi() {
        return $this->hasOne(Aspirasi::class, 'id_pelaporan', 'id_pelaporan');
    }
}

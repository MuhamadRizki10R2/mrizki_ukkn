<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Siswa extends Authenticatable
{
    // 1. Beritahu nama tabelnya secara spesifik
    protected $table = 'siswas';

    // 2. Beritahu Primary Key-nya adalah 'nis'
    protected $primaryKey = 'nis';

    // 3. Karena NIS bukan angka urut (1,2,3...), matikan auto increment
    public $incrementing = false;

    // 4. Beritahu tipe data Primary Key-nya adalah integer
    protected $keyType = 'int';

    // 5. Izinkan semua kolom diisi
    protected $guarded = [];
}

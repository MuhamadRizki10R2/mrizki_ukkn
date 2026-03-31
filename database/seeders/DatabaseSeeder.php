<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Siswa;
use App\Models\Kategori;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // 1. Buat Admin
        Admin::create([
            'username' => 'admin',
            'password' => Hash::make('admin123')
        ]);

        // 2. Buat 5 Siswa menggunakan Loop
        $dataSiswa = [
            ['nis' => 11111, 'kelas' => 'XII RPL 1'],
            ['nis' => 22222, 'kelas' => 'XII RPL 2'],
            ['nis' => 33333, 'kelas' => 'XII TKJ 1'],
            ['nis' => 44444, 'kelas' => 'XII TKJ 2'],
            ['nis' => 55555, 'kelas' => 'XII MM 1'],
        ];

        foreach ($dataSiswa as $s) {
            Siswa::create([
                'nis' => $s['nis'],
                'kelas' => $s['kelas'],
                'password' => Hash::make('password123') // Semua password: password123
            ]);
        }

        // 3. Buat Kategori
        Kategori::create(['ket_kategori' => 'Kebersihan']);
        Kategori::create(['ket_kategori' => 'Fasilitas Kelas']);
        Kategori::create(['ket_kategori' => 'Fasilitas Lab Komputer']);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Ormawa;

class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan semua seeder.
     */
    public function run(): void
    {
        // Buat data ORMAWA contoh
        $ormawa = Ormawa::create([
            'nama' => 'HIMAKOM FMIPA',
            'deskripsi' => 'Himpunan Mahasiswa Ilmu Komputer',
            'kontak' => '0812xxxxxx',
        ]);

        // Buat akun admin
        User::create([
            'name' => 'Admin Kemahasiswaan',
            'email' => 'admin@unila.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Buat akun ORMAWA
        User::create([
            'name' => 'HIMAKOM',
            'email' => 'himakom@unila.ac.id',
            'password' => Hash::make('secret123'),
            'role' => 'ormawa',
            'ormawa_id' => $ormawa->id,
        ]);
    }
}

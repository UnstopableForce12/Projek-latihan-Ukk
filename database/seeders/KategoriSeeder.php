<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kategori::factory()->create([
            'judul_kategori' => 'Keluhan',
            'keterangan_kategori' => 'Kategori ini berfungsi untuk mengkategorikan aspirasi siswa berdasarkan keluhan yang ada di sekolah',
        ]);

        Kategori::factory()->create([
            'judul_kategori' => 'Saran',
            'keterangan_kategori' => 'Kategori ini berfungsi untuk mengkategorikan aspirasi siswa berdasarkan Saran yang ada di sekolah',
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\obat;
use App\Models\siswa;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        $siswa = [
            siswa::create([
                'nama' => 'Ahmad Fauzan',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 1',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081234567890',
            ]),
            siswa::create([
                'nama' => 'Rizky Pratama',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 2',
                'jenis_kelamin' => 'Laki-laki',
                'no_hp' => '081234567891',
            ]),
            siswa::create([
                'nama' => 'Dinda Putri',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 1',
                'jenis_kelamin' => 'Perempuan',
                'no_hp' => '081234567892',
            ]),
        ];

        $obat = [
            obat::create([
                'nama_obat' => 'Paracetamol',
                'kategori' => 'Obat Demam',
                'jumlah_stok' => 50,
                'satuan' => 'Tablet',
                'tanggal_kadaluarsa' => '2026-02-20',
            ]),
            obat::create([
                'nama_obat' => 'Antasda',
                'kategori' => 'obat Maag',
                'jumlah_stok' => 30,
                'satuan' => 'Tablet',
                'tanggal_kadaluarsa' => '2026-06-19',
            ]),
            obat::create([
                'nama_obat' => 'Plester Luka',
                'kategori' => 'perlengkapan',
                'jumlah_stok' => 100,
                'satuan' => 'Pcs',
                'tanggal_kadaluarsa' => '2026-03-31',
            ]),
        ];
        

      
    }
}

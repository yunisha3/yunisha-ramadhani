<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Siswa::create([
            'kelas_id'       => 1, 
            'nis'            => '242510212',
            'nama_siswa'     => 'Yunisha Ramadhani',
            'jenis_kelamin'  => 'P',
            'jurusan'        => 'RPL',
            'tanggal_lahir'  => '2008-09-03',
            'alamat'         => 'Ciamis',
            'email'          => 'yunisharamadhani0@gmail.com',
            'no_telepon'     => '081213830644',
        ]);
    }
}

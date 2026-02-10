<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kelas;
use App\Models\Siswa;

class Siswa extends Model
{
    protected $table = 'siswa_tabel';
    protected $fillable = [
        'kelas_id',
        'nis',
        'nama_siswa',
        'jenis_kelamin',
        'jurusan',
        'tanggal_lahir',
        'alamat',
        'email',
        'no_telepon',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, "kelas_id");
    }

}

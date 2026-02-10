<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Siswa;

class Kelas extends Model
{
    protected $table = 'kelas_tabel';
    protected $fillable = [
        'nama_kelas',
        'jurusan',
    ];

    public function siwa()
    {
        return $this->hasMany(Siswa::class, "kelas_id");
    } 
}

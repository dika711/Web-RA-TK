<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
   protected $fillable = [
    'nis',
    'nama',
    'jenis_kelamin',
    'tanggal_lahir',
    'alamat',
    'kelas_id',
    'foto',
];
    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}

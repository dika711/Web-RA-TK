<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilSekolah extends Model
{
    protected $table = 'profil_sekolah';

   protected $fillable = [
    'nama_sekolah',
    'alamat',
    'deskripsi',
    'logo',
    'fasilitas',
    'program_kegiatan',
    'total_siswa',
    'total_guru',
    'jumlah_kelas',
    'tahun_ajaran'
];


protected static function booted()
{
    static::creating(function () {
        if (self::count() >= 1) {
            throw new \Exception('Profil sekolah hanya boleh satu data.');
        }
    });
}
}
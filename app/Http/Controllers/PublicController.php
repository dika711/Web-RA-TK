<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Siswa;
use App\Models\Guru;

class HomeController extends Controller
{
    public function index()
    {
        $jumlahSiswa = Siswa::count();
        $jumlahGuru  = Guru::count();
        $beritas     = Berita::latest()->take(3)->get();

        return view('public.home', [
            'jumlahSiswa' => $jumlahSiswa,
            'jumlahGuru'  => $jumlahGuru,
            'beritas'     => $beritas,
        ]);
    }
}

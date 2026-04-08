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

        $beritas = Berita::where('is_published', 1)
                    ->orderByDesc('created_at')
                    ->limit(3)
                    ->get();

        return view('public.home', compact(
            'jumlahSiswa',
            'jumlahGuru',
            'beritas'
        ));
    }
}

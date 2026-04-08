<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Siswa;

class SiswaController extends Controller
{
    public function index()
    {
        return view('public.siswa.index', [
            'jumlahSiswa' => Siswa::count()
        ]);
    }

public function create()
{
    $siswas = Siswa::all();
    return view('admin.absensi.create', compact('siswas'));
}

}

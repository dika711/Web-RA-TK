<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ProfilSekolah;
use App\Models\VisiMisi;
use App\Models\Guru;
use App\Models\Fasilitas;

class ProfilSekolahController extends Controller
{
    public function index()
    {
        return view('public.profil-sekolah', [
            'profil'    => ProfilSekolah::latest()->first(),
            'visiMisi'  => VisiMisi::find(1),
            'guru'      => Guru::where('status', 'aktif')->get(),
            'fasilitas' => Fasilitas::all(),
        ]);
    }
}

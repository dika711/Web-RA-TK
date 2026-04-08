<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisiMisi;
use Illuminate\Http\Request;

class VisiMisiController extends Controller
{
    public function index()
    {
        $visiMisi = VisiMisi::first();
        return view('admin.visi-misi.index', compact('visiMisi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'visi' => 'required',
            'misi' => 'required',
        ]);

        VisiMisi::updateOrCreate(
            ['id' => 1], // 🔑 satu data saja
            [
                'visi' => $request->visi,
                'misi' => $request->misi,
            ]
        );

        return redirect()->back()->with('success', 'Visi & Misi berhasil disimpan');
    }
}

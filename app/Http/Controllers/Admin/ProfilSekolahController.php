<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilSekolah;
use Illuminate\Http\Request;

class ProfilSekolahController extends Controller
{
    // TAMPILKAN SEMUA DATA
    public function index()
    {
        $profils = ProfilSekolah::latest()->get();
        return view('admin.profil-sekolah.index', compact('profils'));
    }

    // FORM EDIT
    public function edit()
    {
        $profil = ProfilSekolah::first();
        return view('admin.profil-sekolah.edit', compact('profil'));
    }

    // UPDATE DATA
    public function update(Request $request)
    {
        $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'alamat'       => 'nullable|string',
            'deskripsi'    => 'nullable|string',
        ]);

        $profil = ProfilSekolah::first();
        $profil->update([
            'nama_sekolah' => $request->nama_sekolah,
            'alamat'       => $request->alamat,
            'deskripsi'    => $request->deskripsi,
        ]);

        return redirect()
            ->route('admin.profil-sekolah.edit')
            ->with('success', 'Profil sekolah berhasil diperbarui');
    }

    // DELETE DATA
    public function destroy($id)
    {
        $profil = ProfilSekolah::findOrFail($id);
        $profil->delete();

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Profil sekolah berhasil dihapus');
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::latest()->get();
        return view('admin.kelas.index', compact('kelas'));
    }

    public function create()
    {
        return view('admin.kelas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'wali_kelas' => 'required|string|max:255',
            'tahun_ajaran' => 'required|string|max:50',
        ]);

        Kelas::create([
            'nama_kelas'   => $request->nama_kelas,
            'wali_kelas'   => $request->wali_kelas,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan');
    
}
public function edit($id)
{
    $kelas = Kelas::findOrFail($id);
    return view('admin.kelas.edit', compact('kelas'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama_kelas' => 'required|string|max:255',
        'wali_kelas' => 'required|string|max:255',
        'tahun_ajaran' => 'required|string|max:50',
    ]);

    $kelas = Kelas::findOrFail($id);
    $kelas->update([
        'nama_kelas'   => $request->nama_kelas,
        'wali_kelas'   => $request->wali_kelas,
        'tahun_ajaran' => $request->tahun_ajaran,
    ]);

    return redirect()
        ->route('admin.kelas.index')
        ->with('success', 'Kelas berhasil diperbarui');
}

public function destroy($id)
{
    $kelas = Kelas::findOrFail($id);
    $kelas->delete();

    return redirect()
        ->route('admin.kelas.index')
        ->with('success', 'Kelas berhasil dihapus');
}
}
<?php

namespace App\Http\Controllers\Admin;

use App\Models\Siswa;
use App\Models\Absensi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::with('siswa')->latest()->get();
        $siswas = Siswa::all();

        return view('admin.absensi.index', compact('absensis','siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id', // diperbaiki
            'tanggal'  => 'required|date',
            'status'   => 'required|string'
        ]);

        Absensi::create([
            'siswa_id' => $request->siswa_id,
            'tanggal'  => $request->tanggal,
            'status'   => $request->status,
        ]);

        return redirect()
            ->route('admin.absensi.index')
            ->with('success', 'Absensi berhasil ditambahkan');
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $absensi = Absensi::findOrFail($id);
        $siswas = Siswa::all();

        return view('admin.absensi.edit', compact('absensi','siswas'));
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);

        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'tanggal'  => 'required|date',
            'status'   => 'required|string'
        ]);

        $absensi->update([
            'siswa_id' => $request->siswa_id,
            'tanggal'  => $request->tanggal,
            'status'   => $request->status,
        ]);

        return redirect()
            ->route('admin.absensi.index')
            ->with('success', 'Absensi berhasil diperbarui');
    }

    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();

        return redirect()
            ->route('admin.absensi.index')
            ->with('success', 'Absensi berhasil dihapus');
    }
}
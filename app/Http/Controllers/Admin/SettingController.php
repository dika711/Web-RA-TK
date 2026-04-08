<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Setting;

class SettingController extends Controller
{
    public function update(Request $request)
    {
        // validasi
        $request->validate([
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        // ambil data setting (1 baris saja)
        $setting = Setting::firstOrCreate([]);

        // jika upload logo
        if ($request->hasFile('logo')) {

            // hapus logo lama jika ada
            if ($setting->logo && Storage::disk('public')->exists($setting->logo)) {
                Storage::disk('public')->delete($setting->logo);
            }

            // nama file tetap (TANPA SPASI)
            $filename = 'logo-sekolah.png';

            // simpan ke storage/app/public/logo
            $request->file('logo')->storeAs(
                'logo',
                $filename,
                'public'
            );

            // simpan path ke database
            $setting->logo = 'logo/'.$filename;
        }

        // simpan perubahan
        $setting->save();

        return back()->with('success', 'Logo sekolah berhasil diperbarui');
    }
}

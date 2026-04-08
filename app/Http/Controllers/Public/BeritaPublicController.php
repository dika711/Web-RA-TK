<?php

namespace App\Http\Controllers\Public;

use App\Models\Berita;
use App\Http\Controllers\Controller;

class BeritaPublicController extends Controller
{
    public function index()
    {
        $beritas = Berita::where('is_published', 1)
            ->latest()
            ->paginate(6);

        return view('public.berita', compact('beritas'));
    }

    public function show(string $slug)
    {
        $berita = Berita::where('slug', $slug)
            ->where('is_published', 1)
            ->firstOrFail();

        return view('public.berita-detail', compact('berita'));
    }
}

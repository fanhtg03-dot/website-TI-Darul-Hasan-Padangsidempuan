<?php

namespace App\Http\Controllers;

use App\Models\Galeri;

class GaleriPublikController extends Controller
{
    public function index()
    {
        $galeris = Galeri::where('status', true)
            ->latest()
            ->paginate(12);

        return view('pages.galeri.index', compact('galeris'));
    }

    public function show($slug)
    {
        $galeri = Galeri::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        return view('pages.galeri.show', compact('galeri'));
    }
}
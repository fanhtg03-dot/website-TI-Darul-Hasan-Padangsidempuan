<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class BeritaPublikController extends Controller
{
    public function index()
    {
        $beritas = Berita::where('status', true)
            ->whereNotNull('tanggal_publikasi')
            ->orderByDesc('tanggal_publikasi')
            ->paginate(9);

        return view('pages.berita.index', compact('beritas'));
    }

    public function show($slug)
    {
        $berita = Berita::where('slug', $slug)
            ->where('status', true)
            ->whereNotNull('tanggal_publikasi')
            ->firstOrFail();

        $beritasLain = Berita::where('status', true)
            ->whereNotNull('tanggal_publikasi')
            ->where('id', '!=', $berita->id)
            ->orderByDesc('tanggal_publikasi')
            ->take(3)
            ->get();

        return view('pages.berita.show', compact(
            'berita',
            'beritasLain'
        ));
    }
}

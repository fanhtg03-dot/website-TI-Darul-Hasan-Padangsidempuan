<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;

class PrestasiPublikController extends Controller
{
    // Menampilkan daftar prestasi siswa
    public function index()
    {
        $prestasis = Prestasi::where('status', true)
            ->orderByDesc('tahun')
            ->latest()
            ->paginate(9);

        return view('pages.prestasi.index', compact('prestasis'));
    }

    // Menampilkan detail prestasi siswa
    public function show($slug)
    {
        $prestasi = Prestasi::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        return view('pages.prestasi.show', compact('prestasi'));
    }
}

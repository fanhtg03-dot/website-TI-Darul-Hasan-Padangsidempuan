<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;

class KegiatanPublikController extends Controller
{
    // Menampilkan daftar kegiatan sekolah untuk pengunjung
    public function index()
    {
        $kegiatans = Kegiatan::where('status', true)
            ->orderBy('tanggal', 'desc')
            ->paginate(9);

        return view('pages.kegiatan.index', compact('kegiatans'));
    }

    // Menampilkan detail kegiatan
    public function show($slug)
    {
        $kegiatan = Kegiatan::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        return view('pages.kegiatan.show', compact('kegiatan'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;

class CekStatusController extends Controller
{
    public function index()
    {
        return view('pages.cek-status');
    }

    public function cari(Request $request)
    {
        $request->validate([
            'nomor_pendaftaran' => 'required|string|max:50',
        ], [
            'nomor_pendaftaran.required' => 'Nomor pendaftaran wajib diisi.',
        ]);

        $pendaftaran = Pendaftaran::where(
            'nomor_pendaftaran',
            $request->nomor_pendaftaran
        )->first();

        if (!$pendaftaran) {
            return back()
                ->withInput()
                ->with('error', 'Nomor pendaftaran tidak ditemukan.');
        }

        return view('pages.cek-status', compact('pendaftaran'));
    }
}

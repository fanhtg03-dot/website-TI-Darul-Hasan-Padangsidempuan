<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftaran::query();

        // Fitur pencarian calon siswa
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama_lengkap', 'like', "%{$cari}%")
                    ->orWhere('nomor_pendaftaran', 'like', "%{$cari}%")
                    ->orWhere('asal_sekolah', 'like', "%{$cari}%");
            });
        }

        // Mengurutkan pendaftar terbaru
        $pendaftarans = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Menghitung jumlah pendaftar
        $totalPendaftar = Pendaftaran::count();

        $menunggu = Pendaftaran::where('status', 'menunggu')->count();

        $diterima = Pendaftaran::where('status', 'diterima')->count();

        $ditolak = Pendaftaran::where('status', 'ditolak')->count();

        return view('pages.admin.pendaftaran.index', compact(
            'pendaftarans',
            'totalPendaftar',
            'menunggu',
            'diterima',
            'ditolak'
        ));
    }

    public function show($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        return view('pages.admin.pendaftaran.show', compact('pendaftaran'));
    }


    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diterima,ditolak',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);

        $pendaftaran->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()
            ->route('admin.pendaftaran.show', $pendaftaran->id)
            ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}

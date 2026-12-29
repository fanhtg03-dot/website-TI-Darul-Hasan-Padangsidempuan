<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    // Menampilkan daftar kegiatan
    public function index()
    {
        $kegiatans = Kegiatan::latest()
            ->paginate(10);

        return view(
            'pages.admin.kegiatan.index',
            compact('kegiatans')
        );
    }

    // Menampilkan form tambah kegiatan
    public function create()
    {
        return view('pages.admin.kegiatan.create');
    }

    // Menyimpan kegiatan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'lokasi' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['judul'])
            . '-' . Str::random(5);

        $validated['status'] = $request->boolean('status');

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('kegiatan', 'public');
        }

        Kegiatan::create($validated);

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    // Menampilkan detail kegiatan
    public function show(Kegiatan $kegiatan)
    {
        return redirect()->route('admin.kegiatan.index');
    }

    // Menampilkan form edit
    public function edit(Kegiatan $kegiatan)
    {
        return view(
            'pages.admin.kegiatan.edit',
            compact('kegiatan')
        );
    }

    // Memperbarui kegiatan
    public function update(Request $request, Kegiatan $kegiatan)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'lokasi' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'nullable|boolean',
        ]);

        if ($validated['judul'] !== $kegiatan->judul) {
            $validated['slug'] = Str::slug($validated['judul'])
                . '-' . Str::random(5);
        }

        $validated['status'] = $request->boolean('status');

        if ($request->hasFile('gambar')) {
            if ($kegiatan->gambar) {
                Storage::disk('public')->delete($kegiatan->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('kegiatan', 'public');
        }

        $kegiatan->update($validated);

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    // Menghapus kegiatan
    public function destroy(Kegiatan $kegiatan)
    {
        if ($kegiatan->gambar) {
            Storage::disk('public')->delete($kegiatan->gambar);
        }

        $kegiatan->delete();

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends Controller
{
    public function index()
    {
        $prestasis = Prestasi::latest()->paginate(10);

        return view('pages.admin.prestasi.index', compact('prestasis'));
    }

    public function create()
    {
        return view('pages.admin.prestasi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'nama_siswa' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:100',
            'nama_lomba' => 'required|string|max:255',
            'tingkat' => 'required|string|max:100',
            'juara' => 'required|string|max:100',
            'tahun' => 'required|integer|min:2000|max:2100',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['judul'])
            . '-' . Str::random(5);

        $validated['status'] = $request->boolean('status');

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('prestasi', 'public');
        }

        Prestasi::create($validated);

        return redirect()
            ->route('admin.prestasi.index')
            ->with('success', 'Prestasi siswa berhasil ditambahkan.');
    }

    public function edit(Prestasi $prestasi)
    {
        return view('pages.admin.prestasi.edit', compact('prestasi'));
    }

    public function update(Request $request, Prestasi $prestasi)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'nama_siswa' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:100',
            'nama_lomba' => 'required|string|max:255',
            'tingkat' => 'required|string|max:100',
            'juara' => 'required|string|max:100',
            'tahun' => 'required|integer|min:2000|max:2100',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'nullable|boolean',
        ]);

        $validated['status'] = $request->boolean('status');

        if ($request->hasFile('gambar')) {
            if ($prestasi->gambar) {
                Storage::disk('public')->delete($prestasi->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('prestasi', 'public');
        }

        $prestasi->update($validated);

        return redirect()
            ->route('admin.prestasi.index')
            ->with('success', 'Prestasi siswa berhasil diperbarui.');
    }

    public function destroy(Prestasi $prestasi)
    {
        if ($prestasi->gambar) {
            Storage::disk('public')->delete($prestasi->gambar);
        }

        $prestasi->delete();

        return redirect()
            ->route('admin.prestasi.index')
            ->with('success', 'Prestasi siswa berhasil dihapus.');
    }
}

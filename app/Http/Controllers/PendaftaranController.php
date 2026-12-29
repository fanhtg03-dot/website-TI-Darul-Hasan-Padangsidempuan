<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PendaftaranController extends Controller
{
    public function create()
    {
        return view('ppdb-form');
    }

    public function store(Request $request)
    {

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|digits:16',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required|string',
            'asal_sekolah' => 'required|string|max:255',

            'nama_ayah' => 'required|string|max:255',
            'pekerjaan_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ibu' => 'required|string|max:255',
            'no_hp_ortu' => 'required|string|max:20',
            'email_ortu' => 'required|email|max:255',

            'dokumen_kk' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'dokumen_akta' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'pas_foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 angka.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'email_ortu.email' => 'Format email orang tua tidak valid.',
            'dokumen_kk.required' => 'Dokumen Kartu Keluarga wajib diunggah.',
            'dokumen_akta.required' => 'Dokumen Akta Kelahiran wajib diunggah.',
            'pas_foto.required' => 'Pas foto calon siswa wajib diunggah.',
            'dokumen_kk.max' => 'Ukuran Kartu Keluarga maksimal 2 MB.',
            'dokumen_akta.max' => 'Ukuran Akta Kelahiran maksimal 2 MB.',
            'pas_foto.max' => 'Ukuran pas foto maksimal 2 MB.',
        ]);


        $data = $request->except([
            '_token',
            'dokumen_kk',
            'dokumen_akta',
            'pas_foto',
        ]);

        $data['nomor_pendaftaran'] = 'DH-' .
            now()->format('Ymd') . '-' . Str::upper(Str::random(6));

        $data['token_cetak'] = Str::random(64);

        $data['tahun_ajaran'] = now()->year . '/' . (now()->year + 1);

        foreach (['dokumen_kk', 'dokumen_akta', 'pas_foto'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)
                    ->store('ppdb', 'public');
            }
        }


        $pendaftaran = Pendaftaran::create($data);
        return redirect()
            ->route('ppdb.daftar')
            ->with('nomor_pendaftaran', $pendaftaran->nomor_pendaftaran)
            ->with('token_cetak', $pendaftaran->token_cetak)
            ->with('success', 'Pendaftaran berhasil dikirim. Simpan nomor pendaftaran Anda.');
    }
}

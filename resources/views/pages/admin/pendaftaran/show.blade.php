```blade
@extends('layouts.main')
@section('title', 'Detail Pendaftar PPDB')

@section('content')
    <section class="section">
        <div class="section-header">
            <h1>Detail Pendaftar PPDB</h1>
            <div class="section-header-button">
                <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <div class="section-body">

            {{-- Pesan Berhasil --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pesan Kesalahan Validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Informasi Pendaftaran --}}
            <div class="card">
                <div class="card-header">
                    <h4>Informasi Pendaftaran</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Nomor Pendaftaran</th>
                            <td>{{ $pendaftaran->nomor_pendaftaran }}</td>
                        </tr>
                        <tr>
                            <th>Tahun Ajaran</th>
                            <td>{{ $pendaftaran->tahun_ajaran }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($pendaftaran->status == 'menunggu')
                                    <span class="badge badge-warning">Menunggu</span>
                                @elseif ($pendaftaran->status == 'diterima')
                                    <span class="badge badge-success">Diterima</span>
                                @else
                                    <span class="badge badge-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- Biodata Calon Siswa --}}
            <div class="card">
                <div class="card-header">
                    <h4>Biodata Calon Siswa</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Nama Lengkap</th>
                            <td>{{ $pendaftaran->nama_lengkap }}</td>
                        </tr>
                        <tr>
                            <th>NIK</th>
                            <td>{{ $pendaftaran->nik }}</td>
                        </tr>
                        <tr>
                            <th>Tempat Lahir</th>
                            <td>{{ $pendaftaran->tempat_lahir }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Lahir</th>
                            <td>{{ $pendaftaran->tanggal_lahir ? $pendaftaran->tanggal_lahir->format('d-m-Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>{{ $pendaftaran->jenis_kelamin }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $pendaftaran->alamat }}</td>
                        </tr>
                        <tr>
                            <th>Asal Sekolah</th>
                            <td>{{ $pendaftaran->asal_sekolah }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- Data Orang Tua --}}
            <div class="card">
                <div class="card-header">
                    <h4>Data Orang Tua</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Nama Ayah</th>
                            <td>{{ $pendaftaran->nama_ayah }}</td>
                        </tr>
                        <tr>
                            <th>Pekerjaan Ayah</th>
                            <td>{{ $pendaftaran->pekerjaan_ayah }}</td>
                        </tr>
                        <tr>
                            <th>Nama Ibu</th>
                            <td>{{ $pendaftaran->nama_ibu }}</td>
                        </tr>
                        <tr>
                            <th>Pekerjaan Ibu</th>
                            <td>{{ $pendaftaran->pekerjaan_ibu }}</td>
                        </tr>
                        <tr>
                            <th>No. HP Orang Tua</th>
                            <td>{{ $pendaftaran->no_hp_ortu }}</td>
                        </tr>
                        <tr>
                            <th>Email Orang Tua</th>
                            <td>{{ $pendaftaran->email_ortu }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- Dokumen Persyaratan --}}
            <div class="card">
                <div class="card-header">
                    <h4>Dokumen Persyaratan</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Kartu Keluarga</th>
                            <td>
                                @if ($pendaftaran->dokumen_kk)
                                    <a href="{{ asset('storage/' . $pendaftaran->dokumen_kk) }}" target="_blank" class="btn btn-sm btn-info">
                                        <i class="fas fa-file-alt"></i> Lihat KK
                                    </a>
                                @else
                                    Belum diunggah
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Akta Kelahiran</th>
                            <td>
                                @if ($pendaftaran->dokumen_akta)
                                    <a href="{{ asset('storage/' . $pendaftaran->dokumen_akta) }}" target="_blank" class="btn btn-sm btn-info">
                                        <i class="fas fa-file-alt"></i> Lihat Akta
                                    </a>
                                @else
                                    Belum diunggah
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Pas Foto</th>
                            <td>
                                @if ($pendaftaran->pas_foto)
                                    <a href="{{ asset('storage/' . $pendaftaran->pas_foto) }}" target="_blank" class="btn btn-sm btn-info">
                                        <i class="fas fa-image"></i> Lihat Foto
                                    </a>
                                @else
                                    Belum diunggah
                                @endif
                            </td>
                        </tr>
                    </table>

                    <small class="text-muted">
                        Dokumen ditampilkan dari penyimpanan aplikasi.
                    </small>
                </div>
            </div>

            {{-- Verifikasi dan Keputusan Admin --}}
            <div class="card">
                <div class="card-header">
                    <h4>Verifikasi dan Keputusan Admin</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.pendaftaran.updateStatus', $pendaftaran->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Status Pendaftaran</label>
                            <select name="status" class="form-control" required>
                                <option value="menunggu" {{ old('status', $pendaftaran->status) == 'menunggu' ? 'selected' : '' }}>
                                    Menunggu
                                </option>
                                <option value="diterima" {{ old('status', $pendaftaran->status) == 'diterima' ? 'selected' : '' }}>
                                    Diterima
                                </option>
                                <option value="ditolak" {{ old('status', $pendaftaran->status) == 'ditolak' ? 'selected' : '' }}>
                                    Ditolak
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Catatan Admin</label>
                            <textarea name="catatan_admin" class="form-control" rows="4"
                                placeholder="Masukkan catatan atau alasan keputusan...">{{ old('catatan_admin', $pendaftaran->catatan_admin) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-success"
                            onclick="return confirm('Apakah kamu yakin ingin menyimpan keputusan ini?')">
                            <i class="fas fa-save"></i> Simpan Keputusan
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </section>
@endsection
```
@extends('layouts.main')
@section('title', 'Tambah Prestasi Siswa')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Tambah Prestasi Siswa</h1>
    </div>

    <div class="section-body">

        <div class="card">
            <div class="card-header">
                <h4>Formulir Data Prestasi Siswa</h4>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.prestasi.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label>Judul Prestasi</label>
                        <input type="text"
                               name="judul"
                               class="form-control"
                               value="{{ old('judul') }}"
                               placeholder="Contoh: Juara 1 Olimpiade Matematika"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Nama Siswa</label>
                        <input type="text"
                               name="nama_siswa"
                               class="form-control"
                               value="{{ old('nama_siswa') }}"
                               placeholder="Masukkan nama siswa"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Kelas</label>
                        <input type="text"
                               name="kelas"
                               class="form-control"
                               value="{{ old('kelas') }}"
                               placeholder="Contoh: IX-A">
                    </div>

                    <div class="form-group">
                        <label>Nama Lomba</label>
                        <input type="text"
                               name="nama_lomba"
                               class="form-control"
                               value="{{ old('nama_lomba') }}"
                               placeholder="Masukkan nama perlombaan"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Tingkat Perlombaan</label>
                        <select name="tingkat" class="form-control" required>
                            <option value="">-- Pilih Tingkat --</option>
                            <option value="Sekolah" {{ old('tingkat') == 'Sekolah' ? 'selected' : '' }}>Sekolah</option>
                            <option value="Kecamatan" {{ old('tingkat') == 'Kecamatan' ? 'selected' : '' }}>Kecamatan</option>
                            <option value="Kabupaten/Kota" {{ old('tingkat') == 'Kabupaten/Kota' ? 'selected' : '' }}>Kabupaten/Kota</option>
                            <option value="Provinsi" {{ old('tingkat') == 'Provinsi' ? 'selected' : '' }}>Provinsi</option>
                            <option value="Nasional" {{ old('tingkat') == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                            <option value="Internasional" {{ old('tingkat') == 'Internasional' ? 'selected' : '' }}>Internasional</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Prestasi / Juara</label>
                        <input type="text"
                               name="juara"
                               class="form-control"
                               value="{{ old('juara') }}"
                               placeholder="Contoh: Juara 1"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Tahun</label>
                        <input type="number"
                               name="tahun"
                               class="form-control"
                               value="{{ old('tahun', date('Y')) }}"
                               min="2000"
                               max="2100"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Prestasi</label>
                        <textarea name="deskripsi"
                                  class="form-control"
                                  rows="5"
                                  placeholder="Tuliskan keterangan prestasi siswa">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Foto / Dokumentasi Prestasi</label>
                        <input type="file"
                               name="gambar"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp">
                        <small class="form-text text-muted">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </small>
                    </div>

                    <div class="form-group">
                        <label>Status Publikasi</label>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox"
                                   name="status"
                                   value="1"
                                   class="custom-control-input"
                                   id="status"
                                   {{ old('status') ? 'checked' : '' }}>
                            <label class="custom-control-label" for="status">
                                Publikasikan prestasi di website
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Simpan Prestasi
                        </button>

                        <a href="{{ route('admin.prestasi.index') }}"
                           class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>
@endsection

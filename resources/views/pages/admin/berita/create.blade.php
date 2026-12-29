@extends('layouts.main')
@section('title', 'Tambah Berita')

@section('content')
<section class="section">

    <div class="section-header">
        <h1>Tambah Berita dan Pengumuman</h1>
    </div>

    <div class="section-body">

        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-newspaper mr-2"></i> Formulir Berita Sekolah</h4>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Periksa kembali data berikut:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.berita.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="form-group">
                        <label>Judul Berita <span class="text-danger">*</span></label>
                        <input type="text"
                               name="judul"
                               class="form-control"
                               value="{{ old('judul') }}"
                               placeholder="Masukkan judul berita"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Berita" {{ old('kategori') == 'Berita' ? 'selected' : '' }}>
                                Berita
                            </option>
                            <option value="Pengumuman" {{ old('kategori') == 'Pengumuman' ? 'selected' : '' }}>
                                Pengumuman
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Ringkasan Berita</label>
                        <textarea name="ringkasan"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Tuliskan ringkasan singkat berita">{{ old('ringkasan') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Isi Berita <span class="text-danger">*</span></label>
                        <textarea name="isi"
                                  class="form-control"
                                  rows="8"
                                  placeholder="Tuliskan isi berita secara lengkap"
                                  required>{{ old('isi') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Gambar Berita</label>
                        <input type="file"
                               name="gambar"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp">

                        <small class="form-text text-muted">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </small>
                    </div>

                    <div class="form-group">
                        <label>Nama Penulis</label>
                        <input type="text"
                               name="penulis"
                               class="form-control"
                               value="{{ old('penulis', auth()->user()->name) }}"
                               placeholder="Nama penulis">
                    </div>

                    <div class="form-group">
                        <label>Status Publikasi <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="0" {{ old('status', '0') == '0' ? 'selected' : '' }}>
                                Draft
                            </option>
                            <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>
                                Publikasikan
                            </option>
                        </select>

                        <small class="form-text text-muted">
                            Draft tidak ditampilkan kepada pengunjung.
                        </small>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.berita.index') }}"
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Berita
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</section>
@endsection
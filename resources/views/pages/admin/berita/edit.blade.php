@extends('layouts.main')
@section('title', 'Edit Berita')

@section('content')
<section class="section">

    <div class="section-header">
        <h1>Edit Berita dan Pengumuman</h1>
    </div>

    <div class="section-body">

        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-edit mr-2"></i> Formulir Edit Berita</h4>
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

                <form action="{{ route('admin.berita.update', $berita->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Judul Berita <span class="text-danger">*</span></label>
                        <input type="text"
                               name="judul"
                               class="form-control"
                               value="{{ old('judul', $berita->judul) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-control" required>
                            <option value="Berita"
                                {{ old('kategori', $berita->kategori) == 'Berita' ? 'selected' : '' }}>
                                Berita
                            </option>

                            <option value="Pengumuman"
                                {{ old('kategori', $berita->kategori) == 'Pengumuman' ? 'selected' : '' }}>
                                Pengumuman
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Ringkasan Berita</label>
                        <textarea name="ringkasan"
                                  class="form-control"
                                  rows="3">{{ old('ringkasan', $berita->ringkasan) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Isi Berita <span class="text-danger">*</span></label>
                        <textarea name="isi"
                                  class="form-control"
                                  rows="8"
                                  required>{{ old('isi', $berita->isi) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Gambar Saat Ini</label>

                        @if ($berita->gambar)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $berita->gambar) }}"
                                     alt="Gambar Berita"
                                     style="max-width: 220px; max-height: 150px; object-fit: cover; border-radius: 6px;">
                            </div>
                        @else
                            <p class="text-muted">Belum ada gambar.</p>
                        @endif

                        <label>Ganti Gambar Berita</label>
                        <input type="file"
                               name="gambar"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp">

                        <small class="form-text text-muted">
                            Kosongkan jika tidak ingin mengganti gambar.
                            Format JPG, JPEG, PNG, WEBP maksimal 2 MB.
                        </small>
                    </div>

                    <div class="form-group">
                        <label>Nama Penulis</label>
                        <input type="text"
                               name="penulis"
                               class="form-control"
                               value="{{ old('penulis', $berita->penulis) }}">
                    </div>

                    <div class="form-group">
                        <label>Status Publikasi <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="0"
                                {{ old('status', (int) $berita->status) == '0' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="1"
                                {{ old('status', (int) $berita->status) == '1' ? 'selected' : '' }}>
                                Publikasikan
                            </option>
                        </select>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.berita.index') }}"
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Perbarui Berita
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</section>
@endsection
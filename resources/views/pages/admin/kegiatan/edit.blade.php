@extends('layouts.main')
@section('title', 'Edit Kegiatan Sekolah')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Edit Kegiatan Sekolah</h1>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Formulir Edit Kegiatan</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.kegiatan.update', $kegiatan->id) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Judul Kegiatan</label>
                        <input type="text"
                               name="judul"
                               class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul', $kegiatan->judul) }}"
                               required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Kegiatan</label>
                        <textarea name="deskripsi"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  rows="5"
                                  required>{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Tanggal Kegiatan</label>
                        <input type="date"
                               name="tanggal"
                               class="form-control @error('tanggal') is-invalid @enderror"
                               value="{{ old('tanggal', $kegiatan->tanggal->format('Y-m-d')) }}"
                               required>
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Lokasi Kegiatan</label>
                        <input type="text"
                               name="lokasi"
                               class="form-control @error('lokasi') is-invalid @enderror"
                               value="{{ old('lokasi', $kegiatan->lokasi) }}"
                               placeholder="Contoh: Aula Sekolah">
                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Foto Kegiatan Saat Ini</label>
                        <div class="mb-3">
                            @if ($kegiatan->gambar)
                                <img src="{{ asset('storage/' . $kegiatan->gambar) }}"
                                     alt="Foto Kegiatan"
                                     width="180"
                                     style="border-radius: 8px;">
                            @else
                                <p class="text-muted">Belum ada foto kegiatan.</p>
                            @endif
                        </div>

                        <label>Ganti Foto Kegiatan</label>
                        <input type="file"
                               name="gambar"
                               class="form-control @error('gambar') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.webp">
                        <small class="form-text text-muted">
                            Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                        </small>
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Status Publikasi</label>
                        <select name="status" class="form-control">
                            <option value="0" {{ old('status', $kegiatan->status ? '1' : '0') == '0' ? 'selected' : '' }}>
                                Draft
                            </option>
                            <option value="1" {{ old('status', $kegiatan->status ? '1' : '0') == '1' ? 'selected' : '' }}>
                                Dipublikasikan
                            </option>
                        </select>
                    </div>

                    <div class="form-group text-right">
                        <a href="{{ route('admin.kegiatan.index') }}"
                           class="btn btn-secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

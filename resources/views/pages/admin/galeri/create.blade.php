@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h3>Tambah Foto Galeri</h3>
        <p class="text-muted">Tambahkan dokumentasi foto kegiatan sekolah.</p>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.galeri.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Foto</label>
                    <input type="text"
                           name="judul"
                           class="form-control"
                           value="{{ old('judul') }}"
                           placeholder="Contoh: Kegiatan Upacara Bendera"
                           required>
                    @error('judul')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi"
                              class="form-control"
                              rows="4"
                              placeholder="Tuliskan keterangan foto...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Kegiatan</label>
                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="{{ old('tanggal') }}">
                    @error('tanggal')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Foto</label>
                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp"
                           required>
                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>
                    @error('gambar')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox"
                           name="status"
                           value="1"
                           class="form-check-input"
                           id="status"
                           {{ old('status') ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">
                        Tampilkan foto di website publik
                    </label>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Foto
                </button>

                <a href="{{ route('admin.galeri.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection

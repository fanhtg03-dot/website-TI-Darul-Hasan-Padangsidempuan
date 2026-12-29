
@extends('layouts.main')

@section('title', 'Edit Agenda Sekolah')

@section('content')
<section class="section">

    <div class="section-header">
        <h1>Edit Agenda Sekolah</h1>
    </div>

    <div class="section-body">

        <div class="card">
            <div class="card-header">
                <h4>Form Edit Agenda</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('admin.agenda.update', $agenda->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Judul --}}
                    <div class="form-group">
                        <label>Judul Agenda <span class="text-danger">*</span></label>
                        <input type="text"
                               name="judul"
                               class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul', $agenda->judul) }}"
                               placeholder="Masukkan judul agenda">

                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="form-group">
                        <label>Deskripsi Kegiatan <span class="text-danger">*</span></label>
                        <textarea name="deskripsi"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  rows="5"
                                  placeholder="Masukkan deskripsi kegiatan">{{ old('deskripsi', $agenda->deskripsi) }}</textarea>

                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tanggal --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date"
                                       name="tanggal_mulai"
                                       class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                       value="{{ old('tanggal_mulai', $agenda->tanggal_mulai->format('Y-m-d')) }}">

                                @error('tanggal_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Selesai</label>
                                <input type="date"
                                       name="tanggal_selesai"
                                       class="form-control @error('tanggal_selesai') is-invalid @enderror"
                                       value="{{ old('tanggal_selesai', $agenda->tanggal_selesai ? $agenda->tanggal_selesai->format('Y-m-d') : '') }}">

                                @error('tanggal_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Waktu dan Lokasi --}}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Waktu Kegiatan</label>
                                <input type="text"
                                       name="waktu"
                                       class="form-control @error('waktu') is-invalid @enderror"
                                       value="{{ old('waktu', $agenda->waktu) }}"
                                       placeholder="Contoh: 08.00 WIB - Selesai">

                                @error('waktu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Lokasi Kegiatan</label>
                                <input type="text"
                                       name="lokasi"
                                       class="form-control @error('lokasi') is-invalid @enderror"
                                       value="{{ old('lokasi', $agenda->lokasi) }}"
                                       placeholder="Contoh: Aula Sekolah">

                                @error('lokasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Gambar --}}
                    <div class="form-group">
                        <label>Gambar Agenda</label>

                        @if ($agenda->gambar)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $agenda->gambar) }}"
                                     alt="Gambar Agenda"
                                     style="width: 150px; height: 100px; object-fit: cover; border-radius: 8px;">
                                <p class="text-muted mt-1">Gambar saat ini</p>
                            </div>
                        @endif

                        <input type="file"
                               name="gambar"
                               class="form-control @error('gambar') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/webp">

                        <small class="form-text text-muted">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            Kosongkan jika tidak ingin mengganti gambar.
                        </small>

                        @error('gambar')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox"
                                   name="status"
                                   value="1"
                                   class="custom-control-input"
                                   id="status"
                                   {{ old('status', $agenda->status) ? 'checked' : '' }}>

                            <label class="custom-control-label" for="status">
                                Publikasikan agenda
                            </label>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>

                        <a href="{{ route('admin.agenda.index') }}"
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</section>
@endsection

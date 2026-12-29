@extends('layouts.main')
@section('title', 'Edit Prestasi Siswa')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Edit Prestasi Siswa</h1>
    </div>

    <div class="section-body">

        <div class="card">
            <div class="card-header">
                <h4>Formulir Edit Prestasi Siswa</h4>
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

                <form action="{{ route('admin.prestasi.update', $prestasi->id) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Judul Prestasi</label>
                        <input type="text"
                               name="judul"
                               class="form-control"
                               value="{{ old('judul', $prestasi->judul) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Nama Siswa</label>
                        <input type="text"
                               name="nama_siswa"
                               class="form-control"
                               value="{{ old('nama_siswa', $prestasi->nama_siswa) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Kelas</label>
                        <input type="text"
                               name="kelas"
                               class="form-control"
                               value="{{ old('kelas', $prestasi->kelas) }}">
                    </div>

                    <div class="form-group">
                        <label>Nama Lomba</label>
                        <input type="text"
                               name="nama_lomba"
                               class="form-control"
                               value="{{ old('nama_lomba', $prestasi->nama_lomba) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Tingkat Perlombaan</label>
                        <select name="tingkat" class="form-control" required>
                            <option value="">-- Pilih Tingkat --</option>

                            @foreach ([
                                'Sekolah',
                                'Kecamatan',
                                'Kabupaten/Kota',
                                'Provinsi',
                                'Nasional',
                                'Internasional'
                            ] as $tingkat)
                                <option value="{{ $tingkat }}"
                                    {{ old('tingkat', $prestasi->tingkat) == $tingkat ? 'selected' : '' }}>
                                    {{ $tingkat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Prestasi / Juara</label>
                        <input type="text"
                               name="juara"
                               class="form-control"
                               value="{{ old('juara', $prestasi->juara) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Tahun</label>
                        <input type="number"
                               name="tahun"
                               class="form-control"
                               value="{{ old('tahun', $prestasi->tahun) }}"
                               min="2000"
                               max="2100"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Prestasi</label>
                        <textarea name="deskripsi"
                                  class="form-control"
                                  rows="5">{{ old('deskripsi', $prestasi->deskripsi) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Foto / Dokumentasi Prestasi</label>

                        @if ($prestasi->gambar)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $prestasi->gambar) }}"
                                     alt="Foto Prestasi"
                                     width="180"
                                     style="border-radius: 8px; object-fit: cover;">
                            </div>
                        @endif

                        <input type="file"
                               name="gambar"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp">

                        <small class="form-text text-muted">
                            Kosongkan jika tidak ingin mengganti gambar.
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
                                   {{ old('status', $prestasi->status) ? 'checked' : '' }}>

                            <label class="custom-control-label" for="status">
                                Publikasikan prestasi di website
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Perbarui Prestasi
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

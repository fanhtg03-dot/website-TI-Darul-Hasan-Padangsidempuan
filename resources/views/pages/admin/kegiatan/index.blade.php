@extends('layouts.main')
@section('title', 'Kegiatan Sekolah')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Kegiatan Sekolah</h1>
    </div>

    <div class="section-body">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible show fade">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        {{-- Total kegiatan --}}
        <div class="row">
            <div class="col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-images"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Kegiatan</h4>
                        </div>
                        <div class="card-body">
                            {{ $kegiatans->total() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Daftar kegiatan --}}
        <div class="card">
            <div class="card-header">
                <h4>Daftar Kegiatan Sekolah</h4>

                <div class="card-header-action">
                    <a href="{{ route('admin.kegiatan.create') }}"
                       class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Tambah Kegiatan
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Foto</th>
                                <th>Nama Kegiatan</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($kegiatans as $index => $kegiatan)
                                <tr>
                                    <td>{{ $kegiatans->firstItem() + $index }}</td>

                                    <td>
                                        @if ($kegiatan->gambar)
                                            <img src="{{ asset('storage/' . $kegiatan->gambar) }}"
                                                 alt="Foto Kegiatan"
                                                 width="65"
                                                 height="50"
                                                 style="object-fit: cover; border-radius: 5px;">
                                        @else
                                            <span class="text-muted">Tidak ada foto</span>
                                        @endif
                                    </td>

                                    <td>
                                        <strong>{{ $kegiatan->judul }}</strong>
                                    </td>

                                    <td>
                                        {{ $kegiatan->tanggal->format('d-m-Y') }}
                                    </td>

                                    <td>{{ $kegiatan->lokasi ?? '-' }}</td>

                                    <td>
                                        @if ($kegiatan->status)
                                            <span class="badge badge-success">
                                                Dipublikasikan
                                            </span>
                                        @else
                                            <span class="badge badge-warning">
                                                Draft
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.kegiatan.edit', $kegiatan->id) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('admin.kegiatan.destroy', $kegiatan->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-images fa-3x text-muted mb-3"></i>
                                        <p class="mb-0">
                                            Belum ada kegiatan sekolah.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $kegiatans->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

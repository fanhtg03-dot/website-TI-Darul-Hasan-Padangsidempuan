
@extends('layouts.main')
@section('title', 'Galeri Sekolah')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Galeri Sekolah</h1>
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

        {{-- Total Galeri --}}
        <div class="row">
            <div class="col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-images"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Foto Galeri</h4>
                        </div>
                        <div class="card-body">
                            {{ $galeris->total() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Daftar Galeri --}}
        <div class="card">
            <div class="card-header">
                <h4>Daftar Galeri Sekolah</h4>

                <div class="card-header-action">
                    <a href="{{ route('admin.dashboard') }}"
                       class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>

                    <a href="{{ route('admin.galeri.create') }}"
                       class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Tambah Foto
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
                                <th>Judul Foto</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($galeris as $index => $galeri)
                                <tr>
                                    <td>{{ $galeris->firstItem() + $index }}</td>

                                    <td>
                                        @if ($galeri->gambar)
                                            <img src="{{ asset('storage/' . $galeri->gambar) }}"
                                                 alt="{{ $galeri->judul }}"
                                                 width="65"
                                                 height="50"
                                                 style="object-fit: cover; border-radius: 5px;">
                                        @else
                                            <span class="text-muted">Tidak ada foto</span>
                                        @endif
                                    </td>

                                    <td>
                                        <strong>{{ $galeri->judul }}</strong>
                                    </td>

                                    <td>
                                        {{ $galeri->tanggal ? $galeri->tanggal->format('d-m-Y') : '-' }}
                                    </td>

                                    <td>
                                        @if ($galeri->status)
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
                                        <a href="{{ route('admin.galeri.edit', $galeri->id) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('admin.galeri.destroy', $galeri->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?')">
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
                                    <td colspan="6" class="text-center py-4">
                                        <i class="fas fa-images fa-3x text-muted mb-3"></i>
                                        <p class="mb-0">
                                            Belum ada foto galeri sekolah.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $galeris->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

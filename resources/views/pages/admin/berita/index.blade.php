@extends('layouts.main')
@section('title', 'Berita dan Pengumuman')

@section('content')
    <section class="section">

        <div class="section-header">
            <h1>Berita dan Pengumuman</h1>
        </div>

        <div class="section-body">

            {{-- Notifikasi berhasil --}}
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

            {{-- Informasi jumlah berita --}}
            <div class="row">
                <div class="col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Berita</h4>
                            </div>
                            <div class="card-body">
                                {{ $beritas->total() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel berita --}}
            <div class="card">

                <div class="card-header">
                    <h4>Daftar Berita Sekolah</h4>

                    <div class="card-header-action">
                        <a href="{{ route('admin.berita.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i>
                            Tambah Berita
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Gambar</th>
                                    <th>Judul Berita</th>
                                    <th>Kategori</th>
                                    <th>Penulis</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($beritas as $index => $berita)

                                    <tr>
                                        <td>
                                            {{ $beritas->firstItem() + $index }}
                                        </td>

                                        <td>
                                            @if ($berita->gambar)
                                                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="Gambar Berita" width="65"
                                                    height="50" style="object-fit: cover; border-radius: 5px;">
                                            @else
                                                <span class="text-muted">
                                                    Tidak ada gambar
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <strong>{{ $berita->judul }}</strong>
                                        </td>

                                        <td>
                                            <span class="badge badge-info">
                                                {{ $berita->kategori }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $berita->penulis ?? '-' }}
                                        </td>

                                        <td>
                                            @if ($berita->status)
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
                                            {{ $berita->created_at->format('d-m-Y') }}
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.berita.edit', $berita->id) }}"
                                                class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>

                                            </form>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                                            <p class="mb-0">
                                                Belum ada berita atau pengumuman.
                                            </p>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="d-flex justify-content-end mt-3">
                      {{ $beritas->links('pagination::bootstrap-4') }}
                    </div>

                </div>
            </div>

        </div>
    </section>
@endsection
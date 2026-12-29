
@extends('layouts.main')
@section('title', 'Prestasi Siswa')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Prestasi Siswa</h1>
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

        {{-- Total prestasi --}}
        <div class="row">
            <div class="col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Prestasi</h4>
                        </div>
                        <div class="card-body">
                            {{ $prestasis->total() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Daftar prestasi --}}
        <div class="card">
            <div class="card-header">
                <h4>Daftar Prestasi Siswa</h4>

                <div class="card-header-action">
                    <a href="{{ route('admin.prestasi.create') }}"
                       class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Tambah Prestasi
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
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Nama Lomba</th>
                                <th>Tingkat</th>
                                <th>Juara</th>
                                <th>Tahun</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($prestasis as $index => $prestasi)
                                <tr>
                                    <td>{{ $prestasis->firstItem() + $index }}</td>

                                    <td>
                                        @if ($prestasi->gambar)
                                            <img src="{{ asset('storage/' . $prestasi->gambar) }}"
                                                 alt="Gambar Prestasi"
                                                 width="65"
                                                 height="50"
                                                 style="object-fit: cover; border-radius: 5px;">
                                        @else
                                            <span class="text-muted">
                                                Tidak ada gambar
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <strong>{{ $prestasi->nama_siswa }}</strong>
                                    </td>

                                    <td>{{ $prestasi->kelas ?? '-' }}</td>
                                    <td>{{ $prestasi->nama_lomba }}</td>
                                    <td>{{ $prestasi->tingkat }}</td>
                                    <td>{{ $prestasi->juara }}</td>
                                    <td>{{ $prestasi->tahun }}</td>

                                    <td>
                                        @if ($prestasi->status)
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
                                        <a href="{{ route('admin.prestasi.edit', $prestasi->id) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('admin.prestasi.destroy', $prestasi->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus prestasi ini?')">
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
                                    <td colspan="10" class="text-center py-4">
                                        <i class="fas fa-trophy fa-3x text-muted mb-3"></i>
                                        <p class="mb-0">
                                            Belum ada data prestasi siswa.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                  {{ $prestasis->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

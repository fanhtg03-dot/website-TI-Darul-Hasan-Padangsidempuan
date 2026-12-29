@extends('layouts.main')
@section('title', 'Data Pendaftar PPDB')

@section('content')
    <section class="section">
        <div class="section-header">
            <h1>Data Pendaftar PPDB</h1>
        </div>

        <div class="section-body">

            {{-- Statistik PPDB --}}
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Total Pendaftar</h4>
                            </div>
                            <div class="card-body">{{ $totalPendaftar }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Menunggu</h4>
                            </div>
                            <div class="card-body">{{ $menunggu }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Diterima</h4>
                            </div>
                            <div class="card-body">{{ $diterima }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-danger">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Ditolak</h4>
                            </div>
                            <div class="card-body">{{ $ditolak }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel Pendaftar --}}
            <div class="card">
                <div class="card-header">
                    <h4>Daftar Calon Siswa Baru</h4>
                </div>

                <div class="card-body">

                    {{-- Pencarian --}}
                    <form action="{{ route('admin.pendaftaran.index') }}" method="GET" class="mb-4">
                        <div class="input-group">
                            <input type="text" name="cari" class="form-control"
                                placeholder="Cari nama, nomor pendaftaran, atau asal sekolah..."
                                value="{{ request('cari') }}">

                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- Tabel Data --}}
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nomor Pendaftaran</th>
                                    <th>Nama Calon Siswa</th>
                                    <th>Asal Sekolah</th>
                                    <th>No. HP Orang Tua</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($pendaftarans as $index => $pendaftaran)
                                    <tr>
                                        <td>{{ $pendaftarans->firstItem() + $index }}</td>

                                        <td>{{ $pendaftaran->nomor_pendaftaran }}</td>

                                        <td>{{ $pendaftaran->nama_lengkap }}</td>

                                        <td>{{ $pendaftaran->asal_sekolah }}</td>

                                        <td>{{ $pendaftaran->no_hp_ortu }}</td>

                                        <td>
                                            @if ($pendaftaran->status == 'menunggu')
                                                <span class="badge badge-warning">Menunggu</span>
                                            @elseif ($pendaftaran->status == 'diterima')
                                                <span class="badge badge-success">Diterima</span>
                                            @elseif ($pendaftaran->status == 'ditolak')
                                                <span class="badge badge-danger">Ditolak</span>
                                            @else
                                                <span class="badge badge-secondary">
                                                    {{ $pendaftaran->status }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Tombol Detail --}}
                                        <td>
                                            <a href="{{ route('admin.pendaftaran.show', $pendaftaran->id) }}"
                                                class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            Belum ada data pendaftar PPDB.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-3">
                       {{ $pendaftarans->links('pagination::bootstrap-4') }}
                    </div>

                </div>
            </div>

        </div>
    </section>
@endsection
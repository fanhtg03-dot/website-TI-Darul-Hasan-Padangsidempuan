@extends('layouts.main')
@section('title', 'Dashboard')

@section('content')
    <section class="section">
        <div class="section-header">
            <h1>Dashboard Admin</h1>
        </div>

        <div class="section-body">

            {{-- Statistik Sekolah --}}
            <h5 class="mb-3">Statistik Sekolah</h5>

            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Jumlah Siswa</h4>
                            </div>
                            <div class="card-body">{{ $siswa }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-success">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Jumlah Mata Pelajaran</h4>
                            </div>
                            <div class="card-body">{{ $mapel }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Jumlah Guru</h4>
                            </div>
                            <div class="card-body">{{ $guru }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-danger">
                            <i class="fas fa-school"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>Jumlah Kelas</h4>
                            </div>
                            <div class="card-body">{{ $kelas }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statistik PPDB --}}
            <div class="d-flex align-items-center justify-content-between mb-3 mt-4">
                <h5 class="mb-0">Statistik Pendaftaran Siswa Baru (PPDB)</h5>
                <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-primary">
                    <i class="fas fa-list"></i> Kelola Pendaftar
                </a>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="fas fa-user-plus"></i>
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
                            <div class="card-body">{{ $pendaftarMenunggu }}</div>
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
                            <div class="card-body">{{ $pendaftarDiterima }}</div>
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
                            <div class="card-body">{{ $pendaftarDitolak }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pendaftar Terbaru --}}
            <div class="card mt-4">
                <div class="card-header">
                    <h4><i class="fas fa-user-clock mr-2"></i> Lima Pendaftar PPDB Terbaru</h4>
                    <div class="card-header-action">
                        <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-primary">
                            Lihat Semua
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nomor Pendaftaran</th>
                                    <th>Nama Lengkap</th>
                                    <th>Asal Sekolah</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pendaftaranTerbaru as $index => $pendaftaran)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $pendaftaran->nomor_pendaftaran }}</td>
                                        <td>{{ $pendaftaran->nama_lengkap }}</td>
                                        <td>{{ $pendaftaran->asal_sekolah }}</td>
                                        <td>
                                            @if ($pendaftaran->status == 'menunggu')
                                                <span class="badge badge-warning">Menunggu</span>
                                            @elseif ($pendaftaran->status == 'diterima')
                                                <span class="badge badge-success">Diterima</span>
                                            @elseif ($pendaftaran->status == 'ditolak')
                                                <span class="badge badge-danger">Ditolak</span>
                                            @else
                                                <span class="badge badge-secondary">{{ $pendaftaran->status }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.pendaftaran.show', $pendaftaran->id) }}"
                                                class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            Belum ada pendaftar PPDB.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
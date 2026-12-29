@extends('layouts.main')
@section('title', 'Agenda Sekolah')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Agenda Sekolah</h1>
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

        {{-- Total agenda --}}
        <div class="row">
            <div class="col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Agenda</h4>
                        </div>
                        <div class="card-body">
                            {{ $agendas->total() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Daftar agenda --}}
        <div class="card">
            <div class="card-header">
                <h4>Daftar Agenda Sekolah</h4>

                <div class="card-header-action">
                    <a href="{{ route('admin.agenda.create') }}"
                       class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Tambah Agenda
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
                                <th>Judul Agenda</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Lokasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($agendas as $index => $agenda)
                                <tr>
                                    <td>{{ $agendas->firstItem() + $index }}</td>

                                    <td>
                                        @if ($agenda->gambar)
                                            <img src="{{ asset('storage/' . $agenda->gambar) }}"
                                                 alt="Gambar Agenda"
                                                 width="65" height="50"
                                                 style="object-fit: cover; border-radius: 5px;">
                                        @else
                                            <span class="text-muted">Tidak ada gambar</span>
                                        @endif
                                    </td>

                                    <td>
                                        <strong>{{ $agenda->judul }}</strong>
                                    </td>

                                    <td>
                                        {{ $agenda->tanggal_mulai->format('d-m-Y') }}
                                        @if ($agenda->tanggal_selesai)
                                            <br>
                                            s.d. {{ $agenda->tanggal_selesai->format('d-m-Y') }}
                                        @endif
                                    </td>

                                    <td>{{ $agenda->waktu ?? '-' }}</td>
                                    <td>{{ $agenda->lokasi ?? '-' }}</td>

                                    <td>
                                        @if ($agenda->status)
                                            <span class="badge badge-success">Dipublikasikan</span>
                                        @else
                                            <span class="badge badge-warning">Draft</span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.agenda.edit', $agenda->id) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('admin.agenda.destroy', $agenda->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus agenda ini?')">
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
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                                        <p class="mb-0">Belum ada agenda sekolah.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $agendas->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

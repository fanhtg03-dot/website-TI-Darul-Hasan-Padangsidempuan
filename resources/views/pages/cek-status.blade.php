<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status PPDB - Darul Hasan</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">

    <style>
        body {
            background: #f3f7f2;
            font-family: Arial, sans-serif;
        }

        .header {
            background: #14532d;
            color: white;
            padding: 35px 15px;
            text-align: center;
        }

        .card-status {
            max-width: 650px;
            margin: 40px auto;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .btn-darul {
            background: #14532d;
            color: white;
            border-radius: 8px;
        }

        .btn-darul:hover {
            background: #166534;
            color: white;
        }

        .hasil {
            background: #f8faf8;
            padding: 20px;
            border-radius: 10px;
            margin-top: 25px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Sekolah Islam Terpadu Darul Hasan</h2>
        <p class="mb-0">Penerimaan Peserta Didik Baru (PPDB)</p>
    </div>

    <div class="container">
        <div class="card card-status">
            <div class="card-body p-4">

                <h4 class="text-center mb-3">Cek Status Pendaftaran</h4>

                <p class="text-center text-muted">
                    Masukkan nomor pendaftaran untuk mengetahui hasil seleksi PPDB.
                </p>

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ url('/cek-status') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Nomor Pendaftaran</label>
                        <input
                            type="text"
                            name="nomor_pendaftaran"
                            class="form-control"
                            value="{{ old('nomor_pendaftaran') }}"
                            placeholder="Contoh: PPDB-2026-0001"
                            required>
                    </div>

                    <button type="submit" class="btn btn-darul btn-block">
                        Cek Status Pendaftaran
                    </button>
                </form>

                @isset($pendaftaran)
                    <div class="hasil">
                        <h5 class="text-center mb-3">Hasil Pendaftaran</h5>

                        <table class="table table-bordered">
                            <tr>
                                <th>Nomor Pendaftaran</th>
                                <td>{{ $pendaftaran->nomor_pendaftaran }}</td>
                            </tr>

                            <tr>
                                <th>Nama Calon Siswa</th>
                                <td>{{ $pendaftaran->nama_lengkap }}</td>
                            </tr>

                            <tr>
                                <th>Tahun Ajaran</th>
                                <td>{{ $pendaftaran->tahun_ajaran }}</td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($pendaftaran->status == 'menunggu')
                                        <span class="badge badge-warning">Menunggu Verifikasi</span>
                                    @elseif ($pendaftaran->status == 'diterima')
                                        <span class="badge badge-success">Diterima</span>
                                    @else
                                        <span class="badge badge-danger">Tidak Diterima</span>
                                    @endif
                                </td>
                            </tr>
                        </table>

                        @if ($pendaftaran->catatan_admin)
                            <div class="alert alert-info">
                                <strong>Informasi dari Panitia:</strong><br>
                                {{ $pendaftaran->catatan_admin }}
                            </div>
                        @endif
                    </div>
                @endisset

                <div class="text-center mt-4">
                    <a href="{{ url('/') }}" class="text-success">
                        Kembali ke Halaman Utama
                    </a>
                </div>

            </div>
        </div>
    </div>

</body>
</html>

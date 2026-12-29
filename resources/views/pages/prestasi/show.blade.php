<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $prestasi->judul }} - Darul Hasan</title>

    <style>
        :root {
            --green: #123f32;
            --green-dark: #0b2d24;
            --gold: #c8a45d;
            --text: #34433b;
            --muted: #77827b;
            --light: #f7f8f5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--light);
            color: var(--text);
            line-height: 1.7;
        }

        .navbar {
            background: var(--green);
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar a {
            color: white;
            text-decoration: none;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
        }

        .home-link {
            font-size: 14px;
        }

        .page-header {
            background: var(--green);
            color: white;
            text-align: center;
            padding: 55px 20px;
        }

        .page-header small {
            color: var(--gold);
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .page-header h1 {
            font-size: 32px;
            margin-top: 12px;
        }

        .container {
            max-width: 900px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .detail-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #eeeae0;
        }

        .detail-image {
            width: 100%;
            max-height: 480px;
            object-fit: cover;
            display: block;
        }

        .detail-content {
            padding: 35px;
        }

        .prestasi-label {
            display: inline-block;
            background: #f8f1df;
            color: #9a762e;
            padding: 6px 13px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .detail-content h2 {
            color: var(--green);
            font-size: 28px;
            margin: 18px 0;
            line-height: 1.4;
        }

        .prestasi-info {
            background: var(--light);
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
        }

        .prestasi-info div {
            padding: 8px 0;
            border-bottom: 1px solid #e8ebe6;
            font-size: 14px;
        }

        .prestasi-info div:last-child {
            border-bottom: none;
        }

        .prestasi-info strong {
            color: var(--green);
            display: inline-block;
            min-width: 145px;
        }

        .description h3 {
            color: var(--green);
            margin-bottom: 12px;
        }

        .description p {
            color: var(--muted);
            white-space: pre-line;
            overflow-wrap: anywhere;
            word-break: break-word;
            line-height: 1.9;
        }

        .back-link {
            display: inline-block;
            margin-top: 30px;
            background: var(--green);
            color: white;
            padding: 11px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .back-link:hover {
            background: var(--gold);
            color: var(--green-dark);
        }

        footer {
            background: var(--green-dark);
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 70px;
            font-size: 13px;
        }

        @media (max-width: 550px) {
            .navbar {
                padding: 17px 5%;
            }

            .page-header h1 {
                font-size: 25px;
            }

            .detail-content {
                padding: 22px;
            }

            .detail-content h2 {
                font-size: 23px;
            }

            .prestasi-info strong {
                display: block;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="{{ url('/') }}" class="brand">
            DARUL HASAN
        </a>

        <a href="{{ route('prestasi.index') }}" class="home-link">
            ← Kembali ke Prestasi
        </a>
    </nav>

    <!-- HEADER -->
    <header class="page-header">
        <small>Prestasi dan Penghargaan</small>
        <h1>Detail Prestasi Siswa</h1>
    </header>

    <!-- DETAIL PRESTASI -->
    <main class="container">

        <article class="detail-card">

            @if($prestasi->gambar)
                <img src="{{ asset('storage/' . $prestasi->gambar) }}" alt="{{ $prestasi->judul }}" class="detail-image">
            @else
                <img src="https://placehold.co/900x500?text=Prestasi+Darul+Hasan" alt="Prestasi Darul Hasan"
                    class="detail-image">
            @endif

            <div class="detail-content">

                <span class="prestasi-label">
                    🏆 {{ $prestasi->juara }}
                </span>

                <h2>{{ $prestasi->judul }}</h2>

                <div class="prestasi-info">

                    <div>
                        <strong>Nama Siswa</strong>
                        {{ $prestasi->nama_siswa }}
                    </div>

                    @if($prestasi->kelas)
                        <div>
                            <strong>Kelas</strong>
                            {{ $prestasi->kelas }}
                        </div>
                    @endif

                    <div>
                        <strong>Nama Perlombaan</strong>
                        {{ $prestasi->nama_lomba }}
                    </div>

                    <div>
                        <strong>Tingkat Perlombaan</strong>
                        {{ $prestasi->tingkat }}
                    </div>

                    <div>
                        <strong>Penghargaan</strong>
                        {{ $prestasi->juara }}
                    </div>

                    <div>
                        <strong>Tahun</strong>
                        {{ $prestasi->tahun }}
                    </div>

                </div>

                @if($prestasi->deskripsi)
                    <div class="description">
                        <h3>Deskripsi Prestasi</h3>

                        <p>{{ $prestasi->deskripsi }}</p>
                    </div>
                @endif

                <a href="{{ route('prestasi.index') }}" class="back-link">
                    ← Kembali ke Daftar Prestasi
                </a>

            </div>

        </article>

    </main>

    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} Sekolah Islam Terpadu Darul Hasan.
        Seluruh Hak Dilindungi.
    </footer>

</body>

</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $galeri->judul }} - Galeri Darul Hasan</title>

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

        a {
            text-decoration: none;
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
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .home-link {
            font-size: 14px;
        }

        .page-header {
            background: linear-gradient(135deg, var(--green), var(--green-dark));
            color: white;
            text-align: center;
            padding: 60px 20px;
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
            max-width: 950px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .detail-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,.07);
        }

        .detail-image {
            width: 100%;
            max-height: 550px;
            object-fit: cover;
            display: block;
        }

        .detail-content {
            padding: 30px;
        }

        .detail-content h2 {
            color: var(--green);
            font-size: 28px;
            margin-bottom: 12px;
        }

        .tanggal {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 22px;
        }

        .deskripsi {
            color: var(--text);
            font-size: 15px;
            line-height: 1.9;
            white-space: pre-line;
        }

        .btn-kembali {
            display: inline-block;
            margin-top: 30px;
            background: var(--green);
            color: white;
            padding: 12px 22px;
            border-radius: 7px;
            transition: .3s;
        }

        .btn-kembali:hover {
            background: var(--green-dark);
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

            .detail-content {
                padding: 20px;
            }

            .detail-content h2 {
                font-size: 23px;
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

        <a href="{{ route('galeri.index') }}" class="home-link">
            &larr; Kembali ke Galeri
        </a>
    </nav>

    <!-- HEADER -->
    <header class="page-header">
        <small>Dokumentasi Sekolah</small>
        <h1>Detail Galeri Sekolah</h1>
    </header>

    <!-- DETAIL GALERI -->
    <main class="container">

        <article class="detail-card">

            @if ($galeri->gambar)
                <img
                    src="{{ asset('storage/' . $galeri->gambar) }}"
                    alt="{{ $galeri->judul }}"
                    class="detail-image">
            @endif

            <div class="detail-content">

                <h2>{{ $galeri->judul }}</h2>

                <div class="tanggal">
                    &#128197;
                    {{ $galeri->tanggal
                        ? $galeri->tanggal->format('d F Y')
                        : 'Tanggal belum tersedia' }}
                </div>

                <div class="deskripsi">
                    {{ $galeri->deskripsi ?? 'Belum ada deskripsi.' }}
                </div>

                <a
                    href="{{ route('galeri.index') }}"
                    class="btn-kembali">
                    &larr; Kembali ke Galeri
                </a>

            </div>

        </article>

    </main>

    <!-- FOOTER -->
    <footer>
        &copy; {{ date('Y') }} Sekolah Islam Terpadu Darul Hasan.
        Seluruh Hak Dilindungi.
    </footer>

</body>
</html>

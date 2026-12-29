<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $kegiatan->judul }} - Darul Hasan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f7f8f5;
            color: #34433b;
            line-height: 1.7;
        }

        nav {
            background: #123f32;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 21px;
            font-weight: bold;
            text-decoration: none;
        }

        nav a.back {
            color: #fff;
            text-decoration: none;
            border: 1px solid #c8a45d;
            padding: 8px 16px;
            border-radius: 5px;
        }

        nav a.back:hover {
            background: #c8a45d;
            color: #123f32;
        }

        .container {
            max-width: 950px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .breadcrumb {
            color: #77827b;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .breadcrumb a {
            color: #123f32;
            text-decoration: none;
        }

        .article {
            background: white;
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.06);
        }

        .category {
            display: inline-block;
            background: #f5edda;
            color: #98752e;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        h1 {
            color: #123f32;
            font-size: 32px;
            line-height: 1.3;
            margin-bottom: 18px;
        }

        .meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            color: #77827b;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .main-image {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .no-image {
            background: #edf1ed;
            border-radius: 10px;
            padding: 80px 20px;
            text-align: center;
            color: #77827b;
            margin-bottom: 25px;
        }

        .description {
            font-size: 16px;
            color: #34433b;
            white-space: pre-line;
            text-align: justify;
        }

        .back-bottom {
            display: inline-block;
            margin-top: 30px;
            background: #123f32;
            color: white;
            padding: 11px 22px;
            border-radius: 6px;
            text-decoration: none;
        }

        .back-bottom:hover {
            background: #0b2d24;
        }

        footer {
            background: #0b2d24;
            color: #ddd;
            text-align: center;
            padding: 25px 15px;
            margin-top: 60px;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            nav {
                padding: 15px 5%;
            }

            .logo {
                font-size: 17px;
            }

            .article {
                padding: 22px;
            }

            h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<nav>
    <a href="{{ url('/') }}" class="logo">DARUL HASAN</a>
    <a href="{{ route('kegiatan.index') }}" class="back">← Kembali</a>
</nav>

<main class="container">

    <div class="breadcrumb">
        <a href="{{ url('/') }}">Beranda</a> /
        <a href="{{ route('kegiatan.index') }}">Kegiatan Sekolah</a> /
        Detail Kegiatan
    </div>

    <article class="article">

        <span class="category">Dokumentasi Sekolah</span>

        <h1>{{ $kegiatan->judul }}</h1>

        <div class="meta">
            <span>📅 {{ $kegiatan->tanggal->translatedFormat('d F Y') }}</span>

            @if($kegiatan->lokasi)
                <span>📍 {{ $kegiatan->lokasi }}</span>
            @endif
        </div>

        @if($kegiatan->gambar)
            <img
                src="{{ asset('storage/' . $kegiatan->gambar) }}"
                alt="{{ $kegiatan->judul }}"
                class="main-image"
            >
        @else
            <div class="no-image">
                Foto kegiatan belum tersedia.
            </div>
        @endif

        <div class="description">
            {{ $kegiatan->deskripsi }}
        </div>

        <a href="{{ route('kegiatan.index') }}" class="back-bottom">
            ← Kembali ke Daftar Kegiatan
        </a>

    </article>

</main>

<footer>
    © {{ date('Y') }} Sekolah Islam Terpadu Darul Hasan.
    Seluruh Hak Cipta Dilindungi.
</footer>

</body>
</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Galeri Sekolah - Darul Hasan</title>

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

        /* NAVBAR */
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

        .home-link:hover {
            color: var(--gold);
        }

        /* HEADER */
        .page-header {
            background: linear-gradient(135deg,
                    var(--green),
                    var(--green-dark));
            color: white;
            text-align: center;
            padding: 70px 20px;
        }

        .page-header small {
            color: var(--gold);
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .page-header h1 {
            font-size: 36px;
            margin: 12px 0;
        }

        .page-header p {
            color: #dce7df;
            font-size: 15px;
        }

        /* CONTAINER */
        .container {
            max-width: 1150px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .section-heading {
            margin-bottom: 28px;
        }

        .section-heading small {
            color: var(--gold);
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            color: var(--green);
            font-size: 25px;
            margin-top: 5px;
        }

        /* GALERI GRID */
        .galeri-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .galeri-card {
            background: white;
            border: 1px solid #eeeae0;
            border-radius: 12px;
            overflow: hidden;
            transition: .3s;
        }

        .galeri-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
        }

        .galeri-image {
            width: 100%;
            height: 225px;
            object-fit: cover;
            display: block;
        }

        .no-image {
            width: 100%;
            height: 225px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e9eee9;
            color: var(--green);
            font-size: 15px;
        }

        /* GALERI CONTENT */
        .galeri-content {
            padding: 23px;
        }

        .galeri-label {
            color: var(--gold);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .galeri-content h3 {
            color: var(--green);
            font-size: 18px;
            margin: 10px 0;
            line-height: 1.5;
        }

        .galeri-info {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 12px;
        }

        .galeri-info div {
            margin-bottom: 5px;
        }

        .galeri-content p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 18px;
        }

        /* TOMBOL DETAIL */
        .galeri-link {
            display: inline-block;
            color: var(--green);
            font-size: 13px;
            font-weight: bold;
            transition: .3s;
        }

        .galeri-link:hover {
            color: var(--gold);
        }

        /* GALERI KOSONG */
        .empty-galeri {
            background: white;
            padding: 50px 20px;
            text-align: center;
            border-radius: 12px;
            color: var(--muted);
        }

        .empty-galeri h3 {
            color: var(--green);
            margin-bottom: 8px;
        }

        /* PAGINATION */
        .pagination-wrapper {
            margin-top: 40px;
            display: flex;
            justify-content: center;
        }

        .pagination-wrapper nav p,
        .pagination-wrapper nav>div:first-child {
            display: none;
        }

        .pagination-wrapper nav>div:last-child {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pagination-wrapper a,
        .pagination-wrapper span {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            border: 1px solid #ddd;
            color: var(--green);
            background: white;
            font-size: 13px;
        }

        .pagination-wrapper span[aria-current="page"] span {
            background: var(--green);
            color: white;
            border-color: var(--green);
        }

        /* FOOTER */
        footer {
            background: var(--green-dark);
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 70px;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .galeri-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .galeri-grid {
                grid-template-columns: 1fr;
            }

            .page-header h1 {
                font-size: 27px;
            }

            .navbar {
                padding: 17px 5%;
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

        <a href="{{ url('/') }}" class="home-link">
            &larr; Kembali ke Beranda
        </a>
    </nav>

    <!-- HEADER -->
    <header class="page-header">
        <small>Dokumentasi Sekolah</small>

        <h1>Galeri Sekolah</h1>

        <p>
            Kumpulan dokumentasi foto kegiatan dan aktivitas
            Sekolah Islam Terpadu Darul Hasan.
        </p>
    </header>

    <!-- DAFTAR GALERI -->
    <main class="container">

        <div class="section-heading">
            <small>Dokumentasi Sekolah</small>
            <h2>Galeri Foto Terbaru</h2>
        </div>

        @if ($galeris->count() > 0)

            <div class="galeri-grid">

                @foreach ($galeris as $galeri)

                        <article class="galeri-card">

                            <!-- FOTO GALERI -->
                            @if ($galeri->gambar)
                                <a href="{{ route('galeri.show', $galeri->slug) }}">
                                    <img src="{{ asset('storage/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}"
                                        class="galeri-image">
                                </a>
                            @else
                                <div class="no-image">
                                    Foto belum tersedia
                                </div>
                            @endif

                            <!-- INFORMASI GALERI -->
                            <div class="galeri-content">

                                <span class="galeri-label">
                                    Dokumentasi Galeri
                                </span>

                                <h3>
                                    {{ $galeri->judul }}
                                </h3>

                                <div class="galeri-info">
                                    <div>
                                        &#128197;
                                        {{ $galeri->tanggal
                        ? $galeri->tanggal->format('d F Y')
                        : 'Tanggal belum tersedia' }}
                                    </div>
                                </div>

                                <p>
                                    {{ \Illuminate\Support\Str::limit(
                        strip_tags($galeri->deskripsi ?? ''),
                        120
                    ) }}
                                </p>

                                <!-- TOMBOL LIHAT SELENGKAPNYA -->
                                <a href="{{ route('galeri.show', $galeri->slug) }}" class="galeri-link">
                                    Lihat Selengkapnya &rarr;
                                </a>

                            </div>

                        </article>

                @endforeach

            </div>

            <!-- PAGINATION -->
            <div class="pagination-wrapper">
                {{ $galeris->links() }}
            </div>

        @else

            <!-- JIKA BELUM ADA FOTO -->
            <div class="empty-galeri">
                <h3>Belum Ada Foto Galeri Sekolah</h3>

                <p>
                    Dokumentasi foto sekolah belum tersedia saat ini.
                </p>
            </div>

        @endif

    </main>

    <!-- FOOTER -->
    <footer>
        &copy; {{ date('Y') }} Sekolah Islam Terpadu Darul Hasan.
        Seluruh Hak Dilindungi.
    </footer>

</body>

</html>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Berita dan Pengumuman - Darul Hasan</title>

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

        .navbar .brand {
            color: white;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
        }

        .navbar .home-link {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .page-header {
            background: var(--green);
            color: white;
            text-align: center;
            padding: 65px 20px;
        }

        .page-header small {
            color: var(--gold);
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .page-header h1 {
            font-size: 34px;
            margin: 12px 0;
        }

        .page-header p {
            color: #dce7df;
            font-size: 15px;
        }

        .container {
            max-width: 1150px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .news-card {
            background: white;
            border: 1px solid #eeeae0;
            border-radius: 10px;
            overflow: hidden;
            transition: .3s;
        }

        .news-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
        }

        .news-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .news-content {
            padding: 23px;
        }

        .news-category {
            color: var(--gold);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .news-content h3 {
            color: var(--green);
            font-size: 18px;
            margin: 12px 0;
            line-height: 1.5;
        }

        .news-date {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 12px;
        }

        .news-content p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 18px;
        }

        .news-link {
            color: var(--green);
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .news-link:hover {
            color: var(--gold);
        }

        .empty-news {
            background: white;
            padding: 45px 20px;
            text-align: center;
            border-radius: 10px;
            color: var(--muted);
        }

        .pagination-wrapper {
            margin-top: 40px;
            display: flex;
            justify-content: center;
        }

        .pagination-wrapper nav p {
            display: none;
        }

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

        footer {
            background: var(--green-dark);
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 70px;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .news-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .news-grid {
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
            ← Kembali ke Beranda
        </a>
    </nav>

    <!-- HEADER -->
    <header class="page-header">
        <small>Informasi Sekolah</small>

        <h1>Berita dan Pengumuman</h1>

        <p>
            Informasi terbaru mengenai kegiatan dan pengumuman
            Sekolah Islam Terpadu Darul Hasan.
        </p>
    </header>

    <!-- DAFTAR BERITA -->
    <main class="container">

        @if($beritas->count() > 0)

            <div class="news-grid">

                @foreach($beritas as $berita)

                        <article class="news-card">

                            @if($berita->gambar)
                                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="news-image">
                            @else
                                <img src="https://placehold.co/600x400?text=Darul+Hasan" alt="Berita Darul Hasan" class="news-image">
                            @endif

                            <div class="news-content">

                                <span class="news-category">
                                    {{ $berita->kategori }}
                                </span>

                                <h3>
                                    {{ $berita->judul }}
                                </h3>

                                <div class="news-date">
                                    {{ $berita->tanggal_publikasi
                        ? $berita->tanggal_publikasi->format('d F Y')
                        : '-'
                                            }}
                                </div>

                                <p>
                                    {{ \Illuminate\Support\Str::limit(
                        $berita->ringkasan ?: strip_tags($berita->isi),
                        120
                    ) }}
                                </p>

                                <a href="{{ route('berita.show', $berita->slug) }}" class="news-link">
                                    Baca Selengkapnya →
                                </a>

                            </div>

                        </article>

                @endforeach

            </div>

            <!-- PAGINATION -->
            <div class="pagination-wrapper">
                {{ $beritas->links() }}
            </div>

        @else

            <div class="empty-news">
                <h3>Belum Ada Berita</h3>

                <p>
                    Saat ini belum ada berita atau pengumuman
                    yang dipublikasikan.
                </p>
            </div>

        @endif

    </main>

    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} Sekolah Islam Terpadu Darul Hasan.
        Seluruh Hak Dilindungi.
    </footer>

</body>

</html>
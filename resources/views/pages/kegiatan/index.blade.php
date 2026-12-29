<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kegiatan Sekolah - Darul Hasan</title>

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
            letter-spacing: 1px;
        }

        .home-link {
            font-size: 14px;
        }

        .page-header {
            background: linear-gradient(135deg, var(--green), var(--green-dark));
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

        .kegiatan-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .kegiatan-card {
            background: white;
            border: 1px solid #eeeae0;
            border-radius: 12px;
            overflow: hidden;
            transition: .3s;
        }

        .kegiatan-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
        }

        .kegiatan-image {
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

        .kegiatan-content {
            padding: 23px;
        }

        .kegiatan-label {
            color: var(--gold);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .kegiatan-content h3 {
            color: var(--green);
            font-size: 18px;
            margin: 10px 0;
            line-height: 1.5;
        }

        .kegiatan-info {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 12px;
        }

        .kegiatan-info div {
            margin-bottom: 5px;
        }

        .kegiatan-content p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 18px;
        }

        .kegiatan-link {
            display: inline-block;
            color: var(--green);
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .kegiatan-link:hover {
            color: var(--gold);
        }

        .empty-kegiatan {
            background: white;
            padding: 50px 20px;
            text-align: center;
            border-radius: 12px;
            color: var(--muted);
        }

        .empty-kegiatan h3 {
            color: var(--green);
            margin-bottom: 8px;
        }

        .pagination-wrapper {
            margin-top: 40px;
            display: flex;
            justify-content: center;
        }

        .pagination-wrapper nav p,
        .pagination-wrapper nav > div:first-child {
            display: none;
        }

        .pagination-wrapper nav > div:last-child {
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
            .kegiatan-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .kegiatan-grid {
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

        <h1>Kegiatan Sekolah</h1>

        <p>
            Dokumentasi berbagai kegiatan dan aktivitas
            Sekolah Islam Terpadu Darul Hasan.
        </p>
    </header>

    <!-- DAFTAR KEGIATAN -->
    <main class="container">

        <div class="section-heading">
            <small>Aktivitas Sekolah</small>
            <h2>Dokumentasi Kegiatan Terbaru</h2>
        </div>

        @if ($kegiatans->count() > 0)

            <div class="kegiatan-grid">

                @foreach ($kegiatans as $kegiatan)

                    <article class="kegiatan-card">

                        @if ($kegiatan->gambar)
                            <img
                                src="{{ asset('storage/' . $kegiatan->gambar) }}"
                                alt="{{ $kegiatan->judul }}"
                                class="kegiatan-image">
                        @else
                            <div class="no-image">
                                Foto belum tersedia
                            </div>
                        @endif

                        <div class="kegiatan-content">

                            <span class="kegiatan-label">
                                Dokumentasi Kegiatan
                            </span>

                            <h3>
                                {{ $kegiatan->judul }}
                            </h3>

                            <div class="kegiatan-info">
                                <div>
                                    &#128197;
                                    {{ $kegiatan->tanggal->format('d F Y') }}
                                </div>

                                <div>
                                    &#128205;
                                    {{ $kegiatan->lokasi ?? 'Lokasi belum ditentukan' }}
                                </div>
                            </div>

                            <p>
                                {{ \Illuminate\Support\Str::limit(strip_tags($kegiatan->deskripsi), 120) }}
                            </p>

                            <a
                                href="{{ route('kegiatan.show', $kegiatan->slug) }}"
                                class="kegiatan-link">
                                Lihat Selengkapnya &rarr;
                            </a>

                        </div>

                    </article>

                @endforeach

            </div>

            <!-- PAGINATION -->
            <div class="pagination-wrapper">
                {{ $kegiatans->links() }}
            </div>

        @else

            <div class="empty-kegiatan">
                <h3>Belum Ada Kegiatan Sekolah</h3>

                <p>
                    Dokumentasi kegiatan sekolah
                    belum tersedia saat ini.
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

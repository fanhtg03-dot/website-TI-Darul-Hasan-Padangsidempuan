<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Prestasi Siswa - Darul Hasan</title>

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

        .prestasi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .prestasi-card {
            background: white;
            border: 1px solid #eeeae0;
            border-radius: 10px;
            overflow: hidden;
            transition: .3s;
        }

        .prestasi-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
        }

        .prestasi-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .prestasi-content {
            padding: 23px;
        }

        .prestasi-label {
            color: var(--gold);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .prestasi-content h3 {
            color: var(--green);
            font-size: 18px;
            margin: 12px 0;
            line-height: 1.5;
        }

        .prestasi-info {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 12px;
        }

        .prestasi-info div {
            margin-bottom: 5px;
        }

        .prestasi-content p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 18px;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .prestasi-link {
            color: var(--green);
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .prestasi-link:hover {
            color: var(--gold);
        }

        .empty-prestasi {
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

        footer {
            background: var(--green-dark);
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 70px;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .prestasi-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .prestasi-grid {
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
        <small>Prestasi dan Penghargaan</small>

        <h1>Prestasi Siswa</h1>

        <p>
            Berbagai pencapaian dan penghargaan
            siswa Sekolah Islam Terpadu Darul Hasan.
        </p>
    </header>

    <!-- DAFTAR PRESTASI -->
    <main class="container">

        @if($prestasis->count() > 0)

            <div class="prestasi-grid">

                @foreach($prestasis as $prestasi)

                    <article class="prestasi-card">

                        @if($prestasi->gambar)
                            <img src="{{ asset('storage/' . $prestasi->gambar) }}" alt="{{ $prestasi->judul }}"
                                class="prestasi-image">
                        @else
                            <img src="https://placehold.co/600x400?text=Prestasi+Darul+Hasan" alt="Prestasi Darul Hasan"
                                class="prestasi-image">
                        @endif

                        <div class="prestasi-content">

                            <span class="prestasi-label">
                                🏆 {{ $prestasi->juara }}
                            </span>

                            <h3>{{ $prestasi->judul }}</h3>

                            <div class="prestasi-info">

                                <div>
                                    👤 {{ $prestasi->nama_siswa }}
                                    @if($prestasi->kelas)
                                        - {{ $prestasi->kelas }}
                                    @endif
                                </div>

                                <div>
                                    🏅 {{ $prestasi->nama_lomba }}
                                </div>

                                <div>
                                    📍 Tingkat {{ $prestasi->tingkat }}
                                </div>

                                <div>
                                    📅 Tahun {{ $prestasi->tahun }}
                                </div>

                            </div>

                            <p>
                                {{ \Illuminate\Support\Str::limit(strip_tags($prestasi->deskripsi ?? 'Prestasi siswa Sekolah Islam Terpadu Darul Hasan.'), 120) }}
                            </p>

                            <a href="{{ route('prestasi.show', $prestasi->slug) }}" class="prestasi-link">
                                Lihat Detail →
                            </a>

                        </div>

                    </article>

                @endforeach

            </div>

            <!-- PAGINATION -->
            <div class="pagination-wrapper">
                {{ $prestasis->links() }}
            </div>

        @else

            <div class="empty-prestasi">
                <h3>Belum Ada Prestasi Siswa</h3>

                <p>
                    Saat ini belum ada prestasi siswa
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
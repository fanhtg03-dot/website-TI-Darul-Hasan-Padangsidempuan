<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Agenda Sekolah - Darul Hasan</title>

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

        .navbar .brand,
        .navbar .home-link {
            color: white;
            text-decoration: none;
        }

        .navbar .brand {
            font-size: 20px;
            font-weight: bold;
        }

        .navbar .home-link {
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

        .agenda-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .agenda-card {
            background: white;
            border: 1px solid #eeeae0;
            border-radius: 10px;
            overflow: hidden;
            transition: .3s;
        }

        .agenda-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .08);
        }

        .agenda-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .agenda-content {
            padding: 23px;
        }

        .agenda-label {
            color: var(--gold);
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .agenda-content h3 {
            color: var(--green);
            font-size: 18px;
            margin: 12px 0;
            line-height: 1.5;
        }

        .agenda-info {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 12px;
        }

        .agenda-info div {
            margin-bottom: 5px;
        }

        .agenda-content p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 18px;
        }

        .agenda-link {
            color: var(--green);
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .agenda-link:hover {
            color: var(--gold);
        }

        .empty-agenda {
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
            .agenda-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            .agenda-grid {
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

        <h1>Agenda Sekolah</h1>

        <p>
            Informasi jadwal kegiatan dan agenda
            Sekolah Islam Terpadu Darul Hasan.
        </p>
    </header>

    <!-- DAFTAR AGENDA -->
    <main class="container">

        @if($agendas->count() > 0)

            <div class="agenda-grid">

                @foreach($agendas as $agenda)

                    <article class="agenda-card">

                        @if($agenda->gambar)
                            <img src="{{ asset('storage/' . $agenda->gambar) }}"
                                 alt="{{ $agenda->judul }}"
                                 class="agenda-image">
                        @else
                            <img src="https://placehold.co/600x400?text=Agenda+Darul+Hasan"
                                 alt="Agenda Darul Hasan"
                                 class="agenda-image">
                        @endif

                        <div class="agenda-content">

                            <span class="agenda-label">
                                Agenda Sekolah
                            </span>

                            <h3>{{ $agenda->judul }}</h3>

                            <div class="agenda-info">

                                <div>
                                    📅
                                    {{ $agenda->tanggal_mulai->format('d F Y') }}

                                    @if($agenda->tanggal_selesai)
                                        - {{ $agenda->tanggal_selesai->format('d F Y') }}
                                    @endif
                                </div>

                                <div>
                                    🕒 {{ $agenda->waktu ?? 'Waktu belum ditentukan' }}
                                </div>

                                <div>
                                    📍 {{ $agenda->lokasi ?? 'Lokasi belum ditentukan' }}
                                </div>

                            </div>

                            <p>
                                {{ \Illuminate\Support\Str::limit(strip_tags($agenda->deskripsi), 120) }}
                            </p>

                            <a href="{{ route('agenda.show', $agenda->slug) }}"
                               class="agenda-link">
                                Lihat Detail →
                            </a>

                        </div>

                    </article>

                @endforeach

            </div>

            <!-- PAGINATION -->
            <div class="pagination-wrapper">
                {{ $agendas->links() }}
            </div>

        @else

            <div class="empty-agenda">
                <h3>Belum Ada Agenda Sekolah</h3>

                <p>
                    Saat ini belum ada agenda sekolah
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

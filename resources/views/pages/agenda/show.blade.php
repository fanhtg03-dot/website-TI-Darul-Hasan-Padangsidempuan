<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $agenda->judul }} - Darul Hasan</title>

    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($agenda->deskripsi), 150) }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #123f32;
            --green-dark: #0b2d24;
            --green-light: #eaf2ed;
            --gold: #c8a45d;
            --cream: #faf9f5;
            --text: #24352e;
            --muted: #77827b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: #f8f9f7;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: min(1100px, 90%);
            margin: auto;
        }

        header {
            background: white;
            box-shadow: 0 3px 20px rgba(0,0,0,.06);
        }

        .navbar {
            min-height: 85px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 53px;
            height: 53px;
            object-fit: contain;
        }

        .brand strong {
            display: block;
            color: var(--green);
            font-size: 15px;
        }

        .brand span {
            color: var(--muted);
            font-size: 11px;
        }

        .back-home {
            color: var(--green);
            font-size: 13px;
            font-weight: 700;
        }

        .page-header {
            background: linear-gradient(120deg, var(--green-dark), var(--green));
            padding: 65px 0;
            color: white;
        }

        .page-header small {
            color: #e2c27f;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 5vw, 43px);
            margin-top: 15px;
            line-height: 1.3;
        }

        .breadcrumb {
            margin-top: 15px;
            font-size: 13px;
            color: #dce7df;
        }

        .breadcrumb a {
            color: #e2c27f;
        }

        .detail-section {
            padding: 65px 0 90px;
        }

        .detail-card {
            max-width: 850px;
            margin: auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,.05);
        }

        .agenda-image {
            width: 100%;
            max-height: 480px;
            object-fit: cover;
            display: block;
        }

        .detail-content {
            padding: 38px;
        }

        .category {
            display: inline-block;
            padding: 8px 15px;
            background: var(--green-light);
            color: var(--green);
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .detail-content h2 {
            font-family: 'Playfair Display', serif;
            color: var(--green);
            font-size: clamp(25px, 4vw, 34px);
            line-height: 1.4;
            margin-bottom: 25px;
        }

        .agenda-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            padding: 22px;
            background: var(--cream);
            border-radius: 9px;
            margin-bottom: 30px;
        }

        .info-item {
            font-size: 13px;
            line-height: 1.7;
        }

        .info-item strong {
            display: block;
            color: var(--green);
            margin-bottom: 5px;
        }

        .info-item span {
            color: var(--muted);
        }

        .description h3 {
            color: var(--green);
            font-size: 19px;
            margin-bottom: 15px;
        }

        .description p {
            color: #65736a;
            font-size: 14px;
            line-height: 2;
            white-space: pre-line;
        }

        .back-button {
            display: inline-block;
            margin-top: 35px;
            padding: 13px 22px;
            background: var(--green);
            color: white;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .back-button:hover {
            background: var(--gold);
        }

        footer {
            background: var(--green-dark);
            color: white;
            text-align: center;
            padding: 28px 15px;
            font-size: 12px;
        }

        @media(max-width: 650px) {
            .agenda-info {
                grid-template-columns: 1fr;
            }

            .detail-content {
                padding: 23px;
            }

            .page-header {
                padding: 45px 0;
            }

            .brand img {
                width: 43px;
                height: 43px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="container navbar">

            <a href="/" class="brand">
                @if(optional($pengaturan ?? null)->logo)
                    <img src="{{ asset($pengaturan->logo) }}" alt="Logo Darul Hasan">
                @else
                    <img src="https://placehold.co/100x100?text=DH" alt="Logo Darul Hasan">
                @endif

                <div>
                    <strong>{{ optional($pengaturan ?? null)->name ?? 'Darul Hasan' }}</strong>
                    <span>Sekolah Islam Terpadu</span>
                </div>
            </a>

            <a href="/" class="back-home">Beranda</a>

        </div>
    </header>

    <section class="page-header">
        <div class="container">
            <small>Informasi Sekolah</small>

            <h1>Detail Agenda Sekolah</h1>

            <div class="breadcrumb">
                <a href="/">Beranda</a> /
                <a href="{{ route('agenda.index') }}">Agenda</a> /
                Detail Agenda
            </div>
        </div>
    </section>

    <section class="detail-section">
        <div class="container">

            <article class="detail-card">

                @if($agenda->gambar)
                    <img
                        src="{{ asset('storage/' . $agenda->gambar) }}"
                        alt="{{ $agenda->judul }}"
                        class="agenda-image">
                @else
                    <img
                        src="https://placehold.co/1000x500?text=Agenda+Darul+Hasan"
                        alt="Agenda Darul Hasan"
                        class="agenda-image">
                @endif

                <div class="detail-content">

                    <span class="category">Agenda Sekolah</span>

                    <h2>{{ $agenda->judul }}</h2>

                    <div class="agenda-info">

                        <div class="info-item">
                            <strong>📅 Tanggal</strong>
                            <span>
                                {{ $agenda->tanggal_mulai
                                    ? $agenda->tanggal_mulai->translatedFormat('d F Y')
                                    : '-' }}

                                @if($agenda->tanggal_selesai)
                                    - {{ $agenda->tanggal_selesai->translatedFormat('d F Y') }}
                                @endif
                            </span>
                        </div>

                        <div class="info-item">
                            <strong>🕒 Waktu</strong>
                            <span>{{ $agenda->waktu ?: 'Belum ditentukan' }}</span>
                        </div>

                        <div class="info-item">
                            <strong>📍 Lokasi</strong>
                            <span>{{ $agenda->lokasi ?: 'Belum ditentukan' }}</span>
                        </div>

                    </div>

                    <div class="description">
                        <h3>Deskripsi Agenda</h3>

                        <p>{{ $agenda->deskripsi }}</p>
                    </div>

                    <a href="{{ route('agenda.index') }}" class="back-button">
                        ← Kembali ke Daftar Agenda
                    </a>

                </div>

            </article>

        </div>
    </section>

    <footer>
        © {{ date('Y') }} Sekolah Islam Terpadu Darul Hasan. Semua Hak Dilindungi.
    </footer>

</body>
</html>

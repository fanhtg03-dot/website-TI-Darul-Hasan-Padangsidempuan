<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $berita->judul }} - Darul Hasan</title>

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
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            color: var(--text);
            background: var(--light);
            line-height: 1.8;
        }

        .navbar {
            background: var(--green);
            padding: 18px 7%;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 900px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .back-link {
            display: inline-block;
            color: var(--green);
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .article {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,.04);
        }

        .category {
            color: var(--gold);
            font-weight: bold;
            text-transform: uppercase;
            font-size: 13px;
        }

        h1 {
            color: var(--green);
            font-size: 32px;
            line-height: 1.4;
            margin: 12px 0;
        }

        .meta {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 25px;
        }

        .article-image {
            width: 100%;
            max-height: 450px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .summary {
            font-size: 17px;
            font-weight: bold;
            color: var(--green);
            margin-bottom: 20px;
        }

        .content {
            font-size: 16px;
            color: #46534b;
            overflow-wrap: anywhere;
        }

        .content p {
            margin-bottom: 15px;
        }

        .other-news {
            margin-top: 40px;
        }

        .other-news h2 {
            color: var(--green);
            margin-bottom: 15px;
        }

        .other-news a {
            display: block;
            color: var(--green);
            background: white;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            text-decoration: none;
        }

        footer {
            background: var(--green-dark);
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 60px;
        }

        @media(max-width:600px) {
            .article {
                padding: 20px;
            }

            h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="{{ url('/') }}">DARUL HASAN</a>
    </nav>

    <main class="container">

        <a href="{{ url('/#berita') }}" class="back-link">
            ← Kembali ke Beranda
        </a>

        <article class="article">

            <span class="category">
                {{ $berita->kategori }}
            </span>

            <h1>{{ $berita->judul }}</h1>

            <div class="meta">
                Dipublikasikan:
                {{ $berita->tanggal_publikasi?->format('d F Y') ?? '-' }}

                @if($berita->penulis)
                    | Penulis: {{ $berita->penulis }}
                @endif
            </div>

            @if($berita->gambar)
                <img
                    src="{{ asset('storage/' . $berita->gambar) }}"
                    alt="{{ $berita->judul }}"
                    class="article-image"
                >
            @endif

            @if($berita->ringkasan)
                <div class="summary">
                    {{ $berita->ringkasan }}
                </div>
            @endif

            <div class="content">
                {!! nl2br(e($berita->isi)) !!}
            </div>

        </article>

        @if($beritasLain->count() > 0)
            <section class="other-news">
                <h2>Berita Lainnya</h2>

                @foreach($beritasLain as $item)
                    <a href="{{ route('berita.show', $item->slug) }}">
                        {{ $item->judul }} →
                    </a>
                @endforeach
            </section>
        @endif

    </main>

    <footer>
        © {{ date('Y') }} Sekolah Islam Terpadu Darul Hasan
    </footer>

</body>
</html>

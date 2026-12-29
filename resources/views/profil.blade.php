
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Sekolah - Darul Hasan</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #26352d;
            background: #f8faf8;
            line-height: 1.8;
        }

        header {
            background: #075b3c;
            color: white;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 55px;
            height: 55px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 4px;
        }

        .brand h2 {
            font-size: 17px;
            line-height: 1.4;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 22px;
            font-size: 14px;
        }

        nav a:hover {
            color: #e9c46a;
        }

        .hero {
            background: linear-gradient(90deg, rgba(0,65,42,.88), rgba(0,65,42,.55)),
            url('https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            padding: 100px 8%;
            color: white;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 12px;
        }

        .hero p {
            color: #e5eee8;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 65px 25px;
        }

        .section-title {
            color: #075b3c;
            font-size: 27px;
            margin-bottom: 18px;
        }

        .content {
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0,0,0,.05);
            margin-bottom: 30px;
        }

        .content p {
            color: #647067;
            margin-bottom: 12px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 22px;
            margin-top: 25px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 14px;
            border-top: 4px solid #d5a83e;
            box-shadow: 0 5px 20px rgba(0,0,0,.05);
        }

        .card h3 {
            color: #075b3c;
            margin-bottom: 12px;
        }

        footer {
            background: #06432e;
            color: white;
            text-align: center;
            padding: 25px;
            font-size: 13px;
        }

        @media(max-width: 650px) {
            header {
                flex-direction: column;
            }

            nav a {
                margin: 0 8px;
            }

            .hero h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="brand">
        <img src="{{ asset(optional($pengaturan)->logo ?? 'images/logo-darul-hasan.png') }}"
             alt="Logo Darul Hasan">
        <h2>{{ optional($pengaturan)->name ?? 'Sekolah Islam Terpadu Darul Hasan' }}</h2>
    </div>

    <nav>
        <a href="{{ url('/') }}">Beranda</a>
        <a href="{{ url('/profil') }}">Profil</a>
        <a href="{{ url('/#berita') }}">Berita</a>
        <a href="{{ url('/#kontak') }}">Kontak</a>
    </nav>
</header>

<section class="hero">
    <h1>Profil Sekolah</h1>
    <p>Mengenal lebih dekat Sekolah Islam Terpadu Darul Hasan</p>
</section>

<main class="container">

    <section class="content">
        <h2 class="section-title">Tentang Sekolah</h2>
        <p>
            Sekolah Islam Terpadu Darul Hasan merupakan lembaga pendidikan
            yang berkomitmen menyelenggarakan pendidikan berkualitas dengan
            mengintegrasikan ilmu pengetahuan dan nilai-nilai Islam.
        </p>
        <p>
            Melalui lingkungan pendidikan yang kondusif, sekolah berupaya
            membentuk peserta didik yang berakhlak mulia, berilmu, mandiri,
            dan memiliki kemampuan untuk menghadapi perkembangan zaman.
        </p>
        <p>
            <strong>Lokasi:</strong> Padang Sidempuan
        </p>
    </section>

    <section>
        <h2 class="section-title">Visi dan Misi</h2>

        <div class="cards">
            <div class="card">
                <h3>Visi Sekolah</h3>
                <p>
                    Menjadi lembaga pendidikan Islam yang unggul dalam
                    membentuk generasi beriman, berilmu, berakhlak mulia,
                    dan berprestasi.
                </p>
            </div>

            <div class="card">
                <h3>Misi Sekolah</h3>
                <p>
                    Menyelenggarakan pendidikan berkualitas, menanamkan
                    nilai-nilai keislaman, mengembangkan potensi peserta
                    didik, serta membangun lingkungan belajar yang positif.
                </p>
            </div>
        </div>
    </section>

</main>

<footer>
    &copy; {{ date('Y') }} Sekolah Islam Terpadu Darul Hasan.
    Seluruh Hak Cipta Dilindungi.
</footer>

</body>
</html>

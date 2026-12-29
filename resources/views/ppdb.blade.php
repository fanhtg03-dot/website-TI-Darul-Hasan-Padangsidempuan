<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB - Darul Hasan</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f7faf8;
            color: #26352d;
            line-height: 1.8;
        }

        header {
            background: #075b3c;
            color: white;
            padding: 16px 8%;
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
            width: 52px;
            height: 52px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 4px;
        }

        .brand h3 {
            font-size: 16px;
            line-height: 1.4;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
        }

        nav a:hover {
            color: #e9c46a;
        }

        .hero {
            background: linear-gradient(90deg, rgba(0, 65, 42, .9), rgba(0, 65, 42, .6)),
                url('https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80');
            background-position: center;
            background-size: cover;
            padding: 90px 8%;
            color: white;
            text-align: center;
        }

        .hero h1 {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .hero p {
            color: #e5eee8;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 55px 25px;
        }

        .title {
            color: #075b3c;
            font-size: 25px;
            margin-bottom: 18px;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 14px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .05);
        }

        .box p {
            color: #657168;
            margin-bottom: 12px;
        }

        .box ul {
            padding-left: 22px;
            color: #657168;
        }

        .box li {
            margin-bottom: 8px;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
        }

        .step {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border-top: 4px solid #d5a83e;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .05);
        }

        .step h3 {
            color: #075b3c;
            margin-bottom: 10px;
        }

        .number {
            display: inline-flex;
            width: 35px;
            height: 35px;
            background: #075b3c;
            color: white;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-bottom: 12px;
        }

        .cta {
            background: #075b3c;
            color: white;
            text-align: center;
            padding: 40px 25px;
            border-radius: 15px;
            margin-top: 35px;
        }

        .cta h2 {
            margin-bottom: 12px;
        }

        .btn {
            display: inline-block;
            background: #d5a83e;
            color: #173b2b;
            padding: 12px 25px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 18px;
        }

        .btn:hover {
            background: #edc967;
        }

        footer {
            background: #06432e;
            color: white;
            text-align: center;
            padding: 24px;
            font-size: 13px;
        }

        @media(max-width: 650px) {
            header {
                flex-direction: column;
            }

            nav a {
                margin: 0 7px;
            }

            .hero h1 {
                font-size: 29px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="brand">
            <img src="{{ asset(optional($pengaturan)->logo ?? 'images/logo-darul-hasan.png') }}" alt="Logo Darul Hasan">
            <h3>{{ optional($pengaturan)->name ?? 'Sekolah Islam Terpadu Darul Hasan' }}</h3>
        </div>

        <nav>
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ url('/profil') }}">Profil</a>
            <a href="{{ url('/ppdb') }}">PPDB</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Penerimaan Peserta Didik Baru</h1>
        <p>Sekolah Islam Terpadu Darul Hasan</p>
        <p>Mari bergabung dan tumbuh bersama dalam pendidikan berkualitas.</p>
    </section>

    <main class="container">

        <section class="box">
            <h2 class="title">Informasi PPDB</h2>
            <p>
                Sekolah Islam Terpadu Darul Hasan membuka kesempatan bagi
                calon peserta didik baru untuk memperoleh pendidikan yang
                mengintegrasikan ilmu pengetahuan dan nilai-nilai Islam.
            </p>
            <p>
                Melalui halaman ini, calon peserta didik dan orang tua dapat
                memperoleh informasi mengenai proses penerimaan siswa baru.
            </p>
        </section>

        <section class="box">
            <h2 class="title">Persyaratan Pendaftaran</h2>
            <ul>
                <li>Mengisi formulir pendaftaran calon peserta didik.</li>
                <li>Menyiapkan fotokopi Kartu Keluarga.</li>
                <li>Menyiapkan fotokopi akta kelahiran.</li>
                <li>Menyiapkan pas foto calon peserta didik.</li>
                <li>Melengkapi dokumen tambahan sesuai ketentuan sekolah.</li>
            </ul>
            <p><em>Persyaratan di atas merupakan contoh dan perlu disesuaikan dengan ketentuan resmi sekolah.</em></p>
        </section>

        <section>
            <h2 class="title">Alur Pendaftaran</h2>

            <div class="steps">
                <div class="step">
                    <span class="number">1</span>
                    <h3>Informasi</h3>
                    <p>Calon peserta didik membaca informasi dan persyaratan PPDB.</p>
                </div>

                <div class="step">
                    <span class="number">2</span>
                    <h3>Pendaftaran</h3>
                    <p>Calon peserta didik mengisi formulir pendaftaran online.</p>
                </div>

                <div class="step">
                    <span class="number">3</span>
                    <h3>Verifikasi</h3>
                    <p>Admin sekolah memeriksa data dan dokumen pendaftaran.</p>
                </div>

                <div class="step">
                    <span class="number">4</span>
                    <h3>Pengumuman</h3>
                    <p>Calon peserta didik memeriksa hasil seleksi penerimaan.</p>
                </div>
            </div>
        </section>

        <section class="cta">
            <h2>Siap Bergabung Bersama Darul Hasan?</h2>
            <p>Daftarkan calon peserta didik baru secara online melalui sistem PPDB sekolah.</p>

            <a href="{{ url('/ppdb/daftar') }}" class="btn">
                Daftar Sekarang
            </a>
        </section>

    </main>

    <footer>
        &copy; {{ date('Y') }} Sekolah Islam Terpadu Darul Hasan.
        Seluruh Hak Cipta Dilindungi.
    </footer>

</body>

</html>
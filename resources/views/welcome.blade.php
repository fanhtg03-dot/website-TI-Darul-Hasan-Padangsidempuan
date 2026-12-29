<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ optional($pengaturan)->name ?? 'Darul Hasan' }}</title>
    <meta name="description" content="Website resmi Sekolah Islam Terpadu Darul Hasan">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --green: #123f32;
            --green-dark: #0b2d24;
            --green-light: #eaf2ed;
            --gold: #c8a45d;
            --cream: #faf9f5;
            --text: #24352e;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background: white;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: min(1160px, 90%);
            margin: auto;
        }

        .topbar {
            background: var(--green-dark);
            color: #e8eee9;
            padding: 10px 0;
            font-size: 12px;
        }

        .topbar .container {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
        }

        header {
            background: white;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 3px 20px rgba(0, 0, 0, .06);
        }

        .navbar {
            min-height: 84px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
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

        .brand-name strong {
            display: block;
            color: var(--green);
            font-size: 15px;
            font-weight: 800;
        }

        .brand-name span {
            font-size: 11px;
            color: #8a938d;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 27px;
            list-style: none;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: var(--gold);
        }


        /* DROPDOWN MENU INFORMASI */
        .nav-item-dropdown {
            position: relative;
        }

        .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 220px;
            padding: 10px 0;
            margin-top: 12px;
            list-style: none;
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .12);
            border-top: 3px solid var(--gold);
            z-index: 200;
        }

        .dropdown-menu li a {
            display: block;
            padding: 12px 18px;
            color: var(--text);
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
        }

        .dropdown-menu li a:hover {
            background: var(--green-light);
            color: var(--green);
        }

        .nav-item-dropdown:hover .dropdown-menu,
        .nav-item-dropdown:focus-within .dropdown-menu {
            display: block;
        }


        .btn {
            display: inline-block;
            padding: 13px 23px;
            border-radius: 5px;
            font-weight: 700;
            font-size: 13px;
            transition: .3s;
        }

        .btn-gold {
            background: var(--gold);
            color: white;
        }

        .btn-gold:hover {
            background: #ad8744;
            transform: translateY(-2px);
        }

        .hero {
            min-height: 570px;
            display: flex;
            align-items: center;
            color: white;
            background:
                linear-gradient(90deg, rgba(8, 39, 29, .94), rgba(8, 39, 29, .72), rgba(8, 39, 29, .12)),
                url('https://images.unsplash.com/photo-1509062522246-3755977927d7?w=1800') center/cover;
        }

        .hero-content {
            max-width: 650px;
            padding: 100px 0;
        }

        .eyebrow {
            color: #e2c27f;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 5vw, 62px);
            line-height: 1.15;
            margin-bottom: 23px;
        }

        .hero h1 span {
            color: #e4c47e;
        }

        .hero p {
            max-width: 540px;
            color: #e2e9e4;
            font-size: 15px;
            line-height: 1.9;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            gap: 13px;
            flex-wrap: wrap;
        }

        .btn-outline {
            border: 1px solid rgba(255, 255, 255, .7);
            color: white;
        }

        .btn-outline:hover {
            background: white;
            color: var(--green);
        }

        .section {
            padding: 90px 0;
        }

        .section-heading {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 45px;
        }

        .section-heading small {
            color: var(--gold);
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            color: var(--green);
            font-size: clamp(29px, 4vw, 39px);
            margin: 12px 0;
        }

        .section-heading p {
            color: #77827b;
            line-height: 1.8;
            font-size: 14px;
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 60px;
        }

        .about-image {
            min-height: 390px;
            border-radius: 10px;
            background:
                url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=1000') center/cover;
        }

        .about-text h2 {
            font-family: 'Playfair Display', serif;
            color: var(--green);
            font-size: 35px;
            margin: 13px 0 20px;
        }

        .about-text p {
            color: #738078;
            line-height: 1.9;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .features {
            background: var(--cream);
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .feature-card {
            background: white;
            padding: 32px 27px;
            border: 1px solid #eeeae0;
            border-radius: 8px;
            transition: .3s;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .07);
        }

        .feature-icon {
            width: 51px;
            height: 51px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--green-light);
            font-size: 24px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            color: var(--green);
            font-size: 17px;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #77827b;
            font-size: 13px;
            line-height: 1.8;
        }

        .quote-section {
            background: var(--green);
            color: white;
            text-align: center;
        }

        .quote-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            margin-bottom: 20px;
        }

        .quote-section p {
            max-width: 750px;
            margin: auto;
            color: #dce7df;
            font-size: 15px;
            line-height: 1.9;
        }

        /* BERITA DAN PENGUMUMAN */
        .news-section {
            background: #fff;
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

        .news-content p {
            color: #77827b;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 18px;
        }

        .news-date {
            color: #929b95;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .news-link {
            color: var(--green);
            font-size: 13px;
            font-weight: 800;
        }

        .news-link:hover {
            color: var(--gold);
        }

        .news-empty {
            text-align: center;
            color: #77827b;
            padding: 30px;
        }

        @media(max-width: 850px) {
            .news-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .nav-item-dropdown {
                width: 100%;
            }

            .dropdown-menu {
                position: static;
                display: none;
                width: 100%;
                margin-top: 8px;
                box-shadow: none;
                border-top: none;
                border-left: 3px solid var(--gold);
                background: var(--cream);
            }

            .nav-item-dropdown:hover .dropdown-menu {
                display: none;
            }

            .nav-item-dropdown:focus-within .dropdown-menu {
                display: block;
            }

        }

        @media(max-width: 550px) {
            .news-grid {
                grid-template-columns: 1fr;
            }
        }


        .ppdb {
            background: var(--cream);
            text-align: center;
        }

        .ppdb-box {
            padding: 55px 25px;
            border-radius: 12px;
            background: var(--green);
            color: white;
        }

        .ppdb-box h2 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            margin-bottom: 15px;
        }

        .ppdb-box p {
            color: #dce7df;
            margin-bottom: 25px;
            line-height: 1.8;
        }

        footer {
            background: var(--green-dark);
            color: white;
            padding: 55px 0 20px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 45px;
            margin-bottom: 40px;
        }

        footer h3 {
            margin-bottom: 18px;
        }

        footer p,
        footer a {
            color: #c3d0c8;
            font-size: 13px;
            line-height: 2;
        }

        footer a:hover {
            color: #e2c27f;
        }

        .copyright {
            border-top: 1px solid rgba(255, 255, 255, .13);
            padding-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #aebdb3;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: 0;
            font-size: 27px;
            color: var(--green);
            cursor: pointer;
        }

        @media(max-width: 850px) {
            .menu-toggle {
                display: block;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 84px;
                left: 0;
                right: 0;
                background: white;
                padding: 25px 5%;
                flex-direction: column;
                align-items: flex-start;
                box-shadow: 0 10px 20px rgba(0, 0, 0, .08);
            }

            .nav-links.active {
                display: flex;
            }

            .about-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .feature-grid {
                grid-template-columns: 1fr 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width: 550px) {
            .topbar .container {
                justify-content: center;
            }

            .brand-name strong {
                font-size: 12px;
            }

            .brand-name span {
                font-size: 10px;
            }

            .brand img {
                width: 44px;
                height: 44px;
            }

            .hero {
                min-height: 520px;
            }

            .hero-content {
                padding: 75px 0;
            }

            .feature-grid,
            .footer-grid {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 65px 0;
            }

            .about-image {
                min-height: 280px;
            }
        }
    </style>
</head>

<body>

    <div class="topbar">
        <div class="container">
            <span>✦ Membangun Generasi Islami, Cerdas, dan Berakhlak Mulia</span>
            <span>Sekolah Islam Terpadu Darul Hasan</span>
        </div>
    </div>

    <header>
        <div class="container navbar">
            <a href="/" class="brand">
                @if(optional($pengaturan)->logo)
                    <img src="{{ asset($pengaturan->logo) }}" alt="Logo Darul Hasan">
                @else
                    <img src="https://placehold.co/100x100?text=DH" alt="Logo Darul Hasan">
                @endif

                <div class="brand-name">
                    <strong>{{ optional($pengaturan)->name ?? 'Darul Hasan' }}</strong>
                    <span>Sekolah Islam Terpadu</span>
                </div>
            </a>

            <button class="menu-toggle" onclick="toggleMenu()" aria-label="Buka menu">☰</button>

            <ul class="nav-links" id="navLinks">
                <li><a href="#beranda" onclick="closeMenu()">Beranda</a></li>
                <li><a href="{{ url('/profil') }}">Profil</a></li>
                <li><a href="#keunggulan" onclick="closeMenu()">Keunggulan</a></li>
                <li><a href="#sambutan" onclick="closeMenu()">Sambutan</a></li>

                <li class="nav-item-dropdown"><a href="javascript:void(0)" class="dropdown-toggle">Informasi
                        <span>⌄</span></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('berita.index') }}">Berita dan Pengumuman</a>
                        </li>
                        <li><a href="{{ route('agenda.index') }}">Agenda</a></li>
                        <li><a href="{{ route('prestasi.index') }}">Prestasi Siswa</a></li>
                        <li><a href="{{ route('kegiatan.index') }}">Kegiatan Sekolah</a></li>
                        <li><a href="{{ route('galeri.index') }}">Galeri Sekolah</a></ligit status>
                    </ul>
                </li>

                <li><a href="#kontak" onclick="closeMenu()">Kontak</a></li>
                <li><a href="{{ url('/ppdb') }}">Pendaftaran PPDB</a></li>
            </ul>

        </div>
    </header>

    <main>
        <section class="hero" id="beranda">
            <div class="container">
                <div class="hero-content">
                    <div class="eyebrow">Selamat Datang di Darul Hasan</div>
                    <h1>Membangun Generasi <span>Islami</span> yang Unggul</h1>
                    <p>
                        Sekolah Islam Terpadu Darul Hasan hadir untuk mendukung
                        pendidikan generasi masa depan yang berilmu, beriman,
                        berakhlak mulia, dan siap menghadapi perkembangan zaman.
                    </p>

                    <div class="hero-buttons">
                        <a href="#profil" class="btn btn-gold">Jelajahi Sekolah</a>
                        <a href="{{ url('/ppdb') }}" class="btn btn-outline">Informasi PPDB</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="profil">
            <div class="container about-grid">
                <div class="about-image"></div>

                <div class="about-text">
                    <small class="eyebrow">Profil Sekolah</small>
                    <h2>Pendidikan Islami untuk Masa Depan Gemilang</h2>
                    <p>
                        Sekolah Islam Terpadu Darul Hasan merupakan lembaga
                        pendidikan yang berkomitmen mendukung perkembangan
                        pengetahuan, karakter, dan nilai-nilai keislaman peserta didik.
                    </p>
                    <p>
                        Melalui lingkungan pendidikan yang positif, kami berupaya
                        membentuk generasi yang berprestasi, mandiri, dan memiliki
                        akhlak yang baik.
                    </p>
                    <a href="#keunggulan" class="btn btn-gold">Selengkapnya</a>
                </div>
            </div>
        </section>

        <section class="section features" id="keunggulan">
            <div class="container">
                <div class="section-heading">
                    <small>Keunggulan Kami</small>
                    <h2>Mengembangkan Potensi Setiap Generasi</h2>
                    <p>
                        Pendidikan yang mengintegrasikan ilmu pengetahuan,
                        pembentukan karakter, dan nilai-nilai keislaman.
                    </p>
                </div>

                <div class="feature-grid">
                    <div class="feature-card">
                        <div class="feature-icon">☪</div>
                        <h3>Pendidikan Islami</h3>
                        <p>Mendorong pembentukan karakter dan akhlak mulia berdasarkan nilai-nilai Islam.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">📚</div>
                        <h3>Pembelajaran Berkualitas</h3>
                        <p>Mendukung proses pembelajaran yang aktif, kreatif, dan berorientasi pada perkembangan peserta
                            didik.</p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon">🌱</div>
                        <h3>Pengembangan Karakter</h3>
                        <p>Membangun sikap disiplin, mandiri, bertanggung jawab, dan peduli terhadap sesama.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section quote-section" id="sambutan">
            <div class="container">
                <div class="eyebrow">Sambutan Sekolah</div>
                <h2>Selamat Datang di Darul Hasan</h2>
                <p>
                    Kami menyambut seluruh pengunjung website Sekolah Islam Terpadu
                    Darul Hasan. Semoga website ini menjadi sarana informasi dan
                    komunikasi antara sekolah, peserta didik, orang tua, serta masyarakat.
                </p>
            </div>
        </section>

        <!-- BERITA DAN PENGUMUMAN -->
        <section class="section news-section" id="berita">
            <div class="container">

                <div class="section-heading">
                    <small>Informasi Sekolah</small>
                    <h2>Berita dan Pengumuman</h2>
                    <p>
                        Informasi terbaru mengenai kegiatan dan pengumuman
                        Sekolah Islam Terpadu Darul Hasan.
                    </p>
                </div>

                @if(isset($beritas) && $beritas->count() > 0)

                    <div class="news-grid">
                        @foreach($beritas as $berita)

                                        <article class="news-card">

                                            @if($berita->gambar)
                                                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}"
                                                    class="news-image">
                                            @else
                                                <img src="https://placehold.co/600x400?text=Darul+Hasan" alt="Berita Darul Hasan"
                                                    class="news-image">
                                            @endif

                                            <div class="news-content">

                                                <span class="news-category">
                                                    {{ $berita->kategori }}
                                                </span>

                                                <h3>{{ $berita->judul }}</h3>

                                                <div class="news-date">
                                                    {{ $berita->tanggal_publikasi
                                ? $berita->tanggal_publikasi->format('d F Y')
                                : '-' }}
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

                @else

                    <div class="news-empty">
                        Belum ada berita atau pengumuman yang dipublikasikan.
                    </div>

                @endif

            </div>
        </section>



        <section class="section ppdb" id="ppdb">
            <div class="container">
                <div class="ppdb-box">
                    <div class="eyebrow">Penerimaan Peserta Didik Baru</div>
                    <h2>Wujudkan Masa Depan Bersama Darul Hasan</h2>
                    <p>
                        Dapatkan informasi mengenai penerimaan peserta didik baru
                        Sekolah Islam Terpadu Darul Hasan.
                    </p>
                    <div class="hero-buttons" style="justify-content: center;">

                        <a href="{{ url('/ppdb') }}" class="btn btn-gold">
                            Daftar Sekarang
                        </a>

                        <a href="{{ route('cek-status.index') }}" class="btn btn-outline">
                            Cek Status Pendaftaran
                        </a>

                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer id="kontak">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h3>{{ optional($pengaturan)->name ?? 'Sekolah Islam Terpadu Darul Hasan' }}</h3>
                    <p>
                        Lembaga pendidikan yang berkomitmen mendukung lahirnya
                        generasi Islami, cerdas, dan berakhlak mulia.
                    </p>
                </div>

                <div>
                    <h3>Navigasi</h3>
                    <p><a href="#beranda">Beranda</a></p>
                    <p><a href="#profil">Profil Sekolah</a></p>
                    <p><a href="#keunggulan">Keunggulan</a></p>
                    <p><a href="#ppdb">Informasi PPDB</a></p>
                </div>

                <div>
                    <h3>Informasi</h3>
                    <p>Alamat: Padang Sidempuan</p>
                    <p>Informasi kontak: Silakan lengkapi melalui admin sekolah.</p>
                </div>
            </div>

            <div class="copyright">
                © {{ date('Y') }} Sekolah Islam Terpadu Darul Hasan. Semua Hak Dilindungi.
            </div>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            document.getElementById('navLinks').classList.toggle('active');
        }

        function closeMenu() {
            document.getElementById('navLinks').classList.remove('active');
        }
    </script>

</body>

</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ optional($pengaturan)->name ?? 'Darul Hasan' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root { --green:#123f32; --dark:#0b2d24; --gold:#c8a45d; --cream:#faf9f5; --text:#24352e; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { min-height:100vh; display:grid; place-items:center; padding:24px; font-family:'DM Sans',sans-serif; color:var(--text); background:var(--dark); }
        .box { width:min(880px,100%); display:grid; grid-template-columns:1fr 1.1fr; background:var(--cream); border-radius:18px; overflow:hidden; }
        .side { background:var(--green); color:#fff; padding:48px 36px; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; border-right:5px solid var(--gold); }
        .logo { width:132px; height:132px; padding:14px; background:#fff; border-radius:50%; object-fit:contain; margin-bottom:24px; }
        h1 { font-family:'Playfair Display',serif; font-size:28px; line-height:1.3; }
        .side p { margin-top:12px; color:#dce7df; font-size:14px; }
        .main { padding:48px 44px; }
        h2 { font-family:'Playfair Display',serif; color:var(--green); font-size:30px; margin-bottom:24px; }
        label { display:block; font-weight:700; font-size:14px; margin-bottom:7px; }
        input[type=email], input[type=password], input[type=text] { width:100%; padding:13px 14px; font:inherit; border:1px solid #cfd8d2; border-radius:8px; background:#fff; }
        input:focus, button:focus-visible, a:focus-visible { outline:3px solid var(--gold); outline-offset:1px; }
        .field { margin-bottom:18px; }
        .password { position:relative; }
        .password input { padding-right:50px; }
        .password button { position:absolute; right:8px; top:50%; transform:translateY(-50%); background:none; border:0; color:var(--green); font:700 12px 'DM Sans',sans-serif; cursor:pointer; padding:6px; }
        .row { display:flex; justify-content:space-between; flex-wrap:wrap; gap:8px; font-size:13px; margin-bottom:22px; }
        .row label { display:flex; align-items:center; gap:7px; font-weight:500; margin:0; }
        a { color:var(--green); }
        .submit { width:100%; padding:14px; border:0; border-radius:8px; background:var(--green); color:#fff; font:700 15px 'DM Sans',sans-serif; cursor:pointer; }
        .submit:hover { background:var(--dark); }
        .note { padding:11px 13px; border-radius:8px; background:#eaf2ed; font-size:13px; margin-bottom:16px; }
        .error { color:#b3261e; font-size:13px; margin-top:6px; }
        .back { display:block; text-align:center; margin-top:20px; font-size:13px; }
        @media (max-width:700px) { .box { grid-template-columns:1fr; } .side { padding:30px 24px; border-right:0; border-bottom:5px solid var(--gold); } .logo { width:92px; height:92px; margin-bottom:14px; } h1 { font-size:22px; } .main { padding:30px 24px; } }

        /* Latar, ornamen, dan animasi */
        body { background:radial-gradient(circle at 15% 20%,#1d5c49,transparent 45%),radial-gradient(circle at 85% 85%,#3f5a35,transparent 40%),var(--dark); }
        .box { box-shadow:0 30px 80px rgba(0,0,0,.4); animation:muncul .7s ease both; }
        .side { position:relative; overflow:hidden; isolation:isolate; }
        .side::before, .side::after { content:""; position:absolute; z-index:-1; width:330px; height:330px; left:calc(50% - 165px); top:calc(50% - 165px); border:1px solid rgba(200,164,93,.4); animation:putar 40s linear infinite; }
        .side::after { transform:rotate(45deg); animation-name:putar-balik; }
        .logo { box-shadow:0 0 0 6px rgba(200,164,93,.35); animation:melayang 4s ease-in-out infinite; }
        .main > * { animation:muncul .6s ease both; }
        .main > form { animation-delay:.2s; }
        .main > .back { animation-delay:.35s; }
        input { transition:border-color .2s, box-shadow .2s; }
        input[type=email]:focus, input[type=password]:focus, input[type=text]:focus { border-color:var(--green); box-shadow:0 6px 18px rgba(18,63,50,.15); }
        .submit { position:relative; overflow:hidden; transition:transform .2s, box-shadow .2s, background .2s; }
        .submit::after { content:""; position:absolute; top:0; left:-60%; width:40%; height:100%; background:linear-gradient(100deg,transparent,rgba(226,194,127,.55),transparent); transition:left .6s; }
        .submit:hover { transform:translateY(-2px); box-shadow:0 10px 22px rgba(18,63,50,.3); }
        .submit:hover::after { left:120%; }
        @keyframes muncul { from { opacity:0; transform:translateY(22px); } }
        @keyframes melayang { 50% { transform:translateY(-9px); } }
        @keyframes putar { to { transform:rotate(360deg); } }
        @keyframes putar-balik { from { transform:rotate(45deg); } to { transform:rotate(-315deg); } }
        @media (prefers-reduced-motion:reduce) { *, *::before, *::after { animation:none !important; transition:none !important; } }
        .mata { display:block; width:22px; height:22px; fill:none; stroke:currentColor; stroke-width:2; stroke-linecap:round; }
        .coret { display:none; }
        [aria-pressed="true"] .coret { display:inline; }
    </style>
</head>
<body>
    <main class="box">
        <section class="side">
            <img class="logo" src="{{ asset(optional($pengaturan)->logo ?? 'images/logo-darul-hasan.png') }}" alt="Logo sekolah">
            <h1>{{ optional($pengaturan)->name ?? 'Darul Hasan' }}</h1>
            <p>Sistem informasi sekolah</p>
        </section>

        <section class="main">
            <h2>Masuk</h2>

            @if (session('info')) <div class="note">{{ session('info') }}</div> @endif
            @if (session('status')) <div class="note">{{ session('status') }}</div> @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                    @error('email') <div class="error" role="alert">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <div class="password">
                        <input id="password" type="password" name="password" autocomplete="current-password" required>
                        <button type="button" aria-label="Tampilkan kata sandi" aria-pressed="false" onclick="var p=document.getElementById('password'),show=p.type==='password';p.type=show?'text':'password';this.setAttribute('aria-pressed',show)"><svg class="mata" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="coret" d="M4 20L20 4"/></svg></button>
                    </div>
                    @error('password') <div class="error" role="alert">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <label><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Ingat saya</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
                    @endif
                </div>

                <button class="submit" type="submit">Masuk</button>
            </form>

            <a class="back" href="{{ url('/') }}">Kembali ke website</a>
        </section>
    </main>
</body>
</html>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir PPDB - Darul Hasan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f3f7f3;
            color: #26352b;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .07);
        }

        h1 {
            color: #176b3a;
            text-align: center;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
        }

        h2 {
            font-size: 18px;
            color: #176b3a;
            border-bottom: 2px solid #e5eee7;
            padding-bottom: 10px;
            margin-top: 30px;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd8ce;
            border-radius: 7px;
            font-size: 14px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: 2px solid #176b3a;
            border-color: #176b3a;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        button {
            margin-top: 25px;
            width: 100%;
            padding: 14px;
            background: #176b3a;
            color: white;
            border: 0;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #10532c;
        }

        .back {
            color: #176b3a;
            text-decoration: none;
        }

        .required {
            color: #c62828;
        }

        .info {
            background: #edf7ef;
            padding: 12px;
            border-radius: 7px;
            color: #176b3a;
            font-size: 13px;
            margin-top: 15px;
        }

        .error-box {
            background: #ffebee;
            padding: 15px;
            border-radius: 8px;
            color: #b71c1c;
            margin: 20px 0;
        }

        .success-box {
            background: #e8f5e9;
            border: 1px solid #a5d6a7;
            padding: 22px;
            border-radius: 10px;
            margin: 25px 0;
            text-align: center;
        }

        .nomor {
            font-size: 25px;
            font-weight: bold;
            color: #176b3a;
            letter-spacing: 1px;
            margin: 15px 0;
            overflow-wrap: anywhere;
        }

        .btn-copy {
            background: #176b3a;
            margin-top: 10px;
        }

        .btn-cek {
            display: block;
            background: #d6a637;
            color: #26352b;
            text-decoration: none;
            text-align: center;
            padding: 13px;
            border-radius: 7px;
            font-weight: bold;
            margin-top: 15px;
        }

        .btn-cek:hover {
            background: #c39324;
        }

        .peringatan {
            color: #b71c1c;
            font-size: 13px;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <div class="container">

        <a href="{{ url('/ppdb') }}" class="back">
            ← Kembali ke Informasi PPDB
        </a>

        <h1>Formulir Pendaftaran PPDB</h1>
        <p class="subtitle">Sekolah Islam Terpadu Darul Hasan</p>

        {{-- NOTIFIKASI PENDAFTARAN BERHASIL --}}
        @if (session('success'))
            <div class="success-box">

                <h2 style="border: none; margin-top: 0;">
                    Pendaftaran Berhasil!
                </h2>

                <p>{{ session('success') }}</p>

                @if (session('nomor_pendaftaran'))

                    <p><strong>Nomor Pendaftaran Anda:</strong></p>

                    <div class="nomor" id="nomorPendaftaran">
                        {{ session('nomor_pendaftaran') }}
                    </div>

                    <button type="button" class="btn-copy" onclick="salinNomor()">
                        Salin Nomor Pendaftaran
                    </button>

                    <p class="peringatan">
                        Penting! Simpan nomor pendaftaran ini.
                        Gunakan nomor tersebut untuk mengecek hasil seleksi PPDB.
                    </p>

                    <a href="{{ route('cek-status.index') }}" class="btn-cek">
                        Cek Status Pendaftaran
                    </a>
                    @if (session('token_cetak'))
                            <a href="{{ route('ppdb.bukti', session('token_cetak')) }}" target="_blank" style="
                            display: block;
                            background: #176b3a;
                            color: white;
                            text-decoration: none;
                            text-align: center;
                            padding: 13px;
                            border-radius: 7px;
                            font-weight: bold;
                            margin-top: 12px;
                        ">
                                &#128196; Cetak Bukti Pendaftaran PDF
                            </a>
                    @endif

                @endif
            </div>
        @endif

        {{-- INFORMASI FORMULIR --}}
        <div class="info">
            <strong>Perhatian:</strong>
            Seluruh kolom bertanda (*) wajib diisi.
            Pastikan data yang dimasukkan sudah benar sebelum mengirim pendaftaran.
        </div>

        {{-- PESAN KESALAHAN --}}
        @if ($errors->any())
            <div class="error-box">
                <strong>Pendaftaran belum dapat dikirim!</strong>
                <p>Silakan periksa kembali data berikut:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORMULIR PENDAFTARAN --}}
        <form action="{{ url('/ppdb/daftar') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <h2>A. Data Calon Siswa</h2>

            <label>Nama Lengkap <span class="required">*</span></label>
            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" maxlength="255" required>

            <label>NIK <span class="required">*</span></label>
            <input type="text" name="nik" value="{{ old('nik') }}" minlength="16" maxlength="16" pattern="[0-9]{16}"
                inputmode="numeric" title="NIK harus terdiri dari 16 angka" required>

            <label>Tempat Lahir <span class="required">*</span></label>
            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required>

            <label>Tanggal Lahir <span class="required">*</span></label>
            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" max="{{ date('Y-m-d') }}"
                required>

            <label>Jenis Kelamin <span class="required">*</span></label>
            <select name="jenis_kelamin" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                    Laki-laki
                </option>
                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                    Perempuan
                </option>
            </select>

            <label>Alamat Lengkap <span class="required">*</span></label>
            <textarea name="alamat" required>{{ old('alamat') }}</textarea>

            <label>Asal Sekolah <span class="required">*</span></label>
            <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah') }}" required>

            <h2>B. Data Orang Tua</h2>

            <label>Nama Ayah <span class="required">*</span></label>
            <input type="text" name="nama_ayah" value="{{ old('nama_ayah') }}" required>

            <label>Pekerjaan Ayah <span class="required">*</span></label>
            <input type="text" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah') }}" required>

            <label>Nama Ibu <span class="required">*</span></label>
            <input type="text" name="nama_ibu" value="{{ old('nama_ibu') }}" required>

            <label>Pekerjaan Ibu <span class="required">*</span></label>
            <input type="text" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu') }}" required>

            <label>Nomor HP Orang Tua <span class="required">*</span></label>
            <input type="tel" name="no_hp_ortu" value="{{ old('no_hp_ortu') }}" maxlength="20" required>

            <label>Email Orang Tua <span class="required">*</span></label>
            <input type="email" name="email_ortu" value="{{ old('email_ortu') }}" required>

            <h2>C. Dokumen Persyaratan</h2>

            <label>Kartu Keluarga (PDF/JPG/PNG, maksimal 2 MB)
                <span class="required">*</span>
            </label>
            <input type="file" name="dokumen_kk" accept=".pdf,.jpg,.jpeg,.png" required>

            <label>Akta Kelahiran (PDF/JPG/PNG, maksimal 2 MB)
                <span class="required">*</span>
            </label>
            <input type="file" name="dokumen_akta" accept=".pdf,.jpg,.jpeg,.png" required>

            <label>Pas Foto (JPG/PNG, maksimal 2 MB)
                <span class="required">*</span>
            </label>
            <input type="file" name="pas_foto" accept=".jpg,.jpeg,.png" required>

            <button type="submit">
                Kirim Pendaftaran
            </button>

        </form>

    </div>

    <script>
        function salinNomor() {
            const nomor = document.getElementById('nomorPendaftaran').innerText.trim();

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(nomor).then(function () {
                    alert('Nomor pendaftaran berhasil disalin!');
                }).catch(function () {
                    alert('Gagal menyalin. Silakan salin nomor secara manual.');
                });
            } else {
                alert('Silakan salin nomor pendaftaran secara manual: ' + nomor);
            }
        }
    </script>

</body>

</html>
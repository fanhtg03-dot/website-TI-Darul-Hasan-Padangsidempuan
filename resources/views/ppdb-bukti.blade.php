
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pendaftaran PPDB</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 3px double #14532d;
            padding-bottom: 12px;
        }

        .header h2 {
            color: #14532d;
            margin: 5px 0;
            font-size: 18px;
        }

        .header p {
            margin: 4px 0;
        }

        .title {
            text-align: center;
            margin: 25px 0 15px;
        }

        .title h3 {
            color: #14532d;
            margin-bottom: 5px;
        }

        .nomor {
            background: #e8f5e9;
            padding: 12px;
            text-align: center;
            border: 1px solid #14532d;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }

        .label {
            width: 32%;
            font-weight: bold;
        }

        .section {
            background: #14532d;
            color: white;
            padding: 8px;
            font-weight: bold;
            margin-top: 15px;
        }

        .footer {
            margin-top: 35px;
            text-align: right;
        }

        .note {
            margin-top: 25px;
            padding: 10px;
            background: #f5f5f5;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>SEKOLAH ISLAM TERPADU DARUL HASAN</h2>
        <p>PADANG SIDEMPUAN</p>
        <p>Bukti Resmi Pendaftaran Peserta Didik Baru</p>
    </div>

    <div class="title">
        <h3>BUKTI PENDAFTARAN PPDB</h3>
        <p>Tahun Ajaran {{ $pendaftaran->tahun_ajaran }}</p>
    </div>

    <div class="nomor">
        <strong>Nomor Pendaftaran</strong><br>
        <strong>{{ $pendaftaran->nomor_pendaftaran }}</strong>
    </div>

    <div class="section">A. DATA CALON SISWA</div>

    <table>
        <tr>
            <td class="label">Nama Lengkap</td>
            <td>{{ $pendaftaran->nama_lengkap }}</td>
        </tr>
        <tr>
            <td class="label">NIK</td>
            <td>{{ $pendaftaran->nik }}</td>
        </tr>
        <tr>
            <td class="label">Tempat, Tanggal Lahir</td>
            <td>
                {{ $pendaftaran->tempat_lahir }},
                {{ $pendaftaran->tanggal_lahir->format('d-m-Y') }}
            </td>
        </tr>
        <tr>
            <td class="label">Jenis Kelamin</td>
            <td>{{ $pendaftaran->jenis_kelamin }}</td>
        </tr>
        <tr>
            <td class="label">Alamat</td>
            <td>{{ $pendaftaran->alamat }}</td>
        </tr>
        <tr>
            <td class="label">Asal Sekolah</td>
            <td>{{ $pendaftaran->asal_sekolah }}</td>
        </tr>
    </table>

    <div class="section">B. DATA ORANG TUA</div>

    <table>
        <tr>
            <td class="label">Nama Ayah</td>
            <td>{{ $pendaftaran->nama_ayah }}</td>
        </tr>
        <tr>
            <td class="label">Pekerjaan Ayah</td>
            <td>{{ $pendaftaran->pekerjaan_ayah }}</td>
        </tr>
        <tr>
            <td class="label">Nama Ibu</td>
            <td>{{ $pendaftaran->nama_ibu }}</td>
        </tr>
        <tr>
            <td class="label">Pekerjaan Ibu</td>
            <td>{{ $pendaftaran->pekerjaan_ibu }}</td>
        </tr>
        <tr>
            <td class="label">Nomor HP Orang Tua</td>
            <td>{{ $pendaftaran->no_hp_ortu }}</td>
        </tr>
    </table>

    <div class="note">
        Simpan bukti pendaftaran ini sebagai tanda bahwa formulir PPDB
        telah berhasil dikirim. Bukti ini bukan surat keputusan penerimaan.
        Silakan lakukan pengecekan status pendaftaran melalui website sekolah.
    </div>

    <div class="footer">
        Padang Sidempuan,
        {{ $pendaftaran->created_at->format('d-m-Y') }}
        <br><br><br>
        <strong>Panitia PPDB</strong>
    </div>

</body>
</html>

# Website Sistem Informasi Sekolah Islam Terpadu Darul Hasan

Website Sistem Informasi Sekolah Islam Terpadu Darul Hasan Padang Sidempuan dibangun menggunakan **Laravel 11** dan MySQL.

## Teknologi yang Digunakan

- PHP 8.2
- Laravel 11
- MySQL
- Composer
- XAMPP
- Visual Studio Code
- HTML, CSS, JavaScript, dan Bootstrap

## Persyaratan Instalasi

Pastikan komputer sudah memiliki:

1. XAMPP dengan PHP 8.2.
2. Composer.
3. Visual Studio Code.
4. Git.

## Cara Instalasi

### 1. Clone Repository

Buka terminal VS Code, kemudian jalankan:

```bash
git clone https://github.com/fanhtg03-dot/website-TI-Darul-Hasan-Padangsidempuan.git
```

Masuk ke folder proyek:

```bash
cd website-TI-Darul-Hasan-Padangsidempuan
```

### 2. Install Dependency Laravel

Jalankan:

```bash
composer install
```

### 3. Membuat File Environment

Salin file `.env.example` menjadi `.env`:

```powershell
Copy-Item .env.example .env
```

### 4. Membuat Database

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
3. Buat database baru dengan nama:

```text
sekolah
```

4. Gunakan konfigurasi database berikut pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sekolah
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Mengatur Akun Administrator

Buka file `.env`, kemudian atur:

```env
ADMIN_NAME="Administrator"
ADMIN_EMAIL=admin@darulhasan.sch.id
ADMIN_PASSWORD=ISI_PASSWORD_ADMIN
```

Ganti `ISI_PASSWORD_ADMIN` dengan password administrator yang diberikan secara pribadi oleh pengelola proyek.

**Catatan:** Password administrator tidak dibagikan melalui repository GitHub.

### 6. Membuat Application Key

Jalankan:

```bash
php artisan key:generate
```

### 7. Menjalankan Migration dan Seeder

Jalankan:

```bash
php artisan migrate --seed
```

Perintah tersebut akan membuat tabel database dan mengisi pengaturan awal sekolah serta akun administrator.

### 8. Menjalankan Website

Jalankan:

```bash
php artisan serve
```

Buka browser:

```text
http://127.0.0.1:8000
```

Halaman login administrator:

```text
http://127.0.0.1:8000/login
```

## Login Administrator

| Keterangan | Informasi |
|---|---|
| Email | admin@darulhasan.sch.id |
| Password | Diberikan secara pribadi oleh pengelola |

## Fitur Website

- Informasi profil sekolah.
- Data guru dan siswa.
- Pengumuman sekolah.
- Berita sekolah.
- Agenda sekolah.
- Prestasi sekolah.
- Kegiatan sekolah.
- Galeri sekolah.
- Penerimaan Peserta Didik Baru (PPDB).
- Dashboard administrator.
- Pengelolaan konten website.

## Catatan

- Jangan membagikan file `.env` ke GitHub.
- Setiap pengguna harus membuat database lokal sendiri.
- Setiap pengguna harus membuat `APP_KEY` sendiri.
- Gunakan password administrator yang diberikan secara pribadi.
- Jangan menjalankan `php artisan migrate:fresh` pada database yang berisi data penting karena perintah tersebut menghapus seluruh tabel.

## Repository

GitHub: https://github.com/fanhtg03-dot/website-TI-Darul-Hasan-Padangsidempuan

---

**Dikembangkan untuk Sekolah Islam Terpadu Darul Hasan Padang Sidempuan.**
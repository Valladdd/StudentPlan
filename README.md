# StudentPlan

Website pengelola aktivitas mahasiswa berbasis Laravel 12. Catat tugas, kuliah, organisasi, praktikum, dan janji temu dalam satu dashboard.

## Fitur
- Registrasi, login, logout, dan data aktivitas terpisah per akun.
- Tambah, edit, hapus, dan tandai aktivitas selesai.
- Kategori, prioritas, catatan, jadwal kegiatan, serta deadline.
- Penanda deadline terlambat atau yang jatuh dalam 48 jam.
- Pencarian, filter kategori/tanggal, dan ringkasan progres.

## Menjalankan secara lokal
Persyaratan: PHP 8.2+, Composer, serta ekstensi PDO SQLite.

```bash
php artisan migrate
php artisan serve
```

Buka `http://127.0.0.1:8000`, lalu buat akun melalui `http://127.0.0.1:8000/register`. Konfigurasi lokal menggunakan SQLite dari `.env`.

Untuk menghentikan server, tekan `Ctrl+C` pada terminal tempat `php artisan serve` berjalan. Jalankan tes dengan `php artisan test`.

## Struktur penting

```text
app/                  Logika aplikasi (controller dan model)
bootstrap/            Bootstrap Laravel
config/               Konfigurasi Laravel
database/             Migration, seeder, factory, dan SQLite
resources/views/     Halaman Blade (dashboard, login, registrasi)
routes/              Rute web dan console
 tests/               Tes fitur dan unit
docker/              Konfigurasi Apache untuk container
docs/                Panduan deployment
Dockerfile            Build image aplikasi
docker-compose.yml    Laravel + MySQL untuk server
```

## Konfigurasi deployment
Panduan untuk memasang aplikasi di server dengan Docker ada di [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).



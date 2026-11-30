# Deployment StudentPlan dengan Docker

Panduan ini untuk server Linux/VPS yang sudah memasang Docker Engine dan Docker Compose plugin.

## 1. Siapkan server

Buat server Linux yang dapat diakses dari internet. Izinkan port 22 untuk SSH dan port 8080 untuk percobaan awal. Untuk domain dengan HTTPS, siapkan port 80 dan 443.

## 2. Salin proyek

Clone repositori atau unggah folder proyek ke server, lalu masuk ke folder `studentplan`. Pastikan file `Dockerfile` dan `docker-compose.yml` ada di dalamnya.

## 3. Siapkan environment

```bash
cp .env.docker.example .env.docker
nano .env.docker
```

Atur `APP_URL`, password database, password root database, dan `APP_KEY`. Gunakan password acak yang kuat. Jangan unggah `.env.docker` ke Git.

Buat application key dari komputer yang mempunyai PHP dan Composer:

```bash
php artisan key:generate --show
```

Salin nilai `base64:...` yang ditampilkan ke `APP_KEY` di `.env.docker`.

## 4. Build dan jalankan aplikasi

```bash
docker compose --env-file .env.docker up -d --build
```

Buat tabel database:

```bash
docker compose --env-file .env.docker exec app php artisan migrate --force
```

Periksa container:

```bash
docker compose --env-file .env.docker ps
```

Buka `http://IP_SERVER:8080`, kemudian daftar akun StudentPlan.

## 5. Domain dan HTTPS

Untuk memakai domain, arahkan DNS ke IP server, atur `APP_URL` menggunakan alamat HTTPS, lalu pasang reverse proxy dan sertifikat TLS di depan aplikasi. Detailnya bergantung pada penyedia VPS dan DNS.

## Operasional

Lihat log aplikasi:

```bash
docker compose --env-file .env.docker logs -f app
```

Hentikan container tanpa menghapus data:

```bash
docker compose --env-file .env.docker down
```

Database disimpan dalam volume Docker `studentplan_mysql`. Jangan memakai opsi `-v` saat `down` kecuali memang ingin menghapus data database. Buat cadangan database secara berkala.

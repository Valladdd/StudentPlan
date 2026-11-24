# StudentPlan

Aplikasi Laravel 12 untuk membantu mahasiswa mencatat dan mengatur tugas, kuliah, organisasi, praktikum, janji temu, serta aktivitas lainnya.

## Fitur
- Registrasi, login, logout, dan dashboard terlindungi.
- Data aktivitas terpisah untuk setiap akun.
- Tambah, edit, hapus, dan tandai aktivitas selesai.
- Kategori, prioritas, catatan, waktu kegiatan, serta deadline.
- Penanda deadline yang lewat atau jatuh dalam 48 jam.
- Pencarian dan filter kategori/tanggal.
- Ringkasan progres aktivitas.

## Menjalankan di komputer lokal
1. Pastikan PHP 8.2+, Composer, dan ekstensi SQLite tersedia.
2. Dari folder proyek ini, jalankan `php artisan migrate` jika database belum dimigrasikan.
3. Jalankan `php artisan serve`.
4. Buka `http://127.0.0.1:8000` di browser.
5. Buat akun di `http://127.0.0.1:8000/register`, lalu masuk lewat halaman login.

Konfigurasi `.env` proyek ini menggunakan SQLite. Tes dapat dijalankan dengan `php artisan test`.

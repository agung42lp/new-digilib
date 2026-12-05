# DigiLib - Perpustakaan Digital (Laravel 11 + Docker)

Aplikasi perpustakaan kota berbasis web: anggota mencari dan meminjam buku fisik secara online, petugas dan admin mengelola koleksi, peminjaman, anggota, dan laporan. Proyek ini adalah pengembangan dari proyek awal `perpus-final-chatbot`; seluruh perubahan (beserta tangkapan layar sebelum dan sesudah) dijelaskan di file **Before-After-DigiLib.docx**.

## Teknologi

- PHP 8.4 dan Laravel 11
- MySQL 8.0, Nginx, phpMyAdmin
- Docker Compose
- Blade, Bootstrap 5.3, Chart.js (grafik dashboard admin)
- Chatbot asisten: Gemini / Groq / OpenRouter (opsional, bisa tanpa API key)

## Cara Menjalankan (pertama kali)

1. Ekstrak proyek lalu masuk ke foldernya.
2. File `.env` sudah disertakan (`DB_HOST=mysql`), jadi tidak perlu menyalin `.env.example`.
3. Jalankan perintah berikut satu per satu:

```bash
docker-compose up -d --build
docker-compose exec app composer install
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan storage:link
docker-compose exec app php artisan migrate:fresh --seed
docker-compose exec app php artisan books:cache-covers
docker-compose exec app php artisan optimize
```

Keterangan singkat:

- `migrate:fresh --seed` membuat ulang database dan mengisi data contoh (lihat bagian Data Contoh).
- `books:cache-covers` mengunduh sampul buku ke penyimpanan lokal supaya tetap tampil walaupun internet mati. Perintah ini butuh internet dan boleh dilewati.
- Setelah menimpa atau mengubah file, jalankan `docker-compose exec app php artisan optimize:clear` lalu muat ulang browser dengan Ctrl+F5.

## Akses Aplikasi

| URL | Keterangan |
|-----|-----------|
| http://localhost:8080 | Aplikasi DigiLib |
| http://localhost:8081 | phpMyAdmin |

Port MySQL di komputer host adalah 3307.

## Akun Demo

Semua akun memakai password `password`.

| Peran | Email | Keterangan |
|-------|-------|-----------|
| Admin | admin@perpus.com | Akses penuh: buku, kategori, anggota, laporan, persetujuan usulan |
| Petugas | petugas@perpus.com | Peminjaman, ulasan, dan mengusulkan buku |
| Petugas | sari@perpus.com | Petugas kedua |
| Anggota | budi@example.com | Akun demo: punya riwayat, ulasan, dan koleksi |

## Data Contoh

`migrate:fresh --seed` mengisi 49 buku dalam 11 kategori (dengan sampul dari Open Library), 26 anggota (3 di antaranya belum diaktifkan admin), sekitar 275 peminjaman dengan semua status (menunggu, dipinjam, terlambat, minta kembali, dikembalikan, ditolak), ulasan, usulan buku, dan koleksi anggota. Tanggal dihitung dari hari menjalankan seeder, jadi data selalu terasa baru. Seeder hanya mengisi aktivitas bila tabel peminjaman masih kosong.

## Fitur

Anggota

- Beranda dan katalog buku bergambar sampul, filter genre, pencarian, rating
- Detail buku, ulasan, koleksi pribadi
- Peminjaman online (maksimal 3 pinjaman aktif, masa pinjam 14 hari, denda Rp 2.000 per hari), pengajuan pengembalian, struk
- Profil: pinjaman aktif, riwayat, ulasan saya, edit profil dan password
- Lupa password lewat email
- Asisten chat untuk mencari buku dan menanyakan peminjaman

Petugas dan admin

- Dashboard dengan ringkasan, grafik peminjaman per bulan, dan buku terpopuler
- Persetujuan peminjaman dan pengembalian, pencatatan kondisi buku dan denda
- Pencarian cepat (buku, anggota, peminjaman) dan lonceng permintaan yang menunggu
- Petugas mengusulkan buku; admin menyetujui (buku langsung masuk koleksi) atau menolak dengan alasan; admin menambah buku langsung
- Khusus admin: kelola buku, kategori, anggota (aktivasi akun), moderasi ulasan, dan laporan (tampilan dan PDF)

## Chatbot

Chatbot untuk anggota berjalan tanpa API key dalam "mode pencarian katalog". Untuk jawaban AI, isi `GEMINI_API_KEY` (gratis) di `.env`, lalu jalankan `docker-compose exec app php artisan config:clear`. Panduan lengkap ada di [CHATBOT-SETUP.md](CHATBOT-SETUP.md). Nilai `CHATBOT_ENABLED` dan `CHATBOT_ROLES` mengatur siapa yang melihat widget.

## Email (lupa password)

`.env` memakai `MAIL_MAILER=log`, sehingga email reset password tidak benar-benar terkirim. Tautan resetnya ditulis ke `storage/logs/laravel.log`. Untuk mengirim email sungguhan, isi pengaturan SMTP di `.env`.

## Pengujian

```bash
docker-compose exec app php artisan test
```

Terdapat 57 tes otomatis (alur anggota, admin, petugas, chatbot, perintah sampul, dan data contoh).

## Perintah Berguna

```bash
docker-compose up -d                          # nyalakan
docker-compose down                           # matikan
docker-compose logs -f app                    # lihat log
docker-compose exec app bash                  # masuk ke container
docker-compose exec app php artisan migrate:fresh --seed   # reset database + data contoh
```

## Deploy ke Vercel

Proyek sudah siap untuk Vercel (butuh MySQL online). Langkah lengkap: lihat [DEPLOY-VERCEL.md](DEPLOY-VERCEL.md).

## Pemecahan Masalah

- Error izin pada storage: `docker-compose exec app chmod -R 775 storage bootstrap/cache`
- Tampilan tidak berubah setelah mengganti file: `php artisan optimize:clear`, `docker-compose restart app`, lalu Ctrl+F5
- Container tidak mau berjalan: `docker-compose down` lalu `docker-compose up -d --build`
- Build Docker sangat lambat di Windows: jalankan proyek dari dalam WSL2 (simpan folder di sistem berkas Linux)
- Grafik dan tampilan admin memakai Bootstrap dan Chart.js dari CDN, jadi butuh internet saat dibuka

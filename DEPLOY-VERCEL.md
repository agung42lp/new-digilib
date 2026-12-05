# Deploy DigiLib ke Vercel

Proyek ini sudah disiapkan untuk Vercel. Docker/lokal tetap jalan seperti biasa.
Yang perlu kamu siapkan sendiri hanya **database MySQL online** (Vercel tidak punya MySQL).

## Apa yang sudah disesuaikan

| Masalah di Vercel | Solusi di proyek |
|---|---|
| Tidak ada PHP bawaan | `vercel.json` memakai runtime komunitas `vercel-php@0.8.0` (PHP 8.4), semua request masuk `api/index.php`. `package.json` mengunci Node.js 22.x (versi yang dianjurkan runtime ini) |
| Disk read-only (hanya `/tmp` bisa ditulis) | `api/index.php` mengalihkan cache, view, dan `storage` ke `/tmp` |
| Disk tidak permanen → upload hilang | Sampul buku/avatar disimpan di tabel `media_files` (`UPLOADS_DISK=database`), disajikan lewat `/media/...` |
| Sesi/cache file tidak bertahan antar request | Sesi & cache (termasuk batas pemakaian chatbot) disimpan di MySQL |
| HTTPS lewat proxy | `trustProxies` aktif, cookie sesi `Secure` |
| MySQL online mewajibkan SSL | `DB_SSL=true` memakai bundel CA di `database/certs/cacert.pem` |
| Build npm tidak perlu | `installCommand`/`buildCommand` dikosongkan |

Nilai bawaan produksi diatur di `api/index.php`; apa pun yang kamu isi di dashboard Vercel akan menimpanya.

## Langkah 1 — Buat database MySQL online (contoh: TiDB Cloud Starter)

Vercel tidak punya MySQL, jadi butuh database online. TiDB Cloud Starter kompatibel dengan MySQL dan punya paket gratis
(per instance: 5 GiB penyimpanan dan 50 juta Request Unit per bulan; maksimal 5 instance gratis per organisasi).
Penyedia MySQL lain (Aiven, Railway, dll.) juga bisa, caranya mirip.

1. Daftar di [tidbcloud.com/signup](https://tidbcloud.com/signup) (email, Google, GitHub, atau Microsoft).
2. Di halaman **My TiDB** klik **Create Resource** > **Starter**. Biarkan **MySQL Compatible**. Isi nama instance (mis. `digilib`),
   pilih cloud provider dan region terdekat yang tersedia. Biarkan spending limit di 0 supaya tetap gratis. Klik **Create** (sekitar 30 detik).
3. Klik nama instance > **Connect** (kanan atas). Biarkan tipe **Public**.
4. Klik **Generate Password** dan **simpan passwordnya sekarang** (hanya tampil sekali).
5. Dari dialog itu salin: **Host**, **Port** (biasanya 4000), **Username**, **Database** (nama yang tertera di dialog).
   - Username Starter memakai awalan unik, bentuknya seperti `4abcDEF123.root`. **Tulis lengkap dengan awalannya.**
   - Jangan pakai tanda kutip di dalam nilai `DB_USERNAME` di Vercel.
6. Bila ada pengaturan IP access list, izinkan semua (`0.0.0.0/0`), karena IP Vercel berubah-ubah.

TiDB Cloud hanya menerima koneksi TLS dan memakai sertifikat Let's Encrypt. Bundel CA di proyek ini sudah mencakupnya,
jadi cukup `DB_SSL=true`. Setelah lama tidak dipakai, koneksi pertama bisa terasa lebih lambat (instance "tidur" saat idle).

## Langkah 2 — Isi tabel dan data contoh (sekali saja, dari komputermu)

Jalankan di folder proyek (Docker Desktop menyala). Ganti nilai huruf besar dengan data dari dialog Connect. Beri tanda kutip tunggal pada password (bash/Mac/Linux; di PowerShell Windows pakai tanda kutip ganda):

```bash
docker-compose run --rm -e APP_ENV=production -e DB_HOST=HOST -e DB_PORT=4000 -e DB_DATABASE=NAMA_DB -e DB_USERNAME=USERNAME_LENGKAP -e DB_PASSWORD='PASSWORD' -e DB_SSL=true app php artisan migrate --seed --force
```

Akun demo ikut terbuat (`admin@perpus.com`, `petugas@perpus.com`, `budi@example.com`, semua password `password`).
**Ganti password admin dan petugas setelah login pertama**, karena situsmu publik.

Mengulang dari nol (MENGHAPUS semua data): ganti `migrate --seed` dengan `migrate:fresh --seed`.

## Langkah 3 — Upload ke GitHub dan import ke Vercel

1. Push proyek ke repositori GitHub (file `.env` tidak ikut karena sudah di `.gitignore`).
2. Di [vercel.com/new](https://vercel.com/new) pilih repositori itu. **Framework Preset: Other.** Biarkan Build/Install Command (sudah diatur di `vercel.json`).
3. Buka **Environment Variables**, tempel isi `.env.vercel.example` dan isi nilainya. Yang wajib: `APP_KEY` dan `DB_*`.
   Buat `APP_KEY` dengan: `docker-compose run --rm app php artisan key:generate --show`
4. Klik **Deploy**.

Alternatif tanpa GitHub: `npm i -g vercel`, lalu `vercel --prod` di folder proyek (file di `.vercelignore` tidak diunggah).

## Langkah 4 — Cek

Buka URL `https://nama-projek.vercel.app`, login sebagai admin, coba tambah buku dengan sampul, buka laporan PDF, dan tanya chatbot.

## Update aplikasi

Push ke GitHub, Vercel deploy otomatis. Bila ada migrasi baru, jalankan perintah Langkah 2 **tanpa** `--seed`.

## Pemecahan masalah

| Gejala | Penyebab / solusi |
|---|---|
| 500 di semua halaman | Lihat Vercel > Deployments > **Runtime Logs**. Sementara waktu set `APP_DEBUG=true`, kembalikan ke `false` setelah ketemu |
| "No application encryption key" | `APP_KEY` belum diisi |
| Gagal konek DB / SSL | Cek host, port, user, password; pastikan `DB_SSL=true`; izinkan semua IP di penyedia DB |
| "Unknown collation utf8mb4_0900_ai_ci" | Set `DB_COLLATION=utf8mb4_unicode_ci` di Vercel **dan** di perintah Langkah 2 (`-e DB_COLLATION=...`), lalu migrasi ulang |
| Chatbot lambat / timeout | Set `CHATBOT_TIMEOUT=12`. Tanpa API key chatbot otomatis memakai pencarian katalog |
| Email lupa password tidak terkirim | Bawaannya hanya ditulis ke log. Isi `MAIL_MAILER=smtp` dan data SMTP |
| Sampul unggahan tidak muncul | Pastikan migrasi sudah jalan (tabel `media_files`) dan ukuran gambar ≤ 2 MB |
| Build gagal menyebut runtime/Node.js | Buka Vercel > Settings > General > **Node.js Version**, pilih **22.x**, lalu Redeploy |
| Deploy gagal "function size" | Ukuran fungsi maks. 250 MB; jangan unggah folder `vendor` lokal (sudah dikecualikan `.vercelignore`) |

## Batasan di Vercel

- Gambar unggahan disimpan di database (cukup untuk tugas/demo; untuk ribuan gambar pakai object storage seperti S3/R2).
- Fungsi berjalan paling lama 60 detik per request (cukup untuk chatbot).
- Tidak ada scheduler/queue worker; antrean memakai mode `sync`.

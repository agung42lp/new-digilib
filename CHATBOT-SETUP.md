# Chatbot Perpustakaan (AI, gratis)

Widget chat melayang di pojok kanan-bawah untuk **customer (role `user`)**.
Versi admin/petugas sudah ada tapi **mati** — nyalain cukup lewat `.env`.

## Pasang
1. Ekstrak zip ini **menimpa root project** (folder yang ada `artisan`).
   Satu-satunya file lama yang berubah: `bootstrap/providers.php`
   (kalau file itu sudah kamu ubah sendiri, cukup tambah satu baris:
   `App\Providers\ChatbotServiceProvider::class,`).
2. Tambahkan ke `.env` (contoh lengkap di bagian bawah).
3. Jalankan (Docker):
   ```
   docker compose exec app php artisan migrate
   docker compose exec app php artisan config:clear
   ```
   Tanpa Docker: `php artisan migrate && php artisan config:clear`.

Tanpa API key pun chatbot tetap jalan dalam **mode pencarian katalog** (tanpa AI),
jadi aman dipasang dulu lalu key menyusul.

## API key gratis (JANGAN aktifkan billing)
- Gemini: https://aistudio.google.com/apikey  → `GEMINI_API_KEY`
- Groq (cadangan cepat): https://console.groq.com/keys → `GROQ_API_KEY`
- OpenRouter (cadangan ke-3, opsional): `OPENROUTER_API_KEY`

Langganan Google AI Plus/Pro tidak menambah kuota API — pakai key free tier biasa.
Nama model & batas gratis bisa berubah: cek di AI Studio, lalu ubah `GEMINI_MODEL` bila perlu.

## Saklar nyala/mati (ubah `.env` → `php artisan config:clear`)
| Mau | Setting |
|---|---|
| Hanya customer (default) | `CHATBOT_ENABLED=true` `CHATBOT_ROLES=user` |
| Nyalakan juga admin & petugas | `CHATBOT_ROLES=user,admin,petugas` |
| Matikan total (widget + endpoint hilang) | `CHATBOT_ENABLED=false` |

## Blok `.env`
```
CHATBOT_ENABLED=true
CHATBOT_ROLES=user
CHATBOT_PROVIDERS=gemini,groq,openrouter
GEMINI_API_KEY=
GEMINI_MODEL=gemini-2.5-flash-lite
GROQ_API_KEY=
GROQ_MODEL=llama-3.3-70b-versatile
OPENROUTER_API_KEY=
OPENROUTER_MODEL=meta-llama/llama-3.3-70b-instruct:free
CHATBOT_PER_MINUTE=8
CHATBOT_PER_DAY=60
```

## Cara kerja singkat
- Widget disisipkan otomatis ke halaman `user.*` oleh middleware (tanpa edit view),
  jadi redesain UI tidak merusaknya. Halaman cetak (bukti pinjam/kembali) dikecualikan.
- Model AI memanggil "alat" di `app/Services/Chatbot/ChatTools.php` (cari buku, detail,
  rekomendasi, pinjaman saya, aturan, ulasan). Model tidak pernah memegang SQL, dan
  `user_id` selalu dari sesi login.
- Provider dicoba berurutan; kena limit/error → pindah ke berikutnya; semua gagal →
  mode pencarian katalog biasa.
- Nama/email/telepon user tidak dikirim ke provider. Nama peminjam di fitur staf disamarkan.
- Free tier Gemini boleh dipakai Google untuk memperbaiki produknya — jangan kirim data sensitif.

## Tes
```
DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test --filter=ChatbotTest
```
(Wajib SQLite memori supaya database MySQL asli tidak ter-reset; tes menolak jalan kalau tidak.)

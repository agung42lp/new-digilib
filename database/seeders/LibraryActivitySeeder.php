<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookProposal;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Mengisi aktivitas perpustakaan supaya aplikasi terlihat sudah dipakai:
 * anggota, riwayat peminjaman (semua status), ulasan, usulan buku, dan koleksi.
 *
 *   php artisan migrate:fresh --seed          (dipanggil otomatis dari DatabaseSeeder)
 *   php artisan db:seed --class=LibraryActivitySeeder   (hanya bila tabel peminjaman masih kosong)
 *
 * Semua tanggal dihitung dari hari ini, jadi data selalu terasa "baru".
 * Hasilnya tetap sama setiap dijalankan (mt_srand), dan mengikuti aturan aplikasi:
 * maksimal 3 pinjaman aktif per anggota, ulasan hanya untuk pinjaman yang sudah
 * dikembalikan, denda Rp 2.000 per hari, dan borrowed_count = jumlah pinjaman nyata.
 */
class LibraryActivitySeeder extends Seeder
{
    private const MEMBERS = [
        ['Dinda Saraswati', 'dinda', 'Bogor'],     ['Rizky Aditya', 'rizky', 'Bogor'],
        ['Nadia Pramesti', 'nadia', 'Depok'],      ['Muhammad Haris', 'haris', 'Bogor'],
        ['Fajar Nugroho', 'fajar', 'Jakarta'],     ['Siti Rahayu', 'siti', 'Bogor'],
        ['Arya Wicaksono', 'arya', 'Bekasi'],      ['Lisa Kurniawan', 'lisa', 'Bogor'],
        ['Dewi Puspaningrum', 'dewi', 'Tangerang'], ['Rafi Maulana', 'rafi', 'Depok'],
        ['Putri Anggraini', 'putri', 'Bogor'],     ['Galih Prasetyo', 'galih', 'Bogor'],
        ['Anisa Fitriani', 'anisa', 'Jakarta'],    ['Bagas Pratama', 'bagas', 'Bogor'],
        ['Citra Lestari', 'citra', 'Bogor'],       ['Eko Hartono', 'eko', 'Cibinong'],
        ['Farah Nabila', 'farah', 'Bogor'],        ['Ilham Ramadhan', 'ilham', 'Depok'],
        ['Jasmine Putri', 'jasmine', 'Bogor'],     ['Kevin Santoso', 'kevin', 'Jakarta'],
        ['Maya Octaviani', 'maya', 'Bogor'],       ['Naufal Hakim', 'naufal', 'Bekasi'],
    ];

    /** Pendaftar baru yang belum diaktifkan admin. */
    private const PENDING_MEMBERS = [
        ['Oscar Wijaya', 'oscar', 'Bogor'],
        ['Qori Amalia', 'qori', 'Bogor'],
        ['Tegar Saputra', 'tegar', 'Depok'],
    ];

    private const USER_NOTES = [
        null, null, null, null,
        'Saya ambil sepulang sekolah ya.',
        'Untuk bahan tugas semester ini.',
        'Sabtu pagi saya ambil.',
        'Untuk dibaca selama libur panjang.',
    ];

    private const REVIEWS = [
        'sastra-indonesia' => [
            'Bahasanya mengalir dan bikin susah berhenti baca. Cocok untuk yang mau mulai membaca sastra Indonesia.',
            'Ceritanya hidup dan tokohnya terasa dekat. Selesai dalam tiga hari karena penasaran terus.',
            'Setelah membaca ini jadi ingin lanjut ke karya penulis Indonesia lainnya.',
            'Latar dan suasananya terasa sekali. Layak dibaca ulang.',
            'Direkomendasikan guru bahasa Indonesia dan memang sebagus itu.',
        ],
        'sejarah' => [
            'Penjelasannya runtut dan enak diikuti, bikin melihat sejarah dari sudut pandang baru.',
            'Tebal, tapi setiap bab selalu ada hal baru yang bikin penasaran.',
            'Sangat membantu untuk tugas sekolah. Referensinya jelas dan bahasanya tidak kaku.',
            'Awalnya kira bakal membosankan, ternyata malah susah berhenti membaca.',
            'Membantu memahami kenapa dunia hari ini bisa seperti sekarang.',
        ],
        'sains' => [
            'Konsep yang rumit dijelaskan dengan sederhana. Cocok untuk pemula.',
            'Bikin makin penasaran dengan sains. Contoh-contohnya mudah dibayangkan.',
            'Isinya padat tapi tidak menggurui. Sangat membantu untuk belajar mandiri.',
            'Dibaca pelan-pelan, setiap bab selalu ada hal yang bikin berpikir.',
            'Banyak contoh yang gampang dipahami dan bisa langsung dipraktikkan.',
        ],
        'self-help' => [
            'Praktis dan langsung bisa dicoba. Seminggu setelah membaca, kebiasaan harian mulai berubah.',
            'Isinya ringan tapi mengena. Banyak catatan yang saya tandai.',
            'Cocok dibaca satu bab sehari lalu langsung dipraktikkan.',
            'Bikin lebih disiplin mengatur waktu. Recommended.',
            'Saya pinjam lagi untuk teman yang sedang butuh dorongan semangat.',
        ],
        'fiksi-ilmiah' => [
            'Dunia ceritanya detail sekali dan membuat imajinasi terus jalan.',
            'Idenya liar tapi masuk akal. Susah ditaruh sebelum tamat.',
            'Klasik yang memang pantas jadi klasik. Masih relevan sampai sekarang.',
            'Bacaan seru untuk akhir pekan, alurnya terus bergerak.',
            'Setelah halaman terakhir jadi banyak berpikir soal masa depan teknologi.',
        ],
        'filsafat' => [
            'Berat di awal, tapi pelan-pelan jadi enak. Banyak kalimat yang pantas dicatat.',
            'Cara berpikir yang ditawarkan menenangkan dan membuka wawasan.',
            'Bukunya membuat lebih tenang menghadapi masalah sehari-hari.',
            'Butuh fokus saat membaca, tapi hasilnya sepadan.',
            'Cocok untuk yang suka merenung. Beberapa bab saya baca ulang.',
        ],
        'agama' => [
            'Bahasannya tenang dan runtut, enak dipahami pembaca umum.',
            'Menambah wawasan dengan cara yang santun dan tidak menggurui.',
            'Referensinya jelas dan penyampaiannya mudah diikuti.',
            'Cocok untuk bahan diskusi dan belajar bersama.',
            'Bacaan yang menenangkan dan memberi sudut pandang baru.',
        ],
        'hukum' => [
            'Bahasannya berbobot, bikin berita sehari-hari terlihat dengan sudut pandang baru.',
            'Argumennya runtut dan banyak contoh nyata. Bagus untuk bahan diskusi kelas.',
            'Awalnya terasa berat, tapi setelah beberapa bab jadi paham alurnya.',
            'Cocok untuk yang ingin paham cara kerja negara dan kekuasaan.',
            'Banyak hal baru yang saya dapat, terutama soal politik dan ekonomi.',
        ],
        'novel' => [
            'Ceritanya bikin penasaran dari bab pertama, tidak terasa sudah tamat.',
            'Cocok untuk semua umur. Ceritanya hangat dan mudah diikuti.',
            'Klasik yang tidak lekang waktu. Senang akhirnya bisa membacanya.',
            'Alurnya enak dan karakternya kuat. Pasti saya baca lagi.',
            'Awalnya dipinjam karena ajakan teman, malah jadi buku favorit.',
        ],
        'biografi' => [
            'Perjalanan hidupnya menginspirasi dan ditulis dengan sangat manusiawi.',
            'Banyak pelajaran tentang ketekunan dan keberanian mengambil keputusan.',
            'Mengalir seperti membaca cerita, padahal isinya kisah nyata.',
            'Bikin termotivasi untuk tidak mudah menyerah.',
            'Kisah yang menyentuh dan tidak terasa menggurui.',
        ],
        'komik-manga' => [
            'Gambarnya keren dan ceritanya seru dari volume pertama.',
            'Sekali baca langsung ingin lanjut ke volume berikutnya.',
            'Dibaca cepat tapi kesannya lama. Bagus untuk selingan belajar.',
            'Seru sekali, sampai antre dengan teman untuk gantian pinjam.',
            'Kualitas cetaknya bagus dan terjemahannya enak dibaca.',
        ],
    ];

    private const REVIEWS_SHORT = [
        'Bagus, recommended!', 'Sesuai harapan.', 'Bukunya masih bagus dan bersih.', 'Seru, tidak menyesal pinjam.',
    ];

    private const REVIEWS_MIXED = [
        'Isinya bagus, tapi cukup berat untuk saya. Perlu waktu ekstra untuk menamatkannya.',
        'Ceritanya lumayan, hanya saja temponya terasa lambat di bagian tengah.',
        'Bukunya sedikit lecek, tapi isinya tetap layak dibaca.',
        'Kurang cocok dengan selera saya, tapi mungkin cocok untuk pembaca lain.',
    ];

    private const REJECT_NOTES = [
        'Stok buku sedang kosong. Silakan ajukan kembali setelah ada yang dikembalikan.',
        'Buku ini sudah dipesan anggota lain lebih dulu. Silakan pilih tanggal ambil yang berbeda.',
        'Tanggal pengambilan di luar jam layanan perpustakaan. Mohon ajukan ulang.',
    ];

    /** @var array<int, int[]> user_id => book_id pinjaman yang belum selesai */
    private array $open = [];

    /** @var array<string, bool> pasangan "user-book" yang sudah dipakai di riwayat */
    private array $pairs = [];

    /** @var array<int, array> */
    private array $drafts = [];

    public function run(): void
    {
        if (Borrowing::exists()) {
            $this->say('Data aktivitas sudah ada, dilewati. Pakai "php artisan migrate:fresh --seed" untuk mengisi ulang dari nol.');
            return;
        }

        $admin   = User::where('role', 'admin')->first();
        $staff   = User::where('role', 'petugas')->get();
        $books   = Book::with('category')->get();
        $budi    = User::where('email', 'budi@example.com')->first();

        if (! $admin || $staff->isEmpty() || $books->isEmpty()) {
            $this->say('Akun admin/petugas atau buku belum ada. Jalankan "php artisan db:seed" (DatabaseSeeder) dulu.');
            return;
        }

        mt_srand(20261130);
        $today = Carbon::today();
        $hash  = Hash::make('password');

        // ── 1. Staf dan anggota ───────────────────────────────────────────
        $this->touch($admin, $today->copy()->subDays(345));
        foreach ($staff as $s) {
            $this->touch($s, $today->copy()->subDays(345));
        }
        $sari = User::firstOrNew(['email' => 'sari@perpus.com']);
        if (! $sari->exists) {
            $sari->fill([
                'name' => 'Sari Wulandari', 'username' => 'sari', 'password' => $hash,
                'role' => 'petugas', 'city' => 'Bogor', 'phone' => '08134567890', 'is_active' => true,
            ]);
            $sari->forceFill(['created_at' => $today->copy()->subDays(300), 'updated_at' => $today->copy()->subDays(300)])->save();
            $staff->push($sari);
        }

        $members = [];
        foreach (self::MEMBERS as $i => [$name, $username, $city]) {
            $members[] = $this->member($name, $username, $city, true, 330 - $i * 12, $hash);
        }
        foreach (self::PENDING_MEMBERS as $i => [$name, $username, $city]) {
            $this->member($name, $username, $city, false, 1 + $i, $hash);
        }
        if ($budi) {
            $this->touch($budi, $today->copy()->subDays(160));
        }

        // lama keanggotaan (hari) dipakai agar tidak ada pinjaman sebelum akun dibuat
        $age = [];
        foreach ($members as $m) {
            $age[$m->id] = (int) $m->created_at->diffInDays($today);
        }
        $bookW = [];
        foreach ($books as $i => $b) {
            $bookW[$i] = max(1, (int) $b->borrowed_count) + 6;   // populer lebih sering dipinjam
        }
        $memberW = [];
        foreach ($members as $i => $m) {
            $memberW[$i] = $i < 6 ? 4 : ($i < 14 ? 2 : 1);
        }

        // ── 2. Peminjaman ─────────────────────────────────────────────────
        // 2a. Budi (akun demo): riwayat rapi, 1 pinjaman aktif, ada yang belum diulas.
        if ($budi) {
            $this->budiStory($budi, $books, $today);
        }

        // 2b. Riwayat selesai (sebagian terlambat, sebagian rusak ringan)
        for ($n = 0; $n < 240; $n++) {
            $u = $members[$this->weighted($memberW)];
            $b = null;
            for ($try = 0; $try < 20; $try++) {
                $cand = $books[$this->weighted($bookW)];
                if (! isset($this->pairs[$u->id . '-' . $cand->id])) { $b = $cand; break; }
            }
            if (! $b) continue;
            $this->pairs[$u->id . '-' . $b->id] = true;

            $d = 16 + (int) floor(300 * ((mt_rand() / mt_getrandmax()) ** 1.4));
            $d = max(16, min($d, $age[$u->id] - 1));
            $roll = mt_rand(1, 100);
            $off  = $roll <= 70 ? mt_rand(4, 14) : ($roll <= 94 ? mt_rand(15, 22) : mt_rand(23, 32));
            $off  = min($off, $d - 1);
            $this->returned($u, $b, $today->copy()->subDays($d), $off, null, null, true);
        }

        // Buku yang belum pernah muncul di riwayat dapat satu pinjaman selesai
        $seen = [];
        foreach ($this->drafts as $dr) { $seen[$dr['book']->id] = true; }
        foreach ($books as $b) {
            if (isset($seen[$b->id])) continue;
            $u = $members[$this->weighted($memberW)];
            if (isset($this->pairs[$u->id . '-' . $b->id])) continue;
            $this->pairs[$u->id . '-' . $b->id] = true;
            $d = max(16, min(mt_rand(20, 120), $age[$u->id] - 1));
            $this->returned($u, $b, $today->copy()->subDays($d), min(mt_rand(5, 14), $d - 1), null, null, true);
        }

        // 2c. Yang sedang berjalan hari ini: jatuh tempo, terlambat, minta kembali
        $zero  = $books->filter(fn ($b) => $b->stock < 1)->values();
        $slots = array_merge(
            array_fill(0, 4, 'overdue'),
            array_fill(0, 11, 'active'),
            array_fill(0, 3, 'returning'),
        );
        foreach ($slots as $k => $type) {
            $b = $zero[$k] ?? $books[$this->weighted($bookW)];     // buku stok 0 pasti sedang dipinjam
            $u = $this->openMember($members, $memberW, $b);
            if (! $u) continue;
            $d = match ($type) {
                'overdue'   => mt_rand(18, 27),
                'active'    => mt_rand(1, 12),
                'returning' => mt_rand(7, 13),
            };
            $status = $type === 'returning' ? 'returning' : 'approved';
            $this->openLoan($u, $b, $today->copy()->subDays($d), $status);
        }

        // 2d. Menunggu persetujuan (borrow_date hari ini/besok; stok harus ada)
        $stocked = $books->filter(fn ($b) => $b->stock >= 1)->values();
        for ($k = 0; $k < 6; $k++) {
            $b = $stocked[mt_rand(0, $stocked->count() - 1)];
            $u = $this->openMember($members, $memberW, $b, 2);
            if (! $u) continue;
            $this->openLoan($u, $b, $today->copy()->addDays($k < 4 ? 0 : 1), 'pending');
        }

        // 2e. Ditolak
        for ($k = 0; $k < 3; $k++) {
            $b = $zero[$k] ?? $books[$this->weighted($bookW)];
            $u = $members[$this->weighted($memberW)];
            $this->draft($u, $b, $today->copy()->subDays(mt_rand(2, 20)), 'rejected', [
                'admin_note' => self::REJECT_NOTES[$k % count(self::REJECT_NOTES)],
            ]);
        }

        $this->flush();

        // ── 3. Angka buku ikut data nyata ─────────────────────────────────
        $counts = Borrowing::whereIn('status', ['approved', 'returning', 'returned'])
            ->selectRaw('book_id, COUNT(*) as c')->groupBy('book_id')->pluck('c', 'book_id');
        foreach ($books as $b) {
            DB::table('books')->where('id', $b->id)->update(['borrowed_count' => (int) ($counts[$b->id] ?? 0)]);
        }

        // ── 4. Usulan buku & koleksi ──────────────────────────────────────
        $this->proposals($staff, $admin, $today);
        $this->collections($members, $budi, $books, $bookW, $today);

        $this->say(sprintf(
            'Data contoh siap: %d anggota, %d peminjaman, %d ulasan, %d usulan, %d koleksi.',
            User::where('role', 'user')->count(), Borrowing::count(), Review::count(),
            BookProposal::count(), Collection::count()
        ));
    }

    // ───────────────────────────── orang ─────────────────────────────────

    private function member(string $name, string $username, string $city, bool $active, int $daysAgo, string $hash): User
    {
        $at = Carbon::today()->subDays($daysAgo)->setTime(mt_rand(8, 17), mt_rand(0, 59));
        $u  = new User([
            'name' => $name, 'username' => $username, 'email' => $username . '@example.com',
            'password' => $hash, 'role' => 'user', 'city' => $city,
            'phone' => '0812' . str_pad((string) mt_rand(0, 9999999), 7, '0', STR_PAD_LEFT),
            'is_active' => $active,
        ]);
        $u->forceFill(['created_at' => $at, 'updated_at' => $at])->save();
        return $u;
    }

    private function touch(User $u, Carbon $at): void
    {
        DB::table('users')->where('id', $u->id)->update(['created_at' => $at, 'updated_at' => $at]);
        $u->created_at = $at;
    }

    // ─────────────────────────── peminjaman ──────────────────────────────

    private function budiStory(User $budi, $books, Carbon $today): void
    {
        $find = fn (string $t) => $books->firstWhere('title', $t);

        // judul, hari lalu pinjam, hari ke berapa dikembalikan, bintang (null = belum diulas)
        $history = [
            ['Laskar Pelangi', 98, 12, 5], ['Sapiens: A Brief History of Humankind', 81, 13, 4],
            ['Clean Code', 64, 16, 5],     ['Dune', 47, 11, 5],
            ['Meditations', 33, 14, 4],    ['The Little Prince', 19, 9, null],
        ];
        foreach ($history as [$title, $d, $off, $rating]) {
            if ($b = $find($title)) {
                $this->pairs[$budi->id . '-' . $b->id] = true;
                $this->returned($budi, $b, $today->copy()->subDays($d), $off, $rating, $rating === null, false);
            }
        }
        if ($b = $find('Atomic Habits')) {
            $this->openLoan($budi, $b, $today->copy()->subDays(8), 'approved');
        }
        $zero = $books->first(fn ($x) => $x->stock < 1 && $x->title !== 'Atomic Habits');
        if ($zero) {
            $this->draft($budi, $zero, $today->copy()->subDays(24), 'rejected', ['admin_note' => self::REJECT_NOTES[0]]);
        }
    }

    /** Pinjaman yang sudah dikembalikan (dengan kemungkinan ulasan). */
    private function returned(User $u, Book $b, Carbon $borrow, int $off, ?int $rating, ?bool $noReview, bool $random): void
    {
        $actual = $borrow->copy()->addDays($off);
        $late   = max(0, $off - 14);
        $roll   = mt_rand(1, 100);
        $cond   = ! $random ? 'normal' : ($roll <= 90 ? 'normal' : ($roll <= 98 ? 'rusak_ringan' : 'rusak_berat'));
        $note   = match ($cond) {
            'rusak_ringan' => 'Sampul bagian bawah sedikit terlipat.',
            'rusak_berat'  => 'Beberapa halaman terlepas, buku perlu dijilid ulang.',
            default        => null,
        };

        $review = null;
        if ($noReview !== true && ($rating !== null || mt_rand(1, 100) <= 68)) {
            $review = $this->makeReview($b, $rating, $actual);
        }

        $this->draft($u, $b, $borrow, 'returned', [
            'actual' => $actual, 'fine' => $late * 2000, 'condition' => $cond,
            'admin_note' => $note, 'review' => $review,
        ]);
    }

    /** Pinjaman yang belum selesai: pending, approved (termasuk terlambat), returning. */
    private function openLoan(User $u, Book $b, Carbon $borrow, string $status): void
    {
        $this->open[$u->id][] = $b->id;
        $this->draft($u, $b, $borrow, $status, [
            'admin_note' => $status === 'approved' && mt_rand(1, 100) <= 30 ? 'Silakan diambil di loket sirkulasi.' : null,
        ]);
    }

    private function openMember(array $members, array $weights, Book $b, int $maxOpen = 3): ?User
    {
        for ($try = 0; $try < 60; $try++) {
            $u    = $members[$this->weighted($weights)];
            $mine = $this->open[$u->id] ?? [];
            if (count($mine) < $maxOpen && ! in_array($b->id, $mine, true)) {
                return $u;
            }
        }
        return null;
    }

    private function draft(User $u, Book $b, Carbon $borrow, string $status, array $extra = []): void
    {
        $hour = $borrow->copy()->setTime(mt_rand(8, 15), mt_rand(0, 59));
        $created = $status === 'pending'
            ? Carbon::now()->subMinutes(mt_rand(8, 420))      // baru masuk hari ini
            : ($hour->isFuture() ? Carbon::now()->subHours(2) : $hour);
        $end = $extra['actual'] ?? null;

        $this->drafts[] = [
            'created' => $created,
            'updated' => $end ? $end->copy()->setTime(mt_rand(9, 16), mt_rand(0, 59)) : $created,
            'user' => $u, 'book' => $b, 'borrow' => $borrow, 'status' => $status,
            'actual' => $end, 'fine' => $extra['fine'] ?? 0, 'condition' => $extra['condition'] ?? 'normal',
            'admin_note' => $extra['admin_note'] ?? null, 'review' => $extra['review'] ?? null,
        ];
    }

    /** Tulis ke database berurutan menurut waktu supaya id dan "terbaru" konsisten. */
    private function flush(): void
    {
        usort($this->drafts, fn ($a, $b) => $a['created'] <=> $b['created']);

        foreach ($this->drafts as $d) {
            $loan = Borrowing::forceCreate([
                'user_id' => $d['user']->id, 'book_id' => $d['book']->id,
                'borrow_date' => $d['borrow'], 'return_date' => $d['borrow']->copy()->addDays(14),
                'actual_return_date' => $d['actual'], 'condition' => $d['condition'],
                'status' => $d['status'], 'fine_amount' => $d['fine'],
                'admin_note' => $d['admin_note'],
                'user_note' => in_array($d['status'], ['pending', 'approved'], true)
                    ? self::USER_NOTES[mt_rand(0, count(self::USER_NOTES) - 1)] : null,
                'created_at' => $d['created'], 'updated_at' => $d['updated'],
            ]);

            if ($d['review']) {
                $r = $d['review'];
                Review::forceCreate([
                    'borrowing_id' => $loan->id, 'user_id' => $d['user']->id, 'book_id' => $d['book']->id,
                    'rating' => $r['rating'], 'comment' => $r['comment'],
                    'created_at' => $r['at'], 'updated_at' => $r['at'],
                ]);
            }
        }
        $this->drafts = [];
    }

    // ───────────────────────────── ulasan ────────────────────────────────

    private function makeReview(Book $b, ?int $rating, Carbon $returnedAt): array
    {
        if ($rating === null) {
            $roll   = mt_rand(1, 100);
            $rating = $roll <= 50 ? 5 : ($roll <= 86 ? 4 : 3);   // tanpa bintang 1-2 supaya rata-rata buku wajar
        }

        $comment = null;
        if ($rating >= 4) {
            if (mt_rand(1, 100) <= 82) {
                $pool    = self::REVIEWS[$b->category->slug ?? ''] ?? self::REVIEWS['novel'];
                $comment = mt_rand(1, 100) <= 12
                    ? self::REVIEWS_SHORT[mt_rand(0, count(self::REVIEWS_SHORT) - 1)]
                    : $pool[mt_rand(0, count($pool) - 1)];
            }
        } elseif (mt_rand(1, 100) <= 70) {
            $comment = self::REVIEWS_MIXED[mt_rand(0, count(self::REVIEWS_MIXED) - 1)];
        }

        $at = $returnedAt->copy()->addDays(mt_rand(0, 3))->setTime(mt_rand(10, 21), mt_rand(0, 59));
        return ['rating' => $rating, 'comment' => $comment, 'at' => $at->isFuture() ? Carbon::now()->subHour() : $at];
    }

    // ─────────────────────────── usulan & koleksi ────────────────────────

    private function proposals($staff, User $admin, Carbon $today): void
    {
        $cat = fn (string $slug) => Category::where('slug', $slug)->value('id');
        $by  = fn (int $i) => $staff[$i % $staff->count()];

        $pending = [
            ['Filosofi Teras', 'Henry Manampiring', 'Penerbit Buku Kompas', 2018, 'filsafat',
                'Pengantar filsafat Stoa yang ditulis ringan untuk pembaca masa kini.',
                'Banyak anggota menanyakan buku pengantar filsafat berbahasa Indonesia yang mudah dipahami.', 3],
            ['Educated', 'Tara Westover', 'Random House', 2018, 'biografi',
                'Memoar tentang perjalanan seorang anak dari keluarga terpencil menuju pendidikan formal.',
                'Sering dicari anggota remaja untuk klub buku, dan belum ada di koleksi kita.', 5],
            ['Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia Pustaka Utama', 2009, 'sastra-indonesia',
                'Novel tentang enam santri dan mimpi-mimpi mereka.',
                'Permintaan dari anggota pelajar cukup tinggi, dan buku ini sering kosong di perpustakaan lain.', 8],
            ['The Psychology of Money', 'Morgan Housel', 'Harriman House', 2020, 'self-help',
                'Kumpulan cerita pendek tentang cara manusia berpikir dan berperilaku soal uang.',
                'Topik literasi keuangan banyak dicari anggota muda.', 1],
        ];
        foreach ($pending as $i => [$title, $author, $pub, $year, $slug, $syn, $reason, $ago]) {
            $at = $today->copy()->subDays($ago)->setTime(10, 20 + $i);
            BookProposal::forceCreate([
                'user_id' => $by($i)->id, 'category_id' => $cat($slug), 'title' => $title, 'author' => $author,
                'publisher' => $pub, 'publish_year' => $year, 'synopsis' => $syn, 'reason' => $reason,
                'status' => 'pending', 'created_at' => $at, 'updated_at' => $at,
            ]);
        }

        // Usulan yang disetujui: judulnya memang sudah masuk katalog
        foreach ([['Prisoners of Geography', 74, 'Disetujui. Stok awal 3 eksemplar.'], ['Maus: A Survivor\'s Tale', 52, 'Disetujui, cocok untuk koleksi remaja.']] as $i => [$title, $ago, $note]) {
            $b = Book::where('title', $title)->first();
            if (! $b) continue;
            $at = $today->copy()->subDays($ago)->setTime(9, 40);
            BookProposal::forceCreate([
                'user_id' => $by($i + 1)->id, 'category_id' => $b->category_id, 'title' => $b->title,
                'author' => $b->author, 'publisher' => $b->publisher,
                'publish_year' => $b->publish_date ? Carbon::parse($b->publish_date)->year : null,
                'synopsis' => $b->synopsis, 'reason' => 'Sering ditanyakan anggota dan relevan dengan koleksi yang sudah ada.',
                'status' => 'approved', 'reviewed_by' => $admin->id, 'admin_note' => $note,
                'reviewed_at' => $at->copy()->addDays(2), 'created_at' => $at, 'updated_at' => $at->copy()->addDays(2),
            ]);
        }

        $at = $today->copy()->subDays(33)->setTime(13, 5);
        BookProposal::forceCreate([
            'user_id' => $by(0)->id, 'category_id' => null, 'title' => 'Kumpulan Soal UN 2018',
            'author' => 'Tim Penyusun', 'publisher' => 'Penerbit Edukasi', 'publish_year' => 2018,
            'reason' => 'Diminta beberapa siswa untuk bahan latihan.',
            'status' => 'rejected', 'reviewed_by' => $admin->id,
            'admin_note' => 'Kurikulum sudah berganti sehingga isinya tidak relevan lagi. Mohon ajukan buku referensi yang lebih baru.',
            'reviewed_at' => $at->copy()->addDay(), 'created_at' => $at, 'updated_at' => $at->copy()->addDay(),
        ]);
    }

    private function collections(array $members, ?User $budi, $books, array $bookW, Carbon $today): void
    {
        $save = function (User $u, Book $b, int $daysAgo) use ($today) {
            $at = $today->copy()->subDays($daysAgo)->setTime(mt_rand(8, 21), mt_rand(0, 59));
            Collection::forceCreate(['user_id' => $u->id, 'book_id' => $b->id, 'created_at' => $at, 'updated_at' => $at]);
        };

        if ($budi) {
            foreach (['The Hobbit', 'Foundation', 'Steve Jobs', "Man's Search for Meaning", 'Naruto, Vol. 1', 'Long Walk to Freedom'] as $k => $t) {
                if ($b = $books->firstWhere('title', $t)) $save($budi, $b, 3 + $k * 4);
            }
        }
        foreach ($members as $u) {
            $picked = [];
            for ($n = mt_rand(2, 6); $n > 0; $n--) {
                $b = $books[$this->weighted($bookW)];
                if (isset($picked[$b->id])) continue;
                $picked[$b->id] = true;
                $save($u, $b, mt_rand(1, 60));
            }
        }
    }

    // ───────────────────────────── util ──────────────────────────────────

    private function weighted(array $weights): int|string
    {
        $r = mt_rand() / mt_getrandmax() * array_sum($weights);
        foreach ($weights as $k => $w) {
            $r -= $w;
            if ($r <= 0) return $k;
        }
        return array_key_last($weights);
    }

    private function say(string $msg): void
    {
        if ($this->command) {
            $this->command->info($msg);
        }
    }
}

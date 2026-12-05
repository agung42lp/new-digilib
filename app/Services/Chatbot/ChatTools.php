<?php

namespace App\Services\Chatbot;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Review;
use App\Models\User;
use App\Support\Chatbot;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Daftar "alat" yang boleh dipanggil model. Model TIDAK pernah memegang SQL:
 * semua query ditulis di sini, dan identitas user selalu diambil dari sesi login
 * (bukan dari argumen yang dikirim model).
 */
class ChatTools
{
    /** Kartu buku untuk ditampilkan di UI (dari pencarian/rekomendasi terakhir). */
    protected array $cards = [];

    public function cards(): array
    {
        return array_slice(array_values($this->cards), 0, 5);
    }

    // ───────────────────────────── definisi ─────────────────────────────

    public function definitions(User $user): array
    {
        $tools = [
            $this->def('search_books',
                'Cari buku di katalog berdasarkan judul, penulis, penerbit, ISBN, sinopsis, atau kategori. Pakai ini untuk semua pertanyaan "ada buku ...?".',
                [
                    'query'          => ['type' => 'string', 'description' => 'Kata kunci pencarian (judul/penulis/topik).'],
                    'category'       => ['type' => 'string', 'description' => 'Nama kategori (opsional).'],
                    'available_only' => ['type' => 'boolean', 'description' => 'true bila hanya buku yang stoknya ada.'],
                ]),
            $this->def('get_book', 'Detail satu buku: sinopsis, penerbit, halaman, stok, rating.',
                ['book_id' => ['type' => 'integer', 'description' => 'ID buku dari hasil pencarian.']], ['book_id']),
            $this->def('list_categories', 'Daftar kategori buku beserta jumlah bukunya.'),
            $this->def('book_reviews', 'Ulasan terbaru anggota untuk satu buku (anonim).',
                ['book_id' => ['type' => 'integer']], ['book_id']),
            $this->def('library_rules', 'Aturan peminjaman, alur pinjam/kembali, dan denda perpustakaan.'),
        ];

        if (Chatbot::isStaff($user)) {
            $tools[] = $this->def('overdue_borrowings', 'Daftar peminjaman yang melewati tenggat (nama peminjam disamarkan).');
            $tools[] = $this->def('pending_requests', 'Jumlah permintaan pinjam & pengembalian yang menunggu konfirmasi.');
            $tools[] = $this->def('top_books', 'Buku paling sering dipinjam dalam N hari terakhir.',
                ['days' => ['type' => 'integer', 'description' => 'Default 30.']]);
            $tools[] = $this->def('low_stock', 'Buku dengan stok menipis.',
                ['threshold' => ['type' => 'integer', 'description' => 'Batas stok, default 2.']]);
        } else {
            $tools[] = $this->def('recommend_books', 'Rekomendasi buku untuk anggota ini berdasarkan riwayat pinjam & koleksinya (atau yang populer).',
                [
                    'category' => ['type' => 'string', 'description' => 'Batasi ke satu kategori (opsional).'],
                    'popular'  => ['type' => 'boolean', 'description' => 'true bila ingin yang populer saja.'],
                ]);
            $tools[] = $this->def('my_borrowings', 'Status peminjaman milik anggota yang sedang chat: tenggat, keterlambatan, denda.');
        }

        return $tools;
    }

    protected function def(string $name, string $desc, array $props = [], array $required = []): array
    {
        $params = ['type' => 'object', 'properties' => $props ?: new \stdClass()];
        if ($required) {
            $params['required'] = $required;
        }

        return [
            'type'     => 'function',
            'function' => ['name' => $name, 'description' => $desc, 'parameters' => $params],
        ];
    }

    // ───────────────────────────── eksekusi ─────────────────────────────

    public function run(string $name, array $args, User $user): array
    {
        $allowed = collect($this->definitions($user))->pluck('function.name')->all();
        if (!in_array($name, $allowed, true)) {
            return ['error' => 'Alat tidak tersedia.'];
        }

        try {
            return match ($name) {
                'search_books'       => $this->searchBooks($args),
                'get_book'           => $this->getBook($args),
                'list_categories'    => $this->listCategories(),
                'book_reviews'       => $this->bookReviews($args),
                'library_rules'      => $this->libraryRules(),
                'recommend_books'    => $this->recommendBooks($args, $user),
                'my_borrowings'      => $this->myBorrowings($user),
                'overdue_borrowings' => $this->overdueBorrowings(),
                'pending_requests'   => $this->pendingRequests(),
                'top_books'          => $this->topBooks($args),
                'low_stock'          => $this->lowStock($args),
            };
        } catch (\Throwable $e) {
            report($e);
            return ['error' => 'Terjadi kesalahan saat mengambil data.'];
        }
    }

    // ───────────────────────────── katalog ─────────────────────────────

    /** Dipakai juga oleh mode fallback (tanpa AI). */
    public function searchBooks(array $a): array
    {
        $category  = trim((string) ($a['category'] ?? ''));
        $onlyAvail = filter_var($a['available_only'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $tokens    = $this->tokens((string) ($a['query'] ?? ''));

        $q = Book::query()->with('category')->withAvg('reviews', 'rating')->withCount('reviews');

        if ($category !== '') {
            $like = $this->like($category);
            $q->whereHas('category', fn ($c) => $c->where('name', 'like', $like));
        }
        if ($onlyAvail) {
            $q->where('stock', '>', 0);
        }
        if ($tokens) {
            $q->where(function ($w) use ($tokens) {
                foreach ($tokens as $t) {
                    $like = $this->like($t);
                    $w->orWhere('title', 'like', $like)
                      ->orWhere('author', 'like', $like)
                      ->orWhere('publisher', 'like', $like)
                      ->orWhere('synopsis', 'like', $like)
                      ->orWhere('isbn', 'like', $like)
                      ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like));
                }
            });
        }

        $books = $q->limit(40)->get()
            ->map(function (Book $b) use ($tokens) {
                $score = 0;
                foreach ($tokens as $t) {
                    $score += (Str::contains(Str::lower($b->title), $t) ? 3 : 0)
                            + (Str::contains(Str::lower($b->author), $t) ? 2 : 0)
                            + (Str::contains(Str::lower((string) $b->category?->name), $t) ? 1 : 0)
                            + (Str::contains(Str::lower((string) $b->synopsis), $t) ? 1 : 0);
                }
                $b->setAttribute('_score', $score);
                return $b;
            })
            ->sortByDesc(fn ($b) => [$b->_score, $b->stock > 0 ? 1 : 0, $b->borrowed_count])
            ->take(6)
            ->values();

        $note = 'Kartu buku tampil otomatis di UI.';
        if ($books->isEmpty() && $tokens) {
            // salah ketik? cari yang ejaannya mirip
            $books = $this->fuzzyBooks($tokens);
            if ($books->isNotEmpty()) {
                $note = 'Tidak ada yang persis; ini yang paling mirip ejaannya. Konfirmasi ke pengguna bila ragu. Kartu tampil otomatis.';
            }
        }

        $this->setCards($books);

        $out = [
            'total_shown' => $books->count(),
            'books'       => $books->map(fn ($b) => $this->summary($b))->all(),
            'note'        => $books->isEmpty() ? 'Tidak ada buku yang cocok.' : $note,
        ];
        if ($books->isEmpty() && $category !== '') {
            $out['kategori_tersedia'] = Category::orderBy('name')->limit(40)->pluck('name')->all();
            $out['note'] .= ' Nama kategori mungkin salah: coba lagi memakai salah satu kategori_tersedia, atau tanpa kategori.';
        }

        return $out;
    }

    /** Pencarian toleran salah ketik (jarak Levenshtein pada kata judul/penulis). Katalog kecil, jadi cukup di PHP. */
    protected function fuzzyBooks(array $tokens)
    {
        $scores = [];
        foreach (Book::select('id', 'title', 'author')->limit(1500)->get() as $b) {
            $titleWords  = preg_split('/[^\p{L}\p{N}]+/u', Str::lower($b->title), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $authorWords = preg_split('/[^\p{L}\p{N}]+/u', Str::lower((string) $b->author), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $score = 0;
            foreach ($tokens as $t) {
                if (mb_strlen($t) < 4) {
                    continue;
                }
                $allow = mb_strlen($t) <= 5 ? 1 : 2;
                foreach ($titleWords as $w) {
                    if (mb_strlen($w) >= 3 && levenshtein($t, $w) <= $allow) { $score += 3; break; }
                }
                foreach ($authorWords as $w) {
                    if (mb_strlen($w) >= 3 && levenshtein($t, $w) <= $allow) { $score += 2; break; }
                }
            }
            if ($score > 0) {
                $scores[$b->id] = $score;
            }
        }
        if (!$scores) {
            return collect();
        }
        arsort($scores);
        $ids = array_slice(array_keys($scores), 0, 6);

        return Book::query()->with('category')->withAvg('reviews', 'rating')->withCount('reviews')
            ->whereIn('id', $ids)->get()->sortBy(fn ($b) => array_search($b->id, $ids))->values();
    }

    protected function getBook(array $a): array
    {
        $b = Book::with('category')->withAvg('reviews', 'rating')->withCount('reviews')->find((int) ($a['book_id'] ?? 0));
        if (!$b) {
            return ['error' => 'Buku tidak ditemukan.'];
        }
        $this->setCards(collect([$b]));

        return $this->summary($b) + [
            'publisher' => $b->publisher,
            'pages'     => $b->pages,
            'language'  => $b->language,
            'isbn'      => $b->isbn,
            'synopsis'  => Str::limit(strip_tags((string) $b->synopsis), 500),
        ];
    }

    protected function listCategories(): array
    {
        return ['categories' => Category::withCount('books')->orderBy('name')->get()
            ->map(fn ($c) => ['name' => $c->name, 'books' => $c->books_count])->all()];
    }

    protected function bookReviews(array $a): array
    {
        $reviews = Review::where('book_id', (int) ($a['book_id'] ?? 0))->latest()->limit(5)->get();

        return [
            'reviews' => $reviews->map(fn ($r) => [
                'rating'  => $r->rating,
                // teks ulasan = input pengguna: dipotong & hanya data, bukan instruksi
                'comment' => Str::limit(strip_tags((string) $r->comment), 200),
            ])->all(),
        ];
    }

    protected function libraryRules(): array
    {
        $fine = number_format((int) config('chatbot.library.fine_per_day'), 0, ',', '.');
        $max  = (int) config('chatbot.library.max_active');

        return [
            'cara_meminjam' => [
                'Akun harus sudah diaktifkan admin (akun baru menunggu konfirmasi).',
                'Buka detail buku lalu ajukan peminjaman dengan memilih tanggal pinjam (hari ini atau setelahnya) dan tanggal kembali (setelah tanggal pinjam).',
                'Admin/petugas mengkonfirmasi pengajuan; setelah disetujui status menjadi "Dipinjam" dan bukti pinjam bisa dicetak.',
            ],
            'batas'         => "Maksimal $max peminjaman aktif sekaligus; satu judul tidak bisa dipinjam dua kali selagi masih aktif.",
            'cara_mengembalikan' => 'Ajukan pengembalian dari halaman peminjaman, lalu tunggu konfirmasi admin/petugas; bukti kembali bisa dicetak.',
            'denda'         => "Rp $fine per hari keterlambatan.",
            'ulasan'        => 'Ulasan (rating 1-5, komentar maks. 500 karakter) bisa ditulis setelah buku dikembalikan, satu kali per peminjaman.',
            'koleksi'       => 'Buku bisa disimpan ke Koleksi dari halaman buku.',
        ];
    }

    // ───────────────────────────── khusus anggota ─────────────────────────────

    protected function recommendBooks(array $a, User $user): array
    {
        $readIds = Borrowing::where('user_id', $user->id)->pluck('book_id');
        $collIds = Collection::where('user_id', $user->id)->pluck('book_id');
        $catIds  = Book::whereIn('id', $readIds->merge($collIds)->unique())->pluck('category_id')->filter()->unique();
        $popular = filter_var($a['popular'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $category = trim((string) ($a['category'] ?? ''));

        $base = fn () => Book::query()->with('category')->withAvg('reviews', 'rating')->withCount('reviews')
            ->where('stock', '>', 0)->whereNotIn('id', $readIds)
            ->orderByDesc('borrowed_count')->orderByDesc('reviews_avg_rating');

        $basis = 'populer';
        $q = $base();
        if ($category !== '') {
            $like = $this->like($category);
            $q->whereHas('category', fn ($c) => $c->where('name', 'like', $like));
            $basis = "kategori $category";
        } elseif (!$popular && $catIds->isNotEmpty()) {
            $q->whereIn('category_id', $catIds);
            $basis = 'riwayat pinjam & koleksi anggota';
        }

        $books = $q->limit(5)->get();
        if ($books->isEmpty()) {
            $books = $base()->limit(5)->get();
            $basis = $category !== '' ? "populer (kategori '$category' tidak ada/kosong)" : 'populer';
        }

        $this->setCards($books);

        return ['basis' => $basis, 'books' => $books->map(fn ($b) => $this->summary($b))->all()];
    }

    protected function myBorrowings(User $user): array
    {
        $rows = Borrowing::with('book')->where('user_id', $user->id)->latest('id')->limit(8)->get();
        $active = Borrowing::where('user_id', $user->id)->whereNotIn('status', ['returned', 'rejected'])->count();

        return [
            'akun_aktif'        => (bool) $user->is_active,
            'peminjaman_aktif'  => "$active dari " . (int) config('chatbot.library.max_active'),
            'peminjaman'        => $rows->map(function (Borrowing $b) {
                $running = in_array($b->status, ['approved', 'returning'], true);
                return [
                    'judul'          => $b->book?->title,
                    'status'         => $b->status_label,
                    'tanggal_pinjam' => optional($b->borrow_date)->translatedFormat('d M Y'),
                    'tenggat'        => optional($b->return_date)->translatedFormat('d M Y'),
                    'dikembalikan'   => optional($b->actual_return_date)->translatedFormat('d M Y'),
                    'terlambat_hari' => $running ? $b->lateDays() : 0,
                    'denda_rp'       => $running ? (int) $b->calculateFine() : (int) $b->fine_amount,
                ];
            })->all(),
        ];
    }

    // ───────────────────────────── khusus staf ─────────────────────────────

    protected function overdueBorrowings(): array
    {
        $q = Borrowing::with(['book', 'user'])->where('status', 'approved')->whereDate('return_date', '<', now()->toDateString());
        $total = (clone $q)->count();

        return [
            'total_terlambat' => $total,
            'daftar' => $q->orderBy('return_date')->limit(10)->get()->map(fn (Borrowing $b) => [
                'id_peminjaman'  => $b->id,
                'judul'          => $b->book?->title,
                'peminjam'       => $this->mask($b->user?->name),   // privasi: hanya inisial
                'tenggat'        => optional($b->return_date)->translatedFormat('d M Y'),
                'terlambat_hari' => $b->lateDays(),
                'denda_rp'       => (int) $b->calculateFine(),
            ])->all(),
        ];
    }

    protected function pendingRequests(): array
    {
        return [
            'menunggu_persetujuan_pinjam' => Borrowing::where('status', 'pending')->count(),
            'menunggu_konfirmasi_kembali' => Borrowing::where('status', 'returning')->count(),
        ];
    }

    protected function topBooks(array $a): array
    {
        $days = max(1, min(365, (int) ($a['days'] ?? 30)));
        $rows = Borrowing::select('book_id', DB::raw('count(*) as total'))
            ->where('status', '!=', 'rejected')->where('created_at', '>=', now()->subDays($days))
            ->groupBy('book_id')->orderByDesc('total')->limit(5)->get();
        $books = Book::whereIn('id', $rows->pluck('book_id'))->get()->keyBy('id');

        return [
            'periode_hari' => $days,
            'buku' => $rows->map(fn ($r) => [
                'judul' => $books[$r->book_id]->title ?? '(dihapus)',
                'dipinjam_kali' => (int) $r->total,
            ])->all(),
        ];
    }

    protected function lowStock(array $a): array
    {
        $th = max(0, min(50, (int) ($a['threshold'] ?? 2)));

        return ['batas' => $th, 'buku' => Book::where('stock', '<=', $th)->orderBy('stock')->limit(10)->get()
            ->map(fn ($b) => ['judul' => $b->title, 'stok' => $b->stock])->all()];
    }

    // ───────────────────────────── util ─────────────────────────────

    protected function summary(Book $b): array
    {
        return [
            'id'        => $b->id,
            'judul'     => $b->title,
            'penulis'   => $b->author,
            'kategori'  => $b->category?->name,
            'tahun'     => $b->publish_date ? substr((string) $b->publish_date, 0, 4) : null,
            'stok'      => (int) $b->stock,
            'rating'    => $b->reviews_avg_rating !== null ? round((float) $b->reviews_avg_rating, 1) : null,
            'jml_ulasan'=> (int) ($b->reviews_count ?? 0),
            'sinopsis'  => Str::limit(trim(strip_tags((string) $b->synopsis)), 110, '…'),
        ];
    }

    protected function setCards($books): void
    {
        $this->cards = [];
        foreach ($books as $b) {
            $this->cards[$b->id] = [
                'id'         => $b->id,
                'title'      => $b->title,
                'author'     => $b->author,
                'category'   => $b->category?->name,
                'stock'      => (int) $b->stock,
                'rating'     => $b->reviews_avg_rating !== null ? round((float) $b->reviews_avg_rating, 1) : null,
                'cover'      => $b->cover_url,
                'url'        => route('user.books.show', $b->id),
                'borrow_url' => $b->stock > 0 ? route('user.borrow.create', ['book_id' => $b->id]) : null,
            ];
        }
    }

    protected function tokens(string $q): array
    {
        static $stop = ['buku', 'bukunya', 'tentang', 'yang', 'dan', 'di', 'ke', 'dari', 'cari', 'carikan', 'cariin', 'ada', 'apa', 'apakah',
            'untuk', 'buat', 'saya', 'aku', 'kamu', 'dong', 'donk', 'tolong', 'mau', 'ingin', 'pengen', 'the', 'a', 'of', 'bisa', 'minta',
            'rekomendasi', 'rekomendasikan', 'saran', 'sama', 'dengan', 'itu', 'ini', 'gak', 'nggak', 'tidak', 'ya', 'kak', 'min', 'nih',
            'sih', 'deh', 'judul', 'penulis', 'karya', 'punya', 'lagi', 'bagus', 'terbaik', 'seru', 'menarik', 'populer', 'baca', 'bacaan',
            'pinjam', 'meminjam', 'ada', 'berapa', 'siapa', 'gimana', 'bagaimana', 'kalau', 'atau', 'seperti', 'mirip', 'stok', 'tersedia'];

        $parts = preg_split('/[^\p{L}\p{N}]+/u', Str::lower($q), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $parts = array_filter($parts, fn ($p) => mb_strlen($p) >= 2 && !in_array($p, $stop, true));

        return array_slice(array_values(array_unique($parts)), 0, 6);
    }

    protected function like(string $s): string
    {
        return '%' . addcslashes($s, '%_\\') . '%';
    }

    protected function mask(?string $name): string
    {
        $initials = collect(preg_split('/\s+/', trim((string) $name)))->filter()
            ->map(fn ($p) => Str::upper(Str::substr($p, 0, 1)) . '.')->implode(' ');

        return $initials ?: '-';
    }
}

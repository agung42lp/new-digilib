<?php

namespace Tests\Feature;

use App\Models\{Book, BookProposal, Borrowing, Collection, Review, User};
use Database\Seeders\LibraryActivitySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Memastikan data contoh (php artisan migrate:fresh --seed) lengkap, mengikuti
 * aturan aplikasi, dan semua halaman utama tetap tampil dengan data sebanyak itu.
 */
class DemoSeedTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_data_contoh_lengkap_untuk_semua_status(): void
    {
        $this->assertGreaterThanOrEqual(20, User::where('role', 'user')->where('is_active', true)->count());
        $this->assertGreaterThanOrEqual(2, User::where('role', 'user')->where('is_active', false)->count());
        $this->assertGreaterThanOrEqual(2, User::where('role', 'petugas')->count());

        foreach (['pending', 'approved', 'returning', 'returned', 'rejected'] as $status) {
            $this->assertTrue(Borrowing::where('status', $status)->exists(), "tidak ada pinjaman berstatus $status");
        }
        $this->assertGreaterThan(100, Review::count());
        $this->assertGreaterThan(50, Collection::count());
        foreach (['pending', 'approved', 'rejected'] as $status) {
            $this->assertTrue(BookProposal::where('status', $status)->exists(), "tidak ada usulan $status");
        }
        $this->assertTrue(Borrowing::where('status', 'approved')->whereDate('return_date', '<', today())->exists(), 'tidak ada pinjaman terlambat');
    }

    public function test_data_mengikuti_aturan_aplikasi(): void
    {
        // maksimal 3 pinjaman aktif per anggota
        $over = Borrowing::whereNotIn('status', ['returned', 'rejected'])
            ->selectRaw('user_id, COUNT(*) c')->groupBy('user_id')->havingRaw('COUNT(*) > 3')->count();
        $this->assertSame(0, $over);

        // tidak ada pinjaman aktif ganda untuk buku yang sama
        $dupe = Borrowing::whereNotIn('status', ['returned', 'rejected'])
            ->selectRaw('user_id, book_id, COUNT(*) c')->groupBy('user_id', 'book_id')->havingRaw('COUNT(*) > 1')->count();
        $this->assertSame(0, $dupe);

        // ulasan hanya untuk pinjaman yang sudah dikembalikan, satu per pinjaman
        $this->assertSame(0, Review::whereHas('borrowing', fn ($q) => $q->where('status', '!=', 'returned'))->count());
        $this->assertSame(Review::count(), Review::distinct('borrowing_id')->count('borrowing_id'));

        // denda = hari terlambat x Rp 2.000, tanggal kembali masuk akal
        foreach (Borrowing::where('status', 'returned')->get() as $b) {
            $this->assertEquals($b->calculateFine(), (float) $b->fine_amount, "denda salah di pinjaman {$b->id}");
            $this->assertFalse($b->actual_return_date->isFuture());
            $this->assertTrue($b->actual_return_date->gte($b->borrow_date));
        }

        // stok tidak negatif; buku stok 0 memang sedang dipinjam
        $this->assertSame(0, Book::where('stock', '<', 0)->count());
        foreach (Book::where('stock', 0)->get() as $book) {
            $this->assertTrue(
                Borrowing::where('book_id', $book->id)->whereIn('status', ['approved', 'returning'])->exists(),
                "{$book->title} stok 0 tapi tidak ada yang meminjam"
            );
        }

        // permintaan yang menunggu hanya untuk buku yang masih ada stoknya (supaya bisa disetujui)
        foreach (Borrowing::where('status', 'pending')->with('book')->get() as $b) {
            $this->assertGreaterThanOrEqual(1, $b->book->stock);
        }

        // borrowed_count = jumlah pinjaman nyata
        foreach (Book::all() as $book) {
            $real = Borrowing::where('book_id', $book->id)->whereIn('status', ['approved', 'returning', 'returned'])->count();
            $this->assertSame($real, (int) $book->borrowed_count, "borrowed_count {$book->title}");
        }
    }

    public function test_seeder_tidak_menggandakan_data_bila_dijalankan_lagi(): void
    {
        $before = [Borrowing::count(), Review::count(), User::count()];
        $this->seed(LibraryActivitySeeder::class);
        $this->assertSame($before, [Borrowing::count(), Review::count(), User::count()]);
    }

    public function test_akun_demo_budi_siap_dipakai(): void
    {
        $budi = User::where('email', 'budi@example.com')->firstOrFail();

        $this->assertSame(1, Borrowing::where('user_id', $budi->id)->whereNotIn('status', ['returned', 'rejected'])->count());
        $this->assertGreaterThanOrEqual(5, Review::where('user_id', $budi->id)->count());
        $this->assertTrue(
            Borrowing::where('user_id', $budi->id)->where('status', 'returned')->doesntHave('review')->exists(),
            'Budi harus punya satu pinjaman selesai yang belum diulas'
        );

        $this->actingAs($budi)->get(route('user.dashboard'))->assertOk();
        $this->actingAs($budi)->get(route('user.profile'))->assertOk()->assertSee('Atomic Habits');

        // masih bisa meminjam buku baru (batas 3 pinjaman belum tercapai)
        $book = Book::where('stock', '>', 0)->where('title', 'The Hobbit')->firstOrFail();
        $this->actingAs($budi)->post(route('user.borrow.store'), [
            'book_id'     => $book->id,
            'borrow_date' => today()->toDateString(),
            'return_date' => today()->addDays(14)->toDateString(),
        ])->assertSessionHasNoErrors();
        $this->assertTrue(Borrowing::where('user_id', $budi->id)->where('book_id', $book->id)->where('status', 'pending')->exists());
    }

    public function test_testimoni_di_landing_berasal_dari_ulasan_database(): void
    {
        $this->assertGreaterThanOrEqual(6, Review::testimonials()->count());

        $first = Review::testimonials()->first();
        $res = $this->get('/')->assertOk();
        $res->assertSee('Testimoni');
        $res->assertDontSee('Ulasan Nyata');
        $res->assertSee($first->comment, false);
        $res->assertSee($first->user->name);
    }

    public function test_landing_tanpa_ulasan_menyembunyikan_testimoni(): void
    {
        Review::query()->delete();
        $this->get('/')->assertOk()->assertDontSee('Testimoni anggota');
    }

    public function test_semua_halaman_admin_tampil_dengan_data_penuh(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        foreach ([
            'admin.dashboard', 'admin.borrowings.index', 'admin.reviews.index', 'admin.users.index',
            'admin.books.index', 'admin.categories.index', 'admin.books.proposals.index',
            'admin.reports.index', 'admin.reports.books', 'admin.reports.borrowings', 'admin.reports.users',
        ] as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk();
        }
        $this->actingAs($admin)->get(route('admin.borrowings.index', ['status' => 'returning']))->assertOk();
        $this->actingAs($admin)->get(route('admin.borrowings.index', ['status' => 'rejected']))->assertOk();
        $this->actingAs($admin)->get(route('admin.search', ['q' => 'dinda']))->assertOk()->assertSee('Dinda');
    }

    public function test_petugas_dan_katalog_anggota_tampil(): void
    {
        $petugas = User::where('email', 'petugas@perpus.com')->firstOrFail();
        $this->actingAs($petugas)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($petugas)->get(route('admin.borrowings.index'))->assertOk();
        $this->actingAs($petugas)->get(route('admin.books.proposals.index'))->assertOk();

        $budi = User::where('email', 'budi@example.com')->firstOrFail();
        $this->actingAs($budi)->get(route('user.books.index'))->assertOk();
        $this->actingAs($budi)->get(route('user.books.show', Book::first()))->assertOk();
    }
}

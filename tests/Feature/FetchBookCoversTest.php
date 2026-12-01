<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Services\OpenLibraryCovers;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Semua panggilan Open Library DIPALSUKAN (Http::fake) — tes tidak memakai internet.
 * Jalankan dengan SQLite memori: DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test --filter=FetchBookCoversTest
 */
class FetchBookCoversTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        if (strtolower((string) getenv('DB_CONNECTION')) !== 'sqlite') {
            $this->markTestSkipped('Jalankan dengan DB_CONNECTION=sqlite DB_DATABASE=:memory: agar database asli aman.');
        }
        parent::setUp();
        Storage::fake('public');
    }

    protected function makeBook(string $title, string $author, ?string $cover = null): Book
    {
        static $n = 0;
        $n++;
        $cat = Category::firstOrCreate(['slug' => 'novel'], ['name' => 'Novel', 'description' => 'x', 'icon' => 'n', 'is_active' => true]);

        return Book::create(['category_id' => $cat->id, 'title' => $title, 'author' => $author, 'publisher' => 'P', 'isbn' => "979$n", 'stock' => 2, 'synopsis' => 's', 'cover' => $cover]);
    }

    protected function fixture(): string
    {
        return file_get_contents(base_path('tests/Fixtures/cover.jpg'));
    }

    protected function fakeOpenLibrary(array $docs, ?string $coverBytes = null, int $searchStatus = 200)
    {
        Http::fake([
            'openlibrary.org/search.json*'  => Http::response(['docs' => $docs], $searchStatus),
            'covers.openlibrary.org/*'      => Http::response($coverBytes ?? $this->fixture(), 200, ['Content-Type' => 'image/jpeg']),
        ]);
    }

    public function test_downloads_and_saves_cover_for_matching_book(): void
    {
        $book = $this->makeBook('Laskar Pelangi', 'Andrea Hirata');
        $this->fakeOpenLibrary([['title' => 'Laskar Pelangi', 'author_name' => ['Andrea Hirata'], 'cover_i' => 12345]]);

        $this->artisan('books:fetch-covers', ['--delay' => 0])->assertSuccessful();

        $book->refresh();
        $this->assertStringStartsWith('covers/', $book->cover);
        $this->assertStringEndsWith('.jpg', $book->cover);
        Storage::disk('public')->assertExists($book->cover);
        $this->assertStringEndsWith('/storage/' . $book->cover, $book->cover_url);
        Http::assertSent(fn ($r) => str_contains($r->url(), 'covers.openlibrary.org/b/id/12345-L.jpg'));
    }

    public function test_skips_books_that_already_have_a_cover(): void
    {
        $this->makeBook('Laskar Pelangi', 'Andrea Hirata', 'covers/sudah-ada.jpg');
        Http::fake();

        $this->artisan('books:fetch-covers', ['--delay' => 0])->assertSuccessful();

        Http::assertNothingSent();
    }

    public function test_force_replaces_existing_cover(): void
    {
        $book = $this->makeBook('Laskar Pelangi', 'Andrea Hirata', 'covers/lama.jpg');
        $this->fakeOpenLibrary([['title' => 'Laskar Pelangi', 'author_name' => ['Andrea Hirata'], 'cover_i' => 1]]);

        $this->artisan('books:fetch-covers', ['--delay' => 0, '--force' => true])->assertSuccessful();

        $this->assertNotSame('covers/lama.jpg', $book->refresh()->cover);
    }

    public function test_rejects_wrong_author_or_wrong_title(): void
    {
        $a = $this->makeBook('Laskar Pelangi', 'Andrea Hirata');
        $b = $this->makeBook('Bumi Manusia', 'Pramoedya Ananta Toer');
        $this->fakeOpenLibrary([
            ['title' => 'Laskar Pelangi', 'author_name' => ['Orang Lain'], 'cover_i' => 1],      // penulis beda
            ['title' => 'Harry Potter', 'author_name' => ['Pramoedya Ananta Toer'], 'cover_i' => 2], // judul beda
        ]);

        $this->artisan('books:fetch-covers', ['--delay' => 0])->assertSuccessful();

        $this->assertNull($a->refresh()->cover);
        $this->assertNull($b->refresh()->cover);
    }

    public function test_rejects_tiny_placeholder_image(): void
    {
        $book = $this->makeBook('Laskar Pelangi', 'Andrea Hirata');
        $gif1x1 = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
        $this->fakeOpenLibrary([['title' => 'Laskar Pelangi', 'author_name' => ['Andrea Hirata'], 'cover_i' => 1]], $gif1x1);

        $this->artisan('books:fetch-covers', ['--delay' => 0])->assertSuccessful();

        $this->assertNull($book->refresh()->cover);
    }

    public function test_dry_run_saves_nothing(): void
    {
        $book = $this->makeBook('Laskar Pelangi', 'Andrea Hirata');
        $this->fakeOpenLibrary([['title' => 'Laskar Pelangi', 'author_name' => ['Andrea Hirata'], 'cover_i' => 1]]);

        $this->artisan('books:fetch-covers', ['--delay' => 0, '--dry-run' => true])->assertSuccessful();

        $this->assertNull($book->refresh()->cover);
        $this->assertSame([], Storage::disk('public')->allFiles());
        Http::assertNotSent(fn ($r) => str_contains($r->url(), 'covers.openlibrary.org'));
    }

    public function test_stops_gracefully_when_open_library_rate_limits(): void
    {
        $book = $this->makeBook('Laskar Pelangi', 'Andrea Hirata');
        $this->fakeOpenLibrary([], null, 429);

        $this->artisan('books:fetch-covers', ['--delay' => 0])->assertFailed();

        $this->assertNull($book->refresh()->cover);
    }

    public function test_title_similarity(): void
    {
        $s = app(OpenLibraryCovers::class);

        $this->assertGreaterThanOrEqual(OpenLibraryCovers::MIN_TITLE_SCORE, $s->similar('Bumi Manusia', 'Bumi manusia'));
        $this->assertGreaterThanOrEqual(OpenLibraryCovers::MIN_TITLE_SCORE, $s->similar('Filosofi Teras', 'Filosofi Teras: Filsafat Yunani-Romawi Kuno'));
        $this->assertLessThan(OpenLibraryCovers::MIN_TITLE_SCORE, $s->similar('Laskar Pelangi', 'Harry Potter'));
    }
}

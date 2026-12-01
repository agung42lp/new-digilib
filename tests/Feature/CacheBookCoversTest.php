<?php

namespace Tests\Feature;

use App\Models\{Book, Category};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{Http, Storage};
use Tests\TestCase;

class CacheBookCoversTest extends TestCase
{
    use RefreshDatabase;

    public function test_covers_are_downloaded_and_book_points_to_local_file(): void
    {
        Storage::fake('public');
        Http::fake(['covers.openlibrary.org/*' => Http::response(str_repeat('x', 3000), 200, ['Content-Type' => 'image/jpeg'])]);

        $cat  = Category::create(['name' => 'Novel', 'slug' => 'novel']);
        $book = Book::create([
            'category_id' => $cat->id, 'title' => 'Uji', 'author' => 'Penulis', 'publisher' => 'Penerbit',
            'cover' => 'https://covers.openlibrary.org/b/id/123-L.jpg',
        ]);

        $this->artisan('books:cache-covers')->assertExitCode(0);

        Storage::disk('public')->assertExists('covers/ol-123-L.jpg');
        Storage::disk('public')->assertExists('covers/ol-123-M.jpg');
        $this->assertSame('covers/ol-123-L.jpg', $book->fresh()->cover);
        $this->assertStringContainsString('/storage/covers/ol-123-L.jpg', $book->fresh()->cover_url);
    }

    public function test_failed_download_keeps_online_cover(): void
    {
        Storage::fake('public');
        Http::fake(['covers.openlibrary.org/*' => Http::response('', 500)]);

        $cat  = Category::create(['name' => 'Novel', 'slug' => 'novel']);
        $book = Book::create([
            'category_id' => $cat->id, 'title' => 'Uji', 'author' => 'Penulis', 'publisher' => 'Penerbit',
            'cover' => 'https://covers.openlibrary.org/b/id/123-L.jpg',
        ]);

        $this->artisan('books:cache-covers')->assertExitCode(0);

        $this->assertSame('https://covers.openlibrary.org/b/id/123-L.jpg', $book->fresh()->cover);
    }
}

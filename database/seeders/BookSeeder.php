<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Mengisi kategori + katalog buku (lengkap dengan sampul dari Open Library).
 *
 * Data ada di database/seeders/data/books.json. Aman dijalankan ulang:
 *   php artisan db:seed --class=BookSeeder
 * (tidak menghapus user/peminjaman; buku dicocokkan berdasarkan judul).
 */
class BookSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(
            file_get_contents(database_path('seeders/data/books.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $categories = [];
        foreach ($data['categories'] as $c) {
            $categories[$c['slug']] = Category::updateOrCreate(
                ['slug' => $c['slug']],
                [
                    'name'        => $c['name'],
                    'description' => $c['description'],
                    'icon'        => $c['icon'],
                    'is_active'   => true,
                ]
            );
        }

        foreach ($data['books'] as $b) {
            $book  = Book::firstOrNew(['title' => $b['title']]);
            $isNew = ! $book->exists;

            $book->fill([
                'category_id'  => $categories[$b['category']]->id,
                'author'       => $b['author'],
                'publisher'    => $b['publisher'],
                'publish_date' => $b['publish_date'],
                'isbn'         => $b['isbn'],
                'pages'        => $b['pages'],
                'language'     => $b['language'],
                'width'        => $b['width'],
                'height'       => $b['height'],
                'weight'       => $b['weight'],
                'synopsis'     => $b['synopsis'],
                'cover'        => $this->localCover($b['cover']),
            ]);

            // Stok & statistik hanya diisi untuk buku baru, supaya stok asli tidak tertimpa.
            if ($isNew) {
                $book->stock          = $b['stock'];
                $book->borrowed_count = $b['borrowed_count'];
                // urutan "Baru ditambahkan" jadi stabil
                $book->created_at = now()->subDays($b['days_ago'])->subMinutes(random_int(0, 600));
            } elseif ((int) $book->borrowed_count === 0) {
                $book->borrowed_count = $b['borrowed_count'];
            }

            $book->save();
        }
    }

    /** Pakai file sampul lokal (hasil `php artisan books:cache-covers`) bila sudah ada. */
    private function localCover(string $url): string
    {
        if (app()->environment('production')) {
            return $url; // di produksi (Vercel) file lokal tidak ada; pakai URL Open Library
        }

        if (preg_match('#/b/id/(\d+)-L\.jpg#', $url, $m)) {
            $disk = Storage::disk('public');
            if ($disk->exists("covers/ol-{$m[1]}-L.jpg") && $disk->exists("covers/ol-{$m[1]}-M.jpg")) {
                return "covers/ol-{$m[1]}-L.jpg";
            }
        }
        return $url;
    }
}

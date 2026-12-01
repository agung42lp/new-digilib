<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'category_id', 'title', 'author', 'publisher', 'publish_date',
        'isbn', 'pages', 'language', 'width', 'height', 'weight',
        'synopsis', 'cover', 'stock', 'borrowed_count',
    ];

    protected $casts = [
        'publish_date' => 'date',
    ];

    public function category()    { return $this->belongsTo(Category::class); }
    public function borrowings()  { return $this->hasMany(Borrowing::class); }
    public function reviews()     { return $this->hasMany(Review::class); }
    public function collections() { return $this->hasMany(Collection::class); }

    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }

    /** Dipakai di view secara langsung tanpa eager load */
    public function avgRating(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    /**
     * URL sampul utama.
     * - kolom `cover` berisi URL penuh (mis. Open Library)  -> dipakai apa adanya
     * - kolom `cover` berisi path file upload               -> storage/…
     * - kosong, tapi ada ISBN                               -> Open Library berdasarkan ISBN
     * - selain itu                                          -> sampul SVG buatan sendiri
     */
    public function getCoverUrlAttribute(): string
    {
        if ($this->cover) {
            if (preg_match('#^(https?:)?//#i', $this->cover)) {
                return $this->cover;
            }
            return asset('storage/' . ltrim($this->cover, '/'));
        }

        return $this->openLibraryIsbnCover() ?? $this->cover_placeholder_url;
    }

    /** Urutan cadangan kalau gambar utama gagal dimuat (dipakai komponen <x-book-cover>). */
    public function getCoverFallbacksAttribute(): array
    {
        $primary = $this->cover_url;
        $list = array_filter([
            $this->openLibraryIsbnCover(),
            $this->cover_placeholder_url,
        ]);

        return array_values(array_filter($list, fn ($u) => $u !== $primary));
    }

    public function getCoverPlaceholderUrlAttribute(): string
    {
        return route('books.cover-placeholder', $this->id);
    }

    private function openLibraryIsbnCover(): ?string
    {
        $isbn = preg_replace('/[^0-9Xx]/', '', (string) $this->isbn);

        return $isbn ? "https://covers.openlibrary.org/b/isbn/{$isbn}-L.jpg?default=false" : null;
    }

    /** Sampul buku terpopuler per kategori (dipakai kartu genre). */
    public static function coversByCategory(int $per = 3)
    {
        return static::orderByDesc('borrowed_count')->get()->groupBy('category_id')->map(fn ($g) => $g->take($per));
    }
}

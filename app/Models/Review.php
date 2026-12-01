<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['borrowing_id', 'user_id', 'book_id', 'rating', 'comment'];

    public function user()    { return $this->belongsTo(User::class); }
    public function book()    { return $this->belongsTo(Book::class); }
    public function borrowing() { return $this->belongsTo(Borrowing::class); }

    /**
     * Ulasan terbaik untuk bagian Testimoni di landing & dashboard:
     * bintang 4-5, ada komentar yang cukup panjang, satu ulasan per anggota.
     */
    public static function testimonials(int $limit = 12)
    {
        return static::with(['user:id,name,city', 'book:id,title'])
            ->where('rating', '>=', 4)
            ->whereNotNull('comment')
            ->whereRaw('LENGTH(comment) >= 40')
            ->latest()
            ->take($limit * 3)
            ->get()
            ->unique('user_id')
            ->take($limit)
            ->values();
    }
}

<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\{Book, Category, Collection};
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category')->withAvg('reviews', 'rating')->withCount('reviews');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('author', 'like', "%{$request->search}%");
            });
        }
        if ($request->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        $books = $query->latest()->paginate(20);
        $categories = Category::withCount('books')->get();
        $selectedCategory = $request->category;

        return view('user.books.index', compact('books', 'categories', 'selectedCategory'));
    }

    public function show(Book $book)
    {
        $book->load(['category', 'reviews.user']);
        $reviews = $book->reviews()->with('user')->latest()->get();
        $userCollection = null;
        if (auth()->check()) {
            $userCollection = Collection::where('user_id', auth()->id())
                ->where('book_id', $book->id)->first();
        }
        $relatedBooks = Book::with('category')->where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)->orderByDesc('borrowed_count')->take(8)->get();
        // genre kecil? lengkapi dengan buku populer lain supaya rak rekomendasi tidak kosong
        if ($relatedBooks->count() < 6) {
            $more = Book::with('category')->where('id', '!=', $book->id)
                ->whereNotIn('id', $relatedBooks->pluck('id'))
                ->orderByDesc('borrowed_count')->take(8 - $relatedBooks->count())->get();
            $relatedBooks = $relatedBooks->concat($more);
        }
        return view('user.books.show', compact('book', 'reviews', 'userCollection', 'relatedBooks'));
    }

    public function toggleCollection(Book $book)
    {
        $existing = Collection::where('user_id', auth()->id())->where('book_id', $book->id)->first();
        if ($existing) {
            $existing->delete();
            return back()->with('info', 'Buku dihapus dari koleksi.');
        }
        Collection::create(['user_id' => auth()->id(), 'book_id' => $book->id]);
        return back()->with('success', 'Buku ditambahkan ke koleksi!');
    }
}

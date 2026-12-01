<?php

namespace App\Http\Controllers;

use App\Models\{Book, Category};

class HomeController extends Controller
{
    public function index()
    {
        // Redirect user yang sudah login ke dashboard masing-masing
        if (auth()->check()) {
            return auth()->user()->isPetugas()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('user.dashboard');
        }

        $trendingBooks = Book::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByDesc('borrowed_count')
            ->limit(12)->get();

        $newBooks = Book::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest()
            ->limit(12)->get();

        $topBooks = Book::with('category')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('borrowed_count')   // buku belum diulas diurutkan berdasarkan popularitas
            ->limit(10)->get();

        $categories = Category::withCount('books')->get();

        $genreCovers = Book::coversByCategory();
        $totalBooks  = Book::count();
        $reviewCount = \App\Models\Review::count();
        $reviewAvg   = (float) \App\Models\Review::avg('rating');
        $testimonials = \App\Models\Review::testimonials();

        return view('welcome', compact('trendingBooks', 'newBooks', 'topBooks', 'categories',
            'genreCovers', 'totalBooks', 'reviewCount', 'reviewAvg', 'testimonials'));
    }
}

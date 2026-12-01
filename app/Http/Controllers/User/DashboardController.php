<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\{Book, Category};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if ($request->search) {
            return redirect()->route('user.books.index', ['search' => $request->search]);
        }

        $categories         = Category::withCount('books')->get();
        $trendingBooks      = Book::with('category')->withAvg('reviews', 'rating')->withCount('reviews')
                                ->orderBy('borrowed_count', 'desc')->where('stock', '>', 0)->take(12)->get();
        $newBooks           = Book::with('category')->withAvg('reviews', 'rating')->withCount('reviews')
                                ->latest()->take(12)->get();
        $topBooks           = Book::with('category')->withAvg('reviews', 'rating')->withCount('reviews')
                                ->orderBy('borrowed_count', 'desc')->take(10)->get();
        $featuredCategories = Category::withCount('books')->take(6)->get();

        $genreCovers   = Book::coversByCategory();
        $totalBooks    = Book::count();
        $reviewCount   = \App\Models\Review::count();
        $reviewAvg     = (float) \App\Models\Review::avg('rating');
        $testimonials  = \App\Models\Review::testimonials();
        $myActiveLoans = \App\Models\Borrowing::where('user_id', auth()->id())
                            ->whereNotIn('status', ['returned', 'rejected'])->count();

        return view('user.dashboard', compact(
            'categories', 'trendingBooks', 'newBooks', 'topBooks', 'featuredCategories',
            'genreCovers', 'totalBooks', 'reviewCount', 'reviewAvg', 'myActiveLoans', 'testimonials'
        ));
    }
}
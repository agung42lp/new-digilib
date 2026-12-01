<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Book, Borrowing, User};
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q    = trim((string) $request->query('q', ''));
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $books = $borrowings = $users = collect();

        if (mb_strlen($q) >= 2) {
            $books = Book::where(fn($w) => $w->where('title', 'like', $like)
                    ->orWhere('author', 'like', $like)
                    ->orWhere('isbn', 'like', $like))
                ->orderBy('title')->limit(8)->get();

            $borrowings = Borrowing::with(['user', 'book'])
                ->where(fn($w) => $w
                    ->whereHas('user', fn($u) => $u->where('name', 'like', $like))
                    ->orWhereHas('book', fn($b) => $b->where('title', 'like', $like)))
                ->latest()->limit(8)->get();

            // data anggota hanya untuk admin (petugas tidak punya akses halaman anggota)
            if ($request->user()->isAdmin()) {
                $users = User::where('role', 'user')
                    ->where(fn($w) => $w->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('username', 'like', $like))
                    ->orderBy('name')->limit(8)->get();
            }
        }

        return view('admin.search', compact('q', 'books', 'borrowings', 'users'));
    }
}

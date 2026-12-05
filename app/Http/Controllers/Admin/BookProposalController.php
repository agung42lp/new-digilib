<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Book, BookProposal, Category};
use Illuminate\Http\Request;
use App\Support\Media;
use Illuminate\Support\Facades\Auth;

class BookProposalController extends Controller
{
    /**
     * Admin → semua usulan  |  Petugas → usulan milik sendiri
     */
    public function index(Request $request)
    {
        $user  = Auth::user();
        $query = BookProposal::with(['user', 'category', 'reviewer'])->latest();

        // FIX: hanya petugas yang dibatasi, admin lihat semua
        if ($user->role === 'petugas') {
            $query->where('user_id', $user->id);
        }

        if ($request->status && in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('author', 'like', "%{$request->search}%");
            });
        }

        $proposals = $query->paginate(15)->withQueryString();

        // FIX: stats juga disesuaikan per role
        $statsQuery = BookProposal::query();
        if ($user->role === 'petugas') {
            $statsQuery->where('user_id', $user->id);
        }

        $stats = [
            'pending'  => (clone $statsQuery)->where('status', 'pending')->count(),
            'approved' => (clone $statsQuery)->where('status', 'approved')->count(),
            'rejected' => (clone $statsQuery)->where('status', 'rejected')->count(),
        ];
        $stats['total'] = $stats['pending'] + $stats['approved'] + $stats['rejected'];

        $categories = Category::active()->orderBy('name')->get();
        $isAdmin    = $user->role === 'admin';

        return view('admin.proposals.index', compact('proposals', 'stats', 'categories', 'isAdmin'));
    }

    /**
     * Petugas → form ajukan usulan baru (admin tidak mengusulkan, langsung tambah buku)
     */
    public function create()
    {
        if (Auth::user()->isAdmin()) {
            return redirect()
                ->route('admin.books.proposals.index')
                ->with('error', 'Admin tidak perlu mengusulkan buku — tambahkan langsung lewat menu Buku.');
        }

        $categories = Category::active()->orderBy('name')->get();
        return view('admin.proposals.create', compact('categories'));
    }

    /**
     * Petugas → simpan usulan
     */
    public function store(Request $request)
    {
        if (Auth::user()->isAdmin()) {
            return redirect()
                ->route('admin.books.proposals.index')
                ->with('error', 'Admin tidak perlu mengusulkan buku — tambahkan langsung lewat menu Buku.');
        }

        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'author'       => 'required|string|max:255',
            'publisher'    => 'nullable|string|max:255',
            'publish_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'category_id'  => 'required|exists:categories,id',
            'isbn'         => 'nullable|string|max:20',
            'synopsis'     => 'nullable|string',
            'reason'       => 'required|string|min:10|max:1000',
            'cover'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['user_id'] = Auth::id();
        $data['status']  = 'pending';

        if ($request->hasFile('cover')) {
            $data['cover'] = Media::store($request->file('cover'), 'proposal-covers');
        }

        BookProposal::create($data);

        return redirect()
            ->route('admin.books.proposals.index')
            ->with('success', 'Usulan buku berhasil dikirim! Admin akan mereview segera.');
    }

    /**
     * Detail usulan — JSON untuk modal atau redirect back
     */
    public function show(BookProposal $proposal)
    {
        $proposal->load(['user', 'category', 'reviewer']);

        if (request()->wantsJson()) {
            return response()->json($proposal);
        }

        return back();
    }

    /**
     * Admin → setujui usulan → buat Book baru otomatis
     */
    public function approve(Request $request, BookProposal $proposal)
    {
        abort_if($proposal->status !== 'pending', 422, 'Usulan ini sudah diproses.');

        $request->validate([
            'admin_note' => 'nullable|string|max:500',
            'stock'      => 'required|integer|min:1',
        ]);

        Book::create([
            'category_id'  => $proposal->category_id,
            'title'        => $proposal->title,
            'author'       => $proposal->author,
            'publisher'    => $proposal->publisher ?? '-',
            'isbn'         => $proposal->isbn,
            'synopsis'     => $proposal->synopsis,
            'cover'        => $proposal->cover,
            'stock'        => $request->stock,
            'publish_date' => $proposal->publish_year ? "{$proposal->publish_year}-01-01" : null,
        ]);

        $proposal->update([
            'status'      => 'approved',
            'reviewed_by' => Auth::id(),
            'admin_note'  => $request->admin_note,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', "Usulan \"{$proposal->title}\" disetujui dan buku berhasil ditambahkan ke koleksi!");
    }

    /**
     * Admin → tolak usulan
     */
    public function reject(Request $request, BookProposal $proposal)
    {
        abort_if($proposal->status !== 'pending', 422, 'Usulan ini sudah diproses.');

        $request->validate([
            'admin_note' => 'required|string|min:5|max:500',
        ]);

        $proposal->update([
            'status'      => 'rejected',
            'reviewed_by' => Auth::id(),
            'admin_note'  => $request->admin_note,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', "Usulan \"{$proposal->title}\" telah ditolak.");
    }

    /**
     * Petugas → tarik kembali usulan yang masih pending
     */
    public function destroy(BookProposal $proposal)
    {
        abort_if($proposal->user_id !== Auth::id(), 403, 'Bukan usulanmu.');
        abort_if($proposal->status !== 'pending', 422, 'Hanya usulan pending yang bisa ditarik.');

        $proposal->delete();

        return back()->with('success', 'Usulan berhasil ditarik.');
    }
}

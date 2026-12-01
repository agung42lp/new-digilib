@extends('layouts.app')
@section('title', 'Koleksi Buku')

@push('styles')
<style>
    .cat-hero { background: radial-gradient(120% 140% at 85% 0%, #0a7f8c 0%, #076671 45%, #08616d 100%); color: #effbfc; border-radius: 16px; padding: 30px 34px; }
    .cat-hero h1 { font-family: 'Instrument Serif', serif; font-size: 2.1rem; font-weight: 400; letter-spacing: -.01em; margin: 0 0 4px; }
    .cat-hero h1 em { font-style: italic; color: var(--teal); }
    .cat-hero p  { margin: 0; opacity: .72; font-size: .92rem; }

    .chip-row { display: flex; gap: 8px; overflow-x: auto; padding: 4px 2px 10px; scrollbar-width: thin; }
    .chip-row::-webkit-scrollbar { height: 6px; }
    .chip-row::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 6px; }
    .chip-row .category-pill { white-space: nowrap; background: #fff; font-size: .84rem; font-weight: 500; flex-shrink: 0; }
    .chip-row .category-pill small { opacity: .65; }
    .chip-row .category-pill.active,
    .chip-row .category-pill:hover { background: var(--primary); color: #fff; border-color: var(--primary); }

    .bk-card { display: block; border-radius: 12px; overflow: hidden; background: #fff; color: inherit;
               border: 1px solid var(--border); box-shadow: 0 1px 4px rgba(15,23,42,.06); transition: transform .25s, box-shadow .25s, border-color .25s; }
    .bk-card, .bk-card:hover { text-decoration: none; }
    .bk-card:hover { transform: translateY(-5px); border-color: var(--green-pale-2); box-shadow: 0 12px 28px rgba(15,23,42,.14); color: inherit; }
    .bk-cover { position: relative; aspect-ratio: 2 / 3; background: linear-gradient(155deg, #dbe4f3, #c3cfe6); overflow: hidden; }
    .bk-cover img { width: 100%; height: 100%; object-fit: cover; object-position: center top; display: block; transition: transform .45s; }
    .bk-card:hover .bk-cover img { transform: scale(1.04); }
    .bk-cover::after { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 8px;
                       background: linear-gradient(to right, rgba(0,0,0,.2), transparent); pointer-events: none; }
    .bk-ribbon { position: absolute; top: 10px; left: 10px; z-index: 2; background: rgba(220,38,38,.92); color: #fff;
                 font-size: .68rem; font-weight: 700; letter-spacing: .04em; padding: 3px 9px; border-radius: 999px; }
    .bk-cat { display: inline-block; font-family: 'Syne', sans-serif; font-size: .62rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--green); margin-bottom: 4px; }
    .bk-name { font-size: .95rem; font-weight: 700; line-height: 1.3; margin: 0 0 2px; color: #0f172a;
               display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.6em; }
    .bk-by { font-size: .8rem; color: #64748b; margin: 0 0 10px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .bk-meta { display: flex; justify-content: space-between; align-items: center; font-size: .75rem; }
    .bk-avail { font-weight: 600; color: var(--green); }
    .bk-avail.no { color: #dc2626; }
    .bk-rate { color: #475569; }
</style>
@endpush

@section('content')
@php
    $activeCategory = request('category') ? $categories->firstWhere('slug', request('category')) : null;
    $totalAll = $categories->sum('books_count');
@endphp
<div class="container-xl py-4">

    {{-- HEADER --}}
    <div class="cat-hero mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1>
                @if(request('search'))
                    Hasil pencarian: “{{ request('search') }}”
                @elseif($activeCategory)
                    {{ $activeCategory->name }}
                @else
                    Koleksi <em>Buku</em>
                @endif
            </h1>
            <p>{{ $books->total() }} buku{{ $activeCategory || request('search') ? ' ditemukan' : ' siap dipinjam dari ' . $categories->count() . ' genre' }}</p>
        </div>
        @if(request('search') || request('category'))
            <a href="{{ route('user.books.index') }}" class="btn btn-light btn-sm fw-semibold">
                <i class="bi bi-x-lg"></i> Reset filter
            </a>
        @endif
    </div>

    {{-- GENRE --}}
    <div class="chip-row mb-3" aria-label="Filter genre">
        <a href="{{ route('user.books.index', request()->except('category', 'page')) }}"
           class="category-pill {{ !request('category') ? 'active' : '' }}">
            Semua <small>({{ $totalAll }})</small>
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('user.books.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}"
               class="category-pill {{ request('category') === $cat->slug ? 'active' : '' }}">
                {{ $cat->name }} <small>({{ $cat->books_count }})</small>
            </a>
        @endforeach
    </div>

    {{-- BUKU --}}
    <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-4 row-cols-xl-5 g-3 g-md-4">
        @forelse($books as $book)
        <div class="col">
            <a href="{{ route('user.books.show', $book) }}" class="bk-card h-100">
                <div class="bk-cover">
                    <x-book-cover :book="$book" :eager="$loop->index < 5" />
                    @unless($book->isAvailable())
                        <span class="bk-ribbon">Habis</span>
                    @endunless
                </div>
                <div class="p-3">
                    <span class="bk-cat">{{ $book->category->name }}</span>
                    <h2 class="bk-name">{{ $book->title }}</h2>
                    <p class="bk-by">{{ $book->author }}</p>
                    <div class="bk-meta">
                        <span class="bk-avail {{ $book->isAvailable() ? '' : 'no' }}">
                            {{ $book->isAvailable() ? '● Tersedia' : '● Dipinjam' }}
                        </span>
                        @if(($book->reviews_count ?? 0) > 0)
                            <span class="bk-rate"><span style="color:#d99a1d">★</span> {{ number_format($book->reviews_avg_rating, 1) }}</span>
                        @else
                            <span class="bk-rate text-muted">{{ $book->pages ? $book->pages . ' hlm' : '' }}</span>
                        @endif
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5 text-muted">
                <i class="bi bi-search" style="font-size:3rem;opacity:.3"></i>
                <p class="mt-2">Tidak ada buku ditemukan.</p>
            </div>
        </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">{{ $books->withQueryString()->links('vendor.pagination.catalog') }}</div>
</div>
@endsection

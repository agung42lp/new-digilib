@extends('layouts.admin')

@section('title', 'Kelola Buku')
@section('page-title', 'Kelola Buku')

@php
  $activeTab = request('tab', 'books'); // books | categories | proposals
  use App\Models\{Category, BookProposal};
  $totalBooks      = \App\Models\Book::count();
  $totalCategories = Category::count();
  $pendingProposals= BookProposal::pending()->count();
@endphp

@section('page-subtitle')
  @if($activeTab === 'books') {{ number_format($totalBooks) }} judul terdaftar
  @elseif($activeTab === 'categories') {{ $totalCategories }} kategori
  @else {{ $pendingProposals }} usulan menunggu persetujuan
  @endif
@endsection

@section('content')
<style>
/* ── TABS ── */
.pg-tabs{display:flex;align-items:center;gap:2px;background:var(--white);border:1px solid var(--border);border-radius:10px;padding:5px;width:fit-content;margin-bottom:18px}
.pgt{font-family:'Syne',sans-serif;font-size:.62rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;padding:7px 16px;border-radius:7px;color:var(--muted-2);display:flex;align-items:center;gap:7px;text-decoration:none;white-space:nowrap;transition:all .15s}
.pgt.active{background:var(--green);color:#fff}
.pgt.warn-tab{--badge-bg:rgba(192,57,43,.2);--badge-c:#e06040}
.pgt .cnt{font-family:'Syne',sans-serif;font-size:.5rem;font-weight:700;padding:2px 6px;border-radius:4px;background:rgba(255,255,255,.2)}
.pgt:not(.active) .cnt{background:var(--surface);color:var(--muted-2)}
.pgt:not(.active) .cnt.warn{background:rgba(192,57,43,.1);color:var(--red)}

/* ── TABLE CHROME ── */
.tw{background:var(--white);border:1px solid var(--border);border-radius:12px;overflow:hidden}
.tw-toolbar{display:flex;align-items:center;gap:8px;padding:12px 16px;border-bottom:1px solid var(--border)}
.tw-head{display:flex;align-items:center;justify-content:space-between;padding:13px 16px;border-bottom:1px solid var(--border)}
.tw-title{font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted)}
.tw-search{display:flex;align-items:center;gap:7px;background:var(--surface);border:1.5px solid var(--border);border-radius:7px;padding:0 10px;height:32px;width:220px}
.tw-search input{border:none;background:none;font-size:.75rem;color:var(--ink);outline:none;width:100%}
.tw-sel{height:32px;padding:0 8px;border:1.5px solid var(--border);border-radius:7px;font-size:.75rem;color:var(--ink);background:var(--surface);outline:none}
.tw-space{flex:1}
table{width:100%;border-collapse:collapse}
thead th{font-family:'Syne',sans-serif;font-size:.56rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted-2);padding:10px 14px;text-align:left;border-bottom:1px solid var(--border);background:var(--surface)}
tbody td{font-size:.8rem;padding:11px 14px;border-bottom:1px solid var(--border);color:var(--ink);vertical-align:middle}
tbody tr:last-child td{border-bottom:none}
tbody tr:hover{background:rgba(245,251,252,.7)}
.row-actions{display:flex;align-items:center;justify-content:flex-end;gap:5px}
.ab{width:28px;height:28px;border-radius:6px;border:1.5px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:center;color:var(--muted);text-decoration:none;flex-shrink:0;transition:all .12s}
.ab:hover{border-color:var(--border-2)}
.ab.danger{border-color:rgba(192,57,43,.2);background:rgba(192,57,43,.07);color:var(--red)}
.ab.success{border-color:rgba(10,127,140,.2);background:var(--green-pale);color:var(--green)}
.ab.info{border-color:rgba(59,120,196,.2);background:rgba(59,120,196,.07);color:var(--blue)}
.tw-foot{display:flex;align-items:center;justify-content:space-between;padding:11px 16px;border-top:1px solid var(--border)}
.tw-foot-info{font-size:.72rem;color:var(--muted-2)}
.pager{display:flex;gap:4px}
.pg-btn{width:28px;height:28px;border-radius:6px;border:1.5px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:.72rem;color:var(--muted);text-decoration:none}
.pg-btn.active{background:var(--green);color:#fff;border-color:var(--green);font-weight:700}

/* ── BADGES ── */
.bdg{font-family:'Syne',sans-serif;font-size:.52rem;font-weight:700;letter-spacing:.03em;text-transform:uppercase;padding:3px 9px;border-radius:5px;display:inline-flex;align-items:center;gap:4px;white-space:nowrap}
.bdg-g{background:var(--green-pale);color:var(--green);border:1px solid var(--green-pale-2)}
.bdg-r{background:rgba(192,57,43,.08);color:var(--red);border:1px solid rgba(192,57,43,.2)}
.bdg-a{background:rgba(184,118,10,.08);color:var(--amber);border:1px solid rgba(184,118,10,.2)}
.bdg-m{background:var(--surface);color:var(--muted-2);border:1px solid var(--border)}

/* ── BUTTONS ── */
.btn-p{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;background:var(--green);color:#fff;padding:8px 16px;border-radius:8px;text-decoration:none;white-space:nowrap;border:none;cursor:pointer}
.btn-s{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;border:1.5px solid var(--border);color:var(--ink-2);padding:7px 14px;border-radius:8px;text-decoration:none;background:var(--white);cursor:pointer}
.btn-d{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;background:var(--red);color:#fff;padding:8px 16px;border-radius:8px;border:none;cursor:pointer}

/* ── MINI STAT ROW ── */
.mini-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:18px}
.ms-card{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:16px 18px}
.ms-label{font-family:'Syne',sans-serif;font-size:.56rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted-2);margin-bottom:5px;display:flex;align-items:center;gap:5px}
.ms-num{font-family:'Instrument Serif',serif;font-size:1.9rem;color:var(--ink);letter-spacing:-.04em;line-height:1}
.ms-sub{font-size:.67rem;color:var(--muted-2);margin-top:3px}

/* ── SLUG PILL ── */
.slug-pill{font-size:.68rem;font-family:monospace;background:var(--surface);border:1px solid var(--border);padding:2px 8px;border-radius:4px;color:var(--muted)}

/* ── CATEGORY INACTIVE ROW ── */
.row-inactive td{opacity:.55}

/* ── PROPOSER AVATAR ── */
.prop-av{width:22px;height:22px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:.5rem;font-weight:700;flex-shrink:0;vertical-align:middle;margin-right:5px}

/* ── MODAL ── */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(14,34,41,.5);z-index:100;align-items:center;justify-content:center}
.modal-overlay.open{display:flex}
.modal-box{background:var(--white);border-radius:16px;width:100%;max-width:500px;box-shadow:0 24px 60px rgba(0,0,0,.3);overflow:hidden}
.modal-box.wide{max-width:540px}
.mh{padding:18px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.mh-title{font-family:'Instrument Serif',serif;font-size:1.1rem;color:var(--ink)}
.mh-sub{font-size:.72rem;color:var(--muted);margin-top:2px}
.mh-close{width:28px;height:28px;border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--muted);border:1px solid var(--border);cursor:pointer;flex-shrink:0}
.mb{padding:20px 22px;display:flex;flex-direction:column;gap:13px}
.mf{display:flex;gap:8px;padding:14px 22px;border-top:1px solid var(--border);background:var(--surface)}
.fl{display:block;font-family:'Syne',sans-serif;font-size:.58rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--muted);margin-bottom:5px}
.fl span{color:var(--red)}
.fi{width:100%;height:40px;padding:0 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none;font-family:inherit}
.fi.readonly{background:var(--surface);color:var(--muted)}
.fta{width:100%;padding:9px 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none;resize:none;font-family:inherit}
.fsel{width:100%;height:40px;padding:0 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none}
.fhint{font-size:.65rem;color:var(--muted-2);margin-top:3px}
.f-row-2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.notice-w{display:flex;align-items:flex-start;gap:9px;padding:11px 13px;border-radius:8px;font-size:.77rem;line-height:1.5;background:rgba(184,118,10,.07);border:1px solid rgba(184,118,10,.2);color:#7a5000}
.notice-b{display:flex;align-items:flex-start;gap:9px;padding:11px 13px;border-radius:8px;font-size:.77rem;line-height:1.5;background:rgba(59,120,196,.07);border:1px solid rgba(59,120,196,.15);color:var(--blue)}
.book-preview-row{display:flex;gap:12px;padding:12px;background:var(--surface);border:1px solid var(--border);border-radius:10px}
.mini-cover-grad{width:42px;height:60px;border-radius:6px;flex-shrink:0;box-shadow:1px 2px 8px rgba(0,0,0,.12);display:flex;align-items:center;justify-content:center}
</style>

{{-- ══ FLASH MESSAGES ══ --}}
@if(session('success'))
<div style="display:flex;align-items:center;gap:10px;background:var(--green-pale);border:1px solid var(--green-pale-2);border-radius:10px;padding:11px 16px;font-size:.78rem;color:var(--green);margin-bottom:16px">
  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
  {{ session('success') }}
</div>
@endif
@if($errors->any())
<div style="background:rgba(192,57,43,.07);border:1px solid rgba(192,57,43,.2);border-radius:10px;padding:11px 16px;font-size:.78rem;color:var(--red);margin-bottom:16px">
  @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
</div>
@endif

{{-- ══ TAB NAVIGATION ══ --}}
<div class="pg-tabs">
  <a href="?tab=books" class="pgt {{ $activeTab==='books' ? 'active' : '' }}">
    Daftar Buku <span class="cnt">{{ number_format($totalBooks) }}</span>
  </a>
  <a href="?tab=categories" class="pgt {{ $activeTab==='categories' ? 'active' : '' }}">
    Kelola Kategori <span class="cnt">{{ $totalCategories }}</span>
  </a>
  @if(auth()->user()->role === 'admin')
  <a href="?tab=proposals" class="pgt {{ $activeTab==='proposals' ? 'active' : '' }}">
    Persetujuan Buku
    <span class="cnt {{ $pendingProposals > 0 ? 'warn' : '' }}">{{ $pendingProposals > 0 ? $pendingProposals : BookProposal::count() }}</span>
  </a>
  @endif
</div>

{{-- ════════════════════════════════════
     TAB 1 — DAFTAR BUKU
════════════════════════════════════ --}}
@if($activeTab === 'books')

<div class="tw">
  <div class="tw-toolbar">
    <form method="GET" style="display:contents" id="bookFilterForm">
      <input type="hidden" name="tab" value="books">
      <div class="tw-search">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--muted-2)" stroke-width="1.75"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, ISBN..." onchange="this.form.submit()">
      </div>
      <select name="category_id" class="tw-sel" onchange="this.form.submit()">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
      </select>
      <select name="status" class="tw-sel" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="available" {{ request('status')==='available' ? 'selected' : '' }}>Tersedia</option>
        <option value="empty" {{ request('status')==='empty' ? 'selected' : '' }}>Habis</option>
      </select>
    </form>
    <div class="tw-space"></div>
    <a href="{{ route('admin.books.create') }}" class="btn-p">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Tambah Buku
    </a>
  </div>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Judul Buku</th>
        <th>Penulis</th>
        <th>Kategori</th>
        <th>Stok</th>
        <th>Status</th>
        <th>Tgl Tambah</th>
        <th style="text-align:right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($books as $book)
      <tr>
        <td style="color:var(--muted-2);font-size:.7rem;white-space:nowrap">BK-{{ str_pad($book->id, 3, '0', STR_PAD_LEFT) }}</td>
        <td>
          <div class="cell-book">
            <x-book-cover :book="$book" class="thumb" />
            <div style="min-width:0">
              <div class="t">{{ $book->title }}</div>
              @if($book->isbn)<div class="a">ISBN {{ $book->isbn }}</div>@endif
            </div>
          </div>
        </td>
        <td style="font-size:.8rem">{{ $book->author }}</td>
        <td>
          @if($book->category)
            <span class="bdg bdg-m">{{ $book->category->name }}</span>
          @else
            <span style="font-size:.72rem;color:var(--muted-2)">—</span>
          @endif
        </td>
        <td>
          <span style="font-weight:600;{{ $book->stock == 0 ? 'color:var(--red)' : '' }}">{{ $book->stock }}</span>
        </td>
        <td>
          @if($book->stock > 0)
            <span class="bdg bdg-g">Tersedia</span>
          @else
            <span class="bdg bdg-r">Habis</span>
          @endif
        </td>
        <td style="font-size:.72rem;color:var(--muted-2);white-space:nowrap">{{ $book->created_at->translatedFormat('d M Y') }}</td>
        <td>
          <div class="row-actions">
            <a href="{{ route('admin.books.edit', $book) }}" class="ab" title="Edit">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            </a>
            <button class="ab danger" title="Hapus"
              onclick="openDeleteBook({{ $book->id }}, '{{ addslashes($book->title) }}')">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
            </button>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="8" style="text-align:center;padding:32px;color:var(--muted-2);font-size:.82rem">
        Tidak ada buku ditemukan
      </td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="tw-foot">
    <div class="tw-foot-info">Menampilkan {{ $books->firstItem() }}–{{ $books->lastItem() }} dari {{ number_format($books->total()) }} buku</div>
    <div class="pager">
      @if($books->onFirstPage())
        <span class="pg-btn" style="opacity:.4">‹</span>
      @else
        <a href="{{ $books->previousPageUrl() }}&tab=books" class="pg-btn">‹</a>
      @endif
      @foreach($books->getUrlRange(max(1, $books->currentPage()-2), min($books->lastPage(), $books->currentPage()+2)) as $page => $url)
        <a href="{{ $url }}&tab=books" class="pg-btn {{ $page == $books->currentPage() ? 'active' : '' }}">{{ $page }}</a>
      @endforeach
      @if($books->hasMorePages())
        <a href="{{ $books->nextPageUrl() }}&tab=books" class="pg-btn">›</a>
      @else
        <span class="pg-btn" style="opacity:.4">›</span>
      @endif
    </div>
  </div>
</div>

{{-- MODAL HAPUS BUKU --}}
<div class="modal-overlay" id="modalDeleteBook">
  <div class="modal-box">
    <div class="mh">
      <div><div class="mh-title" style="color:var(--red)">Hapus Buku</div></div>
      <div class="mh-close" onclick="closeModal('modalDeleteBook')">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </div>
    </div>
    <div class="mb">
      <p style="font-size:.82rem;color:var(--ink);line-height:1.6">
        Yakin ingin menghapus buku <strong id="deleteBookTitle"></strong>? Tindakan ini tidak bisa dibatalkan dan akan menghapus semua data terkait.
      </p>
      <div class="notice-w">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        <span>Riwayat peminjaman dan ulasan buku ini akan ikut terhapus.</span>
      </div>
    </div>
    <div class="mf">
      <form id="deleteBookForm" method="POST">
        @csrf @method('DELETE')
        <button type="submit" class="btn-d">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
          Ya, Hapus
        </button>
      </form>
      <button class="btn-s" onclick="closeModal('modalDeleteBook')">Batal</button>
    </div>
  </div>
</div>

@endif {{-- end tab books --}}

{{-- ════════════════════════════════════
     TAB 2 — KELOLA KATEGORI
════════════════════════════════════ --}}
@if($activeTab === 'categories')

<div class="tw">
  <div class="tw-head">
    <div class="tw-title">Daftar Kategori</div>
    <div style="display:flex;gap:8px">
      <button class="btn-p" onclick="openModal('modalAddCat')">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Kategori
      </button>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Kategori</th>
        <th>Slug</th>
        <th>Deskripsi</th>
        <th>Jumlah Buku</th>
        <th>Status</th>
        <th>Dibuat</th>
        <th style="text-align:right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($categories as $cat)
      <tr class="{{ isset($cat->is_active) && !$cat->is_active ? 'row-inactive' : '' }}">
        <td style="color:var(--muted-2);font-size:.7rem">KT-{{ str_pad($cat->id, 2, '0', STR_PAD_LEFT) }}</td>
        <td><div style="font-weight:600;font-size:.82rem">{{ $cat->name }}</div></td>
        <td><span class="slug-pill">{{ $cat->slug }}</span></td>
        <td style="font-size:.76rem;color:var(--muted);max-width:220px">{{ Str::limit($cat->description, 50) ?: '—' }}</td>
        <td>
          <span style="font-weight:700;font-size:.84rem">{{ $cat->books_count }}</span>
          <span style="font-size:.67rem;color:var(--muted-2);margin-left:3px">buku</span>
        </td>
        <td>
          @php $active = !isset($cat->is_active) || $cat->is_active @endphp
          @if($active)
            <span class="bdg bdg-g">Aktif</span>
          @else
            <span class="bdg bdg-r">Nonaktif</span>
          @endif
        </td>
        <td style="font-size:.72rem;color:var(--muted-2)">{{ $cat->created_at->translatedFormat('d M Y') }}</td>
        <td>
          <div class="row-actions">
            <button class="ab" title="Edit"
              onclick="openEditCat({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ addslashes($cat->slug) }}', '{{ addslashes($cat->description ?? '') }}', {{ isset($cat->is_active) ? ($cat->is_active ? 1 : 0) : 1 }})">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            </button>
            <button class="ab danger" title="Hapus"
              onclick="openDeleteCat({{ $cat->id }}, '{{ addslashes($cat->name) }}', {{ $cat->books_count }})">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
            </button>
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="8" style="text-align:center;padding:32px;color:var(--muted-2);font-size:.82rem">Belum ada kategori</td></tr>
      @endforelse
    </tbody>
  </table>
  <div class="tw-foot">
    <div class="tw-foot-info">{{ $categories->count() }} kategori terdaftar</div>
  </div>
</div>

{{-- MODAL TAMBAH KATEGORI --}}
<div class="modal-overlay" id="modalAddCat">
  <div class="modal-box wide">
    <div class="mh">
      <div>
        <div class="mh-title">Tambah Kategori</div>
        <div class="mh-sub">Buat kategori baru untuk pengelompokan koleksi</div>
      </div>
      <div class="mh-close" onclick="closeModal('modalAddCat')">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </div>
    </div>
    <form method="POST" action="{{ route('admin.categories.store') }}">
      @csrf
      <input type="hidden" name="_redirect_tab" value="categories">
      <div class="mb" style="gap:11px">
        <div>
          <label class="fl">Nama Kategori <span>*</span></label>
          <input class="fi" name="name" id="addCatName" placeholder="cth. Biografi, Agama, Olahraga..." required
            oninput="document.getElementById('addCatSlugPreview').value = slugify(this.value)">
          <div class="fhint">Nama akan ditampilkan di seluruh sistem dan form buku.</div>
        </div>
        <div>
          <label class="fl">Slug</label>
          <div style="position:relative">
            <input class="fi readonly" id="addCatSlugPreview" placeholder="otomatis dari nama" style="padding-right:52px" readonly>
            <span style="position:absolute;right:10px;top:50%;transform:translateY(-50%);font-family:'Syne',sans-serif;font-size:.5rem;font-weight:700;text-transform:uppercase;color:var(--muted-2)">AUTO</span>
          </div>
          <div class="fhint">Dibuat otomatis, digunakan sebagai identifier URL.</div>
        </div>
        <div>
          <label class="fl">Deskripsi</label>
          <textarea class="fta" name="description" rows="2" placeholder="Jelaskan jenis buku yang termasuk kategori ini (opsional)..."></textarea>
        </div>
        <div>
          <label class="fl">Status <span>*</span></label>
          <select class="fsel" name="is_active">
            <option value="1">Aktif — Tampil di seluruh sistem</option>
            <option value="0">Nonaktif — Tersembunyi dari form & filter</option>
          </select>
        </div>
      </div>
      <div class="mf">
        <button type="submit" class="btn-p">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
          Simpan Kategori
        </button>
        <button type="button" class="btn-s" onclick="closeModal('modalAddCat')">Batal</button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL EDIT KATEGORI --}}
<div class="modal-overlay" id="modalEditCat">
  <div class="modal-box wide">
    <div class="mh">
      <div>
        <div class="mh-title">Edit Kategori</div>
        <div class="mh-sub" id="editCatSubtitle">—</div>
      </div>
      <div class="mh-close" onclick="closeModal('modalEditCat')">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </div>
    </div>
    <form method="POST" id="editCatForm">
      @csrf @method('PUT')
      <input type="hidden" name="_redirect_tab" value="categories">
      <div class="mb" style="gap:11px">
        <div>
          <label class="fl">Nama Kategori <span>*</span></label>
          <input class="fi" name="name" id="editCatName" required
            oninput="document.getElementById('editCatSlug').value = slugify(this.value)">
        </div>
        <div>
          <label class="fl">Slug</label>
          <div style="position:relative">
            <input class="fi readonly" id="editCatSlug" style="padding-right:52px" readonly>
            <span style="position:absolute;right:10px;top:50%;transform:translateY(-50%);font-family:'Syne',sans-serif;font-size:.5rem;font-weight:700;text-transform:uppercase;color:var(--muted-2)">AUTO</span>
          </div>
        </div>
        <div>
          <label class="fl">Deskripsi</label>
          <textarea class="fta" name="description" id="editCatDesc" rows="2"></textarea>
        </div>
        <div>
          <label class="fl">Status <span>*</span></label>
          <select class="fsel" name="is_active" id="editCatActive">
            <option value="1">Aktif — Tampil di seluruh sistem</option>
            <option value="0">Nonaktif — Tersembunyi dari form & filter</option>
          </select>
        </div>
        <div class="notice-b" id="editCatNotice" style="display:none">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          <span id="editCatNoticeText"></span>
        </div>
      </div>
      <div class="mf">
        <button type="submit" class="btn-p">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
          Simpan Perubahan
        </button>
        <button type="button" class="btn-s" onclick="closeModal('modalEditCat')">Batal</button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL HAPUS KATEGORI --}}
<div class="modal-overlay" id="modalDeleteCat">
  <div class="modal-box">
    <div class="mh">
      <div class="mh-title" style="color:var(--red)">Hapus Kategori</div>
      <div class="mh-close" onclick="closeModal('modalDeleteCat')">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </div>
    </div>
    <div class="mb">
      <div style="display:flex;align-items:center;gap:12px;padding:13px 15px;background:var(--surface);border:1px solid var(--border);border-radius:10px">
        <div style="width:36px;height:36px;border-radius:8px;background:rgba(192,57,43,.08);border:1px solid rgba(192,57,43,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="1.75"><rect x="2" y="3" width="7" height="9" rx="1"/><rect x="2" y="15" width="7" height="6" rx="1"/><rect x="13" y="3" width="9" height="6" rx="1"/><rect x="13" y="12" width="9" height="9" rx="1"/></svg>
        </div>
        <div>
          <div style="font-weight:600;font-size:.84rem;color:var(--ink)" id="deleteCatName">—</div>
          <div style="font-size:.7rem;color:var(--muted-2)">
            <strong id="deleteCatCount" style="color:var(--ink)">0</strong> buku dalam kategori ini
          </div>
        </div>
      </div>
      <div class="notice-w">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        <span id="deleteCatWarn">Buku akan kehilangan kategorinya. Aksi ini tidak dapat dibatalkan.</span>
      </div>
    </div>
    <div class="mf">
      <form id="deleteCatForm" method="POST">
        @csrf @method('DELETE')
        <button type="submit" class="btn-d">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
          Ya, Hapus Kategori
        </button>
      </form>
      <button class="btn-s" onclick="closeModal('modalDeleteCat')">Batal</button>
    </div>
  </div>
</div>

@endif {{-- end tab categories --}}

{{-- ════════════════════════════════════
     TAB 3 — PERSETUJUAN BUKU (admin only)
════════════════════════════════════ --}}
@if($activeTab === 'proposals' && auth()->user()->role === 'admin')

@php
  $proposals     = \App\Models\BookProposal::with(['user','category'])->latest()->paginate(15);
  $pendingCount  = \App\Models\BookProposal::pending()->count();
  $approvedMonth = \App\Models\BookProposal::approved()->whereMonth('reviewed_at', now()->month)->count();
  $rejectedMonth = \App\Models\BookProposal::rejected()->whereMonth('reviewed_at', now()->month)->count();
@endphp

<div class="mini-stats">
  <div class="ms-card">
    <div class="ms-label">
      <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="var(--amber)" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      Menunggu Persetujuan
    </div>
    <div class="ms-num" style="color:var(--amber)">{{ $pendingCount }}</div>
    <div class="ms-sub">Diusulkan oleh petugas</div>
  </div>
  <div class="ms-card">
    <div class="ms-label">
      <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
      Disetujui Bulan Ini
    </div>
    <div class="ms-num" style="color:var(--green)">{{ $approvedMonth }}</div>
    <div class="ms-sub">Buku berhasil ditambahkan</div>
  </div>
  <div class="ms-card">
    <div class="ms-label">
      <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      Ditolak Bulan Ini
    </div>
    <div class="ms-num" style="color:var(--red)">{{ $rejectedMonth }}</div>
    <div class="ms-sub">Usulan tidak memenuhi syarat</div>
  </div>
</div>

<div class="tw">
  <div class="tw-head">
    <div class="tw-title">Usulan Buku dari Petugas</div>
    <select class="tw-sel" style="height:30px;font-size:.72rem" onchange="location='?tab=proposals&status='+this.value">
      <option value="">Semua Status</option>
      <option value="pending" {{ request('status')==='pending' ? 'selected' : '' }}>Menunggu</option>
      <option value="approved" {{ request('status')==='approved' ? 'selected' : '' }}>Disetujui</option>
      <option value="rejected" {{ request('status')==='rejected' ? 'selected' : '' }}>Ditolak</option>
    </select>
  </div>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Judul Buku</th>
        <th>Penulis</th>
        <th>Kategori</th>
        <th>Diusulkan Oleh</th>
        <th>Tgl Usulan</th>
        <th>Status</th>
        <th style="text-align:right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($proposals as $p)
      <tr style="{{ !$p->isPending() ? 'opacity:.72' : '' }}">
        <td style="color:var(--muted-2);font-size:.7rem">USL-{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</td>
        <td>
          <div style="font-weight:500">{{ $p->title }}</div>
          @if($p->isbn)<div style="font-size:.67rem;color:var(--muted-2)">ISBN: {{ $p->isbn }}</div>@endif
        </td>
        <td style="font-size:.8rem">{{ $p->author }}</td>
        <td>
          @if($p->category)
            <span class="bdg bdg-m">{{ $p->category->name }}</span>
          @else <span style="color:var(--muted-2);font-size:.72rem">—</span> @endif
        </td>
        <td>
          @php
            $initials = collect(explode(' ', $p->user->name))->take(2)->map(fn($w)=>strtoupper($w[0]))->implode('');
          @endphp
          <span class="prop-av" style="background:var(--green-pale);color:var(--green)">{{ $initials }}</span>
          <span style="font-size:.78rem">{{ $p->user->name }}</span>
        </td>
        <td style="font-size:.72rem;color:var(--muted-2)">{{ $p->created_at->translatedFormat('d M Y') }}</td>
        <td><span class="bdg {{ $p->status_badge }}">{{ $p->status_label }}</span></td>
        <td>
          <div class="row-actions">
            @if($p->isPending())
              <button class="ab success" title="Setujui"
                onclick="openApproveModal({{ $p->id }}, '{{ addslashes($p->title) }}', '{{ addslashes($p->author) }}', '{{ $p->isbn ?? '' }}', '{{ $p->category?->name ?? '' }}')">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              </button>
            @endif
            <button class="ab info" title="Detail"
              onclick="openDetailModal({{ $p->id }}, '{{ addslashes($p->title) }}', '{{ addslashes($p->author) }}', '{{ $p->isbn ?? '' }}', '{{ addslashes($p->synopsis ?? '') }}', '{{ addslashes($p->reason) }}', '{{ $p->category?->name ?? '' }}', '{{ $p->user->name }}', '{{ $p->admin_note ?? '' }}')">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
            @if($p->isPending())
              <button class="ab danger" title="Tolak"
                onclick="openRejectModal({{ $p->id }}, '{{ addslashes($p->title) }}')">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
              </button>
            @endif
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="8" style="text-align:center;padding:32px;color:var(--muted-2);font-size:.82rem">Tidak ada usulan</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="tw-foot">
    <div class="tw-foot-info">Menampilkan {{ $proposals->firstItem() ?? 0 }}–{{ $proposals->lastItem() ?? 0 }} dari {{ $proposals->total() }} usulan</div>
    <div class="pager">
      @foreach($proposals->getUrlRange(1, $proposals->lastPage()) as $page => $url)
        <a href="{{ $url }}&tab=proposals" class="pg-btn {{ $page == $proposals->currentPage() ? 'active' : '' }}">{{ $page }}</a>
      @endforeach
    </div>
  </div>
</div>

{{-- MODAL DETAIL USULAN --}}
<div class="modal-overlay" id="modalDetail">
  <div class="modal-box wide">
    <div class="mh">
      <div>
        <div class="mh-title">Detail Usulan</div>
        <div class="mh-sub" id="detailSubtitle">—</div>
      </div>
      <div class="mh-close" onclick="closeModal('modalDetail')">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </div>
    </div>
    <div class="mb">
      <div class="book-preview-row">
        <div class="mini-cover-grad" style="background:linear-gradient(150deg,#3b78c4,#0d3054)">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.5)" stroke-width="1.75"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        </div>
        <div style="flex:1">
          <div style="font-weight:600;font-size:.84rem;color:var(--ink)" id="detailTitle">—</div>
          <div style="font-size:.7rem;color:var(--muted-2);margin-top:2px" id="detailAuthorCat">—</div>
          <div style="font-size:.68rem;color:var(--muted-2);margin-top:1px" id="detailIsbn">—</div>
        </div>
      </div>
      <div id="detailSynopsisWrap" style="display:none">
        <div style="font-family:'Syne',sans-serif;font-size:.52rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--muted-2);margin-bottom:4px">Sinopsis</div>
        <div style="font-size:.78rem;color:var(--ink);line-height:1.55;background:var(--surface);border:1px solid var(--border);padding:10px 12px;border-radius:8px" id="detailSynopsis"></div>
      </div>
      <div>
        <div style="font-family:'Syne',sans-serif;font-size:.52rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--muted-2);margin-bottom:4px">Alasan Pengajuan</div>
        <div style="font-size:.78rem;color:var(--ink);line-height:1.55;background:var(--surface);border:1px solid var(--border);padding:10px 12px;border-radius:8px" id="detailReason">—</div>
      </div>
      <div id="detailAdminNoteWrap" style="display:none">
        <div style="font-family:'Syne',sans-serif;font-size:.52rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--muted-2);margin-bottom:4px">Catatan Admin</div>
        <div style="font-size:.78rem;color:var(--ink);line-height:1.55;background:rgba(192,57,43,.05);border:1px solid rgba(192,57,43,.15);padding:10px 12px;border-radius:8px" id="detailAdminNote"></div>
      </div>
    </div>
    <div class="mf">
      <button class="btn-s" onclick="closeModal('modalDetail')">Tutup</button>
    </div>
  </div>
</div>

{{-- MODAL SETUJUI USULAN --}}
<div class="modal-overlay" id="modalApprove">
  <div class="modal-box">
    <div class="mh">
      <div><div class="mh-title">Setujui Usulan Buku?</div><div class="mh-sub">Buku akan otomatis ditambahkan ke koleksi</div></div>
      <div class="mh-close" onclick="closeModal('modalApprove')">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </div>
    </div>
    <form method="POST" id="approveForm">
      @csrf
      <div class="mb">
        <div class="book-preview-row">
          <div class="mini-cover-grad" style="background:linear-gradient(150deg,#0a7f8c,#08616d)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.5)" stroke-width="1.75"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
          </div>
          <div style="flex:1">
            <div style="font-weight:600;font-size:.84rem;color:var(--ink)" id="approveTitle">—</div>
            <div style="font-size:.7rem;color:var(--muted-2);margin-top:2px" id="approveAuthorCat">—</div>
          </div>
        </div>
        <div>
          <label class="fl">Jumlah Stok Awal <span>*</span></label>
          <input class="fi" type="number" name="stock" value="1" min="1" required>
          <div class="fhint">Berapa eksemplar yang tersedia saat ini?</div>
        </div>
        <div>
          <label class="fl">Catatan (opsional)</label>
          <textarea class="fta" name="admin_note" rows="2" placeholder="cth. Stok disesuaikan, perlu verifikasi ISBN..."></textarea>
        </div>
      </div>
      <div class="mf">
        <button type="submit" class="btn-p">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
          Ya, Setujui & Tambah Buku
        </button>
        <button type="button" class="btn-s" onclick="closeModal('modalApprove')">Periksa Lagi</button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL TOLAK USULAN --}}
<div class="modal-overlay" id="modalReject">
  <div class="modal-box">
    <div class="mh">
      <div><div class="mh-title" style="color:var(--red)">Tolak Usulan?</div><div class="mh-sub" id="rejectSubtitle">—</div></div>
      <div class="mh-close" onclick="closeModal('modalReject')">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </div>
    </div>
    <form method="POST" id="rejectForm">
      @csrf
      <div class="mb">
        <div>
          <label class="fl">Alasan Penolakan <span>*</span></label>
          <textarea class="fta" name="admin_note" rows="3"
            placeholder="cth. Buku sudah ada di koleksi, data tidak lengkap, tidak relevan..." required></textarea>
          <div class="fhint">Alasan ini akan dilihat oleh petugas yang mengajukan.</div>
        </div>
      </div>
      <div class="mf">
        <button type="submit" class="btn-d">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          Ya, Tolak Usulan
        </button>
        <button type="button" class="btn-s" onclick="closeModal('modalReject')">Batal</button>
      </div>
    </form>
  </div>
</div>

@endif {{-- end tab proposals --}}

@endsection

@push('scripts')
<script>
// ── MODAL HELPERS ────────────────────────────────────────────────────────────
function openModal(id) { document.getElementById(id).classList.add('open') }
function closeModal(id) { document.getElementById(id).classList.remove('open') }
document.querySelectorAll('.modal-overlay').forEach(el => {
  el.addEventListener('click', e => { if(e.target === el) el.classList.remove('open') })
})

// ── SLUG ─────────────────────────────────────────────────────────────────────
function slugify(s) {
  return s.toLowerCase().replace(/[^a-z0-9\s-]/g,'').trim().replace(/[\s-]+/g,'-')
}

// ── DELETE BOOK ───────────────────────────────────────────────────────────────
function openDeleteBook(id, title) {
  document.getElementById('deleteBookTitle').textContent = title
  document.getElementById('deleteBookForm').action = '/admin/books/'+id
  openModal('modalDeleteBook')
}

// ── CATEGORY MODALS ───────────────────────────────────────────────────────────
function openEditCat(id, name, slug, desc, isActive) {
  document.getElementById('editCatSubtitle').textContent = 'ID: KT-'+String(id).padStart(2,'0')
  document.getElementById('editCatName').value = name
  document.getElementById('editCatSlug').value = slug
  document.getElementById('editCatDesc').value = desc
  document.getElementById('editCatActive').value = isActive ? '1' : '0'
  document.getElementById('editCatForm').action = '/admin/categories/'+id
  const notice = document.getElementById('editCatNotice')
  const booksCount = document.querySelector('[onclick*="openDeleteCat('+id+',"]')
  notice.style.display = 'flex'
  document.getElementById('editCatNoticeText').textContent =
    'Perubahan nama kategori akan diperbarui di seluruh data buku secara otomatis.'
  openModal('modalEditCat')
}

function openDeleteCat(id, name, count) {
  document.getElementById('deleteCatName').textContent = name
  document.getElementById('deleteCatCount').textContent = count
  document.getElementById('deleteCatWarn').textContent =
    count > 0
      ? count + ' buku akan kehilangan kategorinya dan menjadi tidak terkategori. Aksi ini tidak dapat dibatalkan.'
      : 'Kategori ini tidak memiliki buku. Aman untuk dihapus.'
  document.getElementById('deleteCatForm').action = '/admin/categories/'+id
  openModal('modalDeleteCat')
}

// ── PROPOSALS MODALS ──────────────────────────────────────────────────────────
function openDetailModal(id, title, author, isbn, synopsis, reason, catName, proposer, adminNote) {
  document.getElementById('detailSubtitle').textContent = 'Diusulkan oleh ' + proposer
  document.getElementById('detailTitle').textContent = title
  document.getElementById('detailAuthorCat').textContent = author + (catName ? ' · ' + catName : '')
  document.getElementById('detailIsbn').textContent = isbn ? 'ISBN: ' + isbn : ''
  document.getElementById('detailReason').textContent = reason

  const synWrap = document.getElementById('detailSynopsisWrap')
  if (synopsis) {
    synWrap.style.display = 'block'
    document.getElementById('detailSynopsis').textContent = synopsis
  } else { synWrap.style.display = 'none' }

  const noteWrap = document.getElementById('detailAdminNoteWrap')
  if (adminNote) {
    noteWrap.style.display = 'block'
    document.getElementById('detailAdminNote').textContent = adminNote
  } else { noteWrap.style.display = 'none' }

  openModal('modalDetail')
}

function openApproveModal(id, title, author, isbn, catName) {
  document.getElementById('approveTitle').textContent = title
  document.getElementById('approveAuthorCat').textContent = author + (catName ? ' · ' + catName : '') + (isbn ? ' · ISBN: '+isbn : '')
  document.getElementById('approveForm').action = '/admin/books/proposals/'+id+'/approve'
  openModal('modalApprove')
}

function openRejectModal(id, title) {
  document.getElementById('rejectSubtitle').textContent = '"' + title + '"'
  document.getElementById('rejectForm').action = '/admin/books/proposals/'+id+'/reject'
  openModal('modalReject')
}
</script>
@endpush

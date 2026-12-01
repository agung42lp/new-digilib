@extends('layouts.admin')
@section('title', 'Pencarian')
@section('page-title', 'Pencarian')
@section('page-subtitle', $q !== '' ? 'Hasil untuk “' . $q . '”' : 'Cari buku, anggota, dan peminjaman')

@push('styles')
<style>
.sr-sec{margin-bottom:22px}
.sr-h{display:flex;align-items:center;justify-content:space-between;font-family:'Syne',sans-serif;font-size:.66rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin:0 2px 10px}
.sr-h span{background:var(--green-pale);color:var(--green);border-radius:99px;padding:2px 9px}
.sr-row{display:flex;align-items:center;gap:12px;padding:11px 16px;border-bottom:1px solid var(--border);text-decoration:none;color:inherit;transition:background .12s}
.sr-row:last-child{border-bottom:none}
.sr-row:hover{background:var(--off)}
.sr-main{flex:1;min-width:0}
.sr-empty{text-align:center;padding:60px 0;color:var(--muted-2);font-size:.88rem}
.sr-none{padding:16px;font-size:.8rem;color:var(--muted-2)}
</style>
@endpush

@section('content')
@php $isAdmin = auth()->user()->isAdmin(); $total = $books->count() + $borrowings->count() + $users->count(); @endphp

@if(mb_strlen($q) < 2)
  <div class="sr-empty">Ketik minimal 2 huruf di kolom pencarian di atas.</div>
@elseif($total === 0)
  <div class="sr-empty">Tidak ada hasil untuk “{{ $q }}”. Coba kata kunci lain.</div>
@else

  <div class="sr-sec">
    <div class="sr-h">Buku <span>{{ $books->count() }}</span></div>
    <div class="dl-card">
      @forelse($books as $book)
        <a class="sr-row" href="{{ $isAdmin ? route('admin.books.show', $book) : route('user.books.show', $book) }}">
          <x-book-cover :book="$book" class="thumb" />
          <div class="sr-main cell-book"><div><div class="t">{{ $book->title }}</div><div class="a">{{ $book->author }} · stok {{ $book->stock }}</div></div></div>
        </a>
      @empty <div class="sr-none">Tidak ada buku yang cocok.</div> @endforelse
    </div>
  </div>

  <div class="sr-sec">
    <div class="sr-h">Peminjaman <span>{{ $borrowings->count() }}</span></div>
    <div class="dl-card">
      @forelse($borrowings as $b)
        @php $tab = match($b->status) { 'returning' => 'returning', 'returned' => 'returned', 'rejected' => 'rejected', default => 'borrowing' }; @endphp
        <a class="sr-row" href="{{ route('admin.borrowings.index', ['tab' => $tab, 'search' => $q]) }}">
          <div class="avatar-sm">{{ mb_strtoupper(mb_substr($b->user->name, 0, 1)) }}</div>
          <div class="sr-main cell-book"><div><div class="t">{{ $b->user->name }}</div><div class="a">{{ $b->book->title }} · {{ $b->borrow_date->translatedFormat('d M Y') }}</div></div></div>
          <span class="dl-badge dl-badge-muted">{{ $b->status_label }}</span>
        </a>
      @empty <div class="sr-none">Tidak ada peminjaman yang cocok.</div> @endforelse
    </div>
  </div>

  @if($isAdmin)
  <div class="sr-sec">
    <div class="sr-h">Anggota <span>{{ $users->count() }}</span></div>
    <div class="dl-card">
      @forelse($users as $u)
        <a class="sr-row" href="{{ route('admin.users.index', ['search' => $u->email]) }}">
          <div class="avatar-sm">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</div>
          <div class="sr-main cell-book"><div><div class="t">{{ $u->name }}</div><div class="a">{{ $u->email }}</div></div></div>
        </a>
      @empty <div class="sr-none">Tidak ada anggota yang cocok.</div> @endforelse
    </div>
  </div>
  @endif
@endif
@endsection

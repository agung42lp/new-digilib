@extends('layouts.admin')
@section('title','Kelola Kategori')
@section('page-title','Kategori')
@section('page-subtitle','Kelola kategori koleksi buku')

@push('styles')
<style>
.v5-cat-layout{display:grid;grid-template-columns:300px 1fr;gap:20px;align-items:start}
.v5-form-card{background:var(--white);border:1px solid var(--border);border-radius:12px;overflow:hidden}
.v5-form-header{padding:16px 20px;border-bottom:1px solid var(--border)}
.v5-form-title{font-family:'Instrument Serif',serif;font-size:1rem;color:var(--ink)}
.v5-form-sub{font-size:.72rem;color:var(--muted);margin-top:2px}
.v5-form-body{padding:18px 20px}
.v5-fl{display:block;font-family:'Syne',sans-serif;font-size:.59rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--muted);margin-bottom:5px}
.v5-fl span{color:var(--red)}
.v5-fi{width:100%;height:40px;padding:0 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none;transition:border-color .2s;font-family:inherit;margin-bottom:12px}
.v5-fi:focus{border-color:var(--green);box-shadow:0 0 0 3px rgba(10,127,140,.08)}
.v5-ft{width:100%;padding:9px 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none;resize:none;font-family:inherit;transition:border-color .2s;margin-bottom:12px}
.v5-ft:focus{border-color:var(--green);box-shadow:0 0 0 3px rgba(10,127,140,.08)}
.v5-hint{font-size:.64rem;color:var(--muted-2);margin-bottom:12px;margin-top:-8px}
.cat-table-wrap{background:var(--white);border:1px solid var(--border);border-radius:12px;overflow:hidden}
.cat-table-head{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid var(--border)}
.cat-table-title{font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--muted)}
.cat-count{font-family:'Syne',sans-serif;font-size:.6rem;font-weight:700;padding:3px 9px;border-radius:99px;background:var(--surface);color:var(--muted-2);border:1px solid var(--border)}
.cat-row{display:flex;align-items:center;padding:13px 18px;border-bottom:1px solid var(--border);gap:12px;transition:background .12s}
.cat-row:last-child{border-bottom:none}
.cat-row:hover{background:var(--off)}
.cat-icon{width:38px;height:38px;border-radius:8px;background:var(--green-pale);border:1px solid var(--green-pale-2);display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:700;font-size:.95rem;color:var(--green);flex-shrink:0}
.cat-name{font-size:.84rem;font-weight:600;color:var(--ink);line-height:1.2}
.cat-slug{font-family:'Syne',sans-serif;font-size:.58rem;color:var(--muted-2);margin-top:2px}
.cat-meta{flex:1}
.cat-desc{font-size:.74rem;color:var(--muted);max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.cat-book-count{font-family:'Syne',sans-serif;font-size:.6rem;font-weight:700;padding:3px 10px;border-radius:99px;background:var(--blue-pale);color:var(--blue);white-space:nowrap}
.cat-actions{display:flex;align-items:center;gap:4px;flex-shrink:0}
.v5-action-btn{width:28px;height:28px;border-radius:7px;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;transition:all .15s;color:var(--muted);background:none;border:none}
.v5-action-btn:hover{background:var(--surface);color:var(--ink)}
.v5-action-btn.danger:hover{background:var(--red-pale);color:var(--red)}
.v5-action-btn.edit:hover{background:var(--amber-pale);color:var(--amber)}
.cat-empty{text-align:center;padding:48px 0;color:var(--muted-2);font-size:.82rem}
/* Modal edit category */
.modal-content{border:1px solid var(--border);border-radius:16px}
.modal-title{font-family:'Instrument Serif',serif;font-size:1.1rem;color:var(--ink);font-weight:400}
.modal .v5-fl{margin-bottom:5px}
.modal .v5-fi,.modal .v5-ft{margin-bottom:0}
</style>
@endpush

@section('content')
<div class="v5-cat-layout">

  {{-- ─── ADD FORM ─── --}}
  <div>
    <div class="v5-form-card">
      <div class="v5-form-header">
        <div class="v5-form-title">Tambah Kategori</div>
        <div class="v5-form-sub">Kategori baru akan langsung aktif</div>
      </div>
      <div class="v5-form-body">
        <form method="POST" action="{{ route('admin.categories.store') }}">
          @csrf

          <label class="v5-fl">Nama Kategori <span>*</span></label>
          <input type="text" name="name" class="v5-fi" required placeholder="cth. Fiksi, Sejarah…" value="{{ old('name') }}">

          <label class="v5-fl">Deskripsi</label>
          <textarea name="description" class="v5-ft" rows="2" placeholder="Deskripsi singkat kategori…">{{ old('description') }}</textarea>

          <button type="submit" class="btn-dl-primary" style="width:100%;justify-content:center;margin-top:4px">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>Tambah Kategori
          </button>
        </form>
      </div>
    </div>
  </div>

  {{-- ─── TABLE ─── --}}
  <div class="cat-table-wrap">
    <div class="cat-table-head">
      <span class="cat-table-title">Semua Kategori</span>
      <span class="cat-count">{{ $categories->count() }} total</span>
    </div>

    @forelse($categories as $cat)
    <div class="cat-row">
      <div class="cat-icon">{{ mb_strtoupper(mb_substr($cat->name,0,1)) }}</div>
      <div class="cat-meta">
        <div class="cat-name">{{ $cat->name }}</div>
        <div class="cat-slug">{{ $cat->slug }}</div>
        @if($cat->description)
          <div class="cat-desc">{{ $cat->description }}</div>
        @endif
      </div>
      <span class="cat-book-count">{{ $cat->books_count }} buku</span>
      <div class="cat-actions">
        <button class="v5-action-btn edit" data-bs-toggle="modal" data-bs-target="#editCat{{ $cat->id }}" title="Edit">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        </button>
        <form method="POST" action="{{ route('admin.categories.destroy',$cat) }}" onsubmit="return confirm('Hapus kategori \'{{ addslashes($cat->name) }}\'?\n\nBuku dalam kategori ini juga akan terhapus.')">
          @csrf @method('DELETE')
          <button type="submit" class="v5-action-btn danger" title="Hapus">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
          </button>
        </form>
      </div>
    </div>
    @empty
    <div class="cat-empty">
      <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 10px;display:block;opacity:.3"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
      Belum ada kategori. Tambahkan kategori pertama!
    </div>
    @endforelse
  </div>

</div>

{{-- ─── EDIT MODALS ─── --}}
@foreach($categories as $cat)
<div class="modal fade" id="editCat{{ $cat->id }}" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Kategori</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="{{ route('admin.categories.update',$cat) }}">
        @csrf @method('PUT')
        <div class="modal-body" style="display:flex;flex-direction:column;gap:13px">
          <div>
            <label class="v5-fl">Nama <span>*</span></label>
            <input type="text" name="name" class="v5-fi" value="{{ $cat->name }}" required style="margin-bottom:0">
          </div>
          <div>
            <label class="v5-fl">Deskripsi</label>
            <textarea name="description" class="v5-ft" rows="2" style="margin-bottom:0">{{ $cat->description }}</textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-dl-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn-dl-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endforeach
@endsection


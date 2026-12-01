@extends('layouts.admin')

@section('title', 'Edit Buku')
@section('page-title', 'Edit Buku')
@section('page-subtitle', 'Perbarui data koleksi · ' . $book->title)

@section('content')
<style>
.back-btn{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.63rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--muted);padding:6px 12px;border:1.5px solid var(--border);border-radius:7px;background:var(--surface);text-decoration:none;margin-bottom:20px}
.fc{background:var(--white);border:1px solid var(--border);border-radius:14px;overflow:hidden;max-width:820px}
.fch{padding:18px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.fc-title{font-family:'Instrument Serif',serif;font-size:1.1rem;color:var(--ink)}
.fc-sub{font-size:.74rem;color:var(--muted);margin-top:2px}
.fb{padding:22px;display:flex;flex-direction:column;gap:16px}
.ff{padding:16px 22px;border-top:1px solid var(--border);background:var(--surface);display:flex;align-items:center;gap:8px}
.fl{display:block;font-family:'Syne',sans-serif;font-size:.58rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--muted);margin-bottom:5px}
.fl span{color:var(--red)}
.fi{width:100%;height:40px;padding:0 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none;font-family:inherit;transition:border-color .15s}
.fi:focus{border-color:var(--green)}
.fsel{width:100%;height:40px;padding:0 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none}
.fta{width:100%;padding:10px 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none;resize:vertical;font-family:inherit}
.fta:focus,.fi:focus,.fsel:focus{border-color:var(--green)}
.fhint{font-size:.65rem;color:var(--muted-2);margin-top:3px}
.ferr{font-size:.65rem;color:var(--red);margin-top:3px}
.fr2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.fr3{display:grid;grid-template-columns:2fr 1fr 1fr;gap:14px}
.fr4{display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:14px}
.cover-box{display:flex;align-items:flex-end;gap:14px;padding:14px;background:var(--surface);border-radius:10px;border:1px solid var(--border)}
.cover-prev{width:60px;height:84px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:1px 2px 8px rgba(0,0,0,.12);overflow:hidden;background:linear-gradient(150deg,#0a7f8c,#08616d)}
.cover-prev img{width:100%;height:100%;object-fit:cover}
.btn-p{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;background:var(--green);color:#fff;padding:8px 16px;border-radius:8px;border:none;cursor:pointer}
.btn-s{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;border:1.5px solid var(--border);color:var(--ink-2);padding:7px 14px;border-radius:8px;text-decoration:none;background:var(--white)}
.btn-d{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;background:var(--red);color:#fff;padding:8px 16px;border-radius:8px;border:none;cursor:pointer}
.upload-btn{display:inline-flex;align-items:center;gap:6px;font-family:'Syne',sans-serif;font-size:.6rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;border:1.5px solid var(--border);color:var(--ink-2);padding:6px 12px;border-radius:7px;cursor:pointer;background:var(--white)}
.sect-label{font-family:'Syne',sans-serif;font-size:.56rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted-2);padding-bottom:10px;border-bottom:1px solid var(--border);margin-bottom:2px}
.id-pill{font-family:'Syne',sans-serif;font-size:.55rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;background:var(--surface);border:1px solid var(--border);padding:4px 10px;border-radius:5px;color:var(--muted-2)}
/* modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(14,34,41,.5);z-index:100;align-items:center;justify-content:center}
.modal-overlay.open{display:flex}
.modal-box{background:var(--white);border-radius:16px;width:100%;max-width:460px;box-shadow:0 24px 60px rgba(0,0,0,.3);overflow:hidden}
.mh{padding:18px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.mh-title{font-family:'Instrument Serif',serif;font-size:1.1rem;color:var(--ink)}
.mh-close{width:28px;height:28px;border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--muted);border:1px solid var(--border);cursor:pointer}
.mb{padding:20px 22px;display:flex;flex-direction:column;gap:12px}
.mf{display:flex;gap:8px;padding:14px 22px;border-top:1px solid var(--border);background:var(--surface)}
.notice-w{display:flex;align-items:flex-start;gap:9px;padding:11px 13px;border-radius:8px;font-size:.77rem;line-height:1.5;background:rgba(184,118,10,.07);border:1px solid rgba(184,118,10,.2);color:#7a5000}
</style>

<a href="{{ route('admin.books.index') }}" class="back-btn">
  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
  Kembali ke Daftar Buku
</a>

<form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="fc">
  <div class="fch">
    <div>
      <div class="fc-title">Edit Buku</div>
      <div class="fc-sub">Perbarui data buku yang sudah ada</div>
    </div>
    <span class="id-pill">BK-{{ str_pad($book->id, 3, '0', STR_PAD_LEFT) }}</span>
  </div>
  <div class="fb">

    {{-- Cover --}}
    <div>
      <div class="sect-label">Cover Buku</div>
      <div class="cover-box" style="margin-top:10px">
        <div class="cover-prev" id="coverPreview">
          @if($book->cover)
            <img src="{{ $book->cover_url }}" alt="cover" referrerpolicy="no-referrer">
          @else
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.4)" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
          @endif
        </div>
        <div>
          <div style="font-size:.82rem;font-weight:500;color:var(--ink);margin-bottom:3px">
            {{ $book->cover ? 'Ganti Cover' : 'Cover Buku' }}
          </div>
          <div style="font-size:.72rem;color:var(--muted-2);margin-bottom:8px">JPG/PNG, maks. 2MB (kosongkan jika tidak diganti)</div>
          <label class="upload-btn">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            {{ $book->cover ? 'Ganti Cover' : 'Upload Cover' }}
            <input type="file" name="cover" accept="image/*" style="display:none" onchange="previewCover(this)">
          </label>
        </div>
      </div>
      @error('cover')<div class="ferr">{{ $message }}</div>@enderror
    </div>

    {{-- Info Utama --}}
    <div>
      <div class="sect-label">Informasi Utama</div>
      <div style="margin-top:10px" class="fr3">
        <div>
          <label class="fl">Judul Buku <span>*</span></label>
          <input class="fi" name="title" value="{{ old('title', $book->title) }}" required>
          @error('title')<div class="ferr">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="fl">Stok <span>*</span></label>
          <input class="fi" type="number" name="stock" value="{{ old('stock', $book->stock) }}" min="0" required>
          @error('stock')<div class="ferr">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="fl">Tahun Terbit</label>
          <input class="fi" type="number" name="publish_date" value="{{ old('publish_date', $book->publish_date ? \Carbon\Carbon::parse($book->publish_date)->year : '') }}">
        </div>
      </div>
    </div>

    <div class="fr2">
      <div>
        <label class="fl">Penulis <span>*</span></label>
        <input class="fi" name="author" value="{{ old('author', $book->author) }}" required>
        @error('author')<div class="ferr">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="fl">Penerbit <span>*</span></label>
        <input class="fi" name="publisher" value="{{ old('publisher', $book->publisher) }}" required>
        @error('publisher')<div class="ferr">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="fr2">
      <div>
        <label class="fl">Kategori <span>*</span></label>
        <select class="fsel" name="category_id" required>
          <option value="">— Pilih Kategori —</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
        @error('category_id')<div class="ferr">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="fl">ISBN</label>
        <input class="fi" name="isbn" value="{{ old('isbn', $book->isbn) }}" placeholder="978-xxx-xxx-xxx-x">
        @error('isbn')<div class="ferr">{{ $message }}</div>@enderror
      </div>
    </div>

    {{-- Dimensi --}}
    <div>
      <div class="sect-label" style="cursor:pointer;display:flex;align-items:center;gap:6px" onclick="toggleDim()">
        Dimensi Fisik
        <span id="dimToggleIcon" style="font-size:.7rem;color:var(--muted-2);font-family:'Syne',sans-serif;font-weight:700">
          {{ $book->pages || $book->width ? '(klik untuk sembunyikan)' : '(opsional, klik untuk isi)' }}
        </span>
      </div>
      <div id="dimFields" style="{{ $book->pages || $book->width ? 'display:block' : 'display:none' }};margin-top:10px">
        <div class="fr4">
          <div>
            <label class="fl">Halaman</label>
            <input class="fi" type="number" name="pages" value="{{ old('pages', $book->pages) }}" placeholder="0">
          </div>
          <div>
            <label class="fl">Lebar (cm)</label>
            <input class="fi" type="number" step="0.1" name="width" value="{{ old('width', $book->width) }}" placeholder="0.0">
          </div>
          <div>
            <label class="fl">Tinggi (cm)</label>
            <input class="fi" type="number" step="0.1" name="height" value="{{ old('height', $book->height) }}" placeholder="0.0">
          </div>
          <div>
            <label class="fl">Berat (g)</label>
            <input class="fi" type="number" step="0.1" name="weight" value="{{ old('weight', $book->weight) }}" placeholder="0">
          </div>
        </div>
        <div style="margin-top:14px">
          <label class="fl">Bahasa</label>
          <select class="fsel" name="language" style="width:200px">
            <option value="">— Pilih Bahasa —</option>
            @foreach(['Indonesia','Inggris','Arab','Lainnya'] as $lang)
              <option value="{{ $lang }}" {{ old('language', $book->language) === $lang ? 'selected' : '' }}>{{ $lang }}</option>
            @endforeach
          </select>
        </div>
      </div>
    </div>

    {{-- Sinopsis --}}
    <div>
      <label class="fl">Sinopsis / Deskripsi</label>
      <textarea class="fta" name="synopsis" rows="4">{{ old('synopsis', $book->synopsis) }}</textarea>
    </div>

  </div>

  <div class="ff">
    <button type="submit" class="btn-p">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
      Simpan Perubahan
    </button>
    <a href="{{ route('admin.books.index') }}" class="btn-s">Batal</a>
    <div style="flex:1"></div>
    <button type="button" class="btn-d" onclick="document.getElementById('modalDelete').classList.add('open')">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
      Hapus Buku
    </button>
  </div>
</div>
</form>

{{-- MODAL HAPUS --}}
<div class="modal-overlay" id="modalDelete">
  <div class="modal-box">
    <div class="mh">
      <div class="mh-title" style="color:var(--red)">Hapus Buku</div>
      <div class="mh-close" onclick="document.getElementById('modalDelete').classList.remove('open')">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </div>
    </div>
    <div class="mb">
      <p style="font-size:.82rem;color:var(--ink);line-height:1.6">Yakin ingin menghapus <strong>{{ $book->title }}</strong>? Tindakan ini permanen dan tidak bisa dibatalkan.</p>
      <div class="notice-w">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        <span>Riwayat peminjaman ({{ $book->borrowings_count ?? 0 }} catatan) dan ulasan akan ikut terhapus.</span>
      </div>
    </div>
    <div class="mf">
      <form method="POST" action="{{ route('admin.books.destroy', $book) }}">
        @csrf @method('DELETE')
        <button type="submit" class="btn-d">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
          Ya, Hapus
        </button>
      </form>
      <button class="btn-s" onclick="document.getElementById('modalDelete').classList.remove('open')">Batal</button>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
function previewCover(input) {
  if (input.files && input.files[0]) {
    const r = new FileReader()
    r.onload = e => {
      const p = document.getElementById('coverPreview')
      p.innerHTML = '<img src="'+e.target.result+'">'
    }
    r.readAsDataURL(input.files[0])
  }
}
function toggleDim() {
  const f = document.getElementById('dimFields')
  const t = document.getElementById('dimToggleIcon')
  if (f.style.display === 'none') { f.style.display='block'; t.textContent='(klik untuk sembunyikan)' }
  else { f.style.display='none'; t.textContent='(opsional, klik untuk isi)' }
}
document.querySelector('.modal-overlay').addEventListener('click', e => {
  if(e.target.classList.contains('modal-overlay')) e.target.classList.remove('open')
})
</script>
@endpush

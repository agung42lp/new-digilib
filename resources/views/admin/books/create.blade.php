@extends('layouts.admin')

@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Buku')
@section('page-subtitle', 'Tambahkan koleksi baru ke perpustakaan')

@section('content')
<style>
.back-btn{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.63rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--muted);padding:6px 12px;border:1.5px solid var(--border);border-radius:7px;background:var(--surface);text-decoration:none;margin-bottom:20px}
.fc{background:var(--white);border:1px solid var(--border);border-radius:14px;overflow:hidden;max-width:820px}
.fch{padding:18px 22px;border-bottom:1px solid var(--border)}
.fc-title{font-family:'Instrument Serif',serif;font-size:1.1rem;color:var(--ink)}
.fc-sub{font-size:.74rem;color:var(--muted);margin-top:2px}
.fb{padding:22px;display:flex;flex-direction:column;gap:16px}
.ff{display:flex;gap:8px;padding:16px 22px;border-top:1px solid var(--border);background:var(--surface)}
.fl{display:block;font-family:'Syne',sans-serif;font-size:.58rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--muted);margin-bottom:5px}
.fl span{color:var(--red)}
.fi{width:100%;height:40px;padding:0 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none;font-family:inherit;transition:border-color .15s}
.fi:focus{border-color:var(--green)}
.fsel{width:100%;height:40px;padding:0 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none;transition:border-color .15s}
.fsel:focus{border-color:var(--green)}
.fta{width:100%;padding:10px 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none;resize:vertical;font-family:inherit;transition:border-color .15s}
.fta:focus{border-color:var(--green)}
.fhint{font-size:.65rem;color:var(--muted-2);margin-top:3px}
.ferr{font-size:.65rem;color:var(--red);margin-top:3px}
.fr2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.fr3{display:grid;grid-template-columns:2fr 1fr 1fr;gap:14px}
.fr4{display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:14px}
.cover-box{display:flex;align-items:flex-end;gap:14px;padding:14px;background:var(--surface);border-radius:10px;border:1px solid var(--border)}
.cover-prev{width:60px;height:84px;border-radius:8px;background:linear-gradient(150deg,#0a7f8c,#08616d);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:1px 2px 8px rgba(0,0,0,.12);overflow:hidden}
.cover-prev img{width:100%;height:100%;object-fit:cover}
.btn-p{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;background:var(--green);color:#fff;padding:8px 16px;border-radius:8px;border:none;cursor:pointer}
.btn-s{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;border:1.5px solid var(--border);color:var(--ink-2);padding:7px 14px;border-radius:8px;text-decoration:none;background:var(--white)}
.upload-btn{display:inline-flex;align-items:center;gap:6px;font-family:'Syne',sans-serif;font-size:.6rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;border:1.5px solid var(--border);color:var(--ink-2);padding:6px 12px;border-radius:7px;cursor:pointer;background:var(--white)}
.sect-label{font-family:'Syne',sans-serif;font-size:.56rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted-2);padding-bottom:10px;border-bottom:1px solid var(--border);margin-bottom:2px}
</style>

<a href="{{ route('admin.books.index') }}" class="back-btn">
  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
  Kembali ke Daftar Buku
</a>

<form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data">
@csrf
<div class="fc">
  <div class="fch">
    <div class="fc-title">Informasi Buku</div>
    <div class="fc-sub">Isi seluruh data buku dengan lengkap dan benar</div>
  </div>
  <div class="fb">

    {{-- Cover --}}
    <div>
      <div class="sect-label">Cover Buku</div>
      <div class="cover-box" style="margin-top:10px">
        <div class="cover-prev" id="coverPreview">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.4)" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        </div>
        <div>
          <div style="font-size:.82rem;font-weight:500;color:var(--ink);margin-bottom:3px">Cover Buku</div>
          <div style="font-size:.72rem;color:var(--muted-2);margin-bottom:8px">JPG/PNG, maks. 2MB (opsional)</div>
          <label class="upload-btn">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            Upload Cover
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
          <input class="fi" name="title" value="{{ old('title') }}" placeholder="Masukkan judul lengkap buku" required>
          @error('title')<div class="ferr">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="fl">Stok <span>*</span></label>
          <input class="fi" type="number" name="stock" value="{{ old('stock', 1) }}" min="0" required>
          @error('stock')<div class="ferr">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="fl">Tahun Terbit</label>
          <input class="fi" type="number" name="publish_date" value="{{ old('publish_date') }}" placeholder="{{ date('Y') }}">
          @error('publish_date')<div class="ferr">{{ $message }}</div>@enderror
        </div>
      </div>
    </div>

    {{-- Penulis & Penerbit --}}
    <div class="fr2">
      <div>
        <label class="fl">Penulis <span>*</span></label>
        <input class="fi" name="author" value="{{ old('author') }}" placeholder="Nama penulis" required>
        @error('author')<div class="ferr">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="fl">Penerbit <span>*</span></label>
        <input class="fi" name="publisher" value="{{ old('publisher') }}" placeholder="Nama penerbit" required>
        @error('publisher')<div class="ferr">{{ $message }}</div>@enderror
      </div>
    </div>

    {{-- Kategori & ISBN --}}
    <div class="fr2">
      <div>
        <label class="fl">Kategori <span>*</span></label>
        <select class="fsel" name="category_id" required>
          <option value="">— Pilih Kategori —</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
          @endforeach
        </select>
        @error('category_id')<div class="ferr">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="fl">ISBN</label>
        <input class="fi" name="isbn" value="{{ old('isbn') }}" placeholder="978-xxx-xxx-xxx-x">
        <div class="fhint">Opsional, membantu verifikasi duplikat</div>
        @error('isbn')<div class="ferr">{{ $message }}</div>@enderror
      </div>
    </div>

    {{-- Dimensi Fisik (kolapsibel) --}}
    <div>
      <div class="sect-label" style="cursor:pointer;display:flex;align-items:center;gap:6px" onclick="toggleDim()">
        Dimensi Fisik
        <span id="dimToggleIcon" style="font-size:.7rem;color:var(--muted-2);font-family:'Syne',sans-serif;font-weight:700">(opsional, klik untuk isi)</span>
      </div>
      <div id="dimFields" style="display:none;margin-top:10px">
        <div class="fr4">
          <div>
            <label class="fl">Halaman</label>
            <input class="fi" type="number" name="pages" value="{{ old('pages') }}" placeholder="0">
          </div>
          <div>
            <label class="fl">Lebar (cm)</label>
            <input class="fi" type="number" step="0.1" name="width" value="{{ old('width') }}" placeholder="0.0">
          </div>
          <div>
            <label class="fl">Tinggi (cm)</label>
            <input class="fi" type="number" step="0.1" name="height" value="{{ old('height') }}" placeholder="0.0">
          </div>
          <div>
            <label class="fl">Berat (g)</label>
            <input class="fi" type="number" step="0.1" name="weight" value="{{ old('weight') }}" placeholder="0">
          </div>
        </div>
        <div style="margin-top:14px">
          <label class="fl">Bahasa</label>
          <select class="fsel" name="language" style="width:200px">
            <option value="">— Pilih Bahasa —</option>
            <option value="Indonesia" {{ old('language')==='Indonesia' ? 'selected' : '' }}>Indonesia</option>
            <option value="Inggris" {{ old('language')==='Inggris' ? 'selected' : '' }}>Inggris</option>
            <option value="Arab" {{ old('language')==='Arab' ? 'selected' : '' }}>Arab</option>
            <option value="Lainnya" {{ old('language')==='Lainnya' ? 'selected' : '' }}>Lainnya</option>
          </select>
        </div>
      </div>
    </div>

    {{-- Sinopsis --}}
    <div>
      <label class="fl">Sinopsis / Deskripsi</label>
      <textarea class="fta" name="synopsis" rows="4" placeholder="Gambaran singkat isi buku...">{{ old('synopsis') }}</textarea>
      @error('synopsis')<div class="ferr">{{ $message }}</div>@enderror
    </div>

  </div>
  <div class="ff">
    <button type="submit" class="btn-p">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
      Simpan Buku
    </button>
    <a href="{{ route('admin.books.index') }}" class="btn-s">Batal</a>
  </div>
</div>
</form>

@endsection

@push('scripts')
<script>
function previewCover(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader()
    reader.onload = e => {
      const prev = document.getElementById('coverPreview')
      prev.innerHTML = '<img src="'+e.target.result+'">'
    }
    reader.readAsDataURL(input.files[0])
  }
}
function toggleDim() {
  const f = document.getElementById('dimFields')
  const t = document.getElementById('dimToggleIcon')
  if (f.style.display === 'none') {
    f.style.display = 'block'
    t.textContent = '(klik untuk sembunyikan)'
  } else {
    f.style.display = 'none'
    t.textContent = '(opsional, klik untuk isi)'
  }
}
</script>
@endpush

@extends('layouts.admin')

@section('title', 'Ajukan Usulan Buku')
@section('page-title', 'Ajukan Usulan Buku')
@section('page-subtitle', 'Usulkan buku baru untuk ditambahkan ke koleksi perpustakaan')

@section('content')
<style>
.back-btn{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.63rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--muted);padding:6px 12px;border:1.5px solid var(--border);border-radius:7px;background:var(--surface);text-decoration:none;margin-bottom:20px}
/* Cover upload — pratinjau kartu seperti di katalog pengguna (rasio 2:3) */
.cv-wrap{display:flex;gap:20px;align-items:flex-start;margin-top:10px;flex-wrap:wrap}
.cv-card{display:block;width:176px;flex-shrink:0;border-radius:12px;overflow:hidden;background:#fff;border:1px solid var(--border);box-shadow:0 1px 4px rgba(15,23,42,.06);cursor:pointer;transition:box-shadow .2s,border-color .2s;margin:0}
.cv-card:hover{border-color:var(--green);box-shadow:0 8px 22px rgba(15,23,42,.12)}
.cv-cover{position:relative;aspect-ratio:2/3;background:linear-gradient(155deg,#dbe4f3,#c3cfe6);overflow:hidden}
.cv-cover img{width:100%;height:100%;object-fit:cover;object-position:center top;display:block}
.cv-cover::after{content:'';position:absolute;left:0;top:0;bottom:0;width:8px;background:linear-gradient(to right,rgba(0,0,0,.2),transparent);pointer-events:none}
.cv-empty{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;padding:16px 14px;text-align:center}
.cv-empty svg{opacity:.5}
.cv-empty-t{font-family:'Instrument Serif',serif;font-size:1rem;line-height:1.25;color:#2b3a55;display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden;word-break:break-word}
.cv-empty-h{font-family:'Syne',sans-serif;font-size:.54rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:#4d5f80}
.cv-body{padding:10px 12px 12px}
.cv-cat{display:inline-block;font-family:'Syne',sans-serif;font-size:.58rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--green);margin-bottom:4px;max-width:100%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.cv-name{font-size:.86rem;font-weight:700;line-height:1.3;color:#0f172a;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:2.6em;word-break:break-word}
.cv-by{font-size:.75rem;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-top:2px}
.cv-side{flex:1;min-width:210px}
.cv-side-t{font-family:'Syne',sans-serif;font-size:.62rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--muted)}
.cv-side-p{font-size:.74rem;color:var(--muted-2);line-height:1.55;margin:6px 0 12px}
.cv-btns{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}
.cv-btn{display:inline-flex;align-items:center;height:34px;padding:0 14px;border-radius:9px;background:var(--green);color:#fff;font-family:'Syne',sans-serif;font-size:.64rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;cursor:pointer;border:1.5px solid var(--green);margin:0}
.cv-btn.ghost{background:var(--white);color:var(--muted);border-color:var(--border)}
.cv-tips{margin:0;padding-left:16px;font-size:.7rem;color:var(--muted-2);line-height:1.7}
.cv-err{font-size:.7rem;color:var(--red);margin-top:8px;display:none}
.layout{display:grid;grid-template-columns:1fr 300px;gap:16px;align-items:start}
.fc{background:var(--white);border:1px solid var(--border);border-radius:14px;overflow:hidden}
.fch{padding:18px 22px;border-bottom:1px solid var(--border)}
.fc-title{font-family:'Instrument Serif',serif;font-size:1.1rem;color:var(--ink)}
.fc-sub{font-size:.74rem;color:var(--muted);margin-top:2px}
.fb{padding:22px;display:flex;flex-direction:column;gap:15px}
.ff{padding:16px 22px;border-top:1px solid var(--border);background:var(--surface);display:flex;align-items:center;gap:8px}
.fl{display:block;font-family:'Syne',sans-serif;font-size:.58rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--muted);margin-bottom:5px}
.fl span{color:var(--red)}
.fi{width:100%;height:40px;padding:0 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none;font-family:inherit;transition:border-color .15s}
.fi:focus{border-color:var(--green)}
.fsel{width:100%;height:40px;padding:0 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none;transition:border-color .15s}
.fsel:focus{border-color:var(--green)}
.fta{width:100%;padding:10px 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none;resize:vertical;font-family:inherit;transition:border-color .15s;line-height:1.55}
.fta:focus{border-color:var(--green)}
.fhint{font-size:.65rem;color:var(--muted-2);margin-top:3px}
.ferr{font-size:.65rem;color:var(--red);margin-top:3px}
.fr2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.btn-blue{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;background:var(--green);color:#fff;padding:8px 16px;border-radius:8px;border:none;cursor:pointer}
.btn-s{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;border:1.5px solid var(--border);color:var(--ink-2);padding:7px 14px;border-radius:8px;text-decoration:none;background:var(--white)}
.sect-label{font-family:'Syne',sans-serif;font-size:.56rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted-2);padding-bottom:10px;border-bottom:1px solid var(--border);margin-bottom:2px}


/* Side cards */
.side-card{background:var(--white);border:1px solid var(--border);border-radius:12px;overflow:hidden;margin-bottom:12px}
.side-head{padding:12px 16px;border-bottom:1px solid var(--border);font-family:'Syne',sans-serif;font-size:.6rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted)}
.side-body{padding:14px 16px}

/* Notice styles */
.notice-b{display:flex;align-items:flex-start;gap:9px;padding:11px 13px;border-radius:8px;font-size:.77rem;line-height:1.5;background:rgba(10,127,140,.07);border:1px solid rgba(10,127,140,.15);color:var(--green)}
.notice-g{display:flex;align-items:flex-start;gap:9px;padding:11px 13px;border-radius:8px;font-size:.77rem;line-height:1.5;background:var(--green-pale);border:1px solid var(--green-pale-2);color:var(--green)}

/* Step list */
.step-list{display:flex;flex-direction:column;gap:10px}
.step-item{display:flex;align-items:flex-start;gap:10px}
.step-num{width:20px;height:20px;border-radius:50%;background:rgba(10,127,140,.1);color:var(--green);font-family:'Syne',sans-serif;font-size:.55rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px}
.step-text{font-size:.76rem;color:var(--ink);line-height:1.5}
.step-text strong{font-weight:600}

/* Char counter */
.char-counter{font-family:'Syne',sans-serif;font-size:.55rem;font-weight:700;color:var(--muted-2);margin-top:3px;text-align:right}
.char-counter.warn{color:var(--amber)}
.char-counter.over{color:var(--red)}
</style>

<a href="{{ route('admin.books.proposals.index') }}" class="back-btn">
  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
  Kembali ke Daftar Usulan
</a>

@if($errors->any())
<div style="background:rgba(192,57,43,.07);border:1px solid rgba(192,57,43,.2);border-radius:10px;padding:11px 16px;font-size:.78rem;color:var(--red);margin-bottom:16px">
  @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
</div>
@endif

<form method="POST" action="{{ route('admin.books.proposals.store') }}" enctype="multipart/form-data">
@csrf

<div class="layout">

  {{-- ── KOLOM KIRI: FORM ── --}}
  <div class="fc">
    <div class="fch">
      <div class="fc-title">Detail Buku yang Diusulkan</div>
      <div class="fc-sub">Isi dengan data buku seakurat mungkin agar mudah diverifikasi admin</div>
    </div>
    <div class="fb">

      {{-- Info Utama --}}
      <div>
        <div class="sect-label">Informasi Utama</div>
        <div style="margin-top:10px;display:flex;flex-direction:column;gap:13px">
          <div>
            <label class="fl">Judul Buku <span>*</span></label>
            <input class="fi" name="title" value="{{ old('title') }}"
              placeholder="Tuliskan judul lengkap buku..." required
              oninput="countChar(this, 'charTitle', 255)">
            <div class="char-counter" id="charTitle">0 / 255</div>
            @error('title')<div class="ferr">{{ $message }}</div>@enderror
          </div>
          <div class="fr2">
            <div>
              <label class="fl">Penulis <span>*</span></label>
              <input class="fi" name="author" value="{{ old('author') }}" placeholder="Nama lengkap penulis" required>
              @error('author')<div class="ferr">{{ $message }}</div>@enderror
            </div>
            <div>
              <label class="fl">Penerbit</label>
              <input class="fi" name="publisher" value="{{ old('publisher') }}" placeholder="Nama penerbit (opsional)">
            </div>
          </div>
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
              <label class="fl">Tahun Terbit</label>
              <input class="fi" type="number" name="publish_year"
                value="{{ old('publish_year') }}"
                min="1900" max="{{ date('Y') + 1 }}"
                placeholder="{{ date('Y') }}">
              @error('publish_year')<div class="ferr">{{ $message }}</div>@enderror
            </div>
          </div>
          <div>
            <label class="fl">ISBN</label>
            <input class="fi" name="isbn" value="{{ old('isbn') }}" placeholder="978-xxx-xxx-xxx-x (opsional, sangat membantu verifikasi)">
            <div class="fhint">ISBN membantu admin memverifikasi buku lebih cepat dan mencegah duplikasi.</div>
            @error('isbn')<div class="ferr">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>

      {{-- Sinopsis --}}
      <div>
        <label class="fl">Sinopsis Singkat</label>
        <textarea class="fta" name="synopsis" rows="3"
          placeholder="Gambarkan secara singkat isi dan tema buku ini... (opsional)"
          oninput="countChar(this, 'charSyn', 1000)">{{ old('synopsis') }}</textarea>
        <div class="char-counter" id="charSyn">0 / 1000</div>
        @error('synopsis')<div class="ferr">{{ $message }}</div>@enderror
      </div>

      {{-- Cover (opsional) --}}
      <div>
        <div class="sect-label">Cover Buku</div>
        <div class="cv-wrap">
          <label class="cv-card" for="coverInput" title="Klik untuk memilih cover">
            <div class="cv-cover">
              <img id="cvImg" alt="Pratinjau cover" style="display:none">
              <div class="cv-empty" id="cvEmpty">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#4d5f80" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <div class="cv-empty-t" id="cvEmptyTitle">Judul buku</div>
                <div class="cv-empty-h">Klik untuk upload cover</div>
              </div>
            </div>
            <div class="cv-body">
              <span class="cv-cat" id="cvCat">Kategori</span>
              <div class="cv-name" id="cvName">Judul buku</div>
              <div class="cv-by" id="cvBy">Nama penulis</div>
            </div>
          </label>
          <div class="cv-side">
            <input type="file" id="coverInput" name="cover" accept="image/*" style="display:none">
            <div class="cv-side-t">Pratinjau di katalog</div>
            <p class="cv-side-p">Kartu di samping adalah tampilan buku ini di katalog pengguna. Judul, penulis, dan kategori ikut berubah sesuai isian form.</p>
            <div class="cv-btns">
              <label for="coverInput" class="cv-btn">Pilih cover</label>
              <button type="button" class="cv-btn ghost" id="cvRemove" style="display:none">Hapus</button>
            </div>
            <ul class="cv-tips">
              <li>Rasio ideal 2:3, contoh 400 × 600 px</li>
              <li>JPG / PNG, maks. 2 MB (opsional)</li>
              <li>Gambar dipotong otomatis ke rasio 2:3 (bagian atas diprioritaskan), sama seperti di katalog</li>
            </ul>
            <div class="cv-err" id="cvErr"></div>
            <div style="font-size:.67rem;color:var(--muted-2);margin-top:10px">Cover tidak wajib — admin bisa menambahkan sendiri saat menyetujui.</div>
            @error('cover')<div class="ferr">{{ $message }}</div>@enderror
          </div>
        </div>
      </div>

      {{-- Alasan --}}
      <div>
        <div class="sect-label">Alasan Pengajuan</div>
        <div style="margin-top:10px">
          <label class="fl">Mengapa buku ini perlu ditambahkan? <span>*</span></label>
          <textarea class="fta" name="reason" rows="4" required
            placeholder="Jelaskan relevansi buku, kebutuhan anggota, atau nilai yang dibawa buku ini ke koleksi perpustakaan..."
            oninput="countChar(this, 'charReason', 500)">{{ old('reason') }}</textarea>
          <div class="char-counter" id="charReason">0 / 500</div>
          <div class="fhint">Min. 10 karakter. Alasan yang jelas meningkatkan peluang persetujuan.</div>
          @error('reason')<div class="ferr">{{ $message }}</div>@enderror
        </div>
      </div>

    </div>
    <div class="ff">
      <button type="submit" class="btn-blue">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        Kirim Usulan
      </button>
      <a href="{{ route('admin.books.proposals.index') }}" class="btn-s">Batal</a>
    </div>
  </div>

  {{-- ── KOLOM KANAN: PANDUAN ── --}}
  <div>

    {{-- Proses pengajuan --}}
    <div class="side-card">
      <div class="side-head">Alur Proses Usulan</div>
      <div class="side-body">
        <div class="step-list">
          <div class="step-item">
            <div class="step-num">1</div>
            <div class="step-text"><strong>Kamu mengisi form ini</strong> dan mengirim usulan dengan data buku yang lengkap.</div>
          </div>
          <div class="step-item">
            <div class="step-num">2</div>
            <div class="step-text"><strong>Admin mereview</strong> usulan — biasanya dalam 1–3 hari kerja.</div>
          </div>
          <div class="step-item">
            <div class="step-num">3</div>
            <div class="step-text">Jika <strong>disetujui</strong>, buku otomatis masuk ke koleksi perpustakaan.</div>
          </div>
          <div class="step-item">
            <div class="step-num">4</div>
            <div class="step-text">Jika <strong>ditolak</strong>, kamu akan mendapat catatan alasan dari admin.</div>
          </div>
        </div>
      </div>
    </div>

    {{-- Tips --}}
    <div class="side-card">
      <div class="side-head">Tips Agar Disetujui</div>
      <div class="side-body" style="display:flex;flex-direction:column;gap:9px">
        <div style="display:flex;align-items:flex-start;gap:8px;font-size:.76rem;color:var(--ink);line-height:1.5">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2.5" style="flex-shrink:0;margin-top:2px"><polyline points="20 6 9 17 4 12"/></svg>
          Sertakan <strong>ISBN</strong> bila tersedia — paling membantu verifikasi
        </div>
        <div style="display:flex;align-items:flex-start;gap:8px;font-size:.76rem;color:var(--ink);line-height:1.5">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2.5" style="flex-shrink:0;margin-top:2px"><polyline points="20 6 9 17 4 12"/></svg>
          Pastikan buku <strong>belum ada</strong> di koleksi perpustakaan
        </div>
        <div style="display:flex;align-items:flex-start;gap:8px;font-size:.76rem;color:var(--ink);line-height:1.5">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2.5" style="flex-shrink:0;margin-top:2px"><polyline points="20 6 9 17 4 12"/></svg>
          Tulis alasan yang <strong>spesifik dan relevan</strong> dengan kebutuhan anggota
        </div>
        <div style="display:flex;align-items:flex-start;gap:8px;font-size:.76rem;color:var(--ink);line-height:1.5">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2.5" style="flex-shrink:0;margin-top:2px"><polyline points="20 6 9 17 4 12"/></svg>
          Upload cover agar admin bisa <strong>langsung mengenali</strong> buku
        </div>
      </div>
    </div>

    {{-- Info penting --}}
    <div class="notice-b" style="border-radius:12px">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      <span>Kamu bisa menarik usulan selama statusnya masih <strong>Menunggu</strong>. Setelah diproses admin, usulan tidak dapat ditarik.</span>
    </div>

  </div>

</div>
</form>

@endsection

@push('scripts')
<script>
function countChar(el, counterId, max) {
  const len = el.value.length
  const counter = document.getElementById(counterId)
  counter.textContent = len + ' / ' + max
  counter.className = 'char-counter' + (len > max ? ' over' : len > max * 0.9 ? ' warn' : '')
}

// init counters on load
document.querySelectorAll('[oninput*="countChar"]').forEach(el => {
  const match = el.getAttribute('oninput').match(/countChar\(this, '(.+?)', (\d+)\)/)
  if (match) countChar(el, match[1], parseInt(match[2]))
})

;(function () {
  const input = document.getElementById('coverInput')
  const img = document.getElementById('cvImg')
  const empty = document.getElementById('cvEmpty')
  const rm = document.getElementById('cvRemove')
  const err = document.getElementById('cvErr')
  const form = input.closest('form')
  const q = n => form.querySelector('[name="' + n + '"]')

  function showErr(msg) { err.textContent = msg; err.style.display = msg ? 'block' : 'none' }
  function reset() {
    input.value = ''; img.removeAttribute('src'); img.style.display = 'none'
    empty.style.display = 'flex'; rm.style.display = 'none'
  }

  input.addEventListener('change', function () {
    showErr('')
    const f = input.files && input.files[0]
    if (!f) return reset()
    if (!f.type.startsWith('image/')) { reset(); return showErr('File harus berupa gambar (JPG / PNG).') }
    if (f.size > 2 * 1024 * 1024) { reset(); return showErr('Ukuran cover maksimal 2 MB.') }
    const reader = new FileReader()
    reader.onload = e => {
      img.src = e.target.result; img.style.display = 'block'
      empty.style.display = 'none'; rm.style.display = 'inline-flex'
    }
    reader.readAsDataURL(f)
  })
  rm.addEventListener('click', function () { showErr(''); reset() })

  // kartu pratinjau ikut berubah sesuai isian form
  function sync() {
    const t = (q('title').value || '').trim() || 'Judul buku'
    const a = (q('author').value || '').trim() || 'Nama penulis'
    const sel = q('category_id')
    const c = sel.value ? sel.options[sel.selectedIndex].text.trim() : 'Kategori'
    document.getElementById('cvName').textContent = t
    document.getElementById('cvEmptyTitle').textContent = t
    document.getElementById('cvBy').textContent = a
    document.getElementById('cvCat').textContent = c
  }
  form.addEventListener('input', sync)
  form.addEventListener('change', sync)
  sync()
})()
</script>
@endpush

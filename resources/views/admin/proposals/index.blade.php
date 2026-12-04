@extends('layouts.admin')

@section('title', 'Usulan Buku')
@section('page-title', 'Usulan Buku')
@section('page-subtitle', ($isAdmin ? 'Review usulan buku dari petugas' : 'Semua usulan yang kamu ajukan') . ' · ' . $stats['total'] . ' total')

@section('content')
<style>
.pg-tabs{display:flex;align-items:center;gap:2px;background:var(--white);border:1px solid var(--border);border-radius:10px;padding:5px;width:fit-content;margin-bottom:18px}
.pgt{font-family:'Syne',sans-serif;font-size:.62rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;padding:7px 16px;border-radius:7px;color:var(--muted-2);display:flex;align-items:center;gap:7px;text-decoration:none;white-space:nowrap}
.pgt.active{background:var(--green);color:#fff}
.pgt .cnt{font-family:'Syne',sans-serif;font-size:.5rem;font-weight:700;padding:2px 6px;border-radius:4px}
.pgt.active .cnt{background:rgba(255,255,255,.2)}
.pgt:not(.active) .cnt{background:var(--surface);color:var(--muted-2)}
.pgt:not(.active) .cnt.warn{background:rgba(192,57,43,.1);color:var(--red)}

.cta-banner{display:flex;align-items:center;gap:14px;padding:16px 20px;background:linear-gradient(135deg,rgba(10,127,140,.08),rgba(10,127,140,.04));border:1px solid rgba(10,127,140,.15);border-radius:12px;margin-bottom:18px}
.cta-icon{width:40px;height:40px;border-radius:10px;background:rgba(10,127,140,.12);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.btn-blue{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;background:var(--green);color:#fff;padding:8px 16px;border-radius:8px;text-decoration:none;white-space:nowrap}
.btn-d{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;background:var(--red);color:#fff;padding:8px 14px;border-radius:7px;border:none;cursor:pointer}
.btn-s{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;border:1.5px solid var(--border);color:var(--ink-2);padding:7px 14px;border-radius:8px;background:var(--white);cursor:pointer}

.stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:18px}
.sc{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:16px 18px}
.sl{font-family:'Syne',sans-serif;font-size:.56rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted-2);margin-bottom:5px;display:flex;align-items:center;gap:5px}
.sn{font-family:'Instrument Serif',serif;font-size:1.9rem;color:var(--ink);letter-spacing:-.04em;line-height:1}
.ss{font-size:.67rem;color:var(--muted-2);margin-top:3px}

.tw{background:var(--white);border:1px solid var(--border);border-radius:12px;overflow:hidden}
.tw-head{display:flex;align-items:center;justify-content:space-between;padding:13px 16px;border-bottom:1px solid var(--border)}
.tw-title{font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted)}
.tw-toolbar{display:flex;align-items:center;gap:8px;padding:12px 16px;border-bottom:1px solid var(--border)}
.tw-search{display:flex;align-items:center;gap:7px;background:var(--surface);border:1.5px solid var(--border);border-radius:7px;padding:0 10px;height:32px;width:220px}
.tw-search input{border:none;background:none;font-size:.75rem;color:var(--ink);outline:none;width:100%}
.tw-sel{height:32px;padding:0 8px;border:1.5px solid var(--border);border-radius:7px;font-size:.75rem;color:var(--ink);background:var(--surface);outline:none}
.tw-space{flex:1}
table{width:100%;border-collapse:collapse}
thead th{font-family:'Syne',sans-serif;font-size:.56rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted-2);padding:10px 14px;text-align:left;border-bottom:1px solid var(--border);background:var(--surface)}
tbody td{font-size:.8rem;padding:11px 14px;border-bottom:1px solid var(--border);color:var(--ink);vertical-align:middle}
tbody tr:last-child td{border-bottom:none}
.row-actions{display:flex;align-items:center;justify-content:flex-end;gap:5px}
.ab{width:28px;height:28px;border-radius:6px;border:1.5px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:center;color:var(--muted);flex-shrink:0;cursor:pointer}
.ab.danger{border-color:rgba(192,57,43,.2);background:rgba(192,57,43,.07);color:var(--red)}
.tw-foot{display:flex;align-items:center;justify-content:space-between;padding:11px 16px;border-top:1px solid var(--border)}
.tw-foot-info{font-size:.72rem;color:var(--muted-2)}
.pager{display:flex;gap:4px}
.pg-btn{width:28px;height:28px;border-radius:6px;border:1.5px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:.72rem;color:var(--muted);text-decoration:none}
.pg-btn.active{background:var(--green);color:#fff;border-color:var(--green);font-weight:700}
.bdg{font-family:'Syne',sans-serif;font-size:.52rem;font-weight:700;letter-spacing:.03em;text-transform:uppercase;padding:3px 9px;border-radius:5px;display:inline-flex;align-items:center;gap:4px;white-space:nowrap}
.bdg-g{background:var(--green-pale);color:var(--green);border:1px solid var(--green-pale-2)}
.bdg-r{background:rgba(192,57,43,.08);color:var(--red);border:1px solid rgba(192,57,43,.2)}
.bdg-a{background:rgba(184,118,10,.08);color:var(--amber);border:1px solid rgba(184,118,10,.2)}
.bdg-m{background:var(--surface);color:var(--muted-2);border:1px solid var(--border)}

/* modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(14,34,41,.5);z-index:100;align-items:center;justify-content:center}
.modal-overlay.open{display:flex}
.modal-box{background:var(--white);border-radius:16px;width:100%;max-width:460px;box-shadow:0 24px 60px rgba(0,0,0,.3);overflow:hidden}
.mh{padding:18px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.mh-title{font-family:'Instrument Serif',serif;font-size:1.1rem;color:var(--ink)}
.mh-close{width:28px;height:28px;border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--muted);border:1px solid var(--border);cursor:pointer;flex-shrink:0}
.mb{padding:20px 22px;display:flex;flex-direction:column;gap:12px}
.mf{display:flex;gap:8px;padding:14px 22px;border-top:1px solid var(--border);background:var(--surface)}
.notice-b{display:flex;align-items:flex-start;gap:9px;padding:11px 13px;border-radius:8px;font-size:.77rem;line-height:1.5;background:rgba(10,127,140,.07);border:1px solid rgba(10,127,140,.15);color:var(--green)}
.ab.success{border-color:rgba(10,127,140,.2);background:var(--green-pale);color:var(--green)}
.ab.info{border-color:rgba(59,120,196,.2);background:rgba(59,120,196,.07);color:var(--blue,#3b78c4)}
.btn-p{display:inline-flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;background:var(--green);color:#fff;padding:8px 16px;border-radius:8px;text-decoration:none;white-space:nowrap;border:none;cursor:pointer}
.prop-av{width:22px;height:22px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:.5rem;font-weight:700;flex-shrink:0;vertical-align:middle;margin-right:5px}
.modal-box.wide{max-width:540px}
.mh-sub{font-size:.72rem;color:var(--muted);margin-top:2px}
.fl{display:block;font-family:'Syne',sans-serif;font-size:.58rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--muted);margin-bottom:5px}
.fl span{color:var(--red)}
.fi{width:100%;height:40px;padding:0 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none;font-family:inherit}
.fta{width:100%;padding:9px 11px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.84rem;color:var(--ink);outline:none;resize:none;font-family:inherit}
.fhint{font-size:.65rem;color:var(--muted-2);margin-top:3px}
.book-preview-row{display:flex;gap:12px;padding:12px;background:var(--surface);border:1px solid var(--border);border-radius:10px}
.mini-cover-grad{width:42px;height:60px;border-radius:6px;flex-shrink:0;box-shadow:1px 2px 8px rgba(0,0,0,.12);display:flex;align-items:center;justify-content:center}
</style>

@if(session('success'))
<div style="display:flex;align-items:center;gap:10px;background:var(--green-pale);border:1px solid var(--green-pale-2);border-radius:10px;padding:11px 16px;font-size:.78rem;color:var(--green);margin-bottom:16px">
  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
  {{ session('success') }}
</div>
@endif

@if(session('error'))
<div style="display:flex;align-items:center;gap:10px;background:rgba(192,57,43,.08);border:1px solid rgba(192,57,43,.2);border-radius:10px;padding:11px 16px;font-size:.78rem;color:var(--red);margin-bottom:16px">
  {{ session('error') }}
</div>
@endif

{{-- CTA BANNER --}}
@if($isAdmin)
<div class="cta-banner">
  <div class="cta-icon">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="1.75"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
  </div>
  <div style="flex:1">
    <div style="font-size:.84rem;font-weight:600;color:var(--ink)">Review usulan buku dari petugas</div>
    <div style="font-size:.74rem;color:var(--muted);margin-top:2px">Setujui untuk menambahkan buku ke koleksi, atau tolak dengan alasan. Admin menambah buku langsung lewat menu Buku.</div>
  </div>
  <a href="{{ route('admin.books.index') }}" class="btn-blue">Kelola Buku</a>
</div>
@else
<div class="cta-banner">
  <div class="cta-icon">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="1.75"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
  </div>
  <div style="flex:1">
    <div style="font-size:.84rem;font-weight:600;color:var(--ink)">Kamu bisa mengusulkan penambahan buku baru</div>
    <div style="font-size:.74rem;color:var(--muted);margin-top:2px">Setiap usulan akan direview dan disetujui oleh Admin sebelum buku masuk ke koleksi.</div>
  </div>
  <a href="{{ route('admin.books.proposals.create') }}" class="btn-blue">
    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Usulkan Buku
  </a>
</div>
@endif

{{-- STATS --}}
<div class="stats-row">
  <div class="sc">
    <div class="sl">{{ $isAdmin ? 'Total Usulan' : 'Total Usulan Saya' }}</div>
    <div class="sn">{{ $stats['total'] }}</div>
    <div class="ss">Sepanjang waktu</div>
  </div>
  <div class="sc">
    <div class="sl">
      <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="var(--amber)" stroke-width="2.5"><circle cx="12" cy="12" r="10"/></svg>
      Menunggu
    </div>
    <div class="sn" style="color:var(--amber)">{{ $stats['pending'] }}</div>
    <div class="ss">{{ $isAdmin ? 'Perlu direview' : 'Sedang direview admin' }}</div>
  </div>
  <div class="sc">
    <div class="sl">
      <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
      Disetujui
    </div>
    <div class="sn" style="color:var(--green)">{{ $stats['approved'] }}</div>
    <div class="ss">Berhasil masuk koleksi</div>
  </div>
  <div class="sc">
    <div class="sl">
      <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      Ditolak
    </div>
    <div class="sn" style="color:var(--red)">{{ $stats['rejected'] }}</div>
    <div class="ss">Tidak memenuhi syarat</div>
  </div>
</div>

{{-- TABS FILTER --}}
<div class="pg-tabs">
  <a href="?status=" class="pgt {{ !request('status') ? 'active' : '' }}">
    Semua <span class="cnt">{{ $stats['total'] }}</span>
  </a>
  <a href="?status=pending" class="pgt {{ request('status')==='pending' ? 'active' : '' }}">
    Menunggu <span class="cnt {{ $stats['pending'] > 0 ? 'warn' : '' }}">{{ $stats['pending'] }}</span>
  </a>
  <a href="?status=approved" class="pgt {{ request('status')==='approved' ? 'active' : '' }}">
    Disetujui <span class="cnt">{{ $stats['approved'] }}</span>
  </a>
  <a href="?status=rejected" class="pgt {{ request('status')==='rejected' ? 'active' : '' }}">
    Ditolak <span class="cnt">{{ $stats['rejected'] }}</span>
  </a>
</div>

{{-- TABLE --}}
<div class="tw">
  <div class="tw-toolbar">
    <form method="GET" style="display:contents">
      <input type="hidden" name="status" value="{{ request('status') }}">
      <div class="tw-search">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--muted-2)" stroke-width="1.75"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input name="search" value="{{ request('search') }}" placeholder="Cari judul buku...">
      </div>
      <select name="category" class="tw-sel" onchange="this.form.submit()">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
      </select>
      <button type="submit" style="display:none"></button>
    </form>
    <div class="tw-space"></div>
  </div>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Judul Buku</th>
        <th>Penulis</th>
        <th>Kategori</th>
        @if($isAdmin)<th>Pengusul</th>@endif
        <th>Tgl Usulan</th>
        <th>Status</th>
        <th>Catatan Admin</th>
        <th style="text-align:right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($proposals as $p)
      <tr style="{{ !$p->isPending() ? 'opacity:.75' : '' }}">
        <td style="color:var(--muted-2);font-size:.7rem">USL-{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</td>
        <td>
          <div style="font-weight:500">{{ $p->title }}</div>
          @if($p->isbn)<div style="font-size:.67rem;color:var(--muted-2)">ISBN: {{ $p->isbn }}</div>@endif
        </td>
        <td style="font-size:.8rem">{{ $p->author }}</td>
        <td>
          @if($p->category)<span class="bdg bdg-m">{{ $p->category->name }}</span>
          @else <span style="color:var(--muted-2);font-size:.72rem">—</span> @endif
        </td>
        @if($isAdmin)
        <td>
          @php $ini = collect(explode(' ', trim($p->user->name ?? '?')))->take(2)->map(fn($w)=>strtoupper(mb_substr($w,0,1)))->implode(''); @endphp
          <span class="prop-av" style="background:var(--green-pale);color:var(--green)">{{ $ini }}</span>
          <span style="font-size:.78rem">{{ $p->user->name ?? '—' }}</span>
        </td>
        @endif
        <td style="font-size:.72rem;color:var(--muted-2)">{{ $p->created_at->translatedFormat('d M Y') }}</td>
        <td><span class="bdg {{ $p->status_badge }}">{{ $p->status_label }}</span></td>
        <td style="font-size:.76rem;{{ $p->isRejected() ? 'color:var(--red)' : 'color:var(--muted-2)' }}">
          {{ $p->admin_note ?? '—' }}
        </td>
        <td>
          <div class="row-actions">
            @if($isAdmin)
              @if($p->isPending())
                <button class="ab success" title="Setujui"
                  onclick="openApproveModal(@js($p->title), @js($p->author), @js($p->isbn ?? ''), @js($p->category?->name ?? ''), {{ $p->id }})">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                </button>
              @endif
              <button class="ab info" title="Detail"
                onclick="openDetailModal(@js($p->title), @js($p->author), @js($p->isbn ?? ''), @js($p->synopsis ?? ''), @js($p->reason), @js($p->category?->name ?? ''), @js($p->user->name ?? '-'), @js($p->admin_note ?? ''))">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
              @if($p->isPending())
                <button class="ab danger" title="Tolak"
                  onclick="openRejectModal(@js($p->title), {{ $p->id }})">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
              @endif
            @elseif($p->isPending())
              <button class="ab danger" title="Tarik usulan"
                onclick="openWithdrawModal({{ $p->id }}, '{{ addslashes($p->title) }}')">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
              </button>
            @else
              <div class="ab" style="opacity:.4;cursor:default" title="Sudah diproses">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </div>
            @endif
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="{{ $isAdmin ? 9 : 8 }}" style="text-align:center;padding:32px;color:var(--muted-2);font-size:.82rem">
        Belum ada usulan {{ request('status') ? 'dengan status ini' : '' }}
      </td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="tw-foot">
    <div class="tw-foot-info">Menampilkan {{ $proposals->firstItem() ?? 0 }}–{{ $proposals->lastItem() ?? 0 }} dari {{ $proposals->total() }} usulan</div>
    <div class="pager">
      @foreach($proposals->getUrlRange(1, $proposals->lastPage()) as $page => $url)
        <a href="{{ $url }}" class="pg-btn {{ $page == $proposals->currentPage() ? 'active' : '' }}">{{ $page }}</a>
      @endforeach
    </div>
  </div>
</div>

@if($isAdmin)
{{-- MODAL DETAIL --}}
<div class="modal-overlay" id="modalDetail">
  <div class="modal-box wide">
    <div class="mh">
      <div><div class="mh-title">Detail Usulan</div><div class="mh-sub" id="detailSubtitle">—</div></div>
      <div class="mh-close" onclick="closeModal('modalDetail')"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></div>
    </div>
    <div class="mb">
      <div class="book-preview-row">
        <div class="mini-cover-grad" style="background:linear-gradient(150deg,#3b78c4,#0d3054)"></div>
        <div style="flex:1">
          <div style="font-weight:600;font-size:.84rem;color:var(--ink)" id="detailTitle">—</div>
          <div style="font-size:.7rem;color:var(--muted-2);margin-top:2px" id="detailAuthorCat">—</div>
          <div style="font-size:.68rem;color:var(--muted-2);margin-top:1px" id="detailIsbn"></div>
        </div>
      </div>
      <div id="detailSynopsisWrap" style="display:none">
        <label class="fl">Sinopsis</label>
        <div style="font-size:.78rem;color:var(--ink);line-height:1.55;background:var(--surface);border:1px solid var(--border);padding:10px 12px;border-radius:8px" id="detailSynopsis"></div>
      </div>
      <div>
        <label class="fl">Alasan Pengajuan</label>
        <div style="font-size:.78rem;color:var(--ink);line-height:1.55;background:var(--surface);border:1px solid var(--border);padding:10px 12px;border-radius:8px" id="detailReason">—</div>
      </div>
      <div id="detailAdminNoteWrap" style="display:none">
        <label class="fl">Catatan Admin</label>
        <div style="font-size:.78rem;color:var(--ink);line-height:1.55;background:rgba(192,57,43,.05);border:1px solid rgba(192,57,43,.15);padding:10px 12px;border-radius:8px" id="detailAdminNote"></div>
      </div>
    </div>
    <div class="mf"><button class="btn-s" onclick="closeModal('modalDetail')">Tutup</button></div>
  </div>
</div>

{{-- MODAL SETUJUI --}}
<div class="modal-overlay" id="modalApprove">
  <div class="modal-box">
    <div class="mh">
      <div><div class="mh-title">Setujui Usulan Buku?</div><div class="mh-sub">Buku akan otomatis ditambahkan ke koleksi</div></div>
      <div class="mh-close" onclick="closeModal('modalApprove')"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></div>
    </div>
    <form method="POST" id="approveForm">
      @csrf
      <div class="mb">
        <div class="book-preview-row">
          <div class="mini-cover-grad" style="background:linear-gradient(150deg,#0a7f8c,#08616d)"></div>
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
        <button type="submit" class="btn-p">Ya, Setujui &amp; Tambah Buku</button>
        <button type="button" class="btn-s" onclick="closeModal('modalApprove')">Periksa Lagi</button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL TOLAK --}}
<div class="modal-overlay" id="modalReject">
  <div class="modal-box">
    <div class="mh">
      <div><div class="mh-title" style="color:var(--red)">Tolak Usulan?</div><div class="mh-sub" id="rejectSubtitle">—</div></div>
      <div class="mh-close" onclick="closeModal('modalReject')"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></div>
    </div>
    <form method="POST" id="rejectForm">
      @csrf
      <div class="mb">
        <div>
          <label class="fl">Alasan Penolakan <span>*</span></label>
          <textarea class="fta" name="admin_note" rows="3" minlength="5" required placeholder="cth. Buku sudah ada di koleksi, data tidak lengkap, tidak relevan..."></textarea>
          <div class="fhint">Alasan ini akan dilihat oleh petugas yang mengajukan.</div>
        </div>
      </div>
      <div class="mf">
        <button type="submit" class="btn-d">Ya, Tolak Usulan</button>
        <button type="button" class="btn-s" onclick="closeModal('modalReject')">Batal</button>
      </div>
    </form>
  </div>
</div>
@endif

{{-- MODAL TARIK USULAN --}}
<div class="modal-overlay" id="modalWithdraw">
  <div class="modal-box">
    <div class="mh">
      <div class="mh-title" style="color:var(--red)">Tarik Usulan?</div>
      <div class="mh-close" onclick="document.getElementById('modalWithdraw').classList.remove('open')">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </div>
    </div>
    <div class="mb">
      <p style="font-size:.82rem;color:var(--ink);line-height:1.6">
        Yakin ingin menarik usulan <strong id="withdrawTitle">—</strong>? Usulan yang sudah ditarik tidak bisa dipulihkan.
      </p>
      <div class="notice-b">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <span>Kamu bisa mengajukan kembali nanti jika diperlukan.</span>
      </div>
    </div>
    <div class="mf">
      <form id="withdrawForm" method="POST">
        @csrf @method('DELETE')
        <button type="submit" class="btn-d">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
          Ya, Tarik Usulan
        </button>
      </form>
      <button class="btn-s" onclick="document.getElementById('modalWithdraw').classList.remove('open')">Batal</button>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
function openModal(id) { document.getElementById(id).classList.add('open') }
function closeModal(id) { document.getElementById(id).classList.remove('open') }
function openApproveModal(title, author, isbn, cat, id) {
  document.getElementById('approveTitle').textContent = title
  document.getElementById('approveAuthorCat').textContent = author + (cat ? ' · ' + cat : '') + (isbn ? ' · ISBN: ' + isbn : '')
  document.getElementById('approveForm').action = '/admin/books/proposals/' + id + '/approve'
  openModal('modalApprove')
}
function openRejectModal(title, id) {
  document.getElementById('rejectSubtitle').textContent = '"' + title + '"'
  document.getElementById('rejectForm').action = '/admin/books/proposals/' + id + '/reject'
  openModal('modalReject')
}
function openDetailModal(title, author, isbn, synopsis, reason, cat, proposer, note) {
  document.getElementById('detailSubtitle').textContent = 'Diusulkan oleh ' + proposer
  document.getElementById('detailTitle').textContent = title
  document.getElementById('detailAuthorCat').textContent = author + (cat ? ' · ' + cat : '')
  document.getElementById('detailIsbn').textContent = isbn ? 'ISBN: ' + isbn : ''
  document.getElementById('detailReason').textContent = reason
  document.getElementById('detailSynopsisWrap').style.display = synopsis ? 'block' : 'none'
  document.getElementById('detailSynopsis').textContent = synopsis
  document.getElementById('detailAdminNoteWrap').style.display = note ? 'block' : 'none'
  document.getElementById('detailAdminNote').textContent = note
  openModal('modalDetail')
}
function openWithdrawModal(id, title) {
  document.getElementById('withdrawTitle').textContent = title
  document.getElementById('withdrawForm').action = '/admin/books/proposals/' + id
  document.getElementById('modalWithdraw').classList.add('open')
}
document.querySelectorAll('.modal-overlay').forEach(el => {
  el.addEventListener('click', e => { if(e.target === el) el.classList.remove('open') })
})
</script>
@endpush

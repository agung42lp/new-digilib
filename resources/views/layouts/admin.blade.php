<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>@yield('title','Admin') — Perpustakaan</title>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{
  --green:#0a7f8c;--green-dark:#076671;--green-3:#08616d;
  --green-pale:#e3f6f8;--green-pale-2:#b8e6ea;--green-mid:rgba(10,127,140,.1);
  --white:#fff;--bg:#f5fbfc;--off:#f5fbfc;--surface:#e9f4f6;
  --border:#d6e8ec;--border-2:#b8d3d9;
  --ink:#0e2229;--ink-2:#1c3943;--muted:#4f6670;--muted-2:#8aa0a8;
  --accent:#ee4f56;--accent-2:#cc3f36;--teal:#69dfe8;
  --red:#c0392b;--red-pale:#fef2f2;
  --amber:#b8760a;--amber-pale:#fef8ed;
  --blue:#3b78c4;--blue-pale:#e4eefa;
  --sidebar-w:228px;--header-h:60px;
}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
html{height:100%;-webkit-font-smoothing:antialiased}
body{height:100%;font-family:'DM Sans',system-ui,sans-serif;background:var(--off);color:var(--ink);overflow:hidden}
a{text-decoration:none;color:inherit}
button{font-family:inherit;cursor:pointer;border:none;background:none}
input,select,textarea{font-family:inherit}
::-webkit-scrollbar{width:4px;height:4px}
::-webkit-scrollbar-thumb{background:var(--border-2);border-radius:99px}

/* ══ SHELL ══ */
.app{display:grid;grid-template-columns:var(--sidebar-w) minmax(0,1fr);grid-template-rows:var(--header-h) 1fr;height:100vh;overflow:hidden}

/* ══ SIDEBAR ══ */
.sidebar{grid-row:1/-1;background:var(--ink);display:flex;flex-direction:column;overflow:hidden;z-index:200}
.sidebar-logo{height:var(--header-h);display:flex;align-items:center;padding:0 18px;border-bottom:1px solid rgba(255,255,255,.06);flex-shrink:0}
.logo-mark{width:30px;height:30px;background:var(--green);border-radius:7px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.logo-name{font-family:'Instrument Serif',serif;font-size:1.05rem;color:#fff;letter-spacing:-.025em;margin-left:9px}
.logo-badge{margin-left:8px;font-family:'Syne',sans-serif;font-size:.55rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;background:var(--green-pale);color:var(--green);padding:2px 7px;border-radius:99px;flex-shrink:0}

.sidebar-nav{flex:1;padding:14px 10px;overflow-y:auto}
.nav-section-label{font-family:'Syne',sans-serif;font-size:.58rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.2);padding:0 8px;margin:16px 0 6px}
.nav-item{display:flex;align-items:center;gap:9px;padding:8px 10px;border-radius:8px;font-family:'DM Sans',sans-serif;font-size:.82rem;font-weight:500;color:rgba(255,255,255,.45);cursor:pointer;transition:all .15s;margin-bottom:2px;letter-spacing:-.01em}
.nav-item:hover{background:rgba(255,255,255,.06);color:rgba(255,255,255,.8)}
.nav-item.active{background:rgba(10,127,140,.3);color:#fff;font-weight:600}
.nav-item-icon{width:18px;height:18px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.nav-badge{margin-left:auto;font-family:'Syne',sans-serif;font-size:.58rem;font-weight:700;padding:2px 6px;border-radius:99px;background:var(--green);color:#fff}
.nav-badge.warn{background:var(--accent)}
.nav-badge.blue{background:var(--blue);color:#fff}
.sidebar-div{height:1px;background:rgba(255,255,255,.06);margin:6px 10px}

.sidebar-footer{padding:12px 10px;border-top:1px solid rgba(255,255,255,.06);flex-shrink:0}
.user-card{display:flex;align-items:center;gap:9px;padding:8px 10px;border-radius:8px;cursor:pointer;transition:background .15s}
.user-card:hover{background:rgba(255,255,255,.06)}
.user-av{width:32px;height:32px;border-radius:50%;background:var(--green);display:flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:700;color:#fff;flex-shrink:0;letter-spacing:.02em}
.user-name{font-family:'DM Sans',sans-serif;font-size:.78rem;font-weight:600;color:#fff;letter-spacing:-.01em}
.user-role{font-family:'Syne',sans-serif;font-size:.58rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:rgba(255,255,255,.3);margin-top:2px}

/* ══ HEADER ══ */
.header{grid-column:2;background:rgba(245,251,252,.96);backdrop-filter:saturate(180%) blur(20px);border-bottom:1px solid var(--border);display:flex;align-items:center;padding:0 32px;gap:12px;z-index:9;position:sticky;top:0}
.header-title{font-family:'Instrument Serif',serif;font-size:1rem;color:var(--ink);letter-spacing:-.025em}
.header-sub{font-family:'DM Sans',sans-serif;font-size:.72rem;color:var(--muted);margin-left:4px}
.header-spacer{flex:1}
.search-mini{display:flex;align-items:center;gap:8px;background:var(--white);border:1.5px solid var(--border);border-radius:99px;padding:0 14px 0 10px;height:34px;width:220px;transition:all .2s}
.search-mini:focus-within{border-color:var(--green);box-shadow:0 0 0 3px var(--green-mid);width:260px}
.search-mini input{flex:1;border:none;outline:none;font-size:.82rem;color:var(--ink);background:transparent}
.search-mini input::placeholder{color:var(--muted-2)}
.icon-btn{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:.85rem;color:var(--muted);cursor:pointer;transition:all .15s;position:relative;background:none;border:none}
.bell-wrap{position:relative}
.bell-pop{position:absolute;right:0;top:42px;width:310px;background:var(--white);border:1px solid var(--border);border-radius:14px;box-shadow:0 18px 44px rgba(14,34,41,.16);z-index:60;overflow:hidden}
.bell-pop[hidden]{display:none}
.bell-h{font-family:'Syne',sans-serif;font-size:.64rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);padding:13px 16px 9px}
.bell-i{display:block;padding:10px 16px;border-top:1px solid var(--border);text-decoration:none;color:var(--ink);transition:background .12s}
.bell-i:hover{background:var(--off)}
.bell-t{font-size:.8rem;line-height:1.35}.bell-s{font-size:.7rem;color:var(--muted);margin-top:2px}
.bell-0{padding:18px 16px 20px;font-size:.8rem;color:var(--muted-2);border-top:1px solid var(--border)}
.bell-all{display:block;text-align:center;padding:11px;border-top:1px solid var(--border);font-family:'Syne',sans-serif;font-size:.64rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--green);text-decoration:none;background:var(--off)}
.icon-btn:hover{background:var(--surface);color:var(--ink)}
.notif-dot{position:absolute;top:6px;right:6px;width:6px;height:6px;border-radius:50%;background:var(--accent);border:1.5px solid var(--off)}

/* ══ PAGE CONTENT ══ */
.page-body{grid-column:2;min-width:0;overflow-y:auto;overflow-x:hidden;height:calc(100vh - var(--header-h));padding:28px 32px 48px}

/* ══ TYPOGRAPHY ══ */
.section-title{font-family:'Syne',sans-serif;font-size:.72rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted-2);margin-bottom:14px}

/* ══ CARDS ══ */
.dl-card{background:var(--white);border:1px solid var(--border);border-radius:12px;overflow:hidden}
.dl-card-p{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:22px}

/* ══ BUTTONS ══ */
.btn-dl-primary{height:36px;padding:0 18px;background:var(--green);color:#fff !important;border-radius:9px;font-family:'Syne',sans-serif;font-size:.72rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;display:inline-flex;align-items:center;gap:6px;cursor:pointer;transition:all .15s;white-space:nowrap;border:none}
.btn-dl-primary:hover{background:var(--green-dark);transform:translateY(-1px);color:#fff !important}
.btn-dl-secondary{height:36px;padding:0 16px;background:var(--white);color:var(--ink-2) !important;border-radius:9px;font-family:'Syne',sans-serif;font-size:.68rem;font-weight:700;letter-spacing:.04em;border:1.5px solid var(--border);display:inline-flex;align-items:center;gap:6px;cursor:pointer;transition:all .15s}
.btn-dl-secondary:hover{border-color:var(--border-2);background:var(--surface);color:var(--ink-2) !important}
.btn-dl-danger{height:36px;padding:0 16px;background:var(--red-pale);color:var(--red) !important;border-radius:9px;font-family:'Syne',sans-serif;font-size:.68rem;font-weight:700;letter-spacing:.04em;border:1.5px solid transparent;display:inline-flex;align-items:center;gap:6px;cursor:pointer;transition:all .15s}
.btn-dl-danger:hover{background:var(--red);color:#fff !important}

/* ══ TABLE ══ */
.table-toolbar{display:flex;align-items:center;gap:10px;margin-bottom:16px;flex-wrap:wrap}
.tb-search{display:flex;align-items:center;gap:8px;background:var(--white);border:1.5px solid var(--border);border-radius:10px;padding:0 14px 0 10px;height:36px;flex:1;max-width:300px;transition:all .2s}
.tb-search:focus-within{border-color:var(--green);box-shadow:0 0 0 3px var(--green-mid)}
.tb-search input{flex:1;border:none;outline:none;font-size:.82rem;color:var(--ink);background:transparent}
.tb-search input::placeholder{color:var(--muted-2)}
.tb-select{height:36px;padding:0 10px;border:1.5px solid var(--border);border-radius:10px;font-size:.78rem;font-weight:500;color:var(--ink-2);background:var(--white);outline:none;cursor:pointer;transition:border-color .2s}
.tb-select:focus{border-color:var(--green)}
.tb-spacer{flex:1}

.data-table-wrap{overflow-x:auto;border-radius:12px;border:1px solid var(--border)}
.data-table-wrap table{width:100%;border-collapse:collapse;background:var(--white)}
.data-table-wrap thead th{background:var(--off);padding:11px 14px;text-align:left;font-family:'Syne',sans-serif;font-size:.62rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted-2);border-bottom:1px solid var(--border);white-space:nowrap}
.data-table-wrap thead th:first-child{padding-left:18px}
.data-table-wrap thead th:last-child{padding-right:18px;text-align:center}
.data-table-wrap tbody tr{border-bottom:1px solid var(--border);transition:background .12s}
.data-table-wrap tbody tr:last-child{border-bottom:none}
.data-table-wrap tbody tr:hover{background:var(--off)}
.data-table-wrap tbody td{padding:12px 14px;font-size:.82rem;color:var(--ink-2);vertical-align:middle}
.data-table-wrap tbody td:first-child{padding-left:18px;font-weight:500;color:var(--ink)}
.data-table-wrap tbody td:last-child{padding-right:18px;text-align:center}
.dl-pagination{display:flex;align-items:center;justify-content:space-between;padding:12px 18px;border-top:1px solid var(--border);background:var(--off);border-radius:0 0 12px 12px}
.dl-pagination .page-info{font-family:'Syne',sans-serif;font-size:.62rem;font-weight:600;letter-spacing:.04em;color:var(--muted-2)}

/* ══ BADGES ══ */
.thumb{width:34px;height:48px;border-radius:4px;object-fit:cover;flex-shrink:0;background:var(--surface);box-shadow:0 1px 5px rgba(14,34,41,.2);display:block}
.cell-book{display:flex;align-items:center;gap:12px;min-width:0}
.cell-book .t{font-size:.82rem;font-weight:600;color:var(--ink);line-height:1.3}
.cell-book .a{font-size:.7rem;color:var(--muted);margin-top:1px}
.cell-user{display:flex;align-items:center;gap:10px}
.avatar-sm{width:32px;height:32px;border-radius:50%;background:var(--green-pale);color:var(--green);border:1px solid var(--green-pale-2);font-family:'Syne',sans-serif;font-weight:700;font-size:.72rem;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.data-table-wrap tbody td:first-child .cell-book,.data-table-wrap tbody td .cell-book{font-weight:400}
.dl-badge{display:inline-flex;align-items:center;gap:5px;font-family:'Syne',sans-serif;font-size:.58rem;font-weight:700;padding:3px 9px;border-radius:99px;letter-spacing:.04em;text-transform:uppercase;white-space:nowrap}
.dl-badge::before{content:'';width:5px;height:5px;border-radius:50%;background:currentColor;flex-shrink:0}
.dl-badge-green{background:var(--green-pale);color:var(--green)}
.dl-badge-blue{background:var(--blue-pale);color:var(--blue)}
.dl-badge-red{background:var(--red-pale);color:var(--red)}
.dl-badge-amber{background:var(--amber-pale);color:var(--amber)}
.dl-badge-muted{background:var(--surface);color:var(--muted)}

/* ══ ROW ACTIONS ══ */
.row-actions{display:flex;align-items:center;justify-content:center;gap:4px}
.action-btn{width:28px;height:28px;border-radius:7px;display:inline-flex;align-items:center;justify-content:center;font-size:.75rem;cursor:pointer;transition:all .15s;color:var(--muted);background:none;border:none}
.action-btn:hover{background:var(--surface);color:var(--ink)}
.action-btn.danger:hover{background:var(--red-pale);color:var(--red)}
.action-btn.edit:hover{background:var(--amber-pale);color:var(--amber)}
.action-btn.view:hover{background:var(--blue-pale);color:var(--blue)}

/* ══ FORM FIELDS ══ */
.form-card{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:28px}
.field-label{font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin-bottom:6px;display:block}
.field-input{width:100%;height:40px;padding:0 12px;border:1.5px solid var(--border);border-radius:10px;font-size:.85rem;color:var(--ink);outline:none;transition:border-color .2s;background:var(--white)}
.field-input:focus{border-color:var(--green);box-shadow:0 0 0 3px var(--green-mid)}
.field-select{width:100%;height:40px;padding:0 12px;border:1.5px solid var(--border);border-radius:10px;font-size:.85rem;color:var(--ink);outline:none;transition:border-color .2s;background:var(--white);cursor:pointer}
.field-select:focus{border-color:var(--green);box-shadow:0 0 0 3px var(--green-mid)}
.field-textarea{width:100%;padding:10px 12px;border:1.5px solid var(--border);border-radius:10px;font-size:.85rem;color:var(--ink);outline:none;resize:vertical;transition:border-color .2s;background:var(--white)}
.field-textarea:focus{border-color:var(--green);box-shadow:0 0 0 3px var(--green-mid)}
.form-control,.form-select{border:1.5px solid var(--border) !important;border-radius:10px !important;font-size:.85rem !important;color:var(--ink) !important;background:var(--white) !important;font-family:'DM Sans',sans-serif !important}
.form-control:focus,.form-select:focus{border-color:var(--green) !important;box-shadow:0 0 0 3px var(--green-mid) !important}

/* ══ MODAL OVERRIDE ══ */
.modal-content{border:1px solid var(--border);border-radius:16px;background:var(--white)}
.modal-header{border-bottom:1px solid var(--border);padding:20px 24px}
.modal-title{font-family:'Instrument Serif',serif;font-size:1.1rem;color:var(--ink);letter-spacing:-.025em;font-weight:400}
.modal-body{padding:20px 24px}
.modal-footer{border-top:1px solid var(--border);padding:16px 24px}
.modal .btn-close{opacity:.3}
.modal .btn-close:hover{opacity:.7}

/* ══ TABS ══ */
.dl-tabs{display:flex;gap:2px;border-bottom:1px solid var(--border);margin-bottom:24px;padding:0}
.dl-tab{padding:10px 18px;font-family:'Syne',sans-serif;font-size:.72rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--muted);cursor:pointer;border-bottom:2.5px solid transparent;transition:all .2s;display:flex;align-items:center;gap:7px;margin-bottom:-1px;text-decoration:none}
.dl-tab:hover{color:var(--ink-2)}
.dl-tab.active{color:var(--green);border-bottom-color:var(--green)}
.tab-cnt{font-family:'Syne',sans-serif;font-size:.58rem;font-weight:700;padding:2px 6px;border-radius:99px}
.tab-cnt.red{background:var(--red-pale);color:var(--red)}
.tab-cnt.normal{background:var(--surface);color:var(--muted)}
.tab-cnt.green{background:var(--green-pale);color:var(--green)}

/* ══ ALERT MESSAGES ══ */
.dl-alert{display:flex;align-items:center;gap:10px;padding:12px 16px;border-radius:10px;font-size:.82rem;margin-bottom:16px}
.dl-alert-success{background:var(--green-pale);color:var(--green);border:1px solid var(--green-pale-2)}
.dl-alert-error{background:var(--red-pale);color:var(--red);border:1px solid #fca5a5}

/* ══ COVER THUMB ══ */
.mini-cover{width:32px;height:44px;border-radius:3px;flex-shrink:0;box-shadow:1px 2px 6px rgba(0,0,0,.15);object-fit:cover}
.book-col{display:flex;align-items:center;gap:10px}

/* ══ TOAST ══ */
#dl-toast{position:fixed;bottom:24px;left:50%;transform:translateX(-50%) translateY(20px);background:var(--ink);color:#effbfc;font-family:'Syne',sans-serif;font-size:.68rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;padding:12px 22px;border-radius:8px;white-space:nowrap;box-shadow:0 8px 28px rgba(0,0,0,.22);z-index:9999;opacity:0;transition:all .3s cubic-bezier(.34,1.56,.64,1);pointer-events:none}

/* ══ MOBILE ══ */
@media(max-width:768px){
  .app{grid-template-columns:0 minmax(0,1fr)}
  .sidebar{position:fixed;left:0;top:0;bottom:0;transform:translateX(-100%);transition:transform .3s;z-index:500}
  .sidebar.mobile-open{transform:translateX(0)}
  .page-body{padding:16px}
  .header{padding:0 16px}
  .header-sub{display:none}
  .header-title{white-space:nowrap}
}
@stack('styles')
</style>
@stack('styles')
</head>
<body>

<div class="app">

{{-- ════ SIDEBAR ════ --}}
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-mark">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
    </div>
    <span class="logo-name">Perpustakaan</span>
    <span class="logo-badge">{{ auth()->user()->role === 'admin' ? 'Admin' : 'Petugas' }}</span>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-label">Overview</div>
    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <div class="nav-item-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/><line x1="2" y1="20" x2="22" y2="20"/></svg></div>Dashboard
    </a>

    <div class="sidebar-div"></div>
    <div class="nav-section-label">Kelola</div>

    {{-- Kelola Buku — admin only --}}
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('admin.books.index') }}" class="nav-item {{ request()->routeIs('admin.books.index') || request()->routeIs('admin.books.create') || request()->routeIs('admin.books.edit') ? 'active' : '' }}">
      <div class="nav-item-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></div>Kelola Buku
    </a>
    @endif

    {{--
      FIX: Raw @php query dihapus dari sini.
      Sebelumnya: @php $proposalPending = \App\Models\BookProposal::pending()->count() @endphp
      Ini menyebabkan crash SQLSTATE[42S02] jika tabel book_proposals belum ada.
      Sekarang nilai $proposalPending dan $myProposalPending diinject via
      View Composer di AppServiceProvider (dibungkus try/catch yang aman).
    --}}
    <a href="{{ route('admin.books.proposals.index') }}" class="nav-item {{ request()->routeIs('admin.books.proposals.*') ? 'active' : '' }}">
      <div class="nav-item-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg></div>Usulan Buku
      @if($proposalPending > 0 && auth()->user()->role === 'admin')
        <span class="nav-badge warn">{{ $proposalPending }}</span>
      @elseif(auth()->user()->role === 'petugas' && $myProposalPending > 0)
        <span class="nav-badge blue">{{ $myProposalPending }}</span>
      @endif
    </a>

    @if(auth()->user()->role === 'admin')
    <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
      <div class="nav-item-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>Kelola User
    </a>
    @endif

    <div class="sidebar-div"></div>
    <div class="nav-section-label">Transaksi</div>

    {{--
      FIX: Raw @php query dihapus dari sini.
      Sebelumnya: @php $pendingCount = \App\Models\Borrowing::whereIn('status',['pending','returning'])->count() @endphp
      Sekarang menggunakan $pendingBorrowCount dari View Composer.
    --}}
    <a href="{{ route('admin.borrowings.index') }}" class="nav-item {{ request()->routeIs('admin.borrowings.*') ? 'active' : '' }}">
      <div class="nav-item-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg></div>Peminjaman
      @if($pendingBorrowCount > 0)
        <span class="nav-badge warn">{{ $pendingBorrowCount }}</span>
      @endif
    </a>
    <a href="{{ route('admin.reviews.index') }}" class="nav-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
      <div class="nav-item-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg></div>Ulasan
    </a>

    <div class="sidebar-div"></div>
    <div class="nav-section-label">Laporan</div>
    <a href="{{ route('admin.reports.index') }}" class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
      <div class="nav-item-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg></div>Generate Laporan
    </a>
  </nav>

  <div class="sidebar-footer">
    <div style="margin-bottom:8px">
      <a href="{{ route('user.dashboard') }}" style="display:flex;align-items:center;gap:8px;padding:7px 10px;border-radius:8px;font-size:.72rem;font-weight:600;color:rgba(255,255,255,.35);transition:all .15s" onmouseover="this.style.background='rgba(255,255,255,.06)';this.style.color='rgba(255,255,255,.7)'" onmouseout="this.style.background='';this.style.color='rgba(255,255,255,.35)'">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        Lihat Situs
      </a>
    </div>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" style="width:100%;display:flex;align-items:center;gap:8px;padding:7px 10px;border-radius:8px;font-size:.72rem;font-weight:600;color:rgba(255,255,255,.35);transition:all .15s;background:none;border:none;cursor:pointer" onmouseover="this.style.background='rgba(192,57,43,.15)';this.style.color='#e57373'" onmouseout="this.style.background='';this.style.color='rgba(255,255,255,.35)'">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Logout
      </button>
    </form>
    <div class="user-card" style="margin-top:4px">
      @php
        $initials = collect(explode(' ', auth()->user()->name))->take(2)->map(fn($w)=>strtoupper($w[0]))->implode('');
      @endphp
      <div class="user-av">{{ $initials }}</div>
      <div>
        <div class="user-name">{{ auth()->user()->name }}</div>
        <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
      </div>
    </div>
  </div>
</aside>

{{-- ════ HEADER ════ --}}
<header class="header">
  <button class="icon-btn d-md-none" onclick="document.getElementById('sidebar').classList.toggle('mobile-open')">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
  </button>
  <div>
    <span class="header-title">@yield('page-title','Dashboard')</span>
    @hasSection('page-subtitle')
      <span class="header-sub">@yield('page-subtitle')</span>
    @endif
  </div>
  <div class="header-spacer"></div>
  <form class="search-mini" method="GET" action="{{ route('admin.search') }}" role="search">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="color:var(--muted-2);flex-shrink:0"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    <input type="search" name="q" value="{{ request()->routeIs('admin.search') ? request('q') : '' }}" placeholder="Cari buku, anggota…" autocomplete="off" aria-label="Cari di sistem"/>
  </form>
  <div class="bell-wrap">
    <button class="icon-btn" type="button" id="bellBtn" aria-label="Notifikasi" aria-expanded="false">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
      @if(($pendingBorrowCount ?? 0) > 0)<div class="notif-dot"></div>@endif
    </button>
    <div class="bell-pop" id="bellPop" hidden>
      <div class="bell-h">Menunggu persetujuan</div>
      @forelse(($bellItems ?? collect()) as $n)
        <a class="bell-i" href="{{ route('admin.borrowings.index', ['tab' => $n->status === 'returning' ? 'returning' : 'borrowing']) }}">
          <div class="bell-t"><b>{{ $n->user->name }}</b> {{ $n->status === 'returning' ? 'mengajukan pengembalian' : 'meminta meminjam' }}</div>
          <div class="bell-s">{{ Str::limit($n->book->title, 38) }} · {{ $n->created_at->locale('id')->diffForHumans() }}</div>
        </a>
      @empty
        <div class="bell-0">Semua permintaan sudah diproses.</div>
      @endforelse
      @if(($pendingBorrowCount ?? 0) > 0)<a class="bell-all" href="{{ route('admin.borrowings.index') }}">Lihat semua peminjaman</a>@endif
    </div>
  </div>
</header>

{{-- ════ CONTENT ════ --}}
<div class="page-body">
  @if(session('success'))
    <div class="dl-alert dl-alert-success">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
      {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="dl-alert dl-alert-error">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      {{ session('error') }}
    </div>
  @endif

  @yield('content')
</div>

</div>{{-- .app --}}

<div id="dl-toast"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showToast(msg){
  const t=document.getElementById('dl-toast');
  t.textContent=msg;t.style.opacity=1;t.style.transform='translateX(-50%) translateY(0)';
  setTimeout(()=>{t.style.opacity=0;t.style.transform='translateX(-50%) translateY(20px)'},2500);
}
</script>
@stack('scripts')
<script>
(function(){
  var b=document.getElementById('bellBtn'),p=document.getElementById('bellPop');
  if(!b||!p) return;
  function set(v){p.hidden=!v;b.setAttribute('aria-expanded',v?'true':'false');}
  b.addEventListener('click',function(e){e.stopPropagation();set(p.hidden);});
  document.addEventListener('click',function(e){if(!p.contains(e.target)) set(false);});
  document.addEventListener('keydown',function(e){if(e.key==='Escape') set(false);});
})();
</script>
</body>
</html>

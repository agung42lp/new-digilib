<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://covers.openlibrary.org" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Syne:wght@500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet">
    <style>
        /* Tema DigiLib (sama dengan landing, dashboard, login) */
        :root {
            --ink:#0e2229; --ink-2:#1c3943; --muted:#4f6670; --muted-2:#8aa0a8;
            --bg:#f5fbfc; --surface:#e9f4f6; --border:#d6e8ec; --border-2:#b8d3d9; --white:#fff;
            --green:#0a7f8c; --green-dark:#076671; --green-3:#08616d; --green-pale:#e3f6f8; --green-pale-2:#b8e6ea;
            --accent:#ee4f56; --teal:#69dfe8;
            /* variabel lama dipakai halaman anak */
            --primary:var(--green); --dark:var(--green-3);
            /* Bootstrap */
            --bs-primary:#0a7f8c; --bs-primary-rgb:28,107,70;
            --bs-link-color:#0a7f8c; --bs-link-color-rgb:28,107,70; --bs-link-hover-color:#076671;
            --bs-body-bg:var(--bg); --bs-body-color:var(--ink); --bs-border-color:var(--border);
            --bs-body-font-family:'DM Sans',system-ui,sans-serif;
        }
        body { font-family:'DM Sans',system-ui,sans-serif; background:var(--bg); color:var(--ink); -webkit-font-smoothing:antialiased; }
        a { color:var(--green); }
        .btn-primary { --bs-btn-bg:var(--green); --bs-btn-border-color:var(--green); --bs-btn-hover-bg:var(--green-dark); --bs-btn-hover-border-color:var(--green-dark); --bs-btn-active-bg:var(--green-dark); --bs-btn-active-border-color:var(--green-dark); --bs-btn-disabled-bg:var(--green); --bs-btn-disabled-border-color:var(--green); }
        .btn-outline-primary { --bs-btn-color:var(--green); --bs-btn-border-color:var(--green); --bs-btn-hover-bg:var(--green); --bs-btn-hover-border-color:var(--green); --bs-btn-active-bg:var(--green-dark); --bs-btn-active-border-color:var(--green-dark); }
        .text-primary { color:var(--green) !important; } .bg-primary { background:var(--green) !important; }
        .form-control:focus, .form-select:focus { border-color:var(--green); box-shadow:0 0 0 .2rem rgba(10,127,140,.15); }
        .page-link { color:var(--green); } .page-link:hover { color:var(--green-dark); background:var(--green-pale); }
        .page-item.active .page-link { background:var(--green); border-color:var(--green); color:#fff; }
        .alert-success { background:var(--green-pale); border-color:var(--green-pale-2); color:var(--green-dark); }

        /* NAV */
        .dl-nav { position:sticky; top:0; z-index:900; background:rgba(245,251,252,.96); -webkit-backdrop-filter:blur(20px) saturate(1.6); backdrop-filter:blur(20px) saturate(1.6); border-bottom:1px solid rgba(0,0,0,.07); box-shadow:0 4px 24px rgba(0,0,0,.04); padding:.55rem 0; }
        .dl-brand { display:flex; align-items:center; gap:10px; text-decoration:none; color:var(--ink); }
        .dl-mark { width:32px; height:32px; border-radius:9px; background:var(--green); color:#fff; display:flex; align-items:center; justify-content:center; }
        .dl-name { font-family:'Instrument Serif',serif; font-size:1.4rem; line-height:1; letter-spacing:-.01em; }
        .dl-nav .nav-link { color:var(--muted) !important; font-size:.86rem; font-weight:500; padding:.45rem .8rem; border-radius:7px; }
        .dl-nav .nav-link:hover { color:var(--green) !important; background:var(--green-pale); }
        .dl-nav .nav-link.active { color:var(--green) !important; background:rgba(10,127,140,.09); font-weight:600; }
        .dl-search { position:relative; width:360px; max-width:100%; }
        .dl-search input { width:100%; height:38px; border:1px solid var(--border); background:var(--surface); border-radius:9px; padding:0 40px 0 36px; font-size:.84rem; color:var(--ink); outline:none; transition:border-color .15s, box-shadow .15s, background .15s; }
        .dl-search input:focus { background:#fff; border-color:var(--green); box-shadow:0 0 0 3px rgba(10,127,140,.12); }
        .dl-search .bi-search { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--muted-2); font-size:.85rem; pointer-events:none; }
        .dl-search button { position:absolute; right:4px; top:4px; bottom:4px; width:30px; border:0; border-radius:6px; background:transparent; color:var(--muted-2); }
        .dl-search button:hover { background:var(--green-pale); color:var(--green); }
        .dl-btn { font-size:.8rem; font-weight:600; padding:.45rem .95rem; border-radius:8px; border:1px solid var(--border); color:var(--ink-2); background:transparent; text-decoration:none; transition:all .15s; }
        .dl-btn:hover { color:var(--green); border-color:var(--green); background:var(--green-pale); }
        .dl-btn-primary { background:var(--green); border-color:var(--green); color:#fff; }
        .dl-btn-primary:hover { background:var(--green-dark); border-color:var(--green-dark); color:#fff; }
        .dl-nav .dropdown-menu { border:1px solid var(--border); border-radius:10px; box-shadow:0 8px 32px rgba(0,0,0,.1); padding:6px; font-size:.86rem; }
        .dl-nav .dropdown-item { border-radius:7px; padding:.45rem .75rem; }
        .dl-nav .dropdown-item:hover { background:var(--green-pale); color:var(--green); }
        .dl-nav .navbar-toggler { border-color:var(--border); }
        .dl-nav .navbar-toggler:focus { box-shadow:0 0 0 3px rgba(10,127,140,.15); }
        @media (max-width:991.98px){ .dl-search { width:100%; margin:.75rem 0; } }

        /* tetap tersedia untuk halaman anak */
        .book-card { border:1px solid var(--border); border-radius:12px; overflow:hidden; transition:.3s; box-shadow:0 1px 4px rgba(15,23,42,.06); }
        .book-card:hover { transform:translateY(-4px); box-shadow:0 12px 28px rgba(15,23,42,.14); }
        .book-card img { height:220px; object-fit:cover; }
        .category-pill { border-radius:999px; padding:6px 16px; border:1px solid var(--border); transition:.2s; cursor:pointer; text-decoration:none; color:var(--ink-2); }
        .category-pill:hover, .category-pill.active { background:var(--green); color:#fff; border-color:var(--green); }
        .badge-stock-ok { background:var(--green-pale); color:var(--green-dark); }
        .badge-stock-no { background:#fee2e2; color:#dc2626; }

        /* FOOTER */
        .dl-footer { background:#14130e; color:rgba(239,251,252,.6); padding:48px 0 22px; margin-top:56px; font-size:.86rem; }
        .dl-footer .dl-name { color:#effbfc; }
        .dl-footer h6 { font-family:'Syne',sans-serif; font-size:.66rem; letter-spacing:.12em; text-transform:uppercase; color:rgba(239,251,252,.4); margin-bottom:12px; }
        .dl-footer a { color:rgba(239,251,252,.65); text-decoration:none; }
        .dl-footer a:hover { color:#fff; }
        .dl-footer hr { border-color:rgba(255,255,255,.08); }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg dl-nav">
    <div class="container-xl">
        <a class="dl-brand" href="{{ route('user.dashboard') }}">
            <span class="dl-mark"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></span>
            <span class="dl-name">DigiLib</span>
        </a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav gap-1 ms-lg-3">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('user.books.*') ? 'active' : '' }}" href="{{ route('user.books.index') }}">Koleksi</a></li>
                @auth<li class="nav-item"><a class="nav-link {{ request()->routeIs('user.profile') ? 'active' : '' }}" href="{{ route('user.profile') }}">Profil</a></li>@endauth
            </ul>
            <form class="dl-search mx-lg-auto" action="{{ route('user.books.index') }}" method="GET">
                <i class="bi bi-search"></i>
                <input type="search" name="search" placeholder="Cari judul, penulis, topik…" value="{{ request('search') }}">
                <button type="submit" aria-label="Cari"><i class="bi bi-arrow-right"></i></button>
            </form>
            <ul class="navbar-nav ms-lg-auto gap-2 align-items-lg-center">
                @auth
                <li class="nav-item dropdown">
                    <a class="dl-btn dropdown-toggle d-inline-block" data-bs-toggle="dropdown" href="#" role="button">{{ auth()->user()->name }}</a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('user.profile') }}"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
                        @if(auth()->user()->isPetugas())
                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-shield me-2"></i>Panel Admin</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button></form></li>
                    </ul>
                </li>
                @else
                <li class="nav-item"><a class="dl-btn" href="{{ route('login') }}">Masuk</a></li>
                <li class="nav-item"><a class="dl-btn dl-btn-primary" href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show m-0 rounded-0 text-center">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show m-0 rounded-0 text-center">
    <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('info'))
<div class="alert alert-info alert-dismissible fade show m-0 rounded-0 text-center">
    <i class="bi bi-info-circle me-2"></i>{{ session('info') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@yield('content')

<footer class="dl-footer">
    <div class="container-xl">
        <div class="row g-4">
            <div class="col-md-5">
                <a class="dl-brand mb-2 d-inline-flex" href="{{ route('user.dashboard') }}">
                    <span class="dl-mark"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg></span>
                    <span class="dl-name">DigiLib</span>
                </a>
                <p class="mb-0" style="max-width:340px">Perpustakaan Kota Bogor. Pinjam buku fisik secara online, ambil langsung di perpustakaan.</p>
            </div>
            <div class="col-6 col-md-3">
                <h6>Jelajah</h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-1"><a href="{{ route('user.dashboard') }}">Beranda</a></li>
                    <li><a href="{{ route('user.books.index') }}">Koleksi Buku</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <h6>Lokasi</h6>
                <p class="mb-0">Jl. Kapten Muslihat No. 21<br>Bogor Tengah</p>
            </div>
        </div>
        <hr class="mt-4">
        <p class="text-center mb-0" style="font-size:.76rem">© {{ date('Y') }} DigiLib — Perpustakaan Kota Bogor</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

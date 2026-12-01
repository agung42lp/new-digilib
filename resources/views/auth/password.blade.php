<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $mode === 'reset' ? 'Atur Ulang Password' : 'Lupa Password' }} — DigiLib</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Syne:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--green:#0a7f8c;--green-dark:#076671;--green-3:#08616d;--pale:#e3f6f8;--ink:#0e2229;--muted:#4f6670;--line:#d6e8ec;--bg:#f5fbfc}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',system-ui,sans-serif;background:var(--bg);color:var(--ink);min-height:100vh;display:grid;place-items:center;padding:24px;background-image:radial-gradient(circle at 0 0,var(--pale),transparent 45%),radial-gradient(circle at 100% 100%,var(--pale),transparent 40%)}
.card{width:100%;max-width:420px;background:#fff;border:1px solid var(--line);border-radius:20px;padding:34px 32px 30px;box-shadow:0 18px 50px rgba(8,97,109,.08)}
.brand{display:flex;align-items:center;gap:10px;margin-bottom:26px;text-decoration:none;color:var(--ink)}
.brand i{width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,var(--green-3),var(--green));display:flex;align-items:center;justify-content:center;color:#fff}
.brand span{font-family:'Instrument Serif',serif;font-size:1.35rem}
h1{font-family:'Instrument Serif',serif;font-weight:400;font-size:2rem;line-height:1.1;letter-spacing:-.02em;margin-bottom:8px}
h1 em{color:var(--green)}
p.sub{color:var(--muted);font-size:.88rem;margin-bottom:22px}
label{display:block;font-family:'Syne',sans-serif;font-size:.64rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;margin:14px 0 6px}
input{width:100%;border:1.5px solid var(--line);border-radius:12px;padding:12px 14px;font:inherit;font-size:.92rem;outline:none;transition:border-color .15s,box-shadow .15s}
input:focus{border-color:var(--green);box-shadow:0 0 0 3px rgba(10,127,140,.14)}
button{width:100%;margin-top:22px;border:0;border-radius:12px;background:var(--green);color:#fff;font:600 .92rem 'DM Sans',sans-serif;padding:13px;cursor:pointer;transition:background .15s}
button:hover{background:var(--green-dark)}
.ok,.err{border-radius:12px;padding:11px 14px;font-size:.84rem;margin-bottom:16px;line-height:1.45}
.ok{background:var(--pale);color:var(--green-dark);border:1px solid #b8e6ea}
.err{background:#fef2f2;color:#a1291c;border:1px solid #f6caca}
.back{display:block;text-align:center;margin-top:20px;font-size:.84rem;color:var(--green);text-decoration:none;font-weight:500}
.back:hover{text-decoration:underline}
</style>
</head>
<body>
<main class="card">
  <a href="{{ route('home') }}" class="brand"><i><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/></svg></i><span>DigiLib</span></a>

  @if ($mode === 'reset')
    <h1>Buat password <em>baru</em></h1>
    <p class="sub">Pilih password baru untuk akunmu. Minimal 8 karakter.</p>
  @else
    <h1>Lupa <em>password?</em></h1>
    <p class="sub">Masukkan email akunmu. Kami kirimkan tautan untuk mengatur ulang password.</p>
  @endif

  @if (session('status'))<div class="ok">{{ session('status') }}</div>@endif
  @if ($errors->any())<div class="err">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

  @if ($mode === 'reset')
    <form method="POST" action="{{ route('password.update') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <label for="email">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">
      <label for="password">Password baru</label>
      <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" autofocus>
      <label for="password_confirmation">Ulangi password</label>
      <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
      <button type="submit">Simpan password baru</button>
    </form>
  @else
    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <label for="email">Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nama@email.com">
      <button type="submit">Kirim tautan reset</button>
    </form>
  @endif

  <a href="{{ route('login') }}" class="back">Kembali ke halaman masuk</a>
</main>
</body>
</html>

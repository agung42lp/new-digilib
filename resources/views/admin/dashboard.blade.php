@extends('layouts.admin')
@section('title','Dashboard Admin')
@section('page-title','Dashboard')
@section('page-subtitle','Ringkasan perpustakaan hari ini')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
.kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:24px}
.kpi-card{background:var(--white);border:1px solid var(--border);border-radius:14px;padding:18px 20px 16px;position:relative;overflow:hidden;display:flex;flex-direction:column;min-height:158px;transition:box-shadow .2s,transform .2s}
.kpi-card:hover{box-shadow:0 8px 24px rgba(14,34,41,.08);transform:translateY(-2px)}
.kpi-card .kpi-val{font-size:2.6rem;margin:6px 0 2px}
.kpi-foot{margin-top:auto;padding-top:12px;display:flex;align-items:flex-end;justify-content:space-between;gap:10px;font-size:.7rem;color:var(--muted)}
.shelf{display:flex;align-items:flex-end;gap:3px;height:34px}
.shelf i{display:block;width:9px;border-radius:2px 2px 0 0;background:var(--green)}
.shelf i:nth-child(3n+2){background:#2fb3c0}
.shelf i:nth-child(3n){background:#a6e7ec}
.meter{flex:1;height:6px;border-radius:6px;background:var(--green-pale);overflow:hidden}
.meter span{display:block;height:100%;border-radius:6px;background:linear-gradient(90deg,var(--green),#69dfe8)}
.kpi-card.warm{background:#fdf6e6;border-color:#f0dfb4}
.pips{display:flex;flex-wrap:wrap;gap:5px;max-width:110px;justify-content:flex-end}
.pips i{width:10px;height:10px;border-radius:50%;background:#e0a020}
.pips i.o{background:transparent;border:1.5px solid #e0a020}
.kpi-link{font-family:'Syne',sans-serif;font-size:.62rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--amber);text-decoration:none;display:inline-flex;align-items:center;gap:4px}
.faces{display:flex}
.faces b{width:26px;height:26px;border-radius:50%;border:2px solid #fff;background:var(--green-pale);color:var(--green);font-family:'Syne',sans-serif;font-size:.62rem;display:flex;align-items:center;justify-content:center;margin-left:-8px}
.faces b:first-child{margin-left:0}
.faces b:nth-child(2){background:#d3f1f4}
.faces b:nth-child(3){background:#bfe9ed}
.faces b.more{background:var(--surface);color:var(--muted);font-weight:600}
.hello{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;background:linear-gradient(120deg,var(--green-3),var(--green-dark) 60%,var(--green));border-radius:14px;padding:20px 24px;margin-bottom:18px;color:#fff;position:relative;overflow:hidden}
.hello::after{content:'';position:absolute;right:-40px;top:-60px;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,.06)}
.hello-t{font-family:'Instrument Serif',serif;font-size:1.5rem;letter-spacing:-.02em;line-height:1.1}
.hello-s{font-size:.76rem;color:rgba(255,255,255,.65);margin-top:5px}
.hello-cta{position:relative;z-index:1;display:inline-flex;align-items:center;gap:8px;background:#fff;color:var(--green-dark);font-family:'Syne',sans-serif;font-size:.7rem;font-weight:700;padding:9px 16px;border-radius:99px;text-decoration:none;transition:transform .15s}
.hello-cta:hover{transform:translateX(2px);color:var(--green-dark)}
.hello-ok{position:relative;z-index:1;font-size:.74rem;color:rgba(255,255,255,.75);border:1px solid rgba(255,255,255,.25);padding:8px 14px;border-radius:99px}
.pop-bar{height:3px;border-radius:3px;background:var(--green-pale);margin-top:5px;overflow:hidden}
.pop-bar span{display:block;height:100%;background:var(--green);border-radius:3px}
.popular-item .thumb{width:30px;height:42px}
.kpi-label{font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin-bottom:10px}
.kpi-val{font-family:'Instrument Serif',serif;font-size:2rem;color:var(--ink);letter-spacing:-.04em;line-height:1;margin-bottom:6px}
.kpi-sub{font-family:'DM Sans',sans-serif;font-size:.72rem;color:var(--muted);letter-spacing:-.01em}
.dash-grid{display:grid;grid-template-columns:1fr 300px;gap:16px;margin-bottom:16px}
.chart-card{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:22px}
.card-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px}
.card-title{display:flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.72rem;font-weight:700;color:var(--ink);letter-spacing:.02em}
.card-action{font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;color:var(--green);cursor:pointer;text-decoration:none;display:flex;align-items:center;gap:4px}
.dash-right{display:flex;flex-direction:column;gap:14px}
.alerts-card,.quick-stats{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:18px}
.alert-item{display:flex;align-items:flex-start;gap:10px;padding:10px 0;border-bottom:1px solid var(--border)}
.alert-item:last-child{border-bottom:none;padding-bottom:0}
.alert-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;margin-top:4px}
.alert-dot.red{background:var(--red)}
.alert-dot.amber{background:#E8A020}
.alert-dot.green{background:var(--green)}
.alert-text{font-size:.76rem;color:var(--ink-2);line-height:1.4}
.alert-time{font-size:.62rem;color:var(--muted-2);margin-top:2px}
.qs-row{display:flex;justify-content:space-between;align-items:center;padding:9px 0;border-bottom:1px solid var(--border)}
.qs-row:last-child{border-bottom:none;padding-bottom:0}
.qs-label{font-size:.75rem;color:var(--muted)}
.qs-val{font-size:.82rem;font-weight:600;color:var(--ink)}
.popular-item{display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid var(--border)}
.popular-item:last-child{border-bottom:none}
.pop-rank{width:22px;height:22px;border-radius:6px;background:var(--green-pale);color:var(--green);font-family:'Syne',sans-serif;font-size:.62rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0}
@media(max-width:900px){.kpi-grid{grid-template-columns:repeat(2,1fr)}.dash-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
@php $pendingTotal = $stats['pending_borrow'] + $stats['pending_return']; @endphp
<div class="hello">
  <div>
    <div class="hello-t">Selamat datang, {{ \Illuminate\Support\Str::of(auth()->user()->name)->before(' ') }}</div>
    <div class="hello-s">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</div>
  </div>
  @if($pendingTotal > 0)
    <a href="{{ route('admin.borrowings.index') }}" class="hello-cta">{{ $pendingTotal }} permintaan menunggu persetujuan <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
  @else
    <span class="hello-ok">Semua permintaan sudah diproses</span>
  @endif
</div>

{{-- KPI Cards --}}
@php
  $ringPct = $stats['total_books'] > 0 ? round($stats['active_borrowings'] / $stats['total_books'] * 100) : 0;
  $maxCat  = max(1, (int) $categorySpread->max());
@endphp
<div class="kpi-grid">
  <div class="kpi-card">
    <div class="kpi-label">Total Buku</div>
    <div class="kpi-val">{{ number_format($stats['total_books']) }}</div>
    <div class="kpi-foot">
      <span>{{ $stats['total_categories'] }} kategori</span>
      <div class="shelf" title="Jumlah buku per kategori">
        @foreach($categorySpread as $n)<i style="height:{{ max(18, round($n / $maxCat * 100)) }}%"></i>@endforeach
      </div>
    </div>
  </div>

  <div class="kpi-card">
    <div class="kpi-label">Sedang Dipinjam</div>
    <div class="kpi-val">{{ number_format($stats['active_borrowings']) }}</div>
    <div class="kpi-foot">
      <div class="meter"><span style="width:{{ max($ringPct, $stats['active_borrowings'] > 0 ? 4 : 0) }}%"></span></div>
      <span>{{ $ringPct }}% koleksi</span>
    </div>
  </div>

  <div class="kpi-card {{ $pendingTotal > 0 ? 'warm' : '' }}">
    <div class="kpi-label">Menunggu Aksi</div>
    <div class="kpi-val">{{ $pendingTotal }}</div>
    <div class="kpi-foot">
      @if($pendingTotal > 0)
        <a href="{{ route('admin.borrowings.index') }}" class="kpi-link">Proses sekarang <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
        <div class="pips">@for($i = 0; $i < min($pendingTotal, 8); $i++)<i></i>@endfor</div>
      @else
        <span>Semua beres</span>
        <div class="pips"><i class="o"></i></div>
      @endif
    </div>
  </div>

  <div class="kpi-card">
    <div class="kpi-label">Anggota</div>
    <div class="kpi-val">{{ number_format($stats['total_users']) }}</div>
    <div class="kpi-foot">
      <span>terdaftar</span>
      <div class="faces">
        @foreach($latestUsers as $u)<b title="{{ $u->name }}">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</b>@endforeach
        @if($stats['total_users'] > $latestUsers->count())<b class="more">+{{ $stats['total_users'] - $latestUsers->count() }}</b>@endif
      </div>
    </div>
  </div>
</div>

<div class="dash-grid">
  {{-- Chart --}}
  <div class="chart-card">
    <div class="card-hdr">
      <div class="card-title"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="ct-ic"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg> Peminjaman Per Bulan ({{ date('Y') }})</div>
      @if(auth()->user()->isAdmin())
      <a href="{{ route('admin.reports.index') }}" class="card-action">Laporan lengkap <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
      @endif
    </div>
    <canvas id="borrowChart" height="110"></canvas>
  </div>

  {{-- Right column --}}
  <div class="dash-right">
    {{-- Buku Populer --}}
    <div class="alerts-card">
      <div class="card-hdr" style="margin-bottom:8px">
        <div class="card-title"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="ct-ic"><path d="M12 2c1 4-2 5-2 8a3 3 0 0 0 6 0c0-1-.4-1.8-1-2.6C17.6 8.6 20 11 20 14.5A8 8 0 0 1 4 14.5C4 9 9 7 12 2z"/></svg> Buku Terpopuler</div>
      </div>
      @php $topCount = max(1, (int) ($popularBooks->first()->borrowed_count ?? 1)); @endphp
      @foreach($popularBooks as $i => $book)
      <div class="popular-item">
        <div class="pop-rank">{{ $i+1 }}</div>
        <x-book-cover :book="$book" class="thumb" />
        <div style="flex:1;min-width:0">
          <div style="font-size:.78rem;font-weight:600;color:var(--ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ Str::limit($book->title,28) }}</div>
          <div style="font-size:.65rem;color:var(--muted)">{{ $book->borrowed_count }}× dipinjam</div>
          <div class="pop-bar"><span style="width:{{ round($book->borrowed_count / $topCount * 100) }}%"></span></div>
        </div>
      </div>
      @endforeach
    </div>

    {{-- Quick Stats --}}
    <div class="quick-stats">
      <div class="card-hdr" style="margin-bottom:4px">
        <div class="card-title"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="ct-ic"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg> Statistik Cepat</div>
      </div>
      <div class="qs-row">
        <span class="qs-label">Pending Pinjam</span>
        <span class="qs-val" style="color:var(--amber)">{{ $stats['pending_borrow'] }}</span>
      </div>
      <div class="qs-row">
        <span class="qs-label">Pending Kembali</span>
        <span class="qs-val" style="color:var(--blue)">{{ $stats['pending_return'] }}</span>
      </div>
      <div class="qs-row">
        <span class="qs-label">Aktif Dipinjam</span>
        <span class="qs-val" style="color:var(--green)">{{ $stats['active_borrowings'] }}</span>
      </div>
    </div>
  </div>
</div>

{{-- Recent Borrowings --}}
<div class="dl-card">
  <div style="display:flex;align-items:center;justify-content:space-between;padding:18px 22px 16px">
    <div class="card-title"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="ct-ic"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> Peminjaman Terbaru</div>
    <a href="{{ route('admin.borrowings.index') }}" class="card-action">Lihat semua <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
  </div>
  <div class="data-table-wrap" style="border-radius:0 0 12px 12px;border:none;border-top:1px solid var(--border)">
    <table>
      <thead>
        <tr>
          <th>User</th><th>Buku</th><th>Tanggal Pinjam</th><th>Status</th>
        </tr>
      </thead>
      <tbody>
        @foreach($recentBorrowings as $b)
        <tr>
          <td><div class="cell-user"><div class="avatar-sm">{{ mb_strtoupper(mb_substr($b->user->name,0,1)) }}</div>{{ $b->user->name }}</div></td>
          <td><div class="cell-book"><x-book-cover :book="$b->book" class="thumb" /><div class="t">{{ Str::limit($b->book->title,32) }}</div></div></td>
          <td style="font-size:.75rem;color:var(--muted)">{{ $b->borrow_date->translatedFormat('d M Y') }}</td>
          <td>
            @php
              $badgeMap = ['pending'=>'dl-badge-amber','approved'=>'dl-badge-blue','returning'=>'dl-badge-amber','returned'=>'dl-badge-muted','rejected'=>'dl-badge-red'];
            @endphp
            <span class="dl-badge {{ $badgeMap[$b->status] ?? 'dl-badge-muted' }}">{{ $b->status_label }}</span>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('borrowChart'),{
  type:'bar',
  data:{
    labels:['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'],
    datasets:[{
      label:'Peminjaman',
      data:{{ json_encode(array_values($chartData)) }},
      backgroundColor:'rgba(10,127,140,.15)',
      borderColor:'rgba(10,127,140,1)',
      borderWidth:2,borderRadius:6
    }]
  },
  options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:'rgba(0,0,0,.04)'},ticks:{font:{size:10}}},x:{grid:{display:false},ticks:{font:{size:10}}}}}
});
</script>
@endpush

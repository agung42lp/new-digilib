@extends('layouts.admin')
@section('title','Peminjaman & Pengembalian')
@section('page-title','Peminjaman')
@section('page-subtitle','Kelola transaksi peminjaman dan pengembalian')

@section('content')
<style>
.dl-tabs{flex-wrap:wrap;overflow-x:auto}
.bw-toolbar{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:16px}
.bw-toolbar .bw-date{height:36px;font-size:.78rem;border:1.5px solid var(--border);border-radius:9px;padding:0 12px;background:var(--white);color:var(--ink);width:auto}
.bw-table{table-layout:auto}
.bw-table td{vertical-align:top}
.bw-table td,.bw-table th{padding-top:13px;padding-bottom:13px}
.bw-table thead th:last-child,.bw-table tbody td:last-child{text-align:left}
.bw-nowrap{white-space:nowrap}
.bw-user{min-width:170px}
.bw-book{min-width:220px}
.bw-act{display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.bw-act form{margin:0}
.bw-btn{height:30px !important;padding:0 12px !important;font-size:.65rem !important}
.bw-meta{display:flex;flex-wrap:wrap;gap:6px;margin-top:6px}
.bw-meta .dl-badge{max-width:180px;overflow:hidden;text-overflow:ellipsis}
.bw-pager{display:flex;align-items:center;gap:4px}
.bw-pg{min-width:30px;height:30px;padding:0 8px;border-radius:7px;border:1.5px solid var(--border);background:var(--white);display:inline-flex;align-items:center;justify-content:center;font-size:.72rem;color:var(--muted);text-decoration:none;font-weight:600}
a.bw-pg:hover{border-color:var(--green);color:var(--green)}
.bw-pg.active{background:var(--green);border-color:var(--green);color:#fff}
.bw-pg.off{opacity:.4;pointer-events:none}
.bw-dots{padding:0 4px;color:var(--muted-2);font-size:.75rem}
</style>
<div class="dl-tabs">
  @php $tabs = ['borrowing'=>'Peminjaman','returning'=>'Pengajuan Kembali','returned'=>'Sudah Kembali','rejected'=>'Ditolak'] @endphp
  @foreach($tabs as $t => $label)
  <a class="dl-tab {{ $tab===$t?'active':'' }}" href="{{ route('admin.borrowings.index',['tab'=>$t]) }}">
    {{ $label }}
  </a>
  @endforeach
</div>

<div>
  <form class="bw-toolbar" method="GET" action="{{ route('admin.borrowings.index') }}">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <div class="tb-search">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="color:var(--muted-2);flex-shrink:0"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" name="search" placeholder="Cari nama / judul buku..." value="{{ request('search') }}">
    </div>
    <input type="date" name="from" class="form-control bw-date" value="{{ request('from') }}" title="Dari tanggal">
    <input type="date" name="to" class="form-control bw-date" value="{{ request('to') }}" title="Sampai tanggal">
    <button type="submit" class="btn-dl-secondary">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>Filter
    </button>
    @if(request()->anyFilled(['search','from','to']))
      <a href="{{ route('admin.borrowings.index', ['tab'=>$tab]) }}" class="btn-dl-secondary">Reset</a>
    @endif
  </form>
</div>

<div class="data-table-wrap">
  <table class="bw-table">
    <thead>
      <tr>
        <th>User</th><th>Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Kondisi</th><th>Status</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($data as $b)
      <tr>
        <td>
          <div class="cell-user bw-user">
            <div class="avatar-sm">{{ mb_strtoupper(mb_substr($b->user->name,0,1)) }}</div>
            <div style="min-width:0">
              <div style="font-weight:600;font-size:.82rem">{{ $b->user->name }}</div>
              <div style="font-size:.7rem;color:var(--muted)">{{ $b->user->city }}</div>
              @if($b->user_note)
                <div style="font-size:.68rem;color:var(--muted-2);margin-top:2px;font-style:italic">Catatan: {{ Str::limit($b->user_note, 30) }}</div>
              @endif
            </div>
          </div>
        </td>
        <td>
          <div class="cell-book bw-book">
            <x-book-cover :book="$b->book" class="thumb" />
            <div style="min-width:0">
              <div class="t" title="{{ $b->book->title }}">{{ Str::limit($b->book->title,40) }}</div>
              <div class="a">{{ $b->book->author }}</div>
            </div>
          </div>
        </td>
        <td class="bw-nowrap" style="font-size:.75rem;color:var(--muted)">{{ $b->borrow_date->format('d/m/Y') }}</td>
        <td class="bw-nowrap">
          <div style="font-size:.75rem">{{ $b->return_date->format('d/m/Y') }}</div>
          @if($b->status==='approved' && $b->isLate())
            <span class="dl-badge dl-badge-red" style="margin-top:3px;display:inline-flex">Telat {{ $b->lateDays() }}h</span>
          @endif
        </td>
        <td>
          @php $cMap=['normal'=>'dl-badge-green','rusak_ringan'=>'dl-badge-amber','rusak_berat'=>'dl-badge-red'] @endphp
          <span class="dl-badge {{ $cMap[$b->condition]??'dl-badge-muted' }}">{{ str_replace('_',' ',ucfirst($b->condition)) }}</span>
        </td>
        <td>
          @php $sm=['pending'=>'dl-badge-amber','approved'=>'dl-badge-blue','returning'=>'dl-badge-amber','returned'=>'dl-badge-muted','rejected'=>'dl-badge-red'] @endphp
          <span class="dl-badge {{ $sm[$b->status]??'dl-badge-muted' }}">{{ $b->status_label }}</span>
        </td>
        <td>
          <div class="bw-act">
            @if($b->status==='pending')
              <form method="POST" action="{{ route('admin.borrowings.approve',$b) }}">@csrf
                <button type="submit" class="btn-dl-primary bw-btn" onclick="return confirm('Setujui peminjaman ini?')">✓ Setuju</button>
              </form>
              <button type="button" class="btn-dl-danger bw-btn" data-bs-toggle="modal" data-bs-target="#rejectBorrowModal"
                data-action="{{ route('admin.borrowings.reject',$b) }}" data-book="{{ $b->book->title }}">Tolak</button>
            @endif
            @if($b->status==='returning')
              <form method="POST" action="{{ route('admin.borrowings.approve-return',$b) }}">@csrf
                <button type="submit" class="btn-dl-primary bw-btn" onclick="return confirm('Setujui pengembalian ini? Denda akan dihitung otomatis.')">✓ Setuju</button>
              </form>
              <button type="button" class="btn-dl-danger bw-btn" data-bs-toggle="modal" data-bs-target="#rejectReturnModal"
                data-action="{{ route('admin.borrowings.reject-return',$b) }}" data-book="{{ $b->book->title }}">Tolak</button>
            @endif
          </div>
          @if($b->admin_note || $b->fine_amount > 0)
          <div class="bw-meta">
            @if($b->admin_note)
              <span class="dl-badge dl-badge-muted" title="{{ $b->admin_note }}" style="cursor:help">{{ Str::limit($b->admin_note, 24) }}</span>
            @endif
            @if($b->fine_amount > 0)
              <span class="dl-badge dl-badge-amber">Denda Rp {{ number_format($b->fine_amount,0,',','.') }}</span>
            @endif
          </div>
          @endif
          @if(!in_array($b->status,['pending','returning']) && !$b->admin_note && !($b->fine_amount > 0))
            <span style="color:var(--muted-2);font-size:.75rem">—</span>
          @endif
        </td>
      </tr>
      @empty
      <tr><td colspan="7" style="text-align:center;padding:48px 0;color:var(--muted-2);font-size:.82rem">Tidak ada data.</td></tr>
      @endforelse
    </tbody>
  </table>
  <div class="dl-pagination">
    <span class="page-info">{{ $data->total() }} transaksi</span>
    @if($data->hasPages())
      @php
        $cur = $data->currentPage(); $last = $data->lastPage();
        $pgs = collect([1, $last])->merge(range(max(1,$cur-1), min($last,$cur+1)))->unique()->sort()->values();
        $prevP = 0;
      @endphp
      <div class="bw-pager">
        @if($data->onFirstPage())<span class="bw-pg off">‹</span>@else<a class="bw-pg" href="{{ $data->previousPageUrl() }}">‹</a>@endif
        @foreach($pgs as $pg)
          @if($pg - $prevP > 1)<span class="bw-dots">…</span>@endif
          @if($pg == $cur)<span class="bw-pg active">{{ $pg }}</span>@else<a class="bw-pg" href="{{ $data->url($pg) }}">{{ $pg }}</a>@endif
          @php $prevP = $pg; @endphp
        @endforeach
        @if($data->hasMorePages())<a class="bw-pg" href="{{ $data->nextPageUrl() }}">›</a>@else<span class="bw-pg off">›</span>@endif
      </div>
    @endif
  </div>
</div>

{{-- Modal tolak (satu untuk semua baris, diisi lewat JS) --}}
@foreach([
  ['id'=>'rejectBorrowModal','title'=>'Tolak Peminjaman','ph'=>'Contoh: stok tidak tersedia, data tidak valid...'],
  ['id'=>'rejectReturnModal','title'=>'Tolak Pengembalian','ph'=>'Contoh: buku belum dikembalikan secara fisik...'],
] as $m)
<div class="modal fade" id="{{ $m['id'] }}" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-sm"><div class="modal-content">
    <div class="modal-header"><h6 class="modal-title">{{ $m['title'] }}</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <form method="POST" action="">@csrf
      <div class="modal-body">
        <p style="font-size:.78rem;color:var(--muted);margin-bottom:10px">Buku: <strong class="js-book">—</strong></p>
        <label class="field-label">Alasan penolakan <span style="color:var(--muted-2)">(opsional)</span></label>
        <textarea name="admin_note" class="form-control" rows="2" placeholder="{{ $m['ph'] }}" style="font-size:.78rem"></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-dl-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn-dl-danger">Konfirmasi Tolak</button>
      </div>
    </form>
  </div></div>
</div>
@endforeach

<script>
['rejectBorrowModal','rejectReturnModal'].forEach(function (id) {
  var el = document.getElementById(id);
  el.addEventListener('show.bs.modal', function (e) {
    var btn = e.relatedTarget; if (!btn) return;
    el.querySelector('form').action = btn.dataset.action;
    el.querySelector('.js-book').textContent = btn.dataset.book;
    el.querySelector('textarea').value = '';
  });
});
</script>
@endsection

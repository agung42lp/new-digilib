@extends('layouts.admin')
@section('title','Peminjaman & Pengembalian')
@section('page-title','Peminjaman')
@section('page-subtitle','Kelola transaksi peminjaman dan pengembalian')

@section('content')
<div class="dl-tabs">
  @php $tabs = ['borrowing'=>'Peminjaman','returning'=>'Pengajuan Kembali','returned'=>'Sudah Kembali','rejected'=>'Ditolak'] @endphp
  @foreach($tabs as $t => $label)
  <a class="dl-tab {{ $tab===$t?'active':'' }}" href="{{ route('admin.borrowings.index',['tab'=>$t]) }}">
    {{ $label }}
  </a>
  @endforeach
</div>

<div class="table-toolbar" style="margin-bottom:14px">
  <form class="d-flex gap-2 align-items-center flex-wrap" method="GET" action="{{ route('admin.borrowings.index') }}">
    <input type="hidden" name="tab" value="{{ $tab }}">
    <div class="tb-search">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="color:var(--muted-2);flex-shrink:0"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" name="search" placeholder="Cari nama / judul buku..." value="{{ request('search') }}">
    </div>
    <input type="date" name="from" class="form-control" style="width:auto;height:36px;font-size:.78rem;border:1.5px solid var(--border);border-radius:9px;padding:0 12px" value="{{ request('from') }}" title="Dari tanggal">
    <input type="date" name="to" class="form-control" style="width:auto;height:36px;font-size:.78rem;border:1.5px solid var(--border);border-radius:9px;padding:0 12px" value="{{ request('to') }}" title="Sampai tanggal">
    <button type="submit" class="btn-dl-secondary">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>Filter
    </button>
    @if(request()->anyFilled(['search','from','to']))
      <a href="{{ route('admin.borrowings.index', ['tab'=>$tab]) }}" class="btn-dl-secondary">Reset</a>
    @endif
  </form>
</div>

<div class="data-table-wrap">
  <table>
    <thead>
      <tr>
        <th>User</th><th>Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Kondisi</th><th>Status</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($data as $b)
      <tr>
        <td>
          <div class="cell-user">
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
          <div class="cell-book">
            <x-book-cover :book="$b->book" class="thumb" />
            <div style="min-width:0">
              <div class="t">{{ Str::limit($b->book->title,28) }}</div>
              <div class="a">{{ $b->book->author }}</div>
            </div>
          </div>
        </td>
        <td style="font-size:.75rem;color:var(--muted)">{{ $b->borrow_date->format('d/m/Y') }}</td>
        <td>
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
          <div class="row-actions" style="justify-content:flex-start;gap:6px">
            @if($b->status==='pending')
              <form method="POST" action="{{ route('admin.borrowings.approve',$b) }}">@csrf
                <button type="submit" class="btn-dl-primary" style="height:30px;padding:0 12px;font-size:.65rem" onclick="return confirm('Setujui peminjaman ini?')">✓ Setuju</button>
              </form>
              <button type="button" class="btn-dl-danger" style="height:30px;padding:0 12px;font-size:.65rem"
                data-bs-toggle="modal" data-bs-target="#rejectModal{{ $b->id }}">Tolak</button>
              {{-- Modal Tolak Pinjam --}}
              <div class="modal fade" id="rejectModal{{ $b->id }}" tabindex="-1">
                <div class="modal-dialog modal-sm"><div class="modal-content">
                  <div class="modal-header"><h6 class="modal-title">Tolak Peminjaman</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                  <form method="POST" action="{{ route('admin.borrowings.reject',$b) }}">@csrf
                  <div class="modal-body">
                    <p style="font-size:.78rem;color:var(--muted);margin-bottom:10px">Buku: <strong>{{ Str::limit($b->book->title,30) }}</strong></p>
                    <label class="field-label">Alasan penolakan <span style="color:var(--muted-2)">(opsional)</span></label>
                    <textarea name="admin_note" class="form-control" rows="2" placeholder="Contoh: stok tidak tersedia, data tidak valid..." style="font-size:.78rem"></textarea>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn-dl-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-dl-danger">Konfirmasi Tolak</button>
                  </div>
                  </form>
                </div></div>
              </div>
            @endif
            @if($b->status==='returning')
              <form method="POST" action="{{ route('admin.borrowings.approve-return',$b) }}">@csrf
                <button type="submit" class="btn-dl-primary" style="height:30px;padding:0 12px;font-size:.65rem" onclick="return confirm('Setujui pengembalian ini? Denda akan dihitung otomatis.')">✓ Setuju</button>
              </form>
              <button type="button" class="btn-dl-danger" style="height:30px;padding:0 12px;font-size:.65rem"
                data-bs-toggle="modal" data-bs-target="#rejectReturnModal{{ $b->id }}">Tolak</button>
              {{-- Modal Tolak Kembali --}}
              <div class="modal fade" id="rejectReturnModal{{ $b->id }}" tabindex="-1">
                <div class="modal-dialog modal-sm"><div class="modal-content">
                  <div class="modal-header"><h6 class="modal-title">Tolak Pengembalian</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                  <form method="POST" action="{{ route('admin.borrowings.reject-return',$b) }}">@csrf
                  <div class="modal-body">
                    <p style="font-size:.78rem;color:var(--muted);margin-bottom:10px">Buku: <strong>{{ Str::limit($b->book->title,30) }}</strong></p>
                    <label class="field-label">Alasan penolakan <span style="color:var(--muted-2)">(opsional)</span></label>
                    <textarea name="admin_note" class="form-control" rows="2" placeholder="Contoh: buku belum dikembalikan secara fisik..." style="font-size:.78rem"></textarea>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn-dl-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-dl-danger">Konfirmasi Tolak</button>
                  </div>
                  </form>
                </div></div>
              </div>
            @endif
            @if($b->admin_note)
              <span class="dl-badge dl-badge-muted" title="{{ $b->admin_note }}" style="cursor:help;max-width:140px;overflow:hidden;text-overflow:ellipsis">{{ Str::limit($b->admin_note, 20) }}</span>
            @endif
            @if($b->fine_amount > 0)
              <span class="dl-badge dl-badge-amber">Denda Rp {{ number_format($b->fine_amount,0,',','.') }}</span>
            @endif
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="7" style="text-align:center;padding:48px 0;color:var(--muted-2);font-size:.82rem">Tidak ada data.</td></tr>
      @endforelse
    </tbody>
  </table>
  <div class="dl-pagination">
    <span class="page-info">{{ $data->total() }} transaksi</span>
    {{ $data->links() }}
  </div>
</div>
@endsection

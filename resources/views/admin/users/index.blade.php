@extends('layouts.admin')

@section('title', 'Kelola Akun')
@section('page-title', 'Kelola Akun')
@section('page-subtitle', 'Manajemen pengguna & aktivasi akun')

@section('content')

{{-- ── STATS ── --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px">

  <div class="dl-card-p">
    <div style="display:flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.57rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted-2);margin-bottom:8px">
      <div style="width:24px;height:24px;border-radius:6px;background:var(--green-pale);display:flex;align-items:center;justify-content:center;flex-shrink:0">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
      </div>
      Total Peminjam
    </div>
    <div style="font-family:'Instrument Serif',serif;font-size:2rem;color:var(--ink);letter-spacing:-.04em;line-height:1">{{ number_format($stats['total_user']) }}</div>
    <div style="font-size:.67rem;color:var(--muted-2);margin-top:3px">Pengguna terdaftar</div>
  </div>

  <div class="dl-card-p">
    <div style="display:flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.57rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted-2);margin-bottom:8px">
      <div style="width:24px;height:24px;border-radius:6px;background:var(--green-pale);display:flex;align-items:center;justify-content:center;flex-shrink:0">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
      </div>
      Akun Aktif
    </div>
    <div style="font-family:'Instrument Serif',serif;font-size:2rem;color:var(--green);letter-spacing:-.04em;line-height:1">{{ number_format($stats['aktif']) }}</div>
    <div style="font-size:.67rem;color:var(--muted-2);margin-top:3px">Bisa melakukan peminjaman</div>
  </div>

  <div class="dl-card-p">
    <div style="display:flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.57rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted-2);margin-bottom:8px">
      <div style="width:24px;height:24px;border-radius:6px;background:var(--amber-pale);display:flex;align-items:center;justify-content:center;flex-shrink:0">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--amber)" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      </div>
      Menunggu Aktivasi
    </div>
    <div style="font-family:'Instrument Serif',serif;font-size:2rem;color:var(--amber);letter-spacing:-.04em;line-height:1">{{ number_format($stats['nonaktif']) }}</div>
    <div style="font-size:.67rem;color:var(--muted-2);margin-top:3px">Perlu konfirmasi admin</div>
  </div>

  <div class="dl-card-p">
    <div style="display:flex;align-items:center;gap:7px;font-family:'Syne',sans-serif;font-size:.57rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted-2);margin-bottom:8px">
      <div style="width:24px;height:24px;border-radius:6px;background:var(--blue-pale);display:flex;align-items:center;justify-content:center;flex-shrink:0">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--blue)" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </div>
      Total Staf
    </div>
    <div style="font-family:'Instrument Serif',serif;font-size:2rem;color:var(--blue);letter-spacing:-.04em;line-height:1">{{ number_format($stats['total_petugas']) }}</div>
    <div style="font-size:.67rem;color:var(--muted-2);margin-top:3px">Admin & petugas aktif</div>
  </div>

</div>

{{-- ── MAIN ROLE TABS ── --}}
<div style="display:flex;align-items:center;gap:2px;background:var(--white);border:1px solid var(--border);border-radius:10px;padding:5px;width:fit-content;margin-bottom:20px">
  <a href="{{ route('admin.users.index', ['role' => 'user']) }}"
     style="font-family:'Syne',sans-serif;font-size:.62rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;padding:7px 16px;border-radius:7px;display:flex;align-items:center;gap:6px;white-space:nowrap;text-decoration:none;{{ $role === 'user' ? 'background:var(--green);color:#fff' : 'color:var(--muted-2)' }}">
    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
    Peminjam
    <span style="font-family:'Syne',sans-serif;font-size:.5rem;font-weight:700;padding:2px 5px;border-radius:4px;{{ $role === 'user' ? 'background:rgba(255,255,255,.25);color:#fff' : 'background:var(--surface);color:var(--muted-2)' }}">{{ $counts['user'] }}</span>
  </a>
  <a href="{{ route('admin.users.index', ['role' => 'petugas']) }}"
     style="font-family:'Syne',sans-serif;font-size:.62rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;padding:7px 16px;border-radius:7px;display:flex;align-items:center;gap:6px;white-space:nowrap;text-decoration:none;{{ $role === 'petugas' ? 'background:var(--green);color:#fff' : 'color:var(--muted-2)' }}">
    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    Petugas
    <span style="font-family:'Syne',sans-serif;font-size:.5rem;font-weight:700;padding:2px 5px;border-radius:4px;{{ $role === 'petugas' ? 'background:rgba(255,255,255,.25);color:#fff' : 'background:var(--surface);color:var(--muted-2)' }}">{{ $counts['petugas'] }}</span>
  </a>
  <a href="{{ route('admin.users.index', ['role' => 'admin']) }}"
     style="font-family:'Syne',sans-serif;font-size:.62rem;font-weight:700;letter-spacing:.04em;text-transform:uppercase;padding:7px 16px;border-radius:7px;display:flex;align-items:center;gap:6px;white-space:nowrap;text-decoration:none;{{ $role === 'admin' ? 'background:var(--green);color:#fff' : 'color:var(--muted-2)' }}">
    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
    Admin
    <span style="font-family:'Syne',sans-serif;font-size:.5rem;font-weight:700;padding:2px 5px;border-radius:4px;{{ $role === 'admin' ? 'background:rgba(255,255,255,.25);color:#fff' : 'background:var(--surface);color:var(--muted-2)' }}">{{ $counts['admin'] }}</span>
  </a>
</div>

{{-- ── TABLE ── --}}
<div class="dl-card">

  {{-- Sub-tabs (hanya untuk peminjam) --}}
  @if($role === 'user')
  <div class="dl-tabs" style="padding:0 18px;margin-bottom:0">
    <a href="{{ route('admin.users.index', ['role' => 'user']) }}"
       class="dl-tab {{ !request('status') ? 'active' : '' }}">
      Semua
      <span class="tab-cnt {{ !request('status') ? 'green' : 'normal' }}">{{ $counts['user'] }}</span>
    </a>
    <a href="{{ route('admin.users.index', ['role' => 'user', 'status' => 'aktif']) }}"
       class="dl-tab {{ request('status') === 'aktif' ? 'active' : '' }}">
      Aktif
      <span class="tab-cnt {{ request('status') === 'aktif' ? 'green' : 'normal' }}">{{ $stats['aktif'] }}</span>
    </a>
    <a href="{{ route('admin.users.index', ['role' => 'user', 'status' => 'nonaktif']) }}"
       class="dl-tab {{ request('status') === 'nonaktif' ? 'active' : '' }}">
      Menunggu Aktivasi
      <span class="tab-cnt {{ $stats['nonaktif'] > 0 ? 'red' : 'normal' }}">{{ $stats['nonaktif'] }}</span>
    </a>
  </div>
  @endif

  {{-- Toolbar --}}
  <div class="table-toolbar">
    <form method="GET" action="{{ route('admin.users.index') }}" style="display:contents">
      <input type="hidden" name="role" value="{{ $role }}">
      @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
      <div class="tb-search">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" style="color:var(--muted-2);flex-shrink:0"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input name="search" value="{{ request('search') }}" placeholder="Cari nama, email, username..." style="border:none;background:none;font-size:.75rem;color:var(--ink);outline:none;width:100%"/>
      </div>
      <button type="submit" class="btn-dl-secondary" style="font-size:.62rem;padding:0 12px;height:32px">Cari</button>
    </form>
    <div class="tb-spacer"></div>
    @if(auth()->user()->role === 'admin')
    <button class="btn-dl-primary" style="font-size:.62rem;padding:0 14px;height:32px" onclick="document.getElementById('modalTambah').classList.add('show');document.getElementById('modalTambah').style.display='flex'">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Tambah Akun
    </button>
    @endif
  </div>

  {{-- Table --}}
  <div class="data-table-wrap" style="border-radius:0;border:none;border-top:1px solid var(--border)">
    <table>
      <thead>
        <tr>
          <th style="width:40px">#</th>
          <th>Pengguna</th>
          <th>Email</th>
          <th>Kota</th>
          <th>No. HP</th>
          @if($role === 'user')
          <th>Status</th>
          @endif
          <th>Bergabung</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($users as $u)
        @php
          $initials = collect(explode(' ', $u->name))->take(2)->map(fn($w) => strtoupper($w[0] ?? ''))->implode('');
          $avatarColors = [
            ['bg'=>'var(--green-pale)','color'=>'var(--green)'],
            ['bg'=>'#f0e6f6','color'=>'#7b2d8b'],
            ['bg'=>'var(--blue-pale)','color'=>'var(--blue)'],
            ['bg'=>'var(--amber-pale)','color'=>'var(--amber)'],
            ['bg'=>'#fce4ec','color'=>'#c62828'],
          ];
          $av = $avatarColors[$u->id % count($avatarColors)];
        @endphp
        <tr>
          <td style="color:var(--muted-2);font-size:.75rem">{{ $users->firstItem() + $loop->index }}</td>
          <td>
            <div style="display:flex;align-items:center;gap:9px">
              <div style="width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.58rem;font-weight:700;flex-shrink:0;background:{{ $av['bg'] }};color:{{ $av['color'] }}">{{ $initials }}</div>
              <div>
                <div style="font-weight:500;font-size:.82rem">{{ $u->name }}</div>
                <div style="font-size:.67rem;color:var(--muted-2)">{{ '@' . $u->username }}</div>
              </div>
            </div>
          </td>
          <td style="font-size:.78rem;color:var(--muted)">{{ $u->email }}</td>
          <td style="font-size:.78rem;color:var(--muted-2)">{{ $u->city ?? '—' }}</td>
          <td style="font-size:.78rem;color:var(--muted-2)">{{ $u->phone ?? '—' }}</td>
          @if($role === 'user')
          <td>
            @if($u->is_active)
              <span class="dl-badge dl-badge-green">Aktif</span>
            @else
              <span class="dl-badge dl-badge-amber">Menunggu</span>
            @endif
          </td>
          @endif
          <td style="font-size:.75rem;color:var(--muted-2)">{{ $u->created_at->translatedFormat('d M Y') }}</td>
          <td>
            <div class="row-actions">
              {{-- Activate / Deactivate (hanya peminjam, hanya admin) --}}
              @if($role === 'user' && auth()->user()->role === 'admin')
                @if(!$u->is_active)
                <form method="POST" action="{{ route('admin.users.activate', $u) }}">
                  @csrf
                  <button type="submit" class="action-btn success" title="Aktifkan Akun" style="cursor:pointer">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                  </button>
                </form>
                @else
                <form method="POST" action="{{ route('admin.users.activate', $u) }}">
                  @csrf
                  <button type="submit" class="action-btn" title="Nonaktifkan Akun" style="cursor:pointer" onclick="return confirm('Nonaktifkan akun {{ $u->name }}?')">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                  </button>
                </form>
                @endif
              @endif

              {{-- Edit --}}
              <button class="action-btn edit" title="Edit Akun" style="cursor:pointer"
                onclick="openEditModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ addslashes($u->username) }}', '{{ addslashes($u->email) }}', '{{ addslashes($u->phone ?? '') }}', '{{ addslashes($u->city ?? '') }}')">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
              </button>

              {{-- Delete --}}
              @if(auth()->user()->role === 'admin' && $u->id !== auth()->id())
              <form method="POST" action="{{ route('admin.users.destroy', $u) }}">
                @csrf @method('DELETE')
                <button type="submit" class="action-btn danger" title="Hapus Akun" style="cursor:pointer" onclick="return confirm('Hapus akun {{ $u->name }}? Tindakan ini tidak bisa dibatalkan.')">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                </button>
              </form>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="{{ $role === 'user' ? 8 : 7 }}" style="padding:0">
            <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;padding:60px 20px;gap:10px;text-align:center">
              <div style="width:52px;height:52px;border-radius:14px;background:var(--surface);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--muted-2)">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
              </div>
              <div style="font-family:'Instrument Serif',serif;font-size:1rem;color:var(--ink)">Tidak ada data</div>
              <div style="font-size:.76rem;color:var(--muted-2);max-width:280px;line-height:1.6">Tidak ada akun yang cocok dengan filter yang dipilih.</div>
            </div>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Pagination --}}
  @if($users->hasPages())
  <div class="dl-pagination">
    <span class="page-info">Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} akun</span>
    {{ $users->appends(request()->query())->links() }}
  </div>
  @endif

</div>

{{-- ══ MODAL TAMBAH AKUN ══ --}}
@if(auth()->user()->role === 'admin')
<div id="modalTambah" class="modal fade" tabindex="-1" style="display:none;align-items:center;justify-content:center">
  <div class="modal-dialog modal-dialog-centered" style="max-width:520px;width:100%">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Akun Baru</h5>
        <button type="button" class="btn-close" onclick="document.getElementById('modalTambah').classList.remove('show');document.getElementById('modalTambah').style.display='none'"></button>
      </div>
      <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        <div class="modal-body">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div style="grid-column:1/-1">
              <label class="field-label">Nama Lengkap <span style="color:var(--red)">*</span></label>
              <input name="name" class="field-input" placeholder="Nama lengkap..." required>
            </div>
            <div>
              <label class="field-label">Username <span style="color:var(--red)">*</span></label>
              <input name="username" class="field-input" placeholder="Username..." required>
            </div>
            <div>
              <label class="field-label">Role <span style="color:var(--red)">*</span></label>
              <select name="role" class="field-select" required>
                <option value="user">Peminjam</option>
                <option value="petugas">Petugas</option>
                <option value="admin">Admin</option>
              </select>
            </div>
            <div style="grid-column:1/-1">
              <label class="field-label">Email <span style="color:var(--red)">*</span></label>
              <input name="email" type="email" class="field-input" placeholder="Email..." required>
            </div>
            <div>
              <label class="field-label">No. HP</label>
              <input name="phone" class="field-input" placeholder="08xx...">
            </div>
            <div>
              <label class="field-label">Kota</label>
              <input name="city" class="field-input" placeholder="Kota domisili...">
            </div>
            <div style="grid-column:1/-1">
              <label class="field-label">Password <span style="color:var(--red)">*</span></label>
              <input name="password" type="password" class="field-input" placeholder="Min. 6 karakter..." required>
            </div>
          </div>
          <div style="margin-top:12px;padding:10px 14px;border-radius:8px;background:var(--green-pale);border:1px solid var(--green-pale-2);font-size:.76rem;color:var(--green-dark);line-height:1.5">
            ✓ Akun yang dibuat admin langsung berstatus <strong>Aktif</strong>.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-dl-secondary" onclick="document.getElementById('modalTambah').classList.remove('show');document.getElementById('modalTambah').style.display='none'">Batal</button>
          <button type="submit" class="btn-dl-primary">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Tambah Akun
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<div id="backdropTambah" class="modal-backdrop fade" style="display:none"></div>
@endif

{{-- ══ MODAL EDIT AKUN ══ --}}
<div id="modalEdit" class="modal fade" tabindex="-1" style="display:none;align-items:center;justify-content:center">
  <div class="modal-dialog modal-dialog-centered" style="max-width:520px;width:100%">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Akun</h5>
        <button type="button" class="btn-close" onclick="closeEditModal()"></button>
      </div>
      <form method="POST" id="formEdit">
        @csrf @method('PUT')
        <div class="modal-body">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div style="grid-column:1/-1">
              <label class="field-label">Nama Lengkap <span style="color:var(--red)">*</span></label>
              <input name="name" id="edit_name" class="field-input" required>
            </div>
            <div>
              <label class="field-label">Username <span style="color:var(--red)">*</span></label>
              <input name="username" id="edit_username" class="field-input" required>
            </div>
            <div>
              <label class="field-label">Email <span style="color:var(--red)">*</span></label>
              <input name="email" id="edit_email" type="email" class="field-input" required>
            </div>
            <div>
              <label class="field-label">No. HP</label>
              <input name="phone" id="edit_phone" class="field-input">
            </div>
            <div>
              <label class="field-label">Kota</label>
              <input name="city" id="edit_city" class="field-input">
            </div>
            <div style="grid-column:1/-1">
              <label class="field-label">Password Baru <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--muted-2)">(kosongkan jika tidak diubah)</span></label>
              <input name="password" type="password" class="field-input" placeholder="Password baru...">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn-dl-secondary" onclick="closeEditModal()">Batal</button>
          <button type="submit" class="btn-dl-primary">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
function openEditModal(id, name, username, email, phone, city) {
  document.getElementById('edit_name').value     = name;
  document.getElementById('edit_username').value = username;
  document.getElementById('edit_email').value    = email;
  document.getElementById('edit_phone').value    = phone;
  document.getElementById('edit_city').value     = city;
  document.getElementById('formEdit').action     = '/admin/users/' + id;

  const m = document.getElementById('modalEdit');
  m.style.display = 'flex';
  m.classList.add('show');
}
function closeEditModal() {
  const m = document.getElementById('modalEdit');
  m.style.display = 'none';
  m.classList.remove('show');
}
</script>
@endpush

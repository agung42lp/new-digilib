@extends('layouts.admin')
@section('title','Generate Laporan')
@section('page-title','Laporan')
@section('page-subtitle','Generate & unduh laporan perpustakaan')

@push('styles')
<style>
.report-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.report-card{background:var(--white);border:1px solid var(--border);border-radius:14px;padding:24px;display:flex;flex-direction:column;align-items:flex-start;gap:14px;transition:all .2s}
.report-card:hover{border-color:var(--border-2);box-shadow:0 4px 20px rgba(0,0,0,.07);transform:translateY(-1px)}
.report-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0}
.report-name{font-family:'DM Sans',sans-serif;font-size:.9rem;font-weight:600;color:var(--ink);letter-spacing:-.01em;margin-bottom:4px}
.report-desc{font-family:'DM Sans',sans-serif;font-size:.75rem;color:var(--muted)}
.btn-dl-csv{height:32px;padding:0 12px;background:var(--surface);color:var(--ink-2)!important;border-radius:8px;font-family:'Syne',sans-serif;font-size:.65rem;font-weight:700;letter-spacing:.04em;border:1.5px solid var(--border);display:inline-flex;align-items:center;gap:5px;cursor:pointer;transition:all .15s}
.btn-dl-csv:hover{border-color:var(--border-2);background:var(--border);color:var(--ink)!important}
@media(max-width:700px){.report-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="report-grid">
  {{-- Buku --}}
  <div class="report-card">
    <div class="report-icon" style="background:var(--green-pale);color:var(--green)"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" ><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></div>
    <div>
      <div class="report-name">Laporan Buku</div>
      <div class="report-desc">Data seluruh koleksi buku perpustakaan. Filter per kategori, export ke CSV atau cetak PDF.</div>
    </div>
    <div style="display:flex;gap:8px;margin-top:auto;flex-wrap:wrap">
      <a href="{{ route('admin.reports.books') }}" class="btn-dl-secondary" style="height:32px;font-size:.65rem">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        Lihat
      </a>
      <a href="{{ route('admin.reports.books', ['format'=>'csv']) }}" class="btn-dl-csv">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        CSV
      </a>
      <a href="{{ route('admin.reports.books', ['format'=>'pdf']) }}" class="btn-dl-danger" style="height:32px;font-size:.65rem">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        PDF
      </a>
    </div>
  </div>

  {{-- Peminjaman --}}
  <div class="report-card">
    <div class="report-icon" style="background:var(--blue-pale);color:var(--blue)"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" ><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg></div>
    <div>
      <div class="report-name">Laporan Peminjaman</div>
      <div class="report-desc">Rekap data peminjaman dan pengembalian. Filter per status dan rentang tanggal.</div>
    </div>
    <div style="display:flex;gap:8px;margin-top:auto;flex-wrap:wrap">
      <a href="{{ route('admin.reports.borrowings') }}" class="btn-dl-secondary" style="height:32px;font-size:.65rem">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        Lihat
      </a>
      <a href="{{ route('admin.reports.borrowings', ['format'=>'csv']) }}" class="btn-dl-csv">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        CSV
      </a>
      <a href="{{ route('admin.reports.borrowings', ['format'=>'pdf']) }}" class="btn-dl-danger" style="height:32px;font-size:.65rem">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        PDF
      </a>
    </div>
  </div>

  @if(auth()->user()->role === 'admin')
  {{-- User --}}
  <div class="report-card">
    <div class="report-icon" style="background:var(--amber-pale);color:var(--amber)"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" ><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
    <div>
      <div class="report-name">Laporan Anggota</div>
      <div class="report-desc">Data seluruh anggota perpustakaan beserta statistik peminjaman masing-masing.</div>
    </div>
    <div style="display:flex;gap:8px;margin-top:auto;flex-wrap:wrap">
      <a href="{{ route('admin.reports.users') }}" class="btn-dl-secondary" style="height:32px;font-size:.65rem">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        Lihat
      </a>
      <a href="{{ route('admin.reports.users', ['format'=>'csv']) }}" class="btn-dl-csv">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        CSV
      </a>
      <a href="{{ route('admin.reports.users', ['format'=>'pdf']) }}" class="btn-dl-danger" style="height:32px;font-size:.65rem">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        PDF
      </a>
    </div>
  </div>
  {{-- Petugas --}}
  <div class="report-card">
    <div class="report-icon" style="background:var(--amber-pale);color:var(--amber)"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" ><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
    <div>
      <div class="report-name">Laporan Petugas</div>
      <div class="report-desc">Data seluruh petugas perpustakaan beserta status akunnya.</div>
    </div>
    <div style="display:flex;gap:8px;margin-top:auto;flex-wrap:wrap">
      <a href="{{ route('admin.reports.users', ['role'=>'petugas']) }}" class="btn-dl-secondary" style="height:32px;font-size:.65rem">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
        Lihat
      </a>
      <a href="{{ route('admin.reports.users', ['format'=>'csv','role'=>'petugas']) }}" class="btn-dl-csv">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        CSV
      </a>
      <a href="{{ route('admin.reports.users', ['format'=>'pdf','role'=>'petugas']) }}" class="btn-dl-danger" style="height:32px;font-size:.65rem">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        PDF
      </a>
    </div>
  </div>
  @endif
</div>
@endsection

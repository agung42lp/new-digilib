@props(['reviews' => collect()])

{{--
  Testimoni anggota. Datanya dari tabel reviews (lihat Review::testimonials()),
  bukan teks tetap. Section disembunyikan bila ulasan belum cukup.
  CSS (.rv, .rv-row, dst.) ada di halaman pemanggil.
--}}
@php
    $tones = [
        ['var(--green-pale)', 'var(--green)'],
        ['#ffe9ea', '#c93a41'],
        ['#fff3d6', '#8a6100'],
        ['#e8eef8', '#34508f'],
    ];

    // Isi tiap baris minimal 6 kartu supaya marquee tidak putus di layar lebar.
    $fill = function ($items) {
        $items = collect($items)->values();
        if ($items->isEmpty()) return $items;
        $out = collect();
        while ($out->count() < 6) { $out = $out->concat($items); }
        return $out->take(max(6, $items->count()))->values();
    };

    $reviews = collect($reviews);
    $rowA = $fill($reviews->filter(fn ($r, $i) => $i % 2 === 0));
    $rowB = $fill($reviews->filter(fn ($r, $i) => $i % 2 === 1)->reverse());
@endphp

@if($reviews->count() >= 6)
<section id="testimoni" aria-label="Testimoni anggota" style="margin-top:56px">
  <div class="sh sr" style="padding-top:0;margin-bottom:22px">
    <div class="sh-left">
      <h2 class="sh-title">Kata <em>Pembaca</em></h2>
      <div class="sh-badge">Testimoni</div>
    </div>
  </div>
  <div class="rv-section sr">
    @foreach([[$rowA, 'rv-row-1', false], [$rowB, 'rv-row-2', true]] as [$row, $cls, $hidden])
      <div class="rv-row {{ $cls }}" @if($hidden) aria-hidden="true" @else aria-label="Testimoni anggota" @endif>
        {{-- daftar ditulis dua kali agar putarannya mulus (translateX -50%) --}}
        @foreach([1, 2] as $loop2)
          @foreach($row as $r)
            @php
                $name  = $r->user->name ?? 'Anggota';
                $parts = preg_split('/\s+/', trim($name));
                $init  = mb_strtoupper(mb_substr($parts[0], 0, 1) . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : ''));
                $tone  = $tones[($r->user_id ?? 0) % count($tones)];
            @endphp
            <div class="rv" @if($loop2 === 2) aria-hidden="true" @endif>
              <div class="rv-deco">"</div>
              <div class="rv-stars" aria-label="{{ $r->rating }} dari 5 bintang">
                <span class="rv-stars-full">{{ str_repeat('★', (int) $r->rating) }}</span>@if($r->rating < 5)<span class="rv-stars-empty">{{ str_repeat('★', 5 - (int) $r->rating) }}</span>@endif
              </div>
              <div class="rv-text">{{ \Illuminate\Support\Str::limit($r->comment, 150) }}</div>
              <div class="rv-bottom">
                <div class="rv-av" style="background:{{ $tone[0] }};color:{{ $tone[1] }}">{{ $init }}</div>
                <div class="rv-info">
                  <div class="rv-name">{{ $name }}</div>
                  <div class="rv-ct">{{ \Illuminate\Support\Str::limit($r->book->title ?? '', 34) }}</div>
                </div>
              </div>
            </div>
          @endforeach
        @endforeach
      </div>
    @endforeach
  </div>
</section>
@endif

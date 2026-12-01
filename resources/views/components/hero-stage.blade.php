@props(['main', 'side', 'books' => 0, 'genres' => 0, 'url' => '#', 'cta' => 'Lihat buku'])
@php
    $rating  = (float) ($main->reviews_avg_rating ?? 0);
    $stock   = (int) ($main->stock ?? 0);
    $sides   = collect($side)->take(2)->values();
@endphp
<style>
.hs{position:absolute;right:56px;top:50%;transform:translateY(-50%);z-index:3;width:520px;height:500px;perspective:1100px;pointer-events:none}
.hs>*{pointer-events:auto}
.hs-glow{position:absolute;left:50%;top:50%;width:430px;height:430px;transform:translate(-50%,-50%);background:radial-gradient(circle,rgba(105,223,232,.30),transparent 68%);filter:blur(8px);pointer-events:none}
.hs-ring{position:absolute;left:50%;top:50%;border:1px solid rgba(255,255,255,.07);border-radius:50%;transform:translate(-50%,-50%);pointer-events:none}
.hs-ring.r1{width:430px;height:430px;animation:hsSpin 28s linear infinite}
.hs-ring.r2{width:540px;height:540px;border-style:dashed;border-color:rgba(255,255,255,.05)}
.hs-ring i{position:absolute;left:50%;top:-4px;width:8px;height:8px;margin-left:-4px;border-radius:50%;background:#69dfe8;box-shadow:0 0 14px 3px rgba(105,223,232,.65)}
.hs-layer{position:absolute;inset:0;pointer-events:none;transform:translate3d(calc(var(--mx,0) * var(--d) * 1px),calc(var(--my,0) * var(--d) * 1px),0);transition:transform .25s ease-out}
.hs-layer>*{pointer-events:auto}
.hs-book{position:absolute;overflow:hidden;border-radius:3px 8px 8px 3px;background:linear-gradient(160deg,#0e97a5,#033c45);transform:translateY(0) var(--t);animation:hsFloat var(--s,7s) ease-in-out var(--del,0s) infinite;box-shadow:-18px 22px 46px rgba(0,0,0,.55),0 2px 0 rgba(255,255,255,.05)}
.hs-book img{width:100%;height:100%;object-fit:cover;object-position:center top;display:block}
.hs-book::before{content:'';position:absolute;left:0;top:0;bottom:0;width:8%;z-index:2;background:linear-gradient(90deg,rgba(0,0,0,.42),rgba(255,255,255,.16) 55%,transparent)}
.hs-book::after{content:'';position:absolute;inset:0;z-index:2;background:linear-gradient(115deg,rgba(255,255,255,.24) 0%,transparent 36%,transparent 64%,rgba(0,0,0,.22) 100%)}
.hs-book.main{left:150px;top:78px;width:222px;height:332px;--t:rotateY(-13deg) rotateZ(2deg);--s:8s}
.hs-book.s0{left:6px;top:150px;width:148px;height:222px;--t:rotateZ(-9deg);--s:9s;--del:-2s;opacity:.92}
.hs-book.s1{left:352px;top:36px;width:138px;height:207px;--t:rotateZ(8deg);--s:10s;--del:-4s;opacity:.9}
.hs-card{position:absolute;left:-6px;bottom:22px;width:216px;padding:14px 15px 13px;border-radius:16px;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.17);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);box-shadow:0 18px 40px rgba(0,0,0,.35);text-decoration:none;color:#effbfc;display:block;transition:transform .2s,background .2s}
.hs-card:hover{transform:translateY(-3px);background:rgba(255,255,255,.14)}
.hs-card small{font-family:'Syne',sans-serif;font-size:.54rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#69dfe8}
.hs-card strong{display:block;font-family:'Instrument Serif',serif;font-weight:400;font-size:1.2rem;line-height:1.12;letter-spacing:-.01em;margin:5px 0 2px}
.hs-card span.au{display:block;font-size:.72rem;color:rgba(239,251,252,.55)}
.hs-row{display:flex;gap:6px;margin:10px 0 11px;flex-wrap:wrap}
.hs-row b,.hs-row em{font-style:normal;font-family:'Syne',sans-serif;font-size:.6rem;font-weight:700;padding:3px 8px;border-radius:99px}
.hs-row b{background:rgba(224,160,32,.16);color:#f0b83c}
.hs-row em{background:rgba(105,223,232,.16);color:#99ecf1}
.hs-row em.no{background:rgba(220,80,60,.18);color:#f08a7c}
.hs-go{display:flex;align-items:center;gap:6px;font-family:'Syne',sans-serif;font-size:.64rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:#fff}
.hs-chip{position:absolute;display:flex;align-items:center;gap:8px;padding:8px 13px 8px 9px;border-radius:99px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);color:rgba(239,251,252,.88);font-size:.72rem;white-space:nowrap}
.hs-chip i{width:24px;height:24px;border-radius:50%;background:rgba(105,223,232,.2);color:#99ecf1;display:flex;align-items:center;justify-content:center}
.hs-chip b{font-family:'Syne',sans-serif;font-weight:700;color:#fff}
.hs-chip.a{right:20px;top:276px;animation:hsFloat 8s ease-in-out -1s infinite;--t:none}
.hs-chip.b{left:196px;top:8px;animation:hsFloat 9s ease-in-out -3s infinite;--t:none}
@keyframes hsFloat{0%,100%{transform:translateY(0) var(--t,none)}50%{transform:translateY(-11px) var(--t,none)}}
@keyframes hsSpin{to{transform:translate(-50%,-50%) rotate(360deg)}}
@media (max-width:1180px){.hs{right:8px;transform:translateY(-50%) scale(.82);transform-origin:100% 50%}}
@media (max-width:960px){.hs{display:none}}
/* "kurangi animasi" di sistem tidak mematikan gerak sepenuhnya: tetap bergerak, hanya lebih lambat */
@media (prefers-reduced-motion:reduce){.hs-book,.hs-chip{animation-duration:13s!important}.hs-ring.r1{animation-duration:70s!important}}
</style>

<div class="hs" id="hs" aria-label="Buku pilihan: {{ $main->title }}">
  <div class="hs-glow" aria-hidden="true"></div>
  <div class="hs-ring r1" aria-hidden="true"><i></i></div>
  <div class="hs-ring r2" aria-hidden="true"></div>

  <div class="hs-layer" style="--d:10" aria-hidden="true">
    @foreach($sides as $i => $b)
      <div class="hs-book s{{ $i }}"><x-book-cover :book="$b" :eager="true" /></div>
    @endforeach
  </div>

  <div class="hs-layer" style="--d:24">
    <a href="{{ $url }}" class="hs-book main" tabindex="-1" aria-hidden="true"><x-book-cover :book="$main" :eager="true" :large="true" /></a>
    <div class="hs-chip b" aria-hidden="true"><i><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2z"/><path d="M22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/></svg></i><span><b>{{ $books }}</b> koleksi · <b>{{ $genres }}</b> genre</span></div>
  </div>

  <div class="hs-layer" style="--d:40">
    <div class="hs-chip a" aria-hidden="true"><i><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></i><span>Ambil di <b>Bogor Tengah</b></span></div>
    <a href="{{ $url }}" class="hs-card">
      <small>Pilihan editor</small>
      <strong>{{ $main->title }}</strong>
      <span class="au">{{ $main->author }}</span>
      <div class="hs-row">
        @if($rating > 0)<b>★ {{ number_format($rating, 1) }}</b>@endif
        <em class="{{ $stock > 0 ? '' : 'no' }}">{{ $stock > 0 ? 'Tersedia · ' . $stock : 'Dipinjam semua' }}</em>
      </div>
      <span class="hs-go">{{ $cta }} <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></span>
    </a>
  </div>
</div>
<script>
(function(){
  var s=document.getElementById('hs'); if(!s) return;
  var hero=s.closest('.hero')||document;
  if(!window.matchMedia('(hover:hover)').matches) return;
  hero.addEventListener('mousemove',function(e){
    var r=s.getBoundingClientRect(), cx=r.left+r.width/2, cy=r.top+r.height/2;
    var x=Math.max(-1,Math.min(1,(e.clientX-cx)/600)), y=Math.max(-1,Math.min(1,(e.clientY-cy)/400));
    s.style.setProperty('--mx',(-x).toFixed(3)); s.style.setProperty('--my',(-y).toFixed(3));
  });
  hero.addEventListener('mouseleave',function(){s.style.setProperty('--mx',0);s.style.setProperty('--my',0);});
})();
</script>

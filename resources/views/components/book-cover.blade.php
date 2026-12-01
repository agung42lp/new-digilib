@props(['book', 'eager' => false, 'large' => false])
@php
    $full  = $book->cover_url;
    // kartu kecil cukup memakai ukuran M (jauh lebih ringan); layar retina otomatis memakai L
    $small = $large ? $full : preg_replace('/-L\.jpg(\?.*)?$/', '-M.jpg$1', $full);
    $useSrcset = $small !== $full;
@endphp
{{--
  Gambar sampul buku dengan rantai fallback:
  1) cover_url (URL Open Library / file upload)  ->  2) Open Library via ISBN  ->  3) sampul SVG buatan sendiri.
  Jadi tidak pernah muncul ikon gambar rusak.
--}}
@once
<script>
window.bookCoverFallback = function (img) {
  var list = [];
  try { list = JSON.parse(img.getAttribute('data-fallbacks') || '[]'); } catch (e) {}
  var next = list.shift();
  img.setAttribute('data-fallbacks', JSON.stringify(list));
  img.removeAttribute('srcset');
  if (next) { img.src = next; } else { img.onerror = null; }
};
</script>
@endonce
<img src="{{ $small }}"
     @if($useSrcset) srcset="{{ $small }} 1x, {{ $full }} 2x" @endif
     data-fallbacks="{{ json_encode($book->cover_fallbacks) }}"
     {{ $attributes->merge([
        'alt'            => 'Sampul ' . $book->title,
        'loading'        => $eager ? 'eager' : 'lazy',
        'decoding'       => 'async',
        'referrerpolicy' => 'no-referrer',
        'onerror'        => 'window.bookCoverFallback(this)',
     ]) }}>

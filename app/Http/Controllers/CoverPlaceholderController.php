<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

/**
 * Sampul cadangan (SVG) untuk buku yang gambarnya gagal dimuat / belum ada.
 * Dipakai sebagai lapisan terakhir fallback — supaya tidak pernah ada gambar rusak.
 */
class CoverPlaceholderController extends Controller
{
    private const PALETTES = [
        ['#1c6b46', '#0b3021'],
        ['#5a2a6e', '#1a0a24'],
        ['#8a4a14', '#2e1500'],
        ['#1d3a6e', '#07101f'],
        ['#7a1d3a', '#210510'],
        ['#1f5a68', '#04161c'],
        ['#6b4a0c', '#1f1100'],
        ['#34246a', '#0a0518'],
    ];

    public function __invoke(Book $book): Response
    {
        [$c1, $c2] = self::PALETTES[crc32($book->title) % count(self::PALETTES)];

        $lines = explode("\n", wordwrap(Str::limit($book->title, 70), 15, "\n", true));
        $lines = array_slice($lines, 0, 5);
        $author = Str::limit(mb_strtoupper($book->author), 26);

        $y = 190 - (count($lines) - 1) * 19;
        $titleSvg = '';
        foreach ($lines as $line) {
            $titleSvg .= '<text x="150" y="' . $y . '" text-anchor="middle" font-family="Georgia,\'Times New Roman\',serif" '
                . 'font-size="31" fill="#f4f1ea">' . e($line) . '</text>';
            $y += 38;
        }

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 450" width="300" height="450">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$c1}"/><stop offset="1" stop-color="{$c2}"/>
    </linearGradient>
    <linearGradient id="s" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0" stop-color="#000" stop-opacity=".35"/><stop offset="1" stop-color="#000" stop-opacity="0"/>
    </linearGradient>
  </defs>
  <rect width="300" height="450" fill="url(#g)"/>
  <rect x="18" y="18" width="264" height="414" fill="none" stroke="#f4f1ea" stroke-opacity=".22" stroke-width="1.5"/>
  <g stroke="#f4f1ea" stroke-opacity=".5" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round" transform="translate(138 58) scale(1.0)">
    <path d="M0 0h8a5 5 0 0 1 5 5v18a4 4 0 0 0-4-4H0z"/><path d="M26 0h-8a5 5 0 0 0-5 5v18a4 4 0 0 1 4-4h9z"/>
  </g>
  {$titleSvg}
  <line x1="110" y1="340" x2="190" y2="340" stroke="#f4f1ea" stroke-opacity=".4"/>
  <text x="150" y="372" text-anchor="middle" font-family="Helvetica,Arial,sans-serif" font-size="13" letter-spacing="2.2" fill="#f4f1ea" fill-opacity=".72">{$this->esc($author)}</text>
  <rect width="14" height="450" fill="url(#s)"/>
</svg>
SVG;

        return response($svg, 200, [
            'Content-Type'  => 'image/svg+xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    private function esc(string $s): string
    {
        return e($s);
    }
}

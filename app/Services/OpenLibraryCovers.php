<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Mencari & mengunduh sampul buku dari Open Library (gratis, tanpa API key).
 * Pencarian lewat search.json -> cover_i, lalu unduh berdasarkan Cover ID
 * (akses via Cover ID tidak dibatasi seperti ISBN). Tetap dipakai dengan jeda & hanya sekali per buku.
 */
class OpenLibraryCovers
{
    public const MIN_TITLE_SCORE = 72.0;
    public const MIN_BYTES  = 1500;
    public const MAX_BYTES  = 3_000_000;
    public const MIN_WIDTH  = 80;
    public const MIN_HEIGHT = 110;

    protected function http(): PendingRequest
    {
        return Http::withUserAgent('PerpustakaanDigital/1.0 (proyek sekolah)')->timeout(20)->retry(1, 500, throw: false);
    }

    /**
     * @return array{cover_id:int,title:string,score:float}|null
     * @throws RuntimeException bila Open Library membatasi permintaan
     */
    public function find(Book $book): ?array
    {
        $attempts = [
            ['title' => $book->title, 'author' => $book->author],
            ['q' => trim($book->title . ' ' . $book->author)],
        ];

        foreach ($attempts as $params) {
            $params = array_filter($params, fn ($v) => trim((string) $v) !== '') + ['fields' => 'key,title,author_name,cover_i', 'limit' => 8];

            try {
                $res = $this->http()->get('https://openlibrary.org/search.json', $params);
            } catch (ConnectionException) {
                throw new RuntimeException('Tidak bisa terhubung ke Open Library (cek internet).');
            }

            if (in_array($res->status(), [403, 429, 503], true)) {
                throw new RuntimeException('Open Library membatasi permintaan. Coba lagi beberapa menit lagi.');
            }
            if (!$res->successful()) {
                continue;
            }

            $best = null;
            foreach ((array) $res->json('docs', []) as $doc) {
                if (empty($doc['cover_i']) || empty($doc['title'])) {
                    continue;
                }
                $score = $this->similar((string) $book->title, (string) $doc['title']);
                if ($score < self::MIN_TITLE_SCORE || !$this->authorMatches((string) $book->author, (array) ($doc['author_name'] ?? []))) {
                    continue;
                }
                if (!$best || $score > $best['score']) {
                    $best = ['cover_id' => (int) $doc['cover_i'], 'title' => (string) $doc['title'], 'score' => round($score, 1)];
                }
            }
            if ($best) {
                return $best;
            }
        }

        return null;
    }

    /**
     * @return array{bytes:string,ext:string}|null  null bila bukan gambar sampul yang layak
     */
    public function download(int $coverId): ?array
    {
        try {
            $res = $this->http()->get("https://covers.openlibrary.org/b/id/{$coverId}-L.jpg", ['default' => 'false']);
        } catch (ConnectionException) {
            return null;
        }
        if (!$res->successful()) {
            return null;
        }

        $bytes = $res->body();
        $len = strlen($bytes);
        if ($len < self::MIN_BYTES || $len > self::MAX_BYTES) {
            return null;
        }

        $info = @getimagesizefromstring($bytes);
        $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$info['mime'] ?? ''] ?? null;
        if (!$info || !$ext || $info[0] < self::MIN_WIDTH || $info[1] < self::MIN_HEIGHT) {
            return null;   // mis. gambar kosong 1x1
        }

        return ['bytes' => $bytes, 'ext' => $ext];
    }

    public function similar(string $a, string $b): float
    {
        $a = $this->norm($a);
        $b = $this->norm($b);
        if ($a === '' || $b === '') {
            return 0.0;
        }
        if ($a === $b) {
            return 100.0;
        }
        similar_text($a, $b, $pct);
        [$short, $long] = strlen($a) <= strlen($b) ? [$a, $b] : [$b, $a];
        if (strlen($short) >= 8 && str_contains($long, $short)) {
            $pct = max($pct, 85.0);
        }

        return $pct;
    }

    protected function authorMatches(string $bookAuthor, array $docAuthors): bool
    {
        $bookAuthor = $this->norm($bookAuthor);
        if ($bookAuthor === '') {
            return true;                       // penulis tidak diisi: cukup judul
        }
        $last = Str::afterLast($bookAuthor, ' ');
        foreach ($docAuthors as $name) {
            $n = $this->norm((string) $name);
            if ($n !== '' && ($this->similar($bookAuthor, $n) >= 60 || (strlen($last) >= 3 && str_contains($n, $last)))) {
                return true;
            }
        }

        return false;
    }

    protected function norm(string $s): string
    {
        return trim((string) preg_replace('/[^a-z0-9]+/', ' ', Str::lower(Str::ascii($s))));
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

/**
 * Mengunduh sampul buku dari Open Library SEKALI, lalu menyimpannya di storage lokal
 * (storage/app/public/covers). Setelah itu semua halaman memuat gambar dari server sendiri,
 * bukan dari internet — jauh lebih cepat dan tetap tampil walau offline.
 *
 * Aman dijalankan berulang: file yang sudah ada dilewati (pakai --force untuk unduh ulang).
 */
class CacheBookCovers extends Command
{
    protected $signature = 'books:cache-covers {--force : Unduh ulang walau file sudah ada}';

    protected $description = 'Simpan sampul buku (Open Library) ke storage lokal agar halaman tampil cepat';

    private const URL = 'https://covers.openlibrary.org/b/id/%d-%s.jpg';

    public function handle(): int
    {
        $disk = Storage::disk('public');
        $disk->makeDirectory('covers');

        if (! file_exists(public_path('storage'))) {
            $this->warn('Folder public/storage belum ada. Jalankan: php artisan storage:link');
        }

        // olId => [Book, ...]
        $byOlId = [];
        foreach (Book::all() as $book) {
            if (preg_match('#covers\.openlibrary\.org/b/id/(\d+)-[LMS]\.jpg#', (string) $book->cover, $m)
                || preg_match('#^covers/ol-(\d+)-L\.jpg$#', (string) $book->cover, $m)) {
                $byOlId[(int) $m[1]][] = $book;
            }
        }

        if (! $byOlId) {
            $this->info('Tidak ada sampul Open Library yang perlu disimpan.');
            return self::SUCCESS;
        }

        $force  = (bool) $this->option('force');
        $need   = [];
        $cached = 0;
        foreach ($byOlId as $id => $books) {
            $has = $disk->exists($this->path($id, 'L')) && $disk->exists($this->path($id, 'M'));
            if ($has && ! $force) {
                $this->point($books, $id);
                $cached++;
            } else {
                $need[] = $id;
            }
        }

        $this->info(count($byOlId) . ' sampul: ' . $cached . ' sudah tersimpan, ' . count($need) . ' perlu diunduh.');

        $saved  = 0;
        $failed = [];
        for ($round = 1; $round <= 2 && $need; $round++) {
            if ($round === 2) {
                $this->warn('Mengulang ' . count($need) . ' sampul yang gagal…');
            }
            $retry = [];
            foreach (array_chunk($need, 6) as $chunk) {
                $res = Http::pool(function (Pool $pool) use ($chunk) {
                    $reqs = [];
                    foreach ($chunk as $id) {
                        foreach (['L', 'M'] as $size) {
                            $reqs[] = $pool->as($size . $id)
                                ->withUserAgent('DigiLib/1.0 (perpustakaan; sampul buku)')
                                ->timeout(60)
                                ->get(sprintf(self::URL, $id, $size));
                        }
                    }
                    return $reqs;
                });

                foreach ($chunk as $id) {
                    $l = $res['L' . $id] ?? null;
                    $m = $res['M' . $id] ?? null;
                    if (! $this->isImage($l)) {
                        $retry[] = $id;
                        continue;
                    }
                    // kalau ukuran M gagal, pakai L sebagai cadangan agar halaman tetap lokal
                    $disk->put($this->path($id, 'L'), $l->body());
                    $disk->put($this->path($id, 'M'), $this->isImage($m) ? $m->body() : $l->body());
                    $this->point($byOlId[$id], $id);
                    $saved++;
                    $this->line("  ✓ #{$id} " . $byOlId[$id][0]->title);
                }
            }
            $need = $retry;
        }

        foreach ($need as $id) {
            $failed[] = $byOlId[$id][0]->title;
        }

        $this->newLine();
        $this->info("Selesai: {$saved} diunduh, {$cached} sudah ada, " . count($failed) . ' gagal.');
        if ($failed) {
            $this->warn('Gagal (tetap memakai gambar online): ' . implode(', ', $failed));
            $this->warn('Jalankan lagi perintah ini nanti untuk mencoba ulang.');
        }

        return self::SUCCESS;
    }

    private function path(int $id, string $size): string
    {
        return "covers/ol-{$id}-{$size}.jpg";
    }

    private function isImage($r): bool
    {
        return $r instanceof Response
            && $r->successful()
            && str_starts_with((string) $r->header('Content-Type'), 'image/')
            && strlen($r->body()) > 1500;
    }

    private function point(array $books, int $id): void
    {
        foreach ($books as $book) {
            $book->update(['cover' => $this->path($id, 'L')]);
        }
    }
}

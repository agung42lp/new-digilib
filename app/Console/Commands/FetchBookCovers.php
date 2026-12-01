<?php

namespace App\Console\Commands;

use App\Models\Book;
use App\Services\OpenLibraryCovers;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class FetchBookCovers extends Command
{
    protected $signature = 'books:fetch-covers
        {--dry-run : Hanya tampilkan hasil pencocokan, tidak menyimpan apa pun}
        {--force : Ganti juga buku yang sudah punya sampul}
        {--book= : Hanya satu buku (ID)}
        {--limit=0 : Batasi jumlah buku yang diproses (0 = semua)}
        {--delay=0.8 : Jeda antar buku, detik (sopan terhadap Open Library)}';

    protected $description = 'Ambil sampul buku asli dari Open Library untuk buku yang belum punya sampul';

    public function handle(OpenLibraryCovers $covers): int
    {
        $q = Book::query()->orderBy('id');
        if ($id = $this->option('book')) {
            $q->whereKey((int) $id);
        }
        if (!$this->option('force')) {
            $q->where(fn ($w) => $w->whereNull('cover')->orWhere('cover', ''));
        }
        if ((int) $this->option('limit') > 0) {
            $q->limit((int) $this->option('limit'));
        }

        $books = $q->get();
        if ($books->isEmpty()) {
            $this->info('Tidak ada buku yang perlu diproses (semua sudah punya sampul).');
            return self::SUCCESS;
        }

        $dry  = (bool) $this->option('dry-run');
        $rows = [];
        $ok   = 0;

        foreach ($books as $i => $book) {
            if ($i > 0 && (float) $this->option('delay') > 0) {
                usleep((int) ((float) $this->option('delay') * 1_000_000));
            }

            try {
                $hit = $covers->find($book);
            } catch (RuntimeException $e) {
                $this->newLine();
                $this->error($e->getMessage());
                $this->table(['ID', 'Judul', 'Hasil'], $rows);
                return self::FAILURE;
            }

            if (!$hit) {
                $rows[] = [$book->id, Str::limit($book->title, 38), '– tidak ditemukan'];
                continue;
            }

            if ($dry) {
                $rows[] = [$book->id, Str::limit($book->title, 38), "cocok: \"" . Str::limit($hit['title'], 30) . "\" ({$hit['score']}%)"];
                continue;
            }

            $img = $covers->download($hit['cover_id']);
            if (!$img) {
                $rows[] = [$book->id, Str::limit($book->title, 38), '– gambar tidak layak/tidak ada'];
                continue;
            }

            $path = 'covers/' . Str::uuid() . '.' . $img['ext'];
            Storage::disk('public')->put($path, $img['bytes']);
            $book->forceFill(['cover' => $path])->save();
            $ok++;
            $rows[] = [$book->id, Str::limit($book->title, 38), "✔ tersimpan ({$hit['score']}%)"];
        }

        $this->table(['ID', 'Judul', 'Hasil'], $rows);
        $this->info($dry ? 'Dry-run selesai, tidak ada yang disimpan.' : "Selesai: $ok dari {$books->count()} buku mendapat sampul.");
        $this->line('Sampul dari Open Library (openlibrary.org). Buku yang tidak ditemukan bisa diunggah manual lewat panel admin.');

        return self::SUCCESS;
    }
}

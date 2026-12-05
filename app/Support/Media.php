<?php

namespace App\Support;

use App\Models\MediaFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Penyimpanan gambar unggahan (sampul buku, avatar, sampul usulan).
 *
 * - UPLOADS_DISK=public   (default, Docker/lokal): file di storage/app/public, URL /storage/…
 * - UPLOADS_DISK=database (Vercel): file disimpan di tabel media_files, URL /media/…
 *   Disk Vercel tidak permanen, jadi file tidak boleh ditaruh di sana.
 *
 * Nilai yang disimpan di kolom cover/avatar tetap "path" relatif, apa pun drivernya.
 */
class Media
{
    public static function usesDatabase(): bool
    {
        return config('filesystems.uploads') === 'database';
    }

    /** Simpan unggahan dan kembalikan path-nya. */
    public static function store(UploadedFile $file, string $dir): string
    {
        if (!self::usesDatabase()) {
            return $file->store($dir, 'public');
        }

        $ext  = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        $path = trim($dir, '/') . '/' . Str::random(40) . '.' . $ext;

        MediaFile::create([
            'path' => $path,
            'mime' => $file->getMimeType() ?: 'application/octet-stream',
            'size' => (int) $file->getSize(),
            'data' => base64_encode((string) file_get_contents($file->getRealPath())),
        ]);

        return $path;
    }

    public static function delete(?string $path): void
    {
        if (!$path || self::isUrl($path)) {
            return;
        }

        if (self::usesDatabase()) {
            MediaFile::where('path', $path)->delete();
            return;
        }

        Storage::disk('public')->delete($path);
    }

    public static function url(string $path): string
    {
        if (self::isUrl($path)) {
            return $path;
        }

        $path = ltrim($path, '/');

        return self::usesDatabase()
            ? route('media.show', ['path' => $path])
            : asset('storage/' . $path);
    }

    private static function isUrl(string $path): bool
    {
        return (bool) preg_match('#^(https?:)?//#i', $path);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\MediaFile;
use Illuminate\Http\Request;

/**
 * Menyajikan gambar unggahan yang disimpan di database (UPLOADS_DISK=database).
 * Hanya format gambar aman yang disajikan (SVG sengaja tidak, agar tidak bisa dipakai untuk XSS).
 */
class MediaController extends Controller
{
    private const ALLOWED = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    public function show(Request $request, string $path)
    {
        $file = MediaFile::query()->where('path', $path)->first(['id', 'path', 'mime', 'data', 'updated_at']);
        abort_unless($file && in_array($file->mime, self::ALLOWED, true), 404);

        $body = base64_decode($file->data, true);
        abort_if($body === false, 404);

        $response = response($body, 200, [
            'Content-Type'           => $file->mime,
            'Cache-Control'          => 'public, max-age=31536000, s-maxage=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
        $response->setEtag(md5($file->path . '|' . $file->updated_at?->timestamp . '|' . strlen($body)));
        $response->isNotModified($request);

        return $response;
    }
}

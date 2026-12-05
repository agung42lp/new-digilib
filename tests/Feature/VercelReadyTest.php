<?php

namespace Tests\Feature;

use App\Models\{Book, Category, MediaFile, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Perilaku khusus deploy serverless (Vercel): gambar unggahan disimpan di database. */
class VercelReadyTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        return User::factory()->create(['role' => $role, 'username' => $role . '_' . uniqid(), 'is_active' => true]);
    }

    private function bookPayload(array $extra = []): array
    {
        return array_merge([
            'category_id' => Category::query()->firstOrCreate(['name' => 'Umum'], ['slug' => 'umum', 'is_active' => true])->id,
            'title'       => 'Buku Uji Unggah',
            'author'      => 'Penulis',
            'publisher'   => 'Penerbit',
            'stock'       => 3,
        ], $extra);
    }

    public function test_sampul_unggahan_disimpan_di_database_dan_disajikan_tanpa_cookie(): void
    {
        config(['filesystems.uploads' => 'database']);
        Storage::fake('public');
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->post(route('admin.books.store'), $this->bookPayload([
            'cover' => UploadedFile::fake()->image('c.jpg', 40, 60),
        ]))->assertSessionHasNoErrors();

        $book = Book::where('title', 'Buku Uji Unggah')->firstOrFail();
        $this->assertStringStartsWith('covers/', $book->cover);
        $this->assertSame([], Storage::disk('public')->allFiles(), 'tidak boleh menulis ke disk lokal');
        $this->assertDatabaseHas('media_files', ['path' => $book->cover, 'mime' => 'image/jpeg']);
        $this->assertStringContainsString('/media/' . $book->cover, $book->cover_url);

        auth()->logout();
        $res = $this->get('/media/' . $book->cover);
        $res->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        $this->assertStringContainsString('immutable', $res->headers->get('Cache-Control'));
        $this->assertEmpty($res->headers->getCookies(), 'gambar tidak boleh mengirim cookie (agar bisa di-cache CDN)');
        $this->assertSame('image/jpeg', (new \finfo(FILEINFO_MIME_TYPE))->buffer($res->getContent()));

        // dikirim ulang dengan ETag -> 304
        $this->get('/media/' . $book->cover, ['If-None-Match' => $res->headers->get('ETag')])->assertStatus(304);
    }

    public function test_hapus_dan_ganti_sampul_membersihkan_baris_database(): void
    {
        config(['filesystems.uploads' => 'database']);
        $admin = $this->makeUser('admin');
        $this->actingAs($admin)->post(route('admin.books.store'), $this->bookPayload([
            'cover' => UploadedFile::fake()->image('a.png'),
        ]));
        $book = Book::where('title', 'Buku Uji Unggah')->firstOrFail();
        $old = $book->cover;

        $this->actingAs($admin)->put(route('admin.books.update', $book), $this->bookPayload([
            'cover' => UploadedFile::fake()->image('b.png'),
        ]))->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('media_files', ['path' => $old]);
        $this->assertSame(1, MediaFile::count());

        $this->actingAs($admin)->delete(route('admin.books.destroy', $book->fresh()));
        $this->assertSame(0, MediaFile::count());
    }

    public function test_avatar_di_mode_database_tampil_di_halaman_profil(): void
    {
        config(['filesystems.uploads' => 'database']);
        $budi = $this->makeUser('user');

        $this->actingAs($budi)->post(route('user.profile.update'), [
            'name' => 'Budi', 'city' => 'Jakarta', 'avatar' => UploadedFile::fake()->image('me.jpg', 50, 50),
        ])->assertSessionHasNoErrors();

        $budi->refresh();
        $this->get(route('user.profile'))->assertOk()->assertSee('/media/' . $budi->avatar, false);
        $this->get('/media/' . $budi->avatar)->assertOk();
    }

    public function test_media_menolak_file_non_gambar_dan_path_tidak_ada(): void
    {
        MediaFile::create(['path' => 'avatars/x.svg', 'mime' => 'image/svg+xml', 'size' => 5, 'data' => base64_encode('<svg/>')]);
        $this->get('/media/avatars/x.svg')->assertNotFound();
        $this->get('/media/covers/tidak-ada.jpg')->assertNotFound();
    }

    public function test_mode_lokal_tetap_memakai_storage_public(): void
    {
        config(['filesystems.uploads' => 'public']);
        Storage::fake('public');
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->post(route('admin.books.store'), $this->bookPayload([
            'cover' => UploadedFile::fake()->image('c.jpg'),
        ]));
        $book = Book::where('title', 'Buku Uji Unggah')->firstOrFail();

        Storage::disk('public')->assertExists($book->cover);
        $this->assertSame(0, MediaFile::count());
        $this->assertStringEndsWith('/storage/' . $book->cover, $book->cover_url);
    }

    public function test_url_memakai_https_di_belakang_proxy_vercel(): void
    {
        $res = $this->get('/login', ['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'digilib.vercel.app', 'X-Forwarded-Port' => '443']);
        $res->assertOk();
        $this->assertStringContainsString('https://digilib.vercel.app', $res->getContent());
        $this->assertStringNotContainsString('http://digilib.vercel.app', $res->getContent());
    }
}

<?php

namespace Tests\Feature;

use App\Models\{Review, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_anggota_bisa_mengubah_ulasan_sendiri_saja(): void
    {
        $this->seed();
        $budi   = User::where('email', 'budi@example.com')->firstOrFail();
        $review = Review::where('user_id', $budi->id)->firstOrFail();
        $other  = Review::where('user_id', '!=', $budi->id)->firstOrFail();

        $this->actingAs($budi)->put(route('user.review.update', $review), ['rating' => 2, 'comment' => 'Sudah saya ubah isinya'])
            ->assertSessionHasNoErrors();
        $this->assertSame(2, (int) $review->fresh()->rating);
        $this->assertSame('Sudah saya ubah isinya', $review->fresh()->comment);

        $this->actingAs($budi)->put(route('user.review.update', $other), ['rating' => 1])->assertForbidden();
        $this->actingAs($budi)->put(route('user.review.update', $review), ['rating' => 9])->assertSessionHasErrors('rating');
        $this->actingAs($budi)->get(route('user.profile'))->assertOk()->assertSee('Simpan perubahan');
    }
}

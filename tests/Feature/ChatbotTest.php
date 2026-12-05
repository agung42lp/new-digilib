<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\ChatMessage;
use App\Models\User;
use App\Services\Chatbot\ChatTools;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

/**
 * Jalankan HANYA dengan SQLite memori supaya database asli tidak tersentuh:
 *   DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test --filter=ChatbotTest
 */
class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        if (strtolower((string) getenv('DB_CONNECTION')) !== 'sqlite') {
            $this->markTestSkipped('Jalankan dengan DB_CONNECTION=sqlite DB_DATABASE=:memory: agar database asli aman.');
        }

        parent::setUp();

        Cache::flush();
        config([
            'chatbot.enabled'                        => true,
            'chatbot.roles'                          => ['user'],
            'chatbot.providers'                      => ['gemini'],
            'chatbot.provider_config.gemini.key'     => 'test-key',
            'chatbot.limits.per_minute'              => 50,
            'chatbot.limits.per_day'                 => 500,
        ]);
    }

    // ───────── helper ─────────

    protected function makeUser(string $role = 'user', string $name = 'Budi Santoso'): User
    {
        static $n = 0;
        $n++;
        return User::create([
            'name' => $name, 'username' => "u$n", 'email' => "u$n@example.com",
            'password' => bcrypt('password'), 'role' => $role, 'is_active' => true,
        ]);
    }

    protected function makeBook(string $title, int $stock = 3, string $author = 'Andrea Hirata'): Book
    {
        static $c = 0;
        $c++;
        $cat = Category::firstOrCreate(['slug' => 'novel'], ['name' => 'Novel', 'description' => 'x', 'icon' => 'n', 'is_active' => true]);
        return Book::create([
            'category_id' => $cat->id, 'title' => $title, 'author' => $author, 'publisher' => 'Bentang',
            'isbn' => "978$c", 'stock' => $stock, 'synopsis' => 'Kisah anak-anak Belitong.',
        ]);
    }

    protected function toolCall(string $name, array $args): array
    {
        return ['choices' => [['message' => ['role' => 'assistant', 'content' => null, 'tool_calls' => [[
            'id' => 'call_1', 'type' => 'function',
            'function' => ['name' => $name, 'arguments' => json_encode($args)],
        ]]]]]];
    }

    protected function say(string $text): array
    {
        return ['choices' => [['message' => ['role' => 'assistant', 'content' => $text]]]];
    }

    // ───────── saklar & widget ─────────

    public function test_widget_is_injected_for_customer_only_when_enabled(): void
    {
        $user = $this->makeUser('user');

        $this->actingAs($user)->get('/user/books')->assertOk()->assertSee('id="cbw-root"', false);
        $this->actingAs($user)->get('/user/dashboard')->assertOk()->assertSee('id="cbw-root"', false);

        config(['chatbot.enabled' => false]);
        $this->actingAs($user)->get('/user/books')->assertOk()->assertDontSee('id="cbw-root"', false);

        config(['chatbot.enabled' => true, 'chatbot.roles' => ['admin']]);
        $this->actingAs($user)->get('/user/books')->assertOk()->assertDontSee('id="cbw-root"', false);
    }

    public function test_staff_widget_is_off_by_default_and_easy_to_turn_on(): void
    {
        $admin = $this->makeUser('admin', 'Siti Admin');

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->assertDontSee('id="cbw-root"', false);
        $this->actingAs($admin)->postJson('/chatbot/message', ['message' => 'halo'])->assertNotFound();

        config(['chatbot.roles' => ['user', 'admin', 'petugas']]);
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->assertSee('id="cbw-root"', false);
    }

    public function test_receipt_pages_never_get_the_widget(): void
    {
        $user = $this->makeUser('user');
        $book = $this->makeBook('Laskar Pelangi');
        $b = Borrowing::create(['user_id' => $user->id, 'book_id' => $book->id, 'borrow_date' => today(), 'return_date' => today()->addDays(7), 'status' => 'approved']);

        $this->actingAs($user)->get("/user/borrow/{$b->id}/receipt")->assertOk()->assertDontSee('id="cbw-root"', false);
    }

    public function test_disabled_chatbot_blocks_endpoints_for_customer_too(): void
    {
        config(['chatbot.enabled' => false]);
        $this->actingAs($this->makeUser())->postJson('/chatbot/message', ['message' => 'halo'])->assertNotFound();
        $this->actingAs($this->makeUser())->getJson('/chatbot/history')->assertNotFound();
    }

    // ───────── alur chat ─────────

    public function test_full_flow_with_tool_calling_returns_reply_and_book_cards(): void
    {
        $user = $this->makeUser('user', 'Budi Santoso');
        $book = $this->makeBook('Laskar Pelangi', 3);
        $this->makeBook('Bumi Manusia', 0, 'Pramoedya');

        Http::fake(['generativelanguage.googleapis.com/*' => Http::sequence()
            ->push($this->toolCall('search_books', ['query' => 'laskar']))
            ->push($this->say('Ada! Laskar Pelangi tersedia, silakan lihat kartunya.'))]);

        $res = $this->actingAs($user)->postJson('/chatbot/message', ['message' => 'ada buku laskar pelangi?'])
            ->assertOk()->assertJsonPath('degraded', false);

        $this->assertSame('Ada! Laskar Pelangi tersedia, silakan lihat kartunya.', $res->json('reply'));
        $this->assertCount(1, $res->json('cards'));
        $card = $res->json('cards.0');
        $this->assertSame($book->id, $card['id']);
        $this->assertStringContainsString("book_id={$book->id}", $card['borrow_url']);

        // riwayat tersimpan: pesan user + jawaban
        $this->assertSame(2, ChatMessage::where('user_id', $user->id)->count());
        Http::assertSentCount(2);

        // data tool dikirim balik ke model, tapi data pribadi user TIDAK ikut terkirim
        $sent = collect(Http::recorded())->map(fn ($p) => $p[0]->body())->implode("\n");
        $this->assertStringContainsString('Laskar Pelangi', $sent);
        $this->assertStringNotContainsString($user->email, $sent);
        $this->assertStringNotContainsString('Budi Santoso', $sent);
    }

    public function test_history_endpoint_and_clear(): void
    {
        $user = $this->makeUser();
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response($this->say('Halo juga!'))]);

        $this->actingAs($user)->postJson('/chatbot/message', ['message' => 'halo'])->assertOk();
        $this->actingAs($user)->getJson('/chatbot/history')->assertOk()->assertJsonCount(2, 'messages');

        $this->actingAs($user)->deleteJson('/chatbot/history')->assertOk();
        $this->actingAs($user)->getJson('/chatbot/history')->assertJsonCount(0, 'messages');
    }

    public function test_history_is_private_per_user(): void
    {
        $a = $this->makeUser();
        $b = $this->makeUser();
        ChatMessage::create(['user_id' => $a->id, 'role' => 'user', 'content' => 'rahasia A']);

        $this->actingAs($b)->getJson('/chatbot/history')->assertJsonCount(0, 'messages');
    }

    public function test_falls_back_to_catalog_search_when_all_providers_fail(): void
    {
        $user = $this->makeUser();
        $this->makeBook('Laskar Pelangi');
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['error' => 'quota'], 429)]);

        $res = $this->actingAs($user)->postJson('/chatbot/message', ['message' => 'laskar'])->assertOk();

        $this->assertTrue($res->json('degraded'));
        $this->assertSame('Laskar Pelangi', $res->json('cards.0.title'));
    }

    public function test_works_without_any_api_key_in_search_mode(): void
    {
        config(['chatbot.provider_config.gemini.key' => null]);
        $user = $this->makeUser();
        $this->makeBook('Bumi Manusia', 2, 'Pramoedya');
        Http::fake();

        $res = $this->actingAs($user)->postJson('/chatbot/message', ['message' => 'pramoedya'])->assertOk();

        $this->assertTrue($res->json('degraded'));
        $this->assertSame('Bumi Manusia', $res->json('cards.0.title'));
        Http::assertNothingSent();
    }

    public function test_provider_failover_to_second_provider(): void
    {
        config([
            'chatbot.providers' => ['gemini', 'groq'],
            'chatbot.provider_config.groq.key' => 'groq-key',
        ]);
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([], 429),
            'api.groq.com/*'                      => Http::response($this->say('Dijawab oleh cadangan.')),
        ]);

        $this->actingAs($this->makeUser())->postJson('/chatbot/message', ['message' => 'halo'])
            ->assertOk()->assertJsonPath('reply', 'Dijawab oleh cadangan.')->assertJsonPath('degraded', false);
    }

    public function test_rate_limit_per_minute(): void
    {
        config(['chatbot.limits.per_minute' => 2]);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response($this->say('ok'))]);
        $user = $this->makeUser();
        RateLimiter::clear("chatbot:m:{$user->id}");

        $this->actingAs($user)->postJson('/chatbot/message', ['message' => 'a'])->assertOk();
        $this->actingAs($user)->postJson('/chatbot/message', ['message' => 'b'])->assertOk();
        $this->actingAs($user)->postJson('/chatbot/message', ['message' => 'c'])->assertStatus(429);
    }

    public function test_input_validation(): void
    {
        $user = $this->makeUser();
        $this->actingAs($user)->postJson('/chatbot/message', ['message' => ''])->assertStatus(422);
        $this->actingAs($user)->postJson('/chatbot/message', ['message' => str_repeat('x', 501)])->assertStatus(422);
    }

    public function test_reasoning_effort_is_sent_only_to_providers_that_configure_it(): void
    {
        config([
            'chatbot.providers' => ['gemini', 'groq'],
            'chatbot.provider_config.gemini.reasoning_effort' => 'low',
            'chatbot.provider_config.groq.reasoning_effort' => null,
            'chatbot.provider_config.groq.key' => 'groq-key',
        ]);
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([], 500),   // paksa pindah ke groq
            'api.groq.com/*'                      => Http::response($this->say('ok')),
        ]);

        $this->actingAs($this->makeUser())->postJson('/chatbot/message', ['message' => 'halo'])->assertOk();

        $bodies = collect(Http::recorded())->mapWithKeys(fn ($p) => [parse_url($p[0]->url(), PHP_URL_HOST) => json_decode($p[0]->body(), true)]);
        $this->assertSame('low', $bodies['generativelanguage.googleapis.com']['reasoning_effort']);
        $this->assertArrayNotHasKey('reasoning_effort', $bodies['api.groq.com']);
    }

    public function test_token_endpoint_returns_fresh_csrf_token_and_respects_switch(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->getJson('/chatbot/token')->assertOk()->assertJsonStructure(['token']);

        config(['chatbot.enabled' => false]);
        $this->actingAs($user)->getJson('/chatbot/token')->assertNotFound();
    }

    public function test_token_endpoint_requires_login(): void
    {
        $this->getJson('/chatbot/token')->assertUnauthorized();
    }

    // ───────── keamanan tool ─────────

    public function test_my_borrowings_is_scoped_to_logged_in_user_and_ignores_model_arguments(): void
    {
        $a = $this->makeUser();
        $b = $this->makeUser();
        $bookA = $this->makeBook('Buku Milik A');
        $bookB = $this->makeBook('Buku Milik B');
        Borrowing::create(['user_id' => $a->id, 'book_id' => $bookA->id, 'borrow_date' => today(), 'return_date' => today()->addDays(7), 'status' => 'approved']);
        Borrowing::create(['user_id' => $b->id, 'book_id' => $bookB->id, 'borrow_date' => today(), 'return_date' => today()->addDays(7), 'status' => 'approved']);

        $out = json_encode(app(ChatTools::class)->run('my_borrowings', ['user_id' => $b->id], $a));

        $this->assertStringContainsString('Buku Milik A', $out);
        $this->assertStringNotContainsString('Buku Milik B', $out);
    }

    public function test_customer_cannot_call_staff_tools(): void
    {
        $out = app(ChatTools::class)->run('overdue_borrowings', [], $this->makeUser('user'));
        $this->assertArrayHasKey('error', $out);
    }

    public function test_staff_overdue_tool_masks_borrower_names(): void
    {
        $admin  = $this->makeUser('admin', 'Siti Admin');
        $member = $this->makeUser('user', 'Budi Santoso');
        $book   = $this->makeBook('Laskar Pelangi');
        Borrowing::create(['user_id' => $member->id, 'book_id' => $book->id, 'borrow_date' => today()->subDays(20), 'return_date' => today()->subDays(5), 'status' => 'approved']);

        $out = app(ChatTools::class)->run('overdue_borrowings', [], $admin);

        $this->assertSame(1, $out['total_terlambat']);
        $this->assertSame('B. S.', $out['daftar'][0]['peminjam']);
        $this->assertSame(10000, $out['daftar'][0]['denda_rp']);   // 5 hari x Rp 2.000
    }

    public function test_search_escapes_like_wildcards(): void
    {
        $this->makeBook('Laskar Pelangi');
        // '%' pada filter kategori dianggap teks biasa (bukan wildcard) -> tidak mencocokkan semua kategori
        $out = app(ChatTools::class)->searchBooks(['category' => '%']);
        $this->assertSame(0, $out['total_shown']);
    }

    // ───────── kecerdasan & ketahanan ─────────

    public function test_tool_use_failed_is_retried_instead_of_cooling_down_the_provider(): void
    {
        $this->makeBook('Laskar Pelangi');
        Http::fake(['generativelanguage.googleapis.com/*' => Http::sequence()
            ->push(['error' => ['code' => 'tool_use_failed', 'failed_generation' => '<broken>']], 400)
            ->push($this->say('Berhasil setelah diulang.'))]);

        $this->actingAs($this->makeUser())->postJson('/chatbot/message', ['message' => 'ada buku laskar?'])
            ->assertOk()->assertJsonPath('reply', 'Berhasil setelah diulang.')->assertJsonPath('degraded', false);

        $this->assertFalse(Cache::has('chatbot:cooldown:gemini'));
    }

    public function test_empty_reply_is_retried_with_more_room_for_thinking(): void
    {
        config(['chatbot.provider_config.gemini.reasoning_effort' => 'medium', 'chatbot.limits.max_tokens' => 100]);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::sequence()
            ->push(['choices' => [['message' => ['role' => 'assistant', 'content' => '']]]])
            ->push($this->say('Halo!'))]);

        $this->actingAs($this->makeUser())->postJson('/chatbot/message', ['message' => 'halo'])
            ->assertOk()->assertJsonPath('reply', 'Halo!');

        $sent = collect(Http::recorded())->map(fn ($p) => json_decode($p[0]->body(), true))->values();
        $this->assertSame(100, $sent[0]['max_tokens']);
        $this->assertSame(200, $sent[1]['max_tokens']);
        $this->assertSame('low', $sent[1]['reasoning_effort']);
    }

    public function test_model_sees_categories_and_previously_shown_books(): void
    {
        $user = $this->makeUser();
        $book = $this->makeBook('Laskar Pelangi');
        ChatMessage::create(['user_id' => $user->id, 'role' => 'user', 'content' => 'cari laskar']);
        ChatMessage::create(['user_id' => $user->id, 'role' => 'assistant', 'content' => 'Ini bukunya.',
            'meta' => ['cards' => [['id' => $book->id, 'title' => 'Laskar Pelangi']]]]);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response($this->say('Oke.'))]);

        $this->actingAs($user)->postJson('/chatbot/message', ['message' => 'stok yang pertama berapa?'])->assertOk();

        $body = json_decode(Http::recorded()[0][0]->body(), true);
        $this->assertStringContainsString('Novel', $body['messages'][0]['content']);
        $this->assertStringContainsString("id {$book->id} Laskar Pelangi", json_encode($body['messages']));
    }

    public function test_search_tolerates_typos_and_hints_categories_on_miss(): void
    {
        $this->makeBook('Laskar Pelangi');
        $tools = app(ChatTools::class);

        $typo = $tools->searchBooks(['query' => 'laskar pelanggi']);
        $this->assertSame('Laskar Pelangi', $typo['books'][0]['judul']);

        $miss = $tools->searchBooks(['query' => 'zzzzzzzz', 'category' => 'Horor']);
        $this->assertSame([], $miss['books']);
        $this->assertContains('Novel', $miss['kategori_tersedia']);
    }

    public function test_fallback_understands_rules_and_own_borrowings_without_ai(): void
    {
        config(['chatbot.provider_config.gemini.key' => null]);
        $user = $this->makeUser();
        $book = $this->makeBook('Bumi Manusia');
        Borrowing::create(['user_id' => $user->id, 'book_id' => $book->id, 'borrow_date' => now()->subDays(3),
            'return_date' => now()->addDays(4), 'status' => 'approved']);

        $rules = $this->actingAs($user)->postJson('/chatbot/message', ['message' => 'berapa denda kalau telat?'])->assertOk();
        $this->assertStringContainsString('Rp 2.000', $rules->json('reply'));

        $mine = $this->actingAs($user)->postJson('/chatbot/message', ['message' => 'status pinjaman saya gimana'])->assertOk();
        $this->assertStringContainsString('Bumi Manusia', $mine->json('reply'));
        $this->assertTrue($mine->json('degraded'));
    }
}

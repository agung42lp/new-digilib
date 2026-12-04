<?php

namespace Tests\Feature;

use App\Models\{Book, BookProposal, Borrowing, Category, Collection, Review, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** Uji alur utama: auth, anggota (katalog/pinjam/kembali/ulasan/profil) dan panel admin/petugas. */
class AppFlowsTest extends TestCase
{
    use RefreshDatabase;

    private int $n = 0;

    private function mk(string $role = 'user', array $o = []): User
    {
        $this->n++;
        return User::forceCreate(array_merge([
            'name' => ucfirst($role) . $this->n, 'username' => $role . $this->n, 'email' => "{$role}{$this->n}@t.test",
            'password' => Hash::make('secret1'), 'phone' => '0811', 'city' => 'Jakarta', 'role' => $role, 'is_active' => true,
        ], $o));
    }

    private function cat(): Category
    {
        return Category::firstOrCreate(['slug' => 'umum'], ['name' => 'Umum']);
    }

    private function book(array $o = []): Book
    {
        $this->n++;
        return Book::create(array_merge(['category_id' => $this->cat()->id, 'title' => "Buku {$this->n}", 'author' => 'Penulis', 'publisher' => 'Penerbit', 'stock' => 2], $o));
    }

    private function loan(User $u, Book $b, string $status = 'pending'): Borrowing
    {
        return Borrowing::forceCreate(['user_id' => $u->id, 'book_id' => $b->id, 'borrow_date' => now()->toDateString(),
            'return_date' => now()->addDays(7)->toDateString(), 'condition' => 'normal', 'status' => $status]);
    }

    /* ───────── AUTH ───────── */

    public function test_guest_redirected_and_user_blocked_from_admin(): void
    {
        $this->get('/user/dashboard')->assertRedirect('/login');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->actingAs($this->mk())->get('/admin/dashboard')->assertRedirect(route('user.dashboard'));
    }

    public function test_login_logout_and_inactive_account(): void
    {
        $u = $this->mk();
        $this->post('/login', ['email' => $u->email, 'password' => 'salah'])->assertSessionHasErrors();
        $this->assertGuest();
        $this->post('/login', ['email' => $u->email, 'password' => 'secret1'])->assertRedirect();
        $this->assertAuthenticatedAs($u);
        $this->post('/logout')->assertRedirect();
        $this->assertGuest();

        $off = $this->mk('user', ['is_active' => false]);
        $this->post('/login', ['email' => $off->email, 'password' => 'secret1']);
        $this->assertGuest();
    }

    public function test_register_valid_and_invalid_city(): void
    {
        $p = ['name' => 'Baru', 'username' => 'baru1', 'email' => 'baru@t.test', 'password' => 'abcdef', 'password_confirmation' => 'abcdef', 'city' => 'Bogor'];
        $this->post('/register', $p)->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', ['email' => 'baru@t.test', 'is_active' => 0, 'role' => 'user']);
        $this->post('/register', array_merge($p, ['username' => 'baru2', 'email' => 'b2@t.test', 'city' => 'Medan']))->assertSessionHasErrors('city');
        $this->post('/register', array_merge($p, ['username' => 'baru3']))->assertSessionHasErrors('email');
    }

    /* ───────── ANGGOTA ───────── */

    public function test_catalog_search_filter_detail_and_collection(): void
    {
        $u = $this->mk();
        $b = $this->book(['title' => 'Laskar Pelangi Uji']);
        $this->actingAs($u);
        $this->get('/user/dashboard')->assertOk();
        $this->get('/user/books')->assertOk()->assertSee('Laskar Pelangi Uji');
        $this->get('/user/books?search=Pelangi')->assertOk()->assertSee('Laskar Pelangi Uji');
        $this->get('/user/books?search=zzzzz')->assertOk()->assertDontSee('Laskar Pelangi Uji');
        $this->get('/user/books?category=umum')->assertOk()->assertSee('Laskar Pelangi Uji');
        $this->get("/user/books/{$b->id}")->assertOk()->assertSee('Laskar Pelangi Uji');
        $this->post("/user/books/{$b->id}/collect")->assertRedirect();
        $this->assertSame(1, Collection::count());
        $this->post("/user/books/{$b->id}/collect")->assertRedirect();
        $this->assertSame(0, Collection::count());
    }

    public function test_borrow_rules(): void
    {
        $u = $this->mk();
        $b = $this->book();
        $this->actingAs($u);
        $this->get('/user/borrow/create?book_id=' . $b->id)->assertOk();
        $this->get('/user/borrow/create?book_id=' . $this->book(['stock' => 0])->id)->assertStatus(403);

        $ok = ['book_id' => $b->id, 'borrow_date' => now()->toDateString(), 'return_date' => now()->addDays(7)->toDateString()];
        $this->post('/user/borrow', array_merge($ok, ['borrow_date' => now()->subDay()->toDateString()]))->assertSessionHasErrors('borrow_date');
        $this->post('/user/borrow', $ok)->assertRedirect()->assertSessionHas('borrowing_id');
        // setelah mengajukan, halaman menampilkan Bukti Peminjaman yang bisa dicetak
        $this->followingRedirects()->get('/user/borrow/create?book_id='.$ok['book_id']);
        $this->assertDatabaseHas('borrowings', ['user_id' => $u->id, 'book_id' => $b->id, 'status' => 'pending']);
        $this->post('/user/borrow', $ok)->assertSessionHas('error');                   // duplikat
        $this->assertSame(1, Borrowing::count());

        $this->loan($u, $this->book(), 'approved');
        $this->loan($u, $this->book(), 'approved');                                    // sekarang 3 aktif
        $this->post('/user/borrow', array_merge($ok, ['book_id' => $this->book()->id]))->assertSessionHas('error');

        $off = $this->mk('user', ['is_active' => false]);
        $this->actingAs($off)->post('/user/borrow', $ok)->assertSessionHas('error');
    }

    public function test_return_review_and_receipts(): void
    {
        $u = $this->mk(); $other = $this->mk();
        $loan = $this->loan($u, $this->book(), 'approved');

        $this->actingAs($other)->post("/user/borrow/{$loan->id}/return")->assertSessionHas('error');
        $this->assertSame('approved', $loan->fresh()->status);
        $this->actingAs($u)->post("/user/borrow/{$loan->id}/return")->assertSessionHas('success');
        $this->assertSame('returning', $loan->fresh()->status);

        $this->actingAs($u)->get("/user/borrow/{$loan->id}/receipt")->assertOk();
        $this->actingAs($other)->get("/user/borrow/{$loan->id}/receipt")->assertStatus(403);

        $done = $this->loan($u, $this->book(), 'returned');
        $this->actingAs($u);
        $this->post("/user/borrow/{$loan->id}/review", ['rating' => 5])->assertSessionHas('error');   // belum returned
        $this->post("/user/borrow/{$done->id}/review", ['rating' => 9])->assertSessionHasErrors('rating');
        $this->post("/user/borrow/{$done->id}/review", ['rating' => 5, 'comment' => 'Bagus'])->assertSessionHas('success');
        $this->post("/user/borrow/{$done->id}/review", ['rating' => 4])->assertSessionHas('error');    // sudah diulas
        $this->actingAs($u)->get("/user/borrow/{$done->id}/return-receipt")->assertOk();

        $rv = Review::first();
        $this->actingAs($u)->get('/user/profile')->assertOk();                          // tab ulasan memuat tombol hapus
        $this->actingAs($other)->delete("/user/review/{$rv->id}")->assertStatus(403);
        $this->actingAs($u)->delete("/user/review/{$rv->id}")->assertSessionHas('success');
        $this->assertSame(0, Review::count());
    }

    public function test_profile_update_and_password_change(): void
    {
        $u = $this->mk();
        $this->actingAs($u)->post('/user/profile', ['name' => 'Nama Baru', 'phone' => '0899', 'city' => 'Bogor'])->assertSessionHasNoErrors();
        $this->assertSame('Nama Baru', $u->fresh()->name);
        $this->post('/user/profile/password', ['current_password' => 'salah', 'password' => 'baru123', 'password_confirmation' => 'baru123'])->assertSessionHasErrors('current_password');
        $this->post('/user/profile/password', ['current_password' => 'secret1', 'password' => 'baru123', 'password_confirmation' => 'baru123'])->assertSessionHas('success');
        $this->assertTrue(Hash::check('baru123', $u->fresh()->password));
    }

    /* ───────── ADMIN / PETUGAS ───────── */

    public function test_admin_pages_open(): void
    {
        $a = $this->mk('admin'); $b = $this->book();
        $this->actingAs($a);
        foreach (['/admin/dashboard', '/admin/books', '/admin/books?tab=categories', '/admin/books/create', "/admin/books/{$b->id}", "/admin/books/{$b->id}/edit",
                  '/admin/categories', '/admin/users', '/admin/borrowings', '/admin/borrowings?tab=returned', '/admin/reviews',
                  '/admin/reports', '/admin/reports/books', '/admin/reports/borrowings', '/admin/reports/users',
                  '/admin/books/proposals', '/admin/books/proposals/create'] as $u) {
            $r = $this->get($u);
            $this->assertTrue($r->status() < 400, "$u -> " . $r->status());
        }
        foreach (['books', 'borrowings', 'users', 'users?role=petugas'] as $rep) {
            $sep = str_contains($rep, '?') ? '&' : '?';
            $this->assertTrue($this->get("/admin/reports/{$rep}{$sep}format=pdf")->status() < 500, "pdf $rep");
        }
        $this->get('/admin/reports/users?role=petugas')->assertOk()->assertSee('Laporan Petugas');
    }

    public function test_admin_book_and_category_crud(): void
    {
        $this->actingAs($this->mk('admin'));
        $c = $this->cat();
        $this->post('/admin/books', [])->assertSessionHasErrors(['title', 'author', 'category_id', 'stock']);
        $p = ['category_id' => $c->id, 'title' => 'Buku CRUD', 'author' => 'X', 'publisher' => 'Y', 'stock' => 3, 'isbn' => '9780000000001', 'publish_date' => 2020, 'pages' => 100];
        $this->post('/admin/books', $p)->assertSessionHasNoErrors();
        $b = Book::where('title', 'Buku CRUD')->firstOrFail();
        $this->put("/admin/books/{$b->id}", array_merge($p, ['title' => 'Buku Diubah', 'stock' => 5]))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('books', ['id' => $b->id, 'title' => 'Buku Diubah', 'stock' => 5]);
        $this->delete("/admin/books/{$b->id}")->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('books', ['id' => $b->id]);

        $this->post('/admin/categories', ['name' => 'Kategori Baru', 'icon' => '📘'])->assertSessionHasNoErrors();
        $k = Category::where('name', 'Kategori Baru')->firstOrFail();
        $this->post('/admin/categories', ['name' => 'Kategori Baru'])->assertSessionHasErrors('name');
        $this->put("/admin/categories/{$k->id}", ['name' => 'Kategori Ubah'])->assertSessionHasNoErrors();
        $this->delete("/admin/categories/{$k->id}")->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('categories', ['id' => $k->id]);
    }

    public function test_admin_user_management(): void
    {
        $this->actingAs($this->mk('admin'));
        $p = ['name' => 'Anggota', 'username' => 'anggota9', 'email' => 'a9@t.test', 'password' => 'abcdef', 'role' => 'user', 'city' => 'Jakarta'];
        $this->post('/admin/users', $p)->assertSessionHasNoErrors();
        $u = User::where('email', 'a9@t.test')->firstOrFail();
        $this->put("/admin/users/{$u->id}", ['name' => 'Anggota 2', 'username' => 'anggota9', 'email' => 'a9@t.test', 'role' => 'user'])->assertSessionHasNoErrors();
        $this->assertSame('Anggota 2', $u->fresh()->name);
        $was = $u->fresh()->is_active;
        $this->post("/admin/users/{$u->id}/activate")->assertSessionHasNoErrors();
        $this->assertNotSame($was, (bool) $u->fresh()->is_active);
        $this->delete("/admin/users/{$u->id}")->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('users', ['id' => $u->id]);
    }

    public function test_admin_borrowing_workflow_and_stock(): void
    {
        $this->actingAs($this->mk('petugas'));
        $u = $this->mk();
        $b = $this->book(['stock' => 1]);
        $l = $this->loan($u, $b, 'pending');

        $this->post("/admin/borrowings/{$l->id}/approve")->assertSessionHas('success');
        $this->assertSame(0, $b->fresh()->stock);
        $this->assertSame('approved', $l->fresh()->status);
        $this->post("/admin/borrowings/{$l->id}/approve")->assertSessionHas('error');   // tidak bisa dua kali

        Borrowing::whereKey($l->id)->update(['status' => 'returning']);
        $this->post("/admin/borrowings/{$l->id}/reject-return", ['admin_note' => 'rusak'])->assertSessionHas('success');
        $this->assertSame('approved', $l->fresh()->status);
        Borrowing::whereKey($l->id)->update(['status' => 'returning']);
        $this->post("/admin/borrowings/{$l->id}/approve-return")->assertSessionHas('success');
        $this->assertSame('returned', $l->fresh()->status);
        $this->assertSame(1, $b->fresh()->stock);

        $l2 = $this->loan($this->mk(), $b, 'pending');
        $this->post("/admin/borrowings/{$l2->id}/reject", ['admin_note' => 'penuh'])->assertSessionHas('success');
        $this->assertSame('rejected', $l2->fresh()->status);
        $this->post("/admin/borrowings/{$l2->id}/note", ['admin_note' => 'catatan'])->assertSessionHas('success');
    }

    public function test_approve_does_not_push_stock_below_zero(): void
    {
        $this->actingAs($this->mk('petugas'));
        $b = $this->book(['stock' => 1]);
        $l1 = $this->loan($this->mk(), $b); $l2 = $this->loan($this->mk(), $b);
        $this->post("/admin/borrowings/{$l1->id}/approve");
        $this->post("/admin/borrowings/{$l2->id}/approve");
        $this->assertGreaterThanOrEqual(0, $b->fresh()->stock);
        $this->assertSame('pending', $l2->fresh()->status);
    }

    public function test_admin_reviews_and_proposals(): void
    {
        $adm = $this->mk('admin'); $pet = $this->mk('petugas'); $u = $this->mk();
        $done = $this->loan($u, $this->book(), 'returned');
        $rv = Review::forceCreate(['borrowing_id' => $done->id, 'user_id' => $u->id, 'book_id' => $done->book_id, 'rating' => 3, 'comment' => 'ok']);
        $this->actingAs($adm)->delete("/admin/reviews/{$rv->id}")->assertSessionHasNoErrors();
        $this->assertSame(0, Review::count());

        $p = ['title' => 'Usulan Baru', 'author' => 'Penulis', 'category_id' => $this->cat()->id, 'reason' => 'Banyak diminati pembaca perpustakaan.'];
        $this->actingAs($pet)->post('/admin/books/proposals', $p)->assertSessionHasNoErrors();
        $this->assertSame(1, BookProposal::count());
        $pr = BookProposal::first();
        $this->actingAs($pet)->getJson("/admin/books/proposals/{$pr->id}")->assertOk();
        $this->actingAs($adm)->post("/admin/books/proposals/{$pr->id}/approve", ['stock' => 2])->assertSessionHasNoErrors();
        $this->assertSame('approved', $pr->fresh()->status);
        $this->assertDatabaseHas('books', ['title' => 'Usulan Baru']);

        $this->actingAs($pet)->post('/admin/books/proposals', array_merge($p, ['title' => 'Usulan Dua']));
        $p2 = BookProposal::where('title', 'Usulan Dua')->firstOrFail();
        $this->actingAs($adm)->post("/admin/books/proposals/{$p2->id}/reject", ['admin_note' => 'Belum sesuai'])->assertSessionHasNoErrors();
        $this->assertSame('rejected', $p2->fresh()->status);
        $this->actingAs($adm)->delete("/admin/books/proposals/{$p2->id}")->assertSessionHasNoErrors();
    }

    public function test_petugas_is_limited_to_their_own_area(): void
    {
        $pet = $this->mk('petugas');
        $this->actingAs($pet);
        foreach (['/admin/dashboard', '/admin/borrowings', '/admin/reviews', '/admin/books/proposals', '/admin/books/proposals/create'] as $u) {
            $this->assertSame(200, $this->get($u)->status(), $u);
        }
        foreach (['/admin/users', '/admin/books', '/admin/categories', '/admin/reports/users'] as $u) {
            $this->get($u)->assertRedirect(route('admin.dashboard'));
        }
        // laporan buku & peminjaman boleh dibuka petugas (sesuai soal UKK)
        foreach (['/admin/reports', '/admin/reports/books', '/admin/reports/borrowings'] as $u) {
            $this->assertSame(200, $this->get($u)->status(), $u);
        }
        // tidak bisa membuat akun admin / mengubah buku / menyetujui usulannya sendiri
        $this->post('/admin/users', ['name' => 'X', 'username' => 'xadmin', 'email' => 'x@t.test', 'password' => 'abcdef', 'role' => 'admin'])->assertRedirect();
        $this->assertDatabaseMissing('users', ['email' => 'x@t.test']);
        $this->post('/admin/books', ['category_id' => $this->cat()->id, 'title' => 'Selundupan', 'author' => 'a', 'publisher' => 'p', 'stock' => 1])->assertRedirect();
        $this->assertDatabaseMissing('books', ['title' => 'Selundupan']);

        $this->post('/admin/books/proposals', ['title' => 'Usulan P', 'author' => 'a', 'category_id' => $this->cat()->id, 'reason' => 'Alasan cukup panjang.']);
        $pr = BookProposal::firstOrFail();
        $this->post("/admin/books/proposals/{$pr->id}/approve", ['stock' => 3])->assertRedirect();
        $this->assertSame('pending', $pr->fresh()->status);
        $this->assertDatabaseMissing('books', ['title' => 'Usulan P']);
    }

    /* ───────── LUPA PASSWORD, PENCARIAN & LONCENG ───────── */

    public function test_forgot_and_reset_password_flow(): void
    {
        \Illuminate\Support\Facades\Notification::fake();
        $u = $this->mk();

        $this->get('/forgot-password')->assertOk()->assertSee('Lupa');
        $this->post('/forgot-password', ['email' => $u->email])->assertSessionHas('status');
        \Illuminate\Support\Facades\Notification::assertSentTo($u, \Illuminate\Auth\Notifications\ResetPassword::class);

        // email tak terdaftar: pesan sama, tidak ada email terkirim
        $this->post('/forgot-password', ['email' => 'nobody@t.test'])->assertSessionHas('status');
        \Illuminate\Support\Facades\Notification::assertSentToTimes($u, \Illuminate\Auth\Notifications\ResetPassword::class, 1);

        $token = \Illuminate\Support\Facades\Password::createToken($u);
        $this->get("/reset-password/{$token}?email={$u->email}")->assertOk()->assertSee('password baru', false);
        $this->post('/reset-password', ['token' => 'salah', 'email' => $u->email, 'password' => 'baruaman1', 'password_confirmation' => 'baruaman1'])
            ->assertSessionHasErrors('email');
        $this->post('/reset-password', ['token' => $token, 'email' => $u->email, 'password' => 'baruaman1', 'password_confirmation' => 'baruaman1'])
            ->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('baruaman1', $u->fresh()->password));
        $this->post('/login', ['email' => $u->email, 'password' => 'baruaman1'])->assertRedirect();
    }

    public function test_admin_search_scopes_results_by_role(): void
    {
        $member = $this->mk('user', ['name' => 'Zainal Cari']);
        $book   = $this->book(['title' => 'Zebra Nusantara']);
        $this->loan($member, $book, 'pending');

        $admin = $this->mk('admin');
        $this->actingAs($admin)->get('/admin/search?q=Zebra')->assertOk()->assertSee('Zebra Nusantara');
        $this->actingAs($admin)->get('/admin/search?q=Zainal')->assertOk()->assertSee('Anggota')->assertSee($member->email);

        $staff = $this->mk('petugas');
        $this->actingAs($staff)->get('/admin/search?q=Zainal')->assertOk()->assertSee('Zainal Cari')->assertDontSee('Anggota');
        $this->actingAs($staff)->get('/admin/search?q=Z')->assertOk()->assertSee('minimal 2 huruf');
        $this->actingAs($staff)->get('/admin/search?q=%25%25')->assertOk()->assertSee('Tidak ada hasil');
        $this->actingAs($member)->get('/admin/search?q=Zebra')->assertRedirect();
    }

    public function test_bell_lists_pending_requests_only_when_any(): void
    {
        $admin = $this->mk('admin');
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->assertSee('Semua permintaan sudah diproses');

        $u = $this->mk('user', ['name' => 'Peminta Satu']);
        $this->loan($u, $this->book(['title' => 'Judul Diminta']), 'pending');
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk()->assertSee('Peminta Satu')->assertSee('notif-dot', false);
    }
}

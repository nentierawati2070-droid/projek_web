<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $over = []): array
    {
        return array_merge([
            'name' => 'Ahmad Fauzan', 'username' => 'Ahmad.Fauzan', 'email' => 'ahmad@contoh.test',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ], $over);
    }

    public function test_registration_page_is_open_by_default_and_linked_from_login(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Daftar di sini')->assertSee('Email atau username');
        $this->get('/admin/daftar')->assertOk()->assertSee('Buat akun admin')->assertSee('Nama lengkap')->assertSee('Username')->assertSee('Foto profil');
    }

    public function test_registration_can_be_switched_off(): void
    {
        Settings::set('auth.registration', 'off');

        $this->get('/admin/daftar')->assertNotFound();
        $this->post('/admin/daftar', $this->payload())->assertNotFound();
        $this->get('/admin/login')->assertDontSee('Daftar di sini');
    }

    public function test_new_registration_waits_for_approval_and_cannot_login_until_approved(): void
    {
        Storage::fake('public');

        $this->post('/admin/daftar', $this->payload([
            'images' => [UploadedFile::fake()->image('saya.jpg', 300, 300)], 'images_order' => json_encode(['n:0']),
        ]))->assertRedirect('/admin/login');

        $new = Admin::where('email', 'ahmad@contoh.test')->firstOrFail();
        $this->assertSame('ahmad.fauzan', $new->username);          // username disimpan huruf kecil
        $this->assertNull($new->approved_at);
        $this->assertNotNull($new->photo);
        $this->assertTrue(Hash::check('rahasia123', $new->password));

        // belum disetujui -> tidak bisa masuk (email maupun username), dan tidak bisa membuka panel
        $this->post('/admin/login', ['email' => 'ahmad@contoh.test', 'password' => 'rahasia123'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => 'ahmad.fauzan', 'password' => 'rahasia123'])->assertSessionHasErrors('email');
        $this->assertGuest();

        // admin menyetujui
        $admin = Admin::factory()->create();
        $this->actingAs($admin)->get('/admin/admins')->assertSee('Menunggu persetujuan')->assertSee('Ahmad Fauzan');
        $this->actingAs($admin)->get('/admin/dashboard')->assertSee('pendaftar admin');
        $this->actingAs($admin)->patch("/admin/admins/{$new->id}/setujui")->assertSessionHas('success');
        auth()->logout();

        // sekarang bisa masuk memakai username (huruf besar/kecil bebas) atau email
        $this->post('/admin/login', ['email' => 'AHMAD.fauzan', 'password' => 'rahasia123'])->assertRedirect('/admin/dashboard');
        auth()->logout();
        $this->post('/admin/login', ['email' => 'ahmad@contoh.test', 'password' => 'rahasia123'])->assertRedirect('/admin/dashboard');
    }

    public function test_rejecting_a_pending_registration_deletes_it(): void
    {
        $admin = Admin::factory()->create(['is_main' => true]);
        $this->post('/admin/daftar', $this->payload());
        $pending = Admin::pending()->firstOrFail();

        $this->actingAs($admin)->delete("/admin/admins/{$pending->id}")->assertRedirect('/admin/admins');
        $this->assertDatabaseMissing('admins', ['id' => $pending->id]);
    }

    public function test_registration_validation_messages(): void
    {
        Admin::factory()->create(['email' => 'ada@contoh.test', 'username' => 'sudahada']);

        $this->post('/admin/daftar', $this->payload(['email' => 'ada@contoh.test']))->assertSessionHasErrors('email');
        $this->post('/admin/daftar', $this->payload(['username' => 'sudahada']))->assertSessionHasErrors('username');
        $this->post('/admin/daftar', $this->payload(['username' => 'ab']))->assertSessionHasErrors('username');
        $this->post('/admin/daftar', $this->payload(['username' => 'nama pakai spasi!']))->assertSessionHasErrors('username');
        $this->post('/admin/daftar', $this->payload(['password' => 'pendek', 'password_confirmation' => 'pendek']))->assertSessionHasErrors('password');
        $this->post('/admin/daftar', $this->payload(['password_confirmation' => 'beda12345']))->assertSessionHasErrors('password');
        $this->assertSame(1, Admin::count());
    }

    public function test_invitation_code_mode_activates_immediately_only_with_the_right_code(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin)->put('/admin/admins-pendaftaran', ['mode' => 'code', 'code' => 'ISC-RAHASIA'])->assertSessionHasNoErrors();
        auth()->logout();

        $this->get('/admin/daftar')->assertSee('Kode undangan');
        $this->post('/admin/daftar', $this->payload(['code' => 'salah']))->assertSessionHasErrors('code');
        $this->assertNull(Admin::where('email', 'ahmad@contoh.test')->first());

        $this->post('/admin/daftar', $this->payload(['code' => 'ISC-RAHASIA']))->assertRedirect('/admin/login');
        $this->assertNotNull(Admin::where('email', 'ahmad@contoh.test')->first()->approved_at);
        $this->post('/admin/login', ['email' => 'ahmad.fauzan', 'password' => 'rahasia123'])->assertRedirect('/admin/dashboard');
    }

    public function test_code_mode_requires_a_code_to_be_set(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin)->put('/admin/admins-pendaftaran', ['mode' => 'code', 'code' => ''])->assertSessionHasErrors('code');
        $this->actingAs($admin)->put('/admin/admins-pendaftaran', ['mode' => 'off'])->assertSessionHasNoErrors();
        $this->assertSame('off', Settings::get('auth.registration'));
    }

    public function test_bot_honeypot_and_rate_limits(): void
    {
        $this->post('/admin/daftar', $this->payload(['website' => 'http://spam.example']))->assertRedirect('/admin/login');
        $this->assertSame(0, Admin::count(), 'jebakan bot tidak membuat akun');

        $admin = Admin::factory()->create(['username' => 'ketat']);
        RateLimiter::clear('admin-login|ketat|127.0.0.1');
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'ketat', 'password' => 'salah' . $i]);
        }
        $res = $this->post('/admin/login', ['email' => 'ketat', 'password' => 'password']);
        $res->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_admin_added_manually_is_active_and_can_login(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin)->post('/admin/admins', [
            'name' => 'Rekan', 'username' => 'rekan', 'email' => 'rekan@contoh.test', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/admin/admins');
        auth()->logout();

        $this->post('/admin/login', ['email' => 'rekan', 'password' => 'rahasia123'])->assertRedirect('/admin/dashboard');
    }

    public function test_last_approved_admin_cannot_be_deleted_even_if_pending_accounts_exist(): void
    {
        $only = Admin::factory()->create(['is_main' => true]);
        $this->post('/admin/daftar', $this->payload());
        $other = Admin::factory()->create();

        $this->actingAs($only)->delete("/admin/admins/{$other->id}")->assertRedirect(); // masih ada 2 aktif -> boleh
        $this->actingAs($only)->delete("/admin/admins/{$only->id}")->assertSessionHas('error'); // admin utama / diri sendiri
        $this->assertNotNull(Admin::find($only->id));
    }

    public function test_migration_marks_existing_admins_approved_and_gives_usernames(): void
    {
        $down = require database_path('migrations/2026_10_12_000000_admin_registration.php');
        $down->down(); // kembali ke skema lama (juga menguji down())
        DB::table('admins')->insert([
            ['name' => 'Lama Satu', 'email' => 'lama.satu@contoh.test', 'password' => 'x'],
            ['name' => 'Lama Dua', 'email' => 'lama.satu@lain.test', 'password' => 'y'],
        ]);

        $migration = require database_path('migrations/2026_10_12_000000_admin_registration.php');
        $migration->up();
        $migration->up(); // aman diulang

        $rows = DB::table('admins')->orderBy('id')->get();
        $this->assertNotNull($rows[0]->approved_at);
        $this->assertNotNull($rows[1]->approved_at);
        $this->assertSame('lama.satu', $rows[0]->username);
        $this->assertSame('lama.satu2', $rows[1]->username);   // tabrakan diberi akhiran
    }
}

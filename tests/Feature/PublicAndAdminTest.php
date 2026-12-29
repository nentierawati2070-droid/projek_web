<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PublicAndAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_is_public(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_admin_can_access_dashboard(): void
    {
        $this->actingAs(Admin::factory()->create())->get('/admin/dashboard')->assertOk();
    }

    public function test_admin_root_and_login_alias_lead_to_the_right_place(): void
    {
        $this->get('/admin')->assertRedirect('/admin/dashboard');
        $this->get('/login')->assertRedirect('/admin/login');
    }

    public function test_logged_in_admin_visiting_login_goes_to_dashboard(): void
    {
        $this->actingAs(Admin::factory()->create())
            ->get('/admin/login')
            ->assertRedirect('/admin/dashboard');
    }

    public function test_login_goes_to_dashboard_and_ignores_non_admin_intended_url(): void
    {
        $admin = Admin::factory()->create(['password' => Hash::make('rahasia123')]);

        $this->withSession(['url.intended' => 'http://localhost/kontak'])
            ->post('/admin/login', ['email' => $admin->email, 'password' => 'rahasia123'])
            ->assertRedirect('/admin/dashboard');
    }

    public function test_login_returns_to_intended_admin_page(): void
    {
        $admin = Admin::factory()->create(['password' => Hash::make('rahasia123')]);

        $this->withSession(['url.intended' => 'http://localhost/admin/artikel'])
            ->post('/admin/login', ['email' => $admin->email, 'password' => 'rahasia123'])
            ->assertRedirect('http://localhost/admin/artikel');
    }

    public function test_wrong_password_shows_friendly_error(): void
    {
        $admin = Admin::factory()->create();

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'salah'])
            ->assertSessionHasErrors(['email' => 'Email/username atau kata sandi tidak sesuai.']);
    }

    public function test_unknown_account_cannot_login(): void
    {
        $this->post('/admin/login', ['email' => 'tidak-ada@contoh.test', 'password' => 'apa-saja'])
            ->assertSessionHasErrors('email');
    }

    public function test_old_urls_redirect_permanently(): void
    {
        $this->get('/about-me')->assertStatus(301)->assertRedirect('/tentang-saya');
        $this->get('/download-aplikasi')->assertStatus(301)->assertRedirect('/unduh-aplikasi');
        $this->get('/tentang-saya')->assertOk();
        $this->get('/unduh-aplikasi')->assertOk();
    }

    public function test_friendly_404_page(): void
    {
        $this->get('/halaman-yang-tidak-ada')->assertNotFound()->assertSee('Halaman tidak ditemukan');
    }

    public function test_expired_session_on_admin_post_goes_to_login(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin)->withMiddleware()
            ->post('/admin/logout')
            ->assertRedirect('/admin/login');
    }

    public function test_migration_moves_legacy_users_to_admins_without_losing_admins(): void
    {
        // Susun ulang skema lama: tabel users + kolom is_admin dengan data campuran
        Schema::drop('admins');
        Schema::create('users', function ($t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->timestamp('email_verified_at')->nullable();
            $t->string('password');
            $t->boolean('is_admin')->default(true);
            $t->rememberToken();
            $t->timestamps();
        });
        DB::table('users')->insert([
            ['name' => 'Admin Lama', 'email' => 'lama@contoh.test', 'password' => 'x', 'is_admin' => true],
            ['name' => 'Bukan Admin', 'email' => 'biasa@contoh.test', 'password' => 'y', 'is_admin' => false],
        ]);

        $migration = require database_path('migrations/2026_10_10_000000_rename_users_to_admins.php');
        $migration->up();
        $migration->up(); // idempotent

        $this->assertTrue(Schema::hasTable('admins'));
        $this->assertFalse(Schema::hasTable('users'));
        $this->assertFalse(Schema::hasColumn('admins', 'is_admin'));
        $this->assertDatabaseHas('admins', ['email' => 'lama@contoh.test']);
        $this->assertDatabaseMissing('admins', ['email' => 'biasa@contoh.test']);
        $this->assertDatabaseHas('users_archive', ['email' => 'biasa@contoh.test']);
    }

    public function test_artisan_command_creates_and_updates_admin_in_admins_table(): void
    {
        $this->artisan('admin:buat', ['email' => 'baru@contoh.test', '--name' => 'Admin Baru', '--password' => 'rahasia123'])
            ->expectsOutputToContain('Admin dibuat')->assertExitCode(0);
        $this->assertDatabaseHas('admins', ['email' => 'baru@contoh.test', 'name' => 'Admin Baru']);

        $this->artisan('admin:buat', ['email' => 'baru@contoh.test', '--password' => 'sandibaru99'])
            ->expectsOutputToContain('diperbarui')->assertExitCode(0);
        $this->assertTrue(Hash::check('sandibaru99', Admin::where('email', 'baru@contoh.test')->first()->password));

        $this->artisan('admin:buat', ['email' => 'x@contoh.test', '--password' => 'pendek'])->assertExitCode(1);
        $this->assertDatabaseMissing('admins', ['email' => 'x@contoh.test']);
    }
}

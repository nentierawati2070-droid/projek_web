<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MainAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_the_main_admin_can_delete_admin_data(): void
    {
        $main = Admin::factory()->create(['name' => 'Utama', 'is_main' => true]);
        $regular = Admin::factory()->create(['name' => 'Biasa']);
        $target = Admin::factory()->create(['name' => 'Target']);

        // admin biasa (mis. yang baru disetujui) ditolak, baik lewat browser maupun AJAX
        $this->actingAs($regular)->delete("/admin/admins/{$target->id}")->assertSessionHas('error', 'Hanya admin utama yang bisa menghapus data admin.');
        $this->actingAs($regular)->deleteJson("/admin/admins/{$target->id}")->assertForbidden();
        $this->assertNotNull(Admin::find($target->id));

        // admin utama boleh
        $this->actingAs($main)->delete("/admin/admins/{$target->id}")->assertSessionHas('success');
        $this->assertNull(Admin::find($target->id));
    }

    public function test_main_admin_cannot_be_deleted_by_anyone(): void
    {
        $main = Admin::factory()->create(['is_main' => true]);
        $other = Admin::factory()->create();

        $this->actingAs($main)->delete("/admin/admins/{$main->id}")->assertSessionHas('error');
        $this->actingAs($other)->delete("/admin/admins/{$main->id}")->assertSessionHas('error');
        $this->assertNotNull(Admin::find($main->id));
    }

    public function test_regular_admin_sees_no_delete_buttons_and_main_admin_does(): void
    {
        $main = Admin::factory()->create(['name' => 'Utama', 'is_main' => true]);
        $regular = Admin::factory()->create(['name' => 'Biasa']);
        $pending = Admin::factory()->create(['name' => 'Calon', 'approved_at' => null]);

        $asRegular = $this->actingAs($regular)->get('/admin/admins')->assertOk()->assertSee('Admin utama')->assertSee('yang bisa menghapus data admin')->getContent();
        $this->assertStringNotContainsString('aria-label="Hapus', $asRegular);
        $this->assertStringNotContainsString('Tolak pendaftaran', $asRegular, 'admin biasa tidak melihat tombol Tolak');
        $this->assertStringContainsString('Setujui', $asRegular, 'admin biasa tetap bisa menyetujui pendaftar');

        $asMain = $this->actingAs($main)->get('/admin/admins')->assertOk()->getContent();
        $this->assertStringContainsString('aria-label="Hapus Biasa"', $asMain);
        $this->assertStringNotContainsString('aria-label="Hapus Utama"', $asMain);
        $this->assertStringContainsString('Tolak pendaftaran', $asMain);
    }

    public function test_newly_registered_and_manually_added_admins_are_never_main(): void
    {
        $main = Admin::factory()->create(['is_main' => true]);

        $this->post('/admin/daftar', ['name' => 'Baru', 'username' => 'baru', 'email' => 'baru@contoh.test', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123']);
        $this->actingAs($main)->post('/admin/admins', ['name' => 'Manual', 'username' => 'manual', 'email' => 'manual@contoh.test', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123']);

        $this->assertSame(1, Admin::where('is_main', true)->count());
        $this->assertFalse((bool) Admin::where('email', 'baru@contoh.test')->first()->is_main);
        $this->assertFalse((bool) Admin::where('email', 'manual@contoh.test')->first()->is_main);
    }

    public function test_migration_makes_the_first_admin_main_and_command_can_move_the_role(): void
    {
        DB::table('admins')->delete();
        $m = require database_path('migrations/2026_10_13_000000_admin_main.php');
        $m->down();
        DB::table('admins')->insert([
            ['name' => 'Pertama', 'email' => 'satu@contoh.test', 'password' => 'x', 'approved_at' => now()],
            ['name' => 'Kedua', 'email' => 'dua@contoh.test', 'password' => 'x', 'approved_at' => now()],
        ]);

        $m->up();
        $m->up(); // idempotent

        $this->assertTrue((bool) Admin::where('email', 'satu@contoh.test')->first()->is_main);
        $this->assertFalse((bool) Admin::where('email', 'dua@contoh.test')->first()->is_main);
        $this->assertSame(1, Admin::where('is_main', true)->count());

        $this->artisan('admin:buat', ['email' => 'dua@contoh.test', '--password' => 'rahasia123', '--utama' => true])->assertExitCode(0);
        $this->assertTrue((bool) Admin::where('email', 'dua@contoh.test')->first()->is_main);
        $this->assertFalse((bool) Admin::where('email', 'satu@contoh.test')->first()->is_main);
    }
}

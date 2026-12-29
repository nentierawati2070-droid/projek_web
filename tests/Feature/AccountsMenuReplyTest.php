<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Pengumuman;
use App\Models\Pesan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccountsMenuReplyTest extends TestCase
{
    use RefreshDatabase;

    public function test_sidebar_is_grouped_with_hints_and_every_menu_route_exists(): void
    {
        $html = $this->actingAs(Admin::factory()->create())->get('/admin/dashboard')->assertOk()->getContent();

        foreach (['Konten situs', 'FDI & eskul', 'Halaman & profil', 'Tampilan situs', 'Pesan & akun'] as $group) {
            $this->assertStringContainsString(str_replace('&', '&amp;', $group), $html);
        }

        foreach (['Profil Sekolah', 'Hubungi Kami', 'Tentang FDI', 'Teks Berjalan', 'Akun Saya', 'Kelola Admin', 'Kajian & bacaan Islam'] as $text) {
            $this->assertStringContainsString(str_replace('&', '&amp;', $text), $html);
        }

        // setiap tautan menu bisa dibuka
        foreach (\App\Support\AdminMenu::items() as $item) {
            $this->actingAs(Admin::first())->get(route($item['route']))->assertOk();
        }
    }

    public function test_each_content_page_tells_where_it_appears_on_the_site(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin)->get('/admin/galeri')->assertSee('Tampil di:')->assertSee('Halaman Galeri');
        $this->actingAs($admin)->get('/admin/eskul-kegiatan')->assertSee('Menu FDI');
        $this->actingAs($admin)->get('/admin/pengumuman/create')->assertSee('Bilah paling atas');
    }

    public function test_my_account_can_change_name_photo_and_password(): void
    {
        Storage::fake('public');
        $admin = Admin::factory()->create(['password' => Hash::make('lama12345')]);

        $this->actingAs($admin)->get('/admin/akun')->assertOk();

        $this->actingAs($admin)->put('/admin/akun', [
            'name' => 'Nama Baru', 'username' => 'nama.baru', 'email' => $admin->email,
            'images' => [UploadedFile::fake()->image('saya.jpg', 300, 300)], 'images_order' => json_encode(['n:0']),
        ])->assertSessionHasNoErrors();

        $admin->refresh();
        $this->assertSame('Nama Baru', $admin->name);
        $this->assertNotNull($admin->photo);
        Storage::disk('public')->assertExists($admin->photo);
        $this->actingAs($admin)->get('/admin/dashboard')->assertSee('Nama Baru')->assertSee(Storage::url($admin->photo), false);

        // ganti sandi: sandi lama salah ditolak
        $this->actingAs($admin)->put('/admin/akun', ['name' => 'Nama Baru', 'username' => 'nama.baru', 'email' => $admin->email, 'current_password' => 'salah', 'password' => 'baru123456', 'password_confirmation' => 'baru123456'])
            ->assertSessionHasErrors('current_password');
        $this->actingAs($admin)->put('/admin/akun', ['name' => 'Nama Baru', 'username' => 'nama.baru', 'email' => $admin->email, 'current_password' => 'lama12345', 'password' => 'baru123456', 'password_confirmation' => 'baru123456'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('baru123456', $admin->fresh()->password));
    }

    public function test_admin_list_can_add_edit_and_delete_with_protections(): void
    {
        Storage::fake('public');
        $me = Admin::factory()->create(['name' => 'Saya', 'is_main' => true]);

        $this->actingAs($me)->get('/admin/admins')->assertOk()->assertSee('Saya')->assertSee('Anda');

        $this->actingAs($me)->post('/admin/admins', [
            'name' => 'Rekan Baru', 'username' => 'rekan', 'email' => 'rekan@contoh.test', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
            'images' => [UploadedFile::fake()->image('r.jpg')], 'images_order' => json_encode(['n:0']),
        ])->assertRedirect('/admin/admins');

        $other = Admin::where('email', 'rekan@contoh.test')->firstOrFail();
        $this->assertNotNull($other->photo);
        $this->assertTrue(Hash::check('rahasia123', $other->password));

        // admin baru bisa login
        auth()->logout();
        $this->post('/admin/login', ['email' => 'rekan@contoh.test', 'password' => 'rahasia123'])->assertRedirect('/admin/dashboard');
        auth()->logout();

        $this->actingAs($me)->put("/admin/admins/{$other->id}", ['name' => 'Rekan Ubah', 'username' => 'rekan', 'email' => 'rekan@contoh.test'])->assertSessionHasNoErrors();
        $this->assertSame('Rekan Ubah', $other->fresh()->name);
        $this->assertTrue(Hash::check('rahasia123', $other->fresh()->password), 'sandi tidak berubah bila dikosongkan');

        // email kembar & sandi pendek ditolak
        $this->actingAs($me)->post('/admin/admins', ['name' => 'X', 'username' => 'x1', 'email' => 'rekan@contoh.test', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])->assertSessionHasErrors('email');
        $this->actingAs($me)->post('/admin/admins', ['name' => 'X', 'username' => 'x2', 'email' => 'x@contoh.test', 'password' => 'pendek', 'password_confirmation' => 'pendek'])->assertSessionHasErrors('password');

        // tidak bisa menghapus diri sendiri; bisa menghapus admin lain
        $this->actingAs($me)->delete("/admin/admins/{$me->id}")->assertSessionHas('error');
        $this->assertNotNull(Admin::find($me->id));
        $this->actingAs($me)->delete("/admin/admins/{$other->id}")->assertRedirect('/admin/admins');
        $this->assertNull(Admin::find($other->id));
    }

    public function test_message_reply_links_prefill_email_subject_and_greeting(): void
    {
        $admin = Admin::factory()->create(['name' => 'Ustadz Admin']);
        $m = Pesan::create(['name' => 'Budi', 'email' => 'budi@contoh.test', 'phone' => '0812-3456-7890', 'subject' => 'Tanya PSB', 'message' => "Kapan pendaftaran dibuka?\nTerima kasih.", 'is_read' => false]);

        $links = $m->replyLinks('Ustadz Admin');
        $this->assertStringStartsWith('mailto:budi@contoh.test?subject=Re%3A%20Tanya%20PSB', $links['mailto']);
        $this->assertStringNotContainsString('+', explode('&body=', $links['mailto'])[0]); // spasi = %20, bukan "+"
        $this->assertStringContainsString(rawurlencode('> Kapan pendaftaran dibuka?'), $links['mailto']);
        $this->assertStringContainsString('mail.google.com', $links['gmail']);
        $this->assertStringStartsWith('https://wa.me/6281234567890', $links['whatsapp']);

        $page = $this->actingAs($admin)->get("/admin/pesan/{$m->id}")->assertOk()->assertSee('Balas lewat email')->assertSee('Buka di Gmail')->assertSee('Balas via WhatsApp');
        $page->assertSee('mailto:budi@contoh.test', false);
        $this->assertTrue($m->fresh()->is_read);
    }

    public function test_page_titles_are_editable_from_admin(): void
    {
        $admin = Admin::factory()->create();

        $this->get('/galeri')->assertSee('Galeri Dokumentasi');
        $this->actingAs($admin)->putJson('/admin/pengaturan/halaman', ['page_galeri_title' => 'Album Kegiatan Kami', 'page_galeri_desc' => 'Foto-foto terbaik kami.'])->assertOk();
        $this->get('/galeri')->assertSee('Album Kegiatan Kami')->assertSee('Foto-foto terbaik kami.');
        $this->get('/wawasan-keislaman')->assertSee('Wawasan Keislaman');
    }

    public function test_all_announcements_come_before_the_date_and_events_in_the_ticker(): void
    {
        Pengumuman::query()->delete();
        foreach (['Satu Uji', 'Dua Uji', 'Tiga Uji'] as $i => $t) {
            Pengumuman::create(['text' => $t, 'is_active' => true, 'sort_order' => 0]);
        }

        $html = $this->get('/')->assertOk()->getContent();
        $first = strpos($html, 'ticker-group');
        $day = strpos($html, 'Hari ini:', $first);

        foreach (['Satu Uji', 'Dua Uji', 'Tiga Uji'] as $t) {
            $pos = strpos($html, $t, $first);
            $this->assertNotFalse($pos, "$t tampil di teks berjalan");
            $this->assertLessThan($day, $pos, "$t tampil sebelum tanggal & acara");
        }

        // yang terbaru di depan pada urutan yang sama
        $this->assertLessThan(strpos($html, 'Satu Uji', $first), strpos($html, 'Tiga Uji', $first));
    }
}

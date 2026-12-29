<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Models\Profil;
use App\Support\PhotoSet;
use App\Support\Settings;
use App\Support\SiteSettings;
use Illuminate\Http\Request;

/** Pengaturan situs per kelompok (Beranda, Situs & Footer, Tentang). Dipakai halaman penuh & widget dashboard. */
class PengaturanController extends Controller
{
    use HandlesImages;

    public function edit()
    {
        return view('admin.settings.site', [
            'profil' => Profil::firstOrCreate(['name' => 'Islamic School Center']),
        ]);
    }

    public function update(Request $request, string $group)
    {
        abort_unless(isset(SiteSettings::GROUPS[$group]), 404);

        $rules = SiteSettings::rules($group);
        $messages = $this->imageMessages();

        if ($group === 'beranda') {
            $rules['profil_tagline'] = ['nullable', 'string', 'min:30', 'max:255'];
            $messages['profil_tagline.min'] = 'Tagline terlalu pendek. Tulis minimal 30 karakter agar hero beranda terbaca utuh.';
            $rules += $this->imageRules();
        }

        if ($group === 'situs') {
            $rules += $this->imageRules();
            $rules['images'] = ['nullable', 'array', 'max:1'];
            $messages['images.max'] = 'Logo hanya boleh satu gambar.';
        }

        $data = $request->validate($rules, $messages);

        // Hanya kunci yang dikirim yang disimpan (widget dashboard hanya menampilkan sebagian field)
        foreach (SiteSettings::forGroup($group) as $key => $def) {
            $field = SiteSettings::field($key);

            if ($request->has($field)) {
                $value = trim((string) $request->input($field));
                Settings::set($key, $value === '' ? null : $value);
            }
        }

        if ($group === 'beranda') {
            $profil = Profil::firstOrCreate(['name' => 'Islamic School Center']);
            $update = [];

            if ($request->has('profil_tagline')) {
                $update['tagline'] = trim((string) $request->input('profil_tagline')) ?: null;
            }

            if ($request->has('images_order') || $request->hasFile('images') || $request->has('remove_images')) {
                $update += $this->syncImages($request, $profil, 'hero_image');
            }

            $profil->update($update);
        }

        if ($group === 'situs' && ($request->has('images_order') || $request->hasFile('images') || $request->has('remove_images'))) {
            $logo = $this->syncImages($request, new PhotoSet(Settings::get('site.logo')), 'logo');
            Settings::set('site.logo', $logo['logo']);
        }

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => 'Pengaturan ' . SiteSettings::GROUPS[$group]['label'] . ' disimpan.', 'group' => $group])
            : back()->with('success', 'Pengaturan ' . SiteSettings::GROUPS[$group]['label'] . ' disimpan.');
    }
}

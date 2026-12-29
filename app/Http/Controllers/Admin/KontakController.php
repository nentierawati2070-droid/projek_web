<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profil;
use App\Support\Settings;
use App\Support\SiteSettings;
use Illuminate\Http\Request;

/** Menu "Hubungi Kami": alamat, telepon, email, WhatsApp, peta, dan jam layanan. */
class KontakController extends Controller
{
    public function edit()
    {
        return view('admin.settings.kontak', [
            'profil' => Profil::firstOrCreate(['name' => 'Islamic School Center']),
        ]);
    }

    public function update(Request $request)
    {
        $rules = SiteSettings::rules('kontak') + [
            'profil_address' => 'nullable|string|max:500',
            'profil_phone' => 'nullable|string|max:50',
            'profil_email' => 'nullable|email|max:150',
        ];
        $rules['contact_whatsapp'] = ['nullable', 'regex:/^\+?[0-9\s\-]{8,20}$/'];

        $request->validate($rules, [
            'contact_whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka, contoh 6281234567890.',
            'profil_email.email' => 'Format email tidak valid.',
        ]);

        foreach (SiteSettings::forGroup('kontak') as $key => $def) {
            $field = SiteSettings::field($key);

            if ($request->has($field)) {
                $value = trim((string) $request->input($field));
                Settings::set($key, $value === '' ? null : $value);
            }
        }

        Profil::firstOrCreate(['name' => 'Islamic School Center'])->update([
            'address' => trim((string) $request->input('profil_address')) ?: null,
            'phone' => trim((string) $request->input('profil_phone')) ?: null,
            'email' => trim((string) $request->input('profil_email')) ?: null,
        ]);

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => 'Informasi kontak disimpan.'])
            : back()->with('success', 'Informasi kontak disimpan.');
    }
}

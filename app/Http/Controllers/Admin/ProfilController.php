<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Models\Profil;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    use HandlesImages;

    public function edit()
    {
        return view('admin.settings.profile', [
            'profil' => Profil::firstOrCreate([
                'name' => 'Islamic School Center',
            ]),
        ]);
    }

    public function update(Request $request)
    {
        $profil = Profil::firstOrCreate([
            'name' => 'Islamic School Center',
        ]);

        $data = $request->validate([
            'name' => 'required|max:150',
            'tagline' => 'nullable|min:30|max:255',
            'about' => 'nullable|max:10000',
            'vision' => 'nullable|max:5000',
            'mission' => 'nullable|max:5000',
            'address' => 'nullable|max:500',
            'phone' => 'nullable|max:50',
            'email' => 'nullable|email|max:150',
        ] + $this->imageRules(), $this->imageMessages() + [
            'tagline.min' => 'Tagline terlalu pendek. Tulis minimal 30 karakter agar hero beranda terbaca utuh.',
        ]);

        unset($data['images'], $data['remove_images']);

        $data = array_merge($data, $this->syncImages($request, $profil, 'hero_image'));

        $profil->update($data);

        return back()->with(
            'success',
            'Profil berhasil diperbarui.'
        );
    }
}

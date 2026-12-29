<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Models\Aplikasi;
use Illuminate\Http\Request;

class AplikasiController extends Controller
{
    use HandlesImages;

    public function edit()
    {
        return view('admin.settings.application', [
            'aplikasi' => Aplikasi::firstOrCreate([
                'name' => 'PRAYTIME',
            ]),
        ]);
    }

    public function update(Request $request)
    {
        $app = Aplikasi::firstOrCreate([
            'name' => 'PRAYTIME',
        ]);

        $data = $request->validate([
            'name' => 'required|max:100',
            'tagline' => 'nullable|max:255',
            'description' => 'nullable|max:10000',
            'download_url' => 'nullable|url|max:255',
            'version' => 'nullable|max:30',
        ] + $this->imageRules(), $this->imageMessages());

        $data['is_active'] = $request->boolean('is_active');

        unset($data['images'], $data['remove_images']);

        $data = array_merge($data, $this->syncImages($request, $app, 'image'));

        $app->update($data);

        return back()->with(
            'success',
            'Informasi aplikasi berhasil diperbarui.'
        );
    }
}

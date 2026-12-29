<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Models\FdiProfil;
use Illuminate\Http\Request;

class FdiProfilController extends Controller
{
    use HandlesImages;

    public function edit()
    {
        return view('admin.settings.fdi-profile', ['fdi' => FdiProfil::current()]);
    }

    public function update(Request $request)
    {
        $fdi = FdiProfil::current();

        $data = $request->validate([
            'headline' => 'nullable|string|max:200',
            'summary' => 'nullable|string|max:600',
            'body' => 'nullable|string|max:20000',
            'vision' => 'nullable|string|max:2000',
            'mission' => 'nullable|string|max:4000',
        ] + $this->imageRules(), $this->imageMessages());

        unset($data['images'], $data['remove_images']);
        $data = array_merge($data, $this->syncImages($request, $fdi, 'image'));

        $fdi->update($data);

        return back()->with('success', 'Halaman Tentang FDI berhasil diperbarui.');
    }
}

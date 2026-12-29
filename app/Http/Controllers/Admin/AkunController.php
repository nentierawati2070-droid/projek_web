<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Support\PhotoSet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/** "Akun Saya": nama, email, foto, dan kata sandi admin yang sedang login. */
class AkunController extends Controller
{
    use HandlesImages;

    public function edit(Request $request)
    {
        return view('admin.account.edit', ['admin' => $request->user()]);
    }

    public function update(Request $request)
    {
        $admin = $request->user();
        $request->merge(['username' => \Illuminate\Support\Str::lower(trim((string) $request->input('username')))]);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9._]+$/', Rule::unique('admins', 'username')->ignore($admin->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('admins', 'email')->ignore($admin->id)],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'images' => ['nullable', 'array', 'max:1'],
        ] + array_diff_key($this->imageRules(), ['images' => 1]), $this->imageMessages() + [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'current_password.required_with' => 'Isi kata sandi saat ini untuk mengganti kata sandi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sama.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'email.unique' => 'Email ini sudah dipakai admin lain.',
            'username.unique' => 'Username ini sudah dipakai.',
            'username.regex' => 'Username hanya boleh huruf kecil, angka, titik, atau garis bawah.',
        ]);

        $update = ['name' => $data['name'], 'username' => $data['username'], 'email' => $data['email']];

        if (! empty($data['password'])) {
            $update['password'] = $data['password']; // di-hash otomatis (cast hashed)
        }

        if ($request->has('images_order') || $request->hasFile('images') || $request->has('remove_images')) {
            $update['photo'] = $this->syncImages($request, new PhotoSet($admin->photo), 'photo')['photo'];
        }

        $admin->update($update);

        return back()->with('success', 'Akun Anda berhasil diperbarui.');
    }
}

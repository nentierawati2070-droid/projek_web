<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImages;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Support\PhotoSet;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** "Kelola Admin": daftar akun pengelola, tambah, ubah, hapus. */
class AdminController extends Controller
{
    use HandlesImages;

    public function index()
    {
        return view('admin.admins.index', [
            'items' => Admin::approved()->orderBy('created_at')->orderBy('id')->get(),
            'pending' => Admin::pending()->orderBy('created_at')->get(),
            'mode' => AuthController::registrationMode(),
            'modes' => AuthController::MODES,
            'code' => Settings::get('auth.registration_code', ''),
        ]);
    }

    /** Setujui pendaftar: akun langsung bisa masuk. */
    public function approve(Admin $admin)
    {
        $admin->update(['approved_at' => now()]);

        return back()->with('success', $admin->name . ' disetujui dan sekarang bisa masuk.');
    }

    /** Pengaturan pendaftaran: nonaktif / perlu persetujuan / kode undangan. */
    public function registration(Request $request)
    {
        $data = $request->validate([
            'mode' => ['required', Rule::in(array_keys(AuthController::MODES))],
            'code' => ['nullable', 'string', 'max:60', 'required_if:mode,code'],
        ], ['code.required_if' => 'Isi kode undangan untuk mode ini.']);

        Settings::set('auth.registration', $data['mode']);
        Settings::set('auth.registration_code', filled($data['code'] ?? null) ? trim($data['code']) : null);

        return back()->with('success', 'Pengaturan pendaftaran disimpan.');
    }

    public function create()
    {
        return view('admin.admins.form', ['item' => new Admin()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, null);

        $admin = new Admin([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'approved_at' => now(), // ditambahkan langsung oleh admin = aktif
        ]);
        $admin->photo = $this->photo($request, null);
        $admin->save();

        return redirect()->route('admin.admins.index')->with('success', 'Admin baru berhasil ditambahkan.');
    }

    public function edit(Admin $admin)
    {
        return view('admin.admins.form', ['item' => $admin]);
    }

    public function update(Request $request, Admin $admin)
    {
        $data = $this->validated($request, $admin);

        $update = ['name' => $data['name'], 'username' => $data['username'], 'email' => $data['email']];

        if (! empty($data['password'])) {
            $update['password'] = $data['password'];
        }

        if ($request->has('images_order') || $request->hasFile('images') || $request->has('remove_images')) {
            $update['photo'] = $this->photo($request, $admin);
        }

        $admin->update($update);

        return redirect()->route('admin.admins.index')->with('success', 'Data admin berhasil diperbarui.');
    }

    public function destroy(Request $request, Admin $admin)
    {
        // Hanya admin utama yang boleh menghapus data admin (termasuk menolak pendaftar)
        if (! $request->user()->isMain()) {
            abort_if($request->expectsJson(), 403, 'Hanya admin utama yang bisa menghapus data admin.');

            return back()->with('error', 'Hanya admin utama yang bisa menghapus data admin.');
        }

        if ($admin->isMain()) {
            return back()->with('error', 'Admin utama tidak bisa dihapus.');
        }

        if ($admin->is($request->user())) {
            return back()->with('error', 'Anda tidak bisa menghapus akun yang sedang dipakai.');
        }

        if ($admin->isApproved() && Admin::approved()->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu admin.');
        }

        if ($admin->photo) {
            Storage::disk('public')->delete($admin->photo);
        }

        $admin->delete();

        return redirect()->route('admin.admins.index')->with('success', 'Admin dihapus.');
    }

    private function validated(Request $request, ?Admin $admin): array
    {
        $request->merge(['username' => \Illuminate\Support\Str::lower(trim((string) $request->input('username')))]);

        return $request->validate([
            'name' => 'required|string|max:100',
            'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9._]+$/', Rule::unique('admins', 'username')->ignore($admin?->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('admins', 'email')->ignore($admin?->id)],
            'password' => [$admin ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'images' => ['nullable', 'array', 'max:1'],
        ] + array_diff_key($this->imageRules(), ['images' => 1]), $this->imageMessages() + [
            'password.required' => 'Kata sandi wajib diisi untuk admin baru.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
            'email.unique' => 'Email ini sudah dipakai admin lain.',
            'username.unique' => 'Username ini sudah dipakai.',
            'username.regex' => 'Username hanya boleh huruf kecil, angka, titik, atau garis bawah.',
        ]);
    }

    private function photo(Request $request, ?Admin $admin): ?string
    {
        return $this->syncImages($request, new PhotoSet($admin?->photo), 'photo')['photo'];
    }
}

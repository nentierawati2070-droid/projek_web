<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesImages;
use App\Models\Admin;
use App\Support\PhotoSet;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    use HandlesImages;

    public const MODES = ['off' => 'Nonaktif — tidak ada halaman pendaftaran', 'approval' => 'Perlu persetujuan admin (disarankan)', 'code' => 'Dengan kode undangan — langsung aktif bila kode benar'];

    public static function registrationMode(): string
    {
        $mode = Settings::get('auth.registration', 'approval');

        return array_key_exists($mode, self::MODES) ? $mode : 'approval';
    }

    public function create()
    {
        return view('admin.auth.login', ['registration' => self::registrationMode() !== 'off']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email atau username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $login = Str::lower(trim($data['email']));
        $key = 'admin-login|' . $login . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()
                ->withErrors(['email' => 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($key) . ' detik.'])
                ->onlyInput('email');
        }

        $admin = Admin::whereRaw('LOWER(email) = ?', [$login])->orWhereRaw('LOWER(username) = ?', [$login])->first();

        if (! $admin || ! Hash::check($data['password'], $admin->password)) {
            RateLimiter::hit($key, 60);

            return back()
                ->withErrors(['email' => 'Email/username atau kata sandi tidak sesuai.'])
                ->onlyInput('email');
        }

        if (! $admin->isApproved()) {
            return back()
                ->withErrors(['email' => 'Akun Anda masih menunggu persetujuan admin. Anda bisa masuk setelah disetujui.'])
                ->onlyInput('email');
        }

        RateLimiter::clear($key);
        Auth::login($admin, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect($this->destination($request));
    }

    public function registerForm()
    {
        abort_if(self::registrationMode() === 'off', 404);

        return view('admin.auth.register', ['mode' => self::registrationMode()]);
    }

    public function register(Request $request)
    {
        $mode = self::registrationMode();
        abort_if($mode === 'off', 404);

        $key = 'admin-register|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['name' => 'Terlalu banyak pendaftaran dari jaringan ini. Coba lagi dalam ' . RateLimiter::availableIn($key) . ' detik.'])->withInput();
        }

        // jebakan bot: kolom tersembunyi ini tidak pernah diisi manusia
        if (filled($request->input('website'))) {
            return redirect()->route('admin.login')->with('status', 'Pendaftaran berhasil.');
        }

        $request->merge(['username' => Str::lower(trim((string) $request->input('username')))]);

        $rules = [
            'name' => 'required|string|max:100',
            'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-z0-9._]+$/', 'unique:admins,username'],
            'email' => ['required', 'email', 'max:150', 'unique:admins,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'images' => ['nullable', 'array', 'max:1'],
        ] + array_diff_key($this->imageRules(), ['images' => 1]);

        if ($mode === 'code') {
            $rules['code'] = ['required', 'string'];
        }

        $data = $request->validate($rules, $this->imageMessages() + [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.regex' => 'Username hanya boleh huruf kecil, angka, titik, atau garis bawah.',
            'username.unique' => 'Username ini sudah dipakai. Pilih yang lain.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'email.email' => 'Format email tidak valid.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
            'code.required' => 'Kode undangan wajib diisi.',
        ]);

        $activeNow = false;

        if ($mode === 'code') {
            $expected = (string) Settings::get('auth.registration_code', '');

            if ($expected === '' || ! hash_equals($expected, trim((string) $data['code']))) {
                RateLimiter::hit($key, 600);

                return back()->withErrors(['code' => 'Kode undangan tidak sesuai.'])->withInput($request->except(['password', 'password_confirmation', 'code']));
            }

            $activeNow = true;
        }

        RateLimiter::hit($key, 600);

        $admin = new Admin([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'approved_at' => $activeNow ? now() : null,
        ]);
        $admin->photo = $this->syncImages($request, new PhotoSet(null), 'photo')['photo'];
        $admin->save();

        return redirect()->route('admin.login')->with('status', $activeNow
            ? 'Pendaftaran berhasil. Silakan masuk dengan akun Anda.'
            : 'Pendaftaran berhasil. Akun Anda menunggu persetujuan admin sebelum bisa masuk.');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'Anda sudah keluar.');
    }

    /** Kembali ke halaman admin yang tadi dituju; selain itu selalu dashboard. */
    private function destination(Request $request): string
    {
        $intended = $request->session()->pull('url.intended');
        $dashboard = route('admin.dashboard');

        if (! $intended) {
            return $dashboard;
        }

        $parts = parse_url($intended);
        $path = $parts['path'] ?? '';
        $host = $parts['host'] ?? $request->getHost();

        $isAdminPage = $host === $request->getHost()
            && ($path === '/admin' || str_starts_with($path, '/admin/'))
            && ! str_starts_with($path, '/admin/login');

        return $isAdminPage ? $intended : $dashboard;
    }
}

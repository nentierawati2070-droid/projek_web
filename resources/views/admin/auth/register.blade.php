<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Daftar Admin — {{ site('site.brand_title') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="login-body">
    <div class="pattern"></div>

    <main class="login-card register-card">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark"><i data-lucide="star"></i></span>

            <span>
                <strong>{{ site('site.brand_title') }}</strong>
                <small>Admin Center</small>
            </span>
        </a>

        <div>
            <span class="eyebrow">Pendaftaran</span>

            <h1>Buat akun admin.</h1>

            <p>
                @if($mode === 'code')
                    Masukkan kode undangan dari admin. Akun langsung aktif bila kodenya benar.
                @else
                    Setelah mendaftar, akun Anda perlu disetujui admin sebelum bisa masuk.
                @endif
            </p>
        </div>

        <form method="POST" action="{{ route('admin.register.store') }}" enctype="multipart/form-data" data-ajax>
            @csrf

            {{-- jebakan bot (disembunyikan dari manusia) --}}
            <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">

            <label>
                Nama lengkap

                <input type="text" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name" autofocus>

                @error('name')<small class="field-error">{{ $message }}</small>@enderror
            </label>

            <label>
                Username

                <input type="text" name="username" value="{{ old('username') }}" required minlength="3" maxlength="30" autocomplete="username" autocapitalize="none" pattern="[a-zA-Z0-9._]+" placeholder="contoh: ahmad.fauzan">

                <small class="field-hint">Huruf, angka, titik, atau garis bawah. Bisa dipakai untuk masuk.</small>

                @error('username')<small class="field-error">{{ $message }}</small>@enderror
            </label>

            <label>
                Email

                <input type="email" name="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email">

                @error('email')<small class="field-error">{{ $message }}</small>@enderror
            </label>

            <label>
                Kata sandi

                <span class="input-icon has-reveal">
                    <i data-lucide="lock"></i>

                    <input type="password" name="password" required minlength="8" autocomplete="new-password">

                    <button type="button" class="reveal-btn" data-reveal-password aria-label="Tampilkan kata sandi"><i data-lucide="eye"></i></button>
                </span>

                <small class="field-hint">Minimal 8 karakter.</small>

                @error('password')<small class="field-error">{{ $message }}</small>@enderror
            </label>

            <label>
                Ulangi kata sandi

                <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
            </label>

            @if($mode === 'code')
                <label>
                    Kode undangan

                    <input type="text" name="code" required autocomplete="off">

                    @error('code')<small class="field-error">{{ $message }}</small>@enderror
                </label>
            @endif

            <x-image-upload :item="new \App\Support\PhotoSet(null)" label="Foto profil (opsional)" aspect="1:1" :multiple="false" />

            <button class="btn btn-primary" type="submit">
                Daftar
                <i data-lucide="user-plus"></i>
            </button>
        </form>

        <p class="auth-switch">
            Sudah punya akun?
            <a href="{{ route('admin.login') }}">Masuk</a>
        </p>
    </main>

    <script>
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-reveal-password]');
            if (!btn) return;
            var input = btn.parentElement.querySelector('input');
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    </script>
</body>

</html>

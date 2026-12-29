
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>Login Admin — Islamic School Center</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="login-body">

    <div class="pattern"></div>

    <main class="login-card">

        {{-- Brand --}}
        <a
            class="brand"
            href="{{ route('home') }}"
        >
            <span class="brand-mark"><i data-lucide="star"></i></span>

            <span>
                <strong>Islamic School</strong>
                <small>Admin Center</small>
            </span>
        </a>


        {{-- Header Login --}}
        <div>
            <span class="eyebrow">Area terbatas</span>

            <h1>
                Selamat datang kembali.
            </h1>

            <p>
                Masuk untuk mengelola seluruh konten
                Islamic School Center.
            </p>
        </div>


        {{-- Form Login --}}
        @if(session('status'))
            <div class="alert success" role="status">{{ session('status') }}</div>
        @endif

        <form
            method="POST"
            action="{{ route('admin.login.store') }}"
        >
            @csrf

            {{-- Email / username --}}
            <label>
                Email atau username

                <span class="input-icon">
                    <i data-lucide="mail"></i>

                    <input
                        type="text"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin atau admin@islamicschool.id"
                        autocomplete="username"
                        autocapitalize="none"
                        required
                        autofocus
                    >
                </span>
            </label>


            {{-- Password --}}
            <label>
                Kata sandi

                <span class="input-icon has-reveal">
                    <i data-lucide="lock"></i>

                    <input
                        type="password"
                        name="password"
                        required
                    >

                    <button
                        type="button"
                        class="reveal-btn"
                        data-reveal-password
                        aria-label="Tampilkan kata sandi"
                    >
                        <i data-lucide="eye"></i>
                    </button>
                </span>
            </label>


            {{-- Remember Me --}}
            <label class="check">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                >

                Ingat saya
            </label>


            {{-- Error --}}
            @error('email')
                <p class="field-error">
                    {{ $message }}
                </p>
            @enderror


            {{-- Submit --}}
            <button
                class="btn btn-primary"
                type="submit"
            >
                Masuk ke dashboard

                <i data-lucide="log-in"></i>
            </button>
        </form>


        @if($registration ?? false)
            <p class="auth-switch">
                Belum punya akun?
                <a href="{{ route('admin.register') }}">Daftar di sini</a>
            </p>
        @endif

        {{-- Back to Website --}}
        <a
            class="back-link"
            href="{{ route('home') }}"
        >
            <i data-lucide="arrow-left"></i>
            Kembali ke website
        </a>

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

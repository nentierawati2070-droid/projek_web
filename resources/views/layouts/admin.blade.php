<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta
            name="viewport"
            content="width=device-width, initial-scale=1"
        >

        <title>
            @yield('title', 'Admin') — ISC
        </title>

        @vite([
            'resources/css/app.css',
            'resources/js/app.js'
        ])

        <style>
            /* Untuk muat-ulang penuh (mis. setelah simpan form): Chrome/Edge melakukan cross-fade
               dan sidebar/topbar tetap diam. Klik antar menu sudah tanpa reload (lihat admin-nav.js). */
            @view-transition { navigation: auto; }
            .sidebar { view-transition-name: admin-sidebar; }
            .admin-topbar { view-transition-name: admin-topbar; }
            ::view-transition-group(admin-sidebar),
            ::view-transition-group(admin-topbar) { animation: none; }
            ::view-transition-old(admin-sidebar),
            ::view-transition-new(admin-sidebar),
            ::view-transition-old(admin-topbar),
            ::view-transition-new(admin-topbar) { animation: none; mix-blend-mode: normal; }
            ::view-transition-old(root),
            ::view-transition-new(root) { animation-duration: .12s; }
        </style>
    </head>

    <body class="admin-body">
    <a class="skip-link" href="#konten">Lewati ke konten</a>
        <div class="drawer-backdrop" data-drawer-backdrop hidden></div>

        <aside class="sidebar" id="admin-drawer" data-sidebar aria-label="Menu utama">
            <button type="button" class="drawer-close" data-drawer-close aria-label="Tutup menu">
                <i data-lucide="x"></i>
            </button>

            <a
                class="brand brand-light"
                href="{{ route('admin.dashboard') }}"
            >
                <span class="brand-mark"><i data-lucide="landmark"></i></span>

                <span>
                    <strong>ISC Admin</strong>
                    <small>Content Center</small>
                </span>
            </a>

            <nav aria-label="Menu admin">
                @foreach(\App\Support\AdminMenu::groups() as $group)
                    <div class="nav-section">
                        @if(count(\App\Support\AdminMenu::groups()) > 1)
                            <span class="nav-label">{{ $group['label'] }}</span>
                        @endif

                        @foreach($group['items'] as $menu)
                            @php
                                $menuRoute = $menu['route'] ?? 'admin.' . $menu['key'] . '.index';
                                $menuMatch = $menu['match'] ?? ['admin.' . $menu['key'] . '.*'];
                            @endphp

                            <a class="{{ request()->routeIs(...$menuMatch) ? 'active' : '' }}" href="{{ route($menuRoute) }}" title="{{ $menu['label'] }} — {{ $menu['desc'] }}">
                                <i data-lucide="{{ $menu['icon'] }}"></i>

                                <span class="nav-text">
                                    <strong>{{ $menu['label'] }}</strong>
                                    <small>{{ $menu['desc'] }}</small>
                                </span>

                                @if($menu['key'] === 'admins' && ($pendingCount = \App\Models\Admin::pending()->count()))
                                    <b class="nav-badge" aria-label="{{ $pendingCount }} pendaftar menunggu">{{ $pendingCount }}</b>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>

            <form
                method="POST"
                action="{{ route('admin.logout') }}"
            >
                @csrf

                <button>
                    <i data-lucide="log-out"></i>
                    Keluar
                </button>
            </form>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <button type="button" data-sidebar-toggle aria-label="Buka menu" aria-controls="admin-drawer" aria-expanded="false">
                    <i data-lucide="menu"></i>
                </button>

                <strong class="topbar-title">@yield('title', 'Admin')</strong>

                <div>
                    <small>Masuk sebagai</small>

                    <strong>
                        {{ auth()->user()->name }}
                    </strong>
                </div>

                <a
                    href="{{ route('home') }}"
                    target="_blank"
                >
                    <span class="hide-sm">Lihat website</span>
                    <i data-lucide="external-link"></i>
                    <span class="sr-only show-sm-sr">Lihat website</span>
                </a>

                <a class="topbar-avatar" href="{{ route('admin.akun.edit') }}" title="Akun Saya: {{ auth()->user()->name }}" aria-label="Akun Saya">
                    @if(auth()->user()->photoUrl())<img src="{{ auth()->user()->photoUrl() }}" alt="">@else{{ auth()->user()->initial() }}@endif
                </a>
            </header>

            <main class="admin-content" id="konten">
                @if(session('success'))
                    <div class="alert success">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

        @php
            $unread = \App\Models\Pesan::where('is_read', false)->count();
            $quickAdd = collect(\App\Support\AdminMenu::addItems())->map(fn ($i) => [$i['key'], $i['label'], $i['icon'], $i['desc']])->all();
        @endphp

        <div class="sheet-backdrop" data-sheet-backdrop hidden></div>

        <div class="sheet" data-sheet="add" role="dialog" aria-modal="true" aria-labelledby="sheet-add-title" hidden>
            <header class="sheet-head">
                <h2 id="sheet-add-title">Tambah konten</h2>

                <button type="button" class="crop-icon-btn" data-sheet-close aria-label="Tutup"><i data-lucide="x"></i></button>
            </header>

            <div class="sheet-grid">
                @foreach($quickAdd as [$res, $label, $icon, $desc])
                    <a href="{{ route('admin.' . $res . '.create') }}" data-modal-url="{{ route('admin.' . $res . '.create', ['modal' => 1]) }}">
                        <i data-lucide="{{ $icon }}"></i>
                        <span><strong>{{ $label }}</strong><small>{{ $desc }}</small></span>
                    </a>
                @endforeach
            </div>
        </div>

        <nav class="bottom-nav" aria-label="Menu cepat">
            <a class="bn-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i data-lucide="layout-dashboard"></i><span>Beranda</span>
            </a>

            <a class="bn-item {{ request()->routeIs('admin.pesan.*') ? 'active' : '' }}" href="{{ route('admin.pesan.index') }}">
                <i data-lucide="mail"></i><span>Pesan</span>
                @if($unread)<b class="bn-badge" aria-label="{{ $unread }} pesan belum dibaca">{{ $unread > 9 ? '9+' : $unread }}</b>@endif
            </a>

            <button type="button" class="bn-add" data-sheet-open="add" aria-label="Tambah konten baru">
                <i data-lucide="plus"></i>
            </button>

            <a class="bn-item {{ request()->routeIs('admin.sholat.*') ? 'active' : '' }}" href="{{ route('admin.sholat.edit') }}">
                <i data-lucide="clock"></i><span>Sholat</span>
            </a>

            <button type="button" class="bn-item" data-sidebar-toggle aria-controls="admin-drawer" aria-expanded="false">
                <i data-lucide="menu"></i><span>Menu</span>
            </button>
        </nav>
    </body>
</html>

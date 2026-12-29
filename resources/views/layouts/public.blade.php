<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ site('site.seo_description') }}">
    <title>@yield('title', 'Islamic School Center')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-cream text-ink antialiased">
    <a class="skip-link" href="#konten">Lewati ke konten</a>
    <header class="site-header">
        <div
            class="announcement"
            data-prayer-bar
            data-tz="{{ \App\Support\ServerClock::timezone() }}"
            data-tz-label="{{ \App\Support\ServerClock::label() }}"
            data-server-now="{{ \App\Support\ServerClock::nowMs() }}"
            data-sync-url="{{ route('api.waktu') }}"
            data-date="{{ \App\Support\ServerClock::now()->toDateString() }}"
            data-tomorrow-date="{{ \App\Support\ServerClock::now()->addDay()->toDateString() }}"
            data-times='@json($prayer['times'])'
            data-tomorrow='@json($prayer['tomorrow'])'
            data-labels='@json($prayer['labels'])'
            data-labels-tomorrow='@json($prayer['labelsTomorrow'])'
            data-enabled="{{ $prayer['enabled'] ? '1' : '0' }}"
            data-alert-minutes="{{ $prayer['alertMinutes'] }}"
        >
            <div class="container announce-inner">
                <div class="announce-clock" title="Waktu server ({{ \App\Support\ServerClock::label() }})">
                    <i data-lucide="clock-3"></i>
                    <b data-clock>--:--:--</b>
                    <small data-clock-label>{{ \App\Support\ServerClock::label() }}</small>
                </div>

                <div class="announce-main">
                    <div class="ticker" data-ticker>
                        <div class="ticker-track">
                            @for($copy = 0; $copy < 2; $copy++)
                                <div class="ticker-group" @if($copy) aria-hidden="true" @endif>
                                    {{-- Urutan: pengumuman admin dulu (terbaru di depan), lalu tanggal, lalu acara terdekat --}}
                                    @foreach($pengumuman as $text)
                                        <span class="ticker-item">{{ $text }}</span>
                                    @endforeach

                                    <span class="ticker-item">Hari ini: <span data-today>{{ \App\Support\ServerClock::now()->translatedFormat('l, d F Y') }}</span></span>

                                    @foreach($announcements->take(2) as $announcement)
                                        <span class="ticker-item announce-event">Segera: {{ $announcement['title'] }} — {{ $announcement['at']->translatedFormat('l, d F Y') }}, {{ $announcement['at']->format('H:i') }} {{ \App\Support\ServerClock::label() }} ({{ $announcement['when'] }})</span>
                                    @endforeach
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="announce-alert" data-prayer-alert hidden role="status" aria-live="polite">
                        <i data-lucide="bell-ring"></i>
                        <span data-alert-text></span>
                    </div>
                </div>

                <div class="announce-next" data-prayer-next hidden>
                    <small>Berikutnya</small>
                    <b data-next-text></b>
                </div>
            </div>
        </div>
        <nav class="container nav-shell" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark" aria-hidden="true">@if(site('site.logo'))<img src="{{ Storage::url(site('site.logo')) }}" alt="">@else<i data-lucide="landmark"></i>@endif</span>
                <span><strong>{{ site('site.brand_title') }}</strong><small>{{ site('site.brand_sub') }}</small></span>
            </a>
            <button class="nav-toggle" data-menu-toggle aria-label="Buka menu"><i data-lucide="menu"></i></button>
            <div class="nav-links" data-menu>
                <a class="{{ request()->routeIs('home')?'active':'' }}" href="{{ route('home') }}">Beranda</a>
                <a class="{{ request()->routeIs('about')?'active':'' }}" href="{{ route('about') }}">Tentang</a>
                <a class="{{ request()->routeIs('about-me')?'active':'' }}" href="{{ route('about-me') }}">About Me</a>
                <div class="nav-group"><button>Informasi <i data-lucide="chevron-down"></i></button><div class="nav-dropdown">
                    <a href="{{ route('wawasan.index') }}">Wawasan Keislaman</a><a href="{{ route('artikel.index') }}">Artikel</a><a href="{{ route('berita.index') }}">Berita</a><a href="{{ route('agenda.index') }}">Agenda</a>
                </div></div>
                <a href="{{ route('kegiatan.index') }}">Kegiatan</a><a href="{{ route('galeri.index') }}">Galeri</a>
                <div class="nav-group"><button type="button">FDI <i data-lucide="chevron-down"></i></button><div class="nav-dropdown">
                    <a href="{{ route('eskul.index') }}">Tentang FDI</a><a href="{{ route('fdi.kegiatan.index') }}">Kegiatan FDI</a>
                </div></div>
                <a class="nav-cta" href="{{ route('contact') }}">Hubungi Kami</a>
            </div>
        </nav>
    </header>
    <main id="konten">@yield('content')</main>
    <footer class="footer">
        <div class="container footer-grid">
            <div><a href="{{ route('home') }}" class="brand brand-light"><span class="brand-mark">@if(site('site.logo'))<img src="{{ Storage::url(site('site.logo')) }}" alt="">@else<i data-lucide="landmark"></i>@endif</span><span><strong>{{ site('site.brand_title') }}</strong><small>{{ site('site.brand_sub') }}</small></span></a><p>{{ site('site.footer_text') }}</p>
            @php $social = array_filter(['instagram' => site('site.instagram'), 'youtube' => site('site.youtube'), 'facebook' => site('site.facebook'), 'tiktok' => site('site.tiktok'), 'whatsapp' => site('site.whatsapp') ?: (preg_replace('/\D+/', '', (string) site('contact.whatsapp')) ? 'https://wa.me/' . preg_replace('/\D+/', '', (string) site('contact.whatsapp')) : null)]); @endphp
            @if($social)
                <div class="footer-social">
                    @foreach($social as $name => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" class="social-{{ $name }}" aria-label="{{ ucfirst($name) }}" title="{{ ucfirst($name) }}">
                            @switch($name)
                                @case('instagram')<i data-lucide="instagram"></i>@break
                                @case('youtube')<i data-lucide="youtube"></i>@break
                                @case('facebook')<i data-lucide="facebook"></i>@break
                                @case('tiktok')<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>@break
                                @case('whatsapp')<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21l1.65-4.9A9 9 0 1 1 8 19.35z"/><path d="M9 10c0 3 2 5 5 5l1.5-1.5-2-1-1 .8c-.8-.3-1.6-1.1-1.9-1.9l.8-1-1-2z"/></svg>@break
                            @endswitch
                        </a>
                    @endforeach
                </div>
            @endif</div>
            <div><h3>Jelajahi</h3><a href="{{ route('wawasan.index') }}">Wawasan</a><a href="{{ route('artikel.index') }}">Artikel</a><a href="{{ route('agenda.index') }}">Agenda</a><a href="{{ route('galeri.index') }}">Galeri</a></div>
            <div><h3>Program</h3><a href="{{ route('kegiatan.index') }}">Kegiatan Islam</a><a href="{{ route('eskul.index') }}">Tentang FDI</a><a href="{{ route('fdi.kegiatan.index') }}">Kegiatan FDI</a><a href="{{ route('aplikasi') }}">Aplikasi PRAYTIME</a></div>
            <div><h3>Kontak</h3><p>{{ site('site.footer_hours') }}</p><a href="{{ route('contact') }}">Kirim pesan</a></div>
        </div>
        <div class="container footer-bottom"><span>© {{ date('Y') }} {{ site('site.copyright') }}</span><span>{{ site('site.footer_motto') }}</span></div>
    </footer>
</body>
</html>

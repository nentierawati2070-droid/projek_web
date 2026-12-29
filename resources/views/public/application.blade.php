@extends('layouts.public')

@section('title', 'PRAYTIME — Islamic School Center')

@section('content')
    <section class="app-hero">
        <div class="pattern"></div>

        <div class="container app-grid">
            <div>
                <span class="app-badge">
                    <i data-lucide="sparkles"></i>
                    Aplikasi pendamping ibadah
                </span>

                <h1>
                    {{ $aplikasi?->name ?? 'PRAYTIME' }}
                </h1>

                <h2>
                    {{ $aplikasi?->tagline ?? 'Ibadah tepat waktu, hati lebih tertata.' }}
                </h2>

                <p>
                    {{ $aplikasi?->description ?? 'Dapatkan pengingat waktu salat, agenda ibadah harian, dan inspirasi singkat dalam satu aplikasi yang sederhana.' }}
                </p>

                <div class="hero-actions">
                    @if($aplikasi?->download_url)
                        <a
                            class="btn btn-gold"
                            href="{{ $aplikasi->download_url }}"
                            target="_blank"
                            rel="noopener"
                        >
                            <i data-lucide="download"></i>
                            Download PRAYTIME
                        </a>
                    @else
                        <span class="btn btn-muted">
                            <i data-lucide="clock"></i>
                            Segera tersedia
                        </span>
                    @endif

                    <span class="version">
                        Versi {{ $aplikasi?->version ?? '1.0.0' }}
                    </span>
                </div>

                <div class="feature-list">
                    <span>
                        <i data-lucide="bell-ring"></i>
                        Pengingat salat
                    </span>

                    <span>
                        <i data-lucide="calendar-heart"></i>
                        Agenda ibadah
                    </span>

                    <span>
                        <i data-lucide="shield-check"></i>
                        Ringkas & aman
                    </span>
                </div>
            </div>

            <div class="phone-wrap">
                <div class="phone">
                    <div class="phone-top"></div>

                    <div class="phone-screen" data-prayer-phone>
                        <span class="phone-date" data-phone-date>
                            {{ \App\Support\ServerClock::now()->translatedFormat('l, d F Y') }}
                        </span>

                        <div class="prayer-icon">
                            ☾
                        </div>

                        @php
                            [$nextKey, $nextLabel, $nextTime, $nextTomorrow] = \App\Models\Aplikasi::nextPrayer($prayer);
                            $shown = $nextTomorrow ? $prayer['tomorrow'] : $prayer['times'];
                            $shownLabels = $nextTomorrow ? $prayer['labelsTomorrow'] : $prayer['labels'];
                        @endphp

                        <small data-phone-next-title>
                            Salat berikutnya{{ $nextTomorrow ? ' (besok)' : '' }}
                        </small>

                        <h3 data-phone-next-label>{{ strtoupper($nextLabel) }}</h3>

                        <strong data-phone-next-time>{{ $nextTime }}</strong>

                        <div class="prayer-row">
                            @foreach(['subuh', 'dzuhur', 'maghrib'] as $k)
                                <span>
                                    <span data-phone-label="{{ $k }}">{{ $shownLabels[$k] }}</span><br>
                                    <b data-phone-time="{{ $k }}">{{ $shown[$k] }}</b>
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @php $shots = $aplikasi?->photos ?? []; @endphp

    @if(count($shots))
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Tampilan aplikasi</span>

                        <h2>Tangkapan layar</h2>
                    </div>
                </div>

                <div class="shots" data-lightbox>
                    @foreach($shots as $i => $path)
                        <a class="shot" href="{{ Storage::url($path) }}" data-caption="{{ $aplikasi->captionFor($path) }}" data-lightbox-item aria-label="Buka tangkapan layar {{ $i + 1 }}">
                            <img src="{{ Storage::url($path) }}" alt="Tangkapan layar {{ $aplikasi->name }} {{ $i + 1 }}" loading="lazy">
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

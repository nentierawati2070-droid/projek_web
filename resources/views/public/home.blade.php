@extends('layouts.public')

@section('title', 'Islamic School Center — Ilmu, Iman, Amal')

@section('content')
    <section class="hero">
        <div class="pattern"></div>
        <div class="orb orb-one"></div>
        <div class="orb orb-two"></div>

        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow light">
                    {{ site('home.eyebrow') }}
                </span>

                <h1>
                    {{ site('home.title_1') }}<br>
                    <em>{{ site('home.title_2') }}</em>
                </h1>

                <p>
                    {{ $profil?->tagline ?: 'Mendampingi generasi muda untuk mengenal Islam dengan jernih, mengamalkannya dengan tulus, dan menghadirkan manfaat bagi sesama.' }}
                </p>

                <div class="hero-actions">
                    <a
                        class="btn btn-gold"
                        href="{{ route('wawasan.index') }}"
                    >
                        {{ site('home.cta_primary') }}
                        <i data-lucide="arrow-right"></i>
                    </a>

                    <a
                        class="btn btn-ghost"
                        href="{{ route('about') }}"
                    >
                        <i data-lucide="play"></i>
                        {{ site('home.cta_secondary') }}
                    </a>
                </div>

                <div class="hero-note">
                    <span class="avatar-stack">
                        <b>ع</b>
                        <b>م</b>
                        <b>ن</b>
                    </span>

                    <p>
                        <strong>{{ site('home.note_title') }}</strong><br>
                        {{ site('home.note_text') }}
                    </p>
                </div>
            </div>

            <div
                class="hero-art"
                aria-label="Ilustrasi kubah dan bulan sabit"
            >
                <div class="arch {{ $profil?->hero_image ? 'has-photo' : '' }}" @if($profil?->hero_image) style="--hero-photo: url('{{ Storage::url($profil->hero_image) }}')" @endif>
                    <div class="arch-inner">
                        <span class="crescent">
                            ☾
                        </span>

                        <blockquote>
                            “{{ site('home.quote') }}”
                            <cite>
                                {{ site('home.quote_source') }}
                            </cite>
                        </blockquote>
                    </div>
                </div>

                <div class="floating-card prayer">
                    <i data-lucide="clock-3"></i>

                    <span>
                        <small>
                            {{ site('home.agenda_label') }}
                            @if($upcoming->first())
                                · {{ $upcoming->first()['at']->translatedFormat('d M, H:i') }} {{ \App\Support\ServerClock::label() }}
                            @endif
                        </small>

                        <strong>
                            {{ $upcoming->first()['title'] ?? ($agendas->first()?->title ?? site('home.agenda_empty')) }}
                        </strong>
                    </span>
                </div>

                <div class="floating-card value">
                    <span>
                        {{ site('home.pillar_mark') }}
                    </span>

                    <p>
                        {{ site('home.pillar_label') }}<br>
                        <b>{{ site('home.pillar_text') }}</b>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="quick-section">
        <div class="container quick-grid">
            @foreach([
                ['book-open', site('home.quick_1_title'), site('home.quick_1_text'), route('wawasan.index')],
                ['calendar-days', site('home.quick_2_title'), site('home.quick_2_text'), route('agenda.index')],
                ['users', site('home.quick_3_title'), site('home.quick_3_text'), route('eskul.index')],
                ['smartphone', site('home.quick_4_title'), site('home.quick_4_text'), route('aplikasi')],
            ] as $quick)
                <a
                    href="{{ $quick[3] }}"
                    class="quick-card"
                >
                    <span>
                        <i data-lucide="{{ $quick[0] }}"></i>
                    </span>

                    <div>
                        <h3>
                            {{ $quick[1] }}
                        </h3>

                        <p>
                            {{ $quick[2] }}
                        </p>
                    </div>

                    <i data-lucide="arrow-up-right"></i>
                </a>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">
                        {{ site('home.articles_eyebrow') }}
                    </span>

                    <h2>
                        {{ site('home.articles_title') }}
                    </h2>
                </div>

                <a
                    class="text-link"
                    href="{{ route('artikel.index') }}"
                >
                    Lihat semua artikel
                    <i data-lucide="arrow-right"></i>
                </a>
            </div>

            <div class="card-grid feature-first">
                @forelse($artikels as $item)
                    <x-content-card :item="$item" />
                @empty
                    <p>
                        Konten artikel segera hadir.
                    </p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section section-dark">
        <div class="pattern"></div>

        <div class="container split-feature">
            <div>
                <span class="eyebrow light">
                    {{ site('home.panel_eyebrow') }}
                </span>

                <h2>
                    {{ site('home.panel_title') }}
                </h2>

                <p>
                    {{ site('home.panel_text') }}
                </p>

                <a
                    href="{{ route('kegiatan.index') }}"
                    class="btn btn-gold"
                >
                    {{ site('home.panel_button') }}
                    <i data-lucide="arrow-right"></i>
                </a>
            </div>

            <div class="activity-stack">
                @forelse($upcoming as $item)
                    <a href="{{ $item['url'] }}">
                        <time datetime="{{ $item['at']->toIso8601String() }}">
                            {{ $item['at']->format('d') }}

                            <small>
                                {{ $item['at']->translatedFormat('M') }}
                            </small>
                        </time>

                        <span>
                            <small>
                                {{ $item['label'] }} · {{ $item['at']->translatedFormat('l, d M, H:i') }} {{ \App\Support\ServerClock::label() }}
                            </small>

                            <strong>
                                {{ $item['title'] }}
                            </strong>
                        </span>

                        <em class="when">{{ $item['when'] }}</em>
                    </a>
                @empty
                    <p>
                        Agenda kegiatan sedang disusun.
                    </p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">
                        {{ site('home.news_eyebrow') }}
                    </span>

                    <h2>
                        {{ site('home.news_title') }}
                    </h2>
                </div>

                <a
                    class="text-link"
                    href="{{ route('berita.index') }}"
                >
                    Semua berita
                    <i data-lucide="arrow-right"></i>
                </a>
            </div>

            <div class="card-grid">
                @foreach($beritas as $item)
                    <x-content-card :item="$item" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="section pt-0">
        <div class="container">
            <div class="cta-panel">
                <div class="pattern"></div>

                <div>
                    <span class="eyebrow light">
                        {{ site('home.cta_eyebrow') }}
                    </span>

                    <h2>
                        {{ site('home.cta_title') }}
                    </h2>

                    <p>
                        {{ site('home.cta_text') }}
                    </p>
                </div>

                <a
                    href="{{ route('contact') }}"
                    class="btn btn-cream"
                >
                    {{ site('home.cta_button') }}
                    <i data-lucide="send"></i>
                </a>
            </div>
        </div>
    </section>
@endsection

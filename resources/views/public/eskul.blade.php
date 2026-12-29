@extends('layouts.public')

@section('title', 'Eskul Keislaman — Islamic School Center')

@section('content')
    <x-page-header
        :title="site('page.eskul.title')"
        :description="site('page.eskul.desc')"
    />

    @php    
        $fdiPhotos = $fdi?->photos ?? [];
        $hasAbout = $fdi && ($fdi->headline || $fdi->summary || $fdi->body || $fdi->vision || $fdi->mission || $fdiPhotos);
    @endphp

    @if($hasAbout)
        <section class="section fdi-about">
            <div class="container">
                <div class="fdi-about-grid">
                    <div>
                        <span class="eyebrow">Mengenal FDI</span>

                        @if($fdi->headline)<h2>{{ $fdi->headline }}</h2>@endif

                        @if($fdi->summary)<p class="fdi-summary">{{ $fdi->summary }}</p>@endif

                        @foreach(array_filter(preg_split('/\R{2,}/', trim((string) $fdi->body))) as $paragraph)
                            <p>{!! nl2br(e(trim($paragraph))) !!}</p>
                        @endforeach
                    </div>

                    @if($fdi->vision || $fdi->mission)
                        <aside class="fdi-vm">
                            @if($fdi->vision)
                                <div>
                                    <h3>Visi</h3>
                                    <p>{{ $fdi->vision }}</p>
                                </div>
                            @endif

                            @if($fdi->mission)
                                <div>
                                    <h3>Misi</h3>
                                    <ul class="check-list">
                                        @foreach(array_filter(array_map('trim', preg_split('/\R/', $fdi->mission))) as $point)
                                            <li><i data-lucide="check-circle-2"></i><span>{{ $point }}</span></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </aside>
                    @endif
                </div>

                @if($fdiPhotos)
                    <div class="fdi-photos">
                        @include('public.partials.photo-strip', ['photos' => $fdiPhotos, 'title' => $fdi->headline ?: 'FDI', 'captions' => $fdi->captions])
                    </div>
                @endif
            </div>
        </section>
    @endif

    <section class="section">
        <div class="container">
            <h2 class="fdi-heading">Eskul &amp; program</h2>
        </div>

        <div class="container eskul-grid">
            @forelse($items as $item)
                <article class="eskul-card reveal">
                    <div class="eskul-visual">
                        @if($item->image)
                            <img
                                src="{{ Storage::url($item->image) }}"
                                alt="{{ $item->name }}"
                            >
                        @else
                            <span>
                                الرُّوْحِيَّةُ الإِسْلاَمِيَّةُ
                            </span>

                            <i data-lucide="users-round"></i>
                        @endif
                    </div>

                    <div class="eskul-content">
                        <span class="eyebrow">
                            Komunitas Keislaman
                        </span>

                        <h2>
                            {{ $item->name }}
                        </h2>

                        <p>
                            {{ $item->description }}
                        </p>

                        <dl>
                            <div>
                                <dt>
                                    <i data-lucide="user-check"></i>
                                    Pembina
                                </dt>

                                <dd>
                                    {{ $item->coach ?: '-' }}
                                </dd>
                            </div>

                            <div>
                                <dt>
                                    <i data-lucide="calendar-clock"></i>
                                    Jadwal
                                </dt>

                                <dd>
                                    {{ $item->schedule ?: '-' }}
                                </dd>
                            </div>
                        </dl>

                        @if($item->programs)
                            <h3>
                                Program Kerja
                            </h3>

                            <div class="program-text">
                                {!! nl2br(e($item->programs)) !!}
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <i data-lucide="users"></i>

                    <h2>
                        Profil eskul segera hadir
                    </h2>
                </div>
            @endforelse
        </div>
    </section>

    <section class="section pt-0">
        <div class="container">
            <a class="more-link" href="{{ route('fdi.kegiatan.index') }}">
                <span>
                    <strong>Kegiatan FDI</strong>
                    Lihat jadwal dan dokumentasi kegiatan Forum Dakwah Islam.
                </span>

                <i data-lucide="arrow-right"></i>
            </a>
        </div>
    </section>
@endsection

@extends('layouts.public')

@section('title', 'Tentang — Islamic School Center')

@section('content')
    <x-page-header
        :title="site('page.about.title')"
        :description="site('page.about.desc')"
    />

    @if($profil?->hero_image)
        <section class="section about-photo-section">
            <div class="container">
                @php
                    $aboutPhotos = $profil->photos;
                    $aboutCaptions = $profil->captions;
                @endphp

                <div data-lightbox>
                    <a href="{{ Storage::url($aboutPhotos[0] ?? $profil->hero_image) }}" data-lightbox-item data-caption="{{ $aboutCaptions[$aboutPhotos[0] ?? ''] ?? '' }}" aria-label="Perbesar foto">
                        <img class="about-photo" src="{{ Storage::url($profil->hero_image) }}" alt="{{ $profil->name ?? 'Islamic School Center' }}">
                    </a>

                    @if(count($aboutPhotos) > 1)
                        <div class="article-photos">
                            @foreach(array_slice($aboutPhotos, 1) as $photo)
                                <a href="{{ Storage::url($photo) }}" data-lightbox-item data-caption="{{ $aboutCaptions[$photo] ?? '' }}" aria-label="Perbesar foto {{ $loop->iteration + 1 }}">
                                    <img src="{{ Storage::url($photo) }}" alt="{{ $aboutCaptions[$photo] ?? '' }}" loading="lazy">
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="container prose-layout">
            <aside>
                <span>{{ site('about.est_label') }}</span>
                <strong>{{ site('about.est_year') }}</strong>
                <p>
                    {{ site('about.est_text') }}
                </p>
            </aside>

            <div class="prose-content">
                <span class="eyebrow">Profil</span>

                <h2>
                    {{ $profil?->name ?? 'Islamic School Center' }}
                </h2>

                <p>
                    {!! nl2br(e(
                        $profil?->about ??
                        'Islamic School Center merupakan pusat informasi, pembelajaran, dan kegiatan keislaman di lingkungan sekolah. Kami menghadirkan konten yang sahih, program yang bermakna, serta ruang kolaborasi untuk membangun generasi berilmu dan berakhlak.'
                    )) !!}
                </p>

                <div class="vision-grid">
                    <div>
                        <i data-lucide="telescope"></i>

                        <h3>Visi</h3>

                        <p>
                            {{ $profil?->vision ?? 'Menjadi pusat pembinaan keislaman yang inspiratif, inklusif, dan berdampak.' }}
                        </p>
                    </div>

                    <div>
                        <i data-lucide="route"></i>

                        <h3>Misi</h3>

                        @php
                            $missionLines = array_filter(array_map('trim', preg_split('/\R/', $profil?->mission ?? 'Menguatkan literasi Islam, membiasakan ibadah, dan menumbuhkan kepedulian sosial.')));
                        @endphp

                        <ul class="check-list">
                            @foreach($missionLines as $line)
                                <li><i data-lucide="check-circle-2"></i><span>{{ $line }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

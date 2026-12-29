@extends('layouts.public')

@section('title', $item->title . ' — Islamic School Center')

@section('content')
    <article>
        <header class="article-header">
            <div class="pattern pattern-soft"></div>

            <div class="container article-heading">
                <a
                    href="{{ url()->previous() }}"
                    class="back-link"
                >
                    <i data-lucide="arrow-left"></i>
                    Kembali
                </a>

                <span class="eyebrow">
                    {{ $item->category ?: $section }}
                </span>

                <h1>
                    {{ $item->title }}
                </h1>

                <div class="article-meta">
                    <span>
                        <i data-lucide="calendar"></i>
                        {{
                            optional(
                                $item->event_at
                                    ?? $item->published_at
                                    ?? $item->created_at
                            )->translatedFormat('d F Y')
                        }}
                    </span>

                    @if($item->author)
                        <span>
                            <i data-lucide="user-round"></i>
                            {{ $item->author }}
                        </span>
                    @endif

                    @if($item->location)
                        <span>
                            <i data-lucide="map-pin"></i>
                            {{ $item->location }}
                        </span>
                    @endif
                </div>
            </div>
        </header>

        <div class="container article-wrap">
            @php
                $photos = $item->photos;
                $captions = $item->captions;
            @endphp

            <div data-lightbox>
                @if($photos)
                    <a class="article-cover-link" href="{{ Storage::url($photos[0]) }}" data-lightbox-item data-caption="{{ $captions[$photos[0]] ?? '' }}" aria-label="Perbesar foto utama">
                        <img class="article-cover" src="{{ Storage::url($photos[0]) }}" alt="{{ $item->title }}">
                    </a>
                @else
                    <div class="article-cover fallback">
                        <i data-lucide="sparkles"></i>
                    </div>
                @endif

                @if(count($photos) > 1)
                    <div class="article-photos">
                        @foreach(array_slice($photos, 1) as $photo)
                            <a href="{{ Storage::url($photo) }}" data-lightbox-item data-caption="{{ $captions[$photo] ?? '' }}" aria-label="Perbesar foto {{ $loop->iteration + 1 }}">
                                <img src="{{ Storage::url($photo) }}" alt="{{ $captions[$photo] ?: $item->title . ' — foto ' . ($loop->iteration + 1) }}" loading="lazy">
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="article-body">
                @if($item->excerpt)
                    <p class="lead">
                        {{ $item->excerpt }}
                    </p>
                @endif

                <div>
                    {!! nl2br(e($item->body)) !!}
                </div>

                <div class="article-end">
                    <span>۞</span>

                    <p>
                        Semoga bermanfaat dan menjadi ilmu yang diamalkan.
                    </p>
                </div>
            </div>
        </div>
    </article>
@endsection

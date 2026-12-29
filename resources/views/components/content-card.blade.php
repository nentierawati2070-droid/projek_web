@php
    $name = class_basename($item);

    $routeMap = [
        'Wawasan' => 'wawasan.show',
        'Artikel' => 'artikel.show',
        'Kegiatan' => 'kegiatan.show',
        'Berita' => 'berita.show',
    ];

    $date = $item->event_at
        ?? $item->published_at
        ?? $item->created_at;
@endphp

<article class="content-card reveal">
    <a
        href="{{ route($routeMap[$name], $item) }}"
        class="card-media"
    >
        @if($item->image)
            <img
                src="{{ Storage::url($item->image) }}"
                alt="{{ $item->title }}"
            >
        @else
            <div class="media-fallback">
                <i data-lucide="moon-star"></i>

                <span>
                    {{ $item->category ?: 'Islamic School' }}
                </span>
            </div>
        @endif

        <span class="chip">{{ $item->category ?: $name }}</span>
    </a>

    <div class="card-body">
        <div class="meta">
            <span>
                {{ $item->category ?: $name }}
            </span>

            <time>
                {{ optional($date)->translatedFormat('d M Y') }}
            </time>
        </div>

        <h2>
            <a href="{{ route($routeMap[$name], $item) }}">
                {{ $item->title }}
            </a>
        </h2>

        <p>
            {{ $item->excerpt ?: Str::limit(strip_tags($item->body), 120) }}
        </p>

        <a
            class="text-link"
            href="{{ route($routeMap[$name], $item) }}"
        >
            Baca selengkapnya
            <i data-lucide="arrow-up-right"></i>
        </a>
    </div>
</article>

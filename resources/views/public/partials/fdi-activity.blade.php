@php $tz = \App\Support\ServerClock::label(); @endphp

<article class="fdi-item {{ $isPast ? 'is-past' : '' }}">
    <time datetime="{{ $activity->event_at->toIso8601String() }}">
        <strong>{{ $activity->event_at->format('d') }}</strong>

        <span>{{ $activity->event_at->translatedFormat('M Y') }}</span>
    </time>

    <div class="fdi-body">
        <div class="fdi-tags">
            <span class="status-pill {{ $isPast ? 'draft' : '' }}">{{ $isPast ? 'Selesai' : 'Akan datang' }}</span>

            @if($activity->eskul)
                <span class="fdi-eskul">{{ $activity->eskul->name }}</span>
            @endif
        </div>

        <h3><a href="{{ route('fdi.kegiatan.show', $activity) }}">{{ $activity->title }}</a></h3>

        @if($activity->description)
            <p>{{ \Illuminate\Support\Str::limit($activity->description, 160) }}</p>
        @endif

        <div class="meta">
            <span><i data-lucide="calendar"></i> {{ $activity->event_at->translatedFormat('l, d F Y') }}</span>

            <span><i data-lucide="clock"></i> {{ $activity->event_at->format('H:i') }} {{ $tz }}</span>

            @if($activity->location)
                <span><i data-lucide="map-pin"></i> {{ $activity->location }}</span>
            @endif
        </div>

        <a class="text-link fdi-more" href="{{ route('fdi.kegiatan.show', $activity) }}">
            Lihat detail
            <i data-lucide="arrow-up-right"></i>
        </a>
    </div>

    @if($activity->photos)
        <a class="fdi-thumb" href="{{ route('fdi.kegiatan.show', $activity) }}" tabindex="-1" aria-hidden="true">
            <img src="{{ Storage::url($activity->photos[0]) }}" alt="" loading="lazy">

            @if(count($activity->photos) > 1)
                <span class="album-count"><i data-lucide="images"></i> {{ count($activity->photos) }}</span>
            @endif
        </a>
    @endif
</article>

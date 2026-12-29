{{-- Kumpulan foto yang bisa dibuka & digeser (lightbox). Butuh $photos (array path), $title; opsional $captions (path => teks). --}}
@php $captions = $captions ?? []; @endphp

@if(count($photos))
    <div class="photo-grid" data-lightbox>
        @foreach($photos as $i => $path)
            <figure class="photo-cell">
                <a class="photo-item" href="{{ Storage::url($path) }}" data-lightbox-item data-caption="{{ $captions[$path] ?? '' }}" aria-label="Buka foto {{ $i + 1 }} dari {{ count($photos) }}">
                    <img src="{{ Storage::url($path) }}" alt="{{ ($captions[$path] ?? '') ?: $title . ' — foto ' . ($i + 1) }}" loading="lazy">
                </a>

                @if(!empty($captions[$path]))
                    <figcaption class="photo-cap">{{ $captions[$path] }}</figcaption>
                @endif
            </figure>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <i data-lucide="image-off"></i>

        <h2>Belum ada foto</h2>
    </div>
@endif

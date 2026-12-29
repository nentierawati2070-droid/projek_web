{{-- Deretan foto yang bisa digeser ke samping & dibuka di penampil. Butuh $photos, $title; opsional $captions. --}}
@php $captions = $captions ?? []; @endphp

@if(count($photos))
    <div class="photo-strip" data-lightbox role="list" aria-label="Foto {{ $title }}, geser untuk melihat lainnya">
        @foreach($photos as $i => $path)
            <figure class="strip-cell" role="listitem">
                <a class="strip-photo" href="{{ Storage::url($path) }}" data-lightbox-item data-caption="{{ $captions[$path] ?? '' }}" aria-label="Buka foto {{ $i + 1 }} dari {{ count($photos) }}">
                    <img src="{{ Storage::url($path) }}" alt="{{ ($captions[$path] ?? '') ?: $title . ' — foto ' . ($i + 1) }}" loading="lazy">
                </a>

                @if(!empty($captions[$path]))
                    <figcaption class="photo-cap">{{ $captions[$path] }}</figcaption>
                @endif
            </figure>
        @endforeach
    </div>
@endif

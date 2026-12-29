@extends('layouts.public')

@section('title', 'Galeri — ' . site('site.brand_title'))

@section('content')
    <x-page-header
        :title="site('page.galeri.title')"
        :description="site('page.galeri.desc')"
    />

    <section class="section">
        <div class="container">
            <div class="filter-bar">
                <a class="{{ !request('kategori') ? 'selected' : '' }}" href="{{ route('galeri.index') }}">Semua</a>

                @foreach($categories as $category)
                    <a class="{{ request('kategori') === $category ? 'selected' : '' }}" href="?kategori={{ urlencode($category) }}">{{ $category }}</a>
                @endforeach
            </div>

            <div class="album-grid">
                @forelse($items as $item)
                    @php
                        $photos = $item->photos;
                        $count = count($photos);
                    @endphp

                    <article class="album-card">
                        <a class="album-media" href="{{ route('galeri.show', $item) }}" aria-label="Lihat detail {{ $item->title }}">
                            @if($photos)
                                <img src="{{ Storage::url($photos[0]) }}" alt="{{ $item->title }}" loading="lazy">
                            @else
                                <span class="media-fallback"><i data-lucide="image"></i></span>
                            @endif

                            @if($count > 1)
                                <span class="album-count"><i data-lucide="images"></i> {{ $count }} foto</span>
                            @endif
                        </a>

                        <div class="album-body">
                            <div class="meta">
                                @if($item->category)<span>{{ $item->category }}</span>@endif
                                @if($item->taken_at)<time datetime="{{ $item->taken_at->toDateString() }}">{{ $item->taken_at->translatedFormat('d F Y') }}</time>@endif
                            </div>

                            <h2><a href="{{ route('galeri.show', $item) }}">{{ $item->title }}</a></h2>

                            <a class="text-link" href="{{ route('galeri.show', $item) }}">
                                Lihat detail
                                <i data-lucide="arrow-up-right"></i>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <i data-lucide="images"></i>

                        <h2>Belum ada dokumentasi</h2>

                        <p>Album foto kegiatan akan tampil di sini.</p>
                    </div>
                @endforelse
            </div>

            <div class="pagination">{{ $items->links() }}</div>
        </div>
    </section>
@endsection

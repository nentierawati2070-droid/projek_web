@extends('layouts.public')

@section('title', $title . ' — Islamic School Center')

@section('content')

    @php $pk = \Illuminate\Support\Str::before(request()->route()->getName(), '.'); @endphp

    <x-page-header
        :title="site('page.' . $pk . '.title') ?: $title"
        :description="site('page.' . $pk . '.desc')"
    />

    <section class="section">
        <div class="container">

            {{-- Filter kategori --}}
            @if ($categories->count())
                <div class="filter-bar">

                    <a
                        href="{{ url()->current() }}"
                        class="{{ !request('kategori') ? 'selected' : '' }}"
                    >
                        Semua
                    </a>

                    @foreach ($categories as $category)
                        <a
                            href="?kategori={{ urlencode($category) }}"
                            class="{{ request('kategori') === $category ? 'selected' : '' }}"
                        >
                            {{ $category }}
                        </a>
                    @endforeach

                </div>
            @endif

            {{-- Daftar konten --}}
            <div class="card-grid">

                @forelse ($items as $item)
                    <x-content-card :item="$item" />

                @empty
                    <div class="empty-state">
                        <i data-lucide="book-dashed"></i>

                        <h2>Belum ada konten</h2>

                        <p>
                            Konten pada kategori ini akan segera ditambahkan.
                        </p>
                    </div>
                @endforelse

            </div>

            {{-- Pagination --}}
            <div class="pagination">
                {{ $items->links() }}
            </div>

        </div>
    </section>

@endsection

@extends('layouts.public')

@section('title', 'About Me — Islamic School Center')

@section('content')
    <x-page-header
        :title="site('page.about_me.title')"
        :description="site('page.about_me.desc')"
    />

    <section class="section">
        <div class="container team-grid">
            @forelse($items as $item)
                <article class="team-card reveal">
                    <div class="team-photo">
                        @if($item->image)
                            <img
                                src="{{ Storage::url($item->image) }}"
                                alt="{{ $item->name }}"
                            >
                        @else
                            <i data-lucide="user-round"></i>
                        @endif
                    </div>

                    <div class="team-info">
                        <h3>
                            {{ $item->name }}
                        </h3>

                        @if($item->position)
                            <span class="eyebrow">
                                {{ $item->position }}
                            </span>
                        @endif

                        @if($item->bio)
                            <p>
                                {{ $item->bio }}
                            </p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <i data-lucide="users"></i>

                    <h2>
                        Profil guru & staf segera hadir
                    </h2>
                </div>
            @endforelse
        </div>
    </section>
@endsection

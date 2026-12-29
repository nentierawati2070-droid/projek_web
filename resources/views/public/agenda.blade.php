@extends('layouts.public')

@section('title', 'Agenda — Islamic School Center')

@section('content')
    <x-page-header
        :title="site('page.agenda.title')"
        :description="site('page.agenda.desc')"
    />

    <section class="section">
        <div class="container agenda-list">
            @forelse($items as $item)
                <article class="agenda-row reveal">
                    <time>
                        <strong>
                            {{ $item->start_at->format('d') }}
                        </strong>

                        <span>
                            {{ $item->start_at->translatedFormat('M Y') }}
                        </span>
                    </time>

                    <div>
                        <span class="status-pill">
                            {{ $item->start_at->isFuture() ? 'Akan datang' : 'Selesai' }}
                        </span>

                        <h2>
                            {{ $item->title }}
                        </h2>

                        <p>
                            {{ $item->description }}
                        </p>

                        <div class="meta">
                            <span>
                                <i data-lucide="clock"></i>
                                {{ $item->start_at->format('H:i') }} {{ \App\Support\ServerClock::label() }}
                            </span>

                            <span>
                                <i data-lucide="map-pin"></i>
                                {{ $item->location ?: 'Islamic School Center' }}
                            </span>
                        </div>
                    </div>

                    <i data-lucide="calendar-check"></i>
                </article>
            @empty
                <div class="empty-state">
                    <i data-lucide="calendar-x"></i>

                    <h2>
                        Belum ada agenda
                    </h2>
                </div>
            @endforelse

            <div class="pagination">
                {{ $items->links() }}
            </div>
        </div>
    </section>
@endsection

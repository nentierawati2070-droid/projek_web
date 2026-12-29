@extends('layouts.public')

@section('title', 'Kegiatan FDI — ' . site('site.brand_title'))

@section('content')
    <x-page-header
        :title="site('page.fdi_kegiatan.title')"
        :description="site('page.fdi_kegiatan.desc')"
    />

    <section class="section">
        <div class="container">
            <h2 class="fdi-heading">Akan datang</h2>

            <div class="fdi-list">
                @forelse($upcoming as $activity)
                    @include('public.partials.fdi-activity', ['activity' => $activity, 'isPast' => false])
                @empty
                    <div class="empty-state">
                        <i data-lucide="calendar-x"></i>

                        <h2>Belum ada kegiatan mendatang</h2>

                        <p>Jadwal kegiatan FDI akan tampil di sini setelah ditambahkan.</p>
                    </div>
                @endforelse
            </div>

            @if($past->count())
                <h2 class="fdi-heading">Telah berlangsung</h2>

                <div class="fdi-list is-past">
                    @foreach($past as $activity)
                        @include('public.partials.fdi-activity', ['activity' => $activity, 'isPast' => true])
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection

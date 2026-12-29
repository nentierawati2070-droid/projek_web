@extends('layouts.public')

@section('title', $item->title . ' — Kegiatan FDI')

@section('content')
    @php $tz = \App\Support\ServerClock::label(); @endphp

    <section class="detail-head">
        <div class="container">
            <a class="back-link" href="{{ route('fdi.kegiatan.index') }}">
                <i data-lucide="arrow-left"></i>
                Kembali ke kegiatan FDI
            </a>

            <h1>{{ $item->title }}</h1>

            <div class="meta">
                @if($item->eskul)<span>{{ $item->eskul->name }}</span>@endif

                <span><i data-lucide="calendar"></i> {{ $item->event_at->translatedFormat('l, d F Y') }}</span>

                <span><i data-lucide="clock"></i> {{ $item->event_at->format('H:i') }} {{ $tz }}</span>

                @if($item->location)<span><i data-lucide="map-pin"></i> {{ $item->location }}</span>@endif
            </div>

            @if($item->description)
                <div class="detail-lead">{!! nl2br(e($item->description)) !!}</div>
            @endif
        </div>
    </section>

    @if(count($item->photos))
        <section class="section pt-0">
            <div class="container">
                @include('public.partials.photo-grid', ['photos' => $item->photos, 'title' => $item->title, 'captions' => $item->captions])
            </div>
        </section>
    @endif
@endsection

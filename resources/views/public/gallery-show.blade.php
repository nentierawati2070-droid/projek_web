@extends('layouts.public')

@section('title', $item->title . ' — Galeri')

@section('content')
    <section class="detail-head">
        <div class="container">
            <a class="back-link" href="{{ route('galeri.index') }}">
                <i data-lucide="arrow-left"></i>
                Kembali ke galeri
            </a>

            <h1>{{ $item->title }}</h1>

            <div class="meta">
                @if($item->category)<span>{{ $item->category }}</span>@endif
                @if($item->taken_at)<time datetime="{{ $item->taken_at->toDateString() }}">{{ $item->taken_at->translatedFormat('l, d F Y') }}</time>@endif
                <span>{{ count($item->photos) }} foto</span>
            </div>

            @if($item->description)
                <p class="detail-lead">{{ $item->description }}</p>
            @endif
        </div>
    </section>

    <section class="section pt-0">
        <div class="container">
            @include('public.partials.photo-grid', ['photos' => $item->photos, 'title' => $item->title, 'captions' => $item->captions])
        </div>
    </section>
@endsection

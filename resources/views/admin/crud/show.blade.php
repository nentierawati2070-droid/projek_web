@extends('layouts.admin')

@section('title', 'Detail ' . $title)

@section('content')
    <div class="admin-heading">
        <div>
            <a
                class="back-link"
                href="{{ route('admin.' . $route . '.index') }}"
            >
                <i data-lucide="arrow-left"></i>
                Kembali
            </a>

            <h1>
                {{ $item->title ?? $item->name }}
            </h1>
        </div>

        <a
            class="btn btn-primary"
            href="{{ route('admin.' . $route . '.edit', $item) }}"
        >
            <i data-lucide="pencil"></i>
            Edit
        </a>
    </div>

    <article class="admin-panel detail-panel">
        @if($item->image)
            <img
                src="{{ Storage::url($item->image) }}"
                alt=""
            >
        @endif

        <dl>
            @foreach($fields as $name => $field)
                @if(($field['type'] ?? '') !== 'image')
                    <div>
                        <dt>
                            {{ $field['label'] }}
                        </dt>

                        <dd>
                            @if(($field['type'] ?? '') === 'checkbox')
                                {{ $item->{$name} ? 'Ya' : 'Tidak' }}
                            @elseif(($field['type'] ?? '') === 'select')
                                {{ ($field['options'] ?? [])[$item->{$name}] ?? '-' }}
                            @elseif(($field['type'] ?? '') === 'datetime-local' && $item->{$name})
                                {{ \Illuminate\Support\Carbon::parse($item->{$name})->translatedFormat('l, d F Y · H:i') }} {{ \App\Support\ServerClock::label() }}
                            @else
                                {!! nl2br(e($item->{$name} ?: '-')) !!}
                            @endif
                        </dd>
                    </div>
                @endif
            @endforeach
        </dl>
    </article>
@endsection

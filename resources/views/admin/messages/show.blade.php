@extends('layouts.admin')

@section('title', $pesan->subject)

@section('content')
    <div class="admin-heading">
        <div>
            <a
                class="back-link"
                href="{{ route('admin.pesan.index') }}"
            >
                <i data-lucide="arrow-left"></i>
                Kembali
            </a>

            <h1>
                {{ $pesan->subject }}
            </h1>

            <p>
                Dikirim
                {{ $pesan->created_at->translatedFormat('d F Y, H:i') }}
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('admin.pesan.destroy', $pesan) }}"
            data-confirm="Hapus pesan ini?"
        >
            @csrf
            @method('DELETE')

            <button class="btn btn-danger">
                <i data-lucide="trash-2"></i>
                Hapus
            </button>
        </form>
    </div>

    <article class="admin-panel message-detail">
        <header>
            <span>
                {{ Str::upper(Str::substr($pesan->name, 0, 1)) }}
            </span>

            <div>
                <h2>
                    {{ $pesan->name }}
                </h2>

                <a href="mailto:{{ $pesan->email }}">
                    {{ $pesan->email }}
                </a>

                @if($pesan->phone)
                    <p>
                        {{ $pesan->phone }}
                    </p>
                @endif
            </div>
        </header>

        <div>
            {!! nl2br(e($pesan->message)) !!}
        </div>

        @php $reply = $pesan->replyLinks(auth()->user()->name, site('site.brand_title') . ' ' . site('site.brand_sub')); @endphp

        <div class="reply-box">
            <h3>Balas pesan ini</h3>

            <p>Klik salah satu — alamat penerima, subjek, dan salam pembuka sudah terisi otomatis.</p>

            <div class="reply-actions">
                <a class="btn btn-primary" href="{{ $reply['mailto'] }}">
                    <i data-lucide="mail"></i>
                    Balas lewat email
                </a>

                <a class="btn btn-muted" href="{{ $reply['gmail'] }}" target="_blank" rel="noopener">
                    <i data-lucide="external-link"></i>
                    Buka di Gmail
                </a>

                @if($reply['whatsapp'])
                    <a class="btn btn-muted" href="{{ $reply['whatsapp'] }}" target="_blank" rel="noopener">
                        <i data-lucide="message-circle"></i>
                        Balas via WhatsApp
                    </a>
                @endif
            </div>

            <small class="field-hint">Tidak ada aplikasi email di komputer ini? Pakai “Buka di Gmail”.</small>
        </div>
    </article>
@endsection

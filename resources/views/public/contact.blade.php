@extends('layouts.public')

@section('title', 'Kontak — Islamic School Center')

@section('content')
    <x-page-header
        :title="site('page.contact.title')"
        :description="site('page.contact.desc')"
    />

    <section class="section">
        <div class="container contact-grid">
            <div class="contact-info">
                <span class="eyebrow">
                    Kontak
                </span>

                <h2>
                    {{ site('contact.intro_title') }}
                </h2>

                <p>
                    {{ site('contact.intro_text') }}
                </p>

                <div class="contact-list">
                    <div>
                        <i data-lucide="map-pin"></i>

                        <span>
                            <small>Alamat</small>
                            {{ $profil?->address ?: 'Kompleks Islamic School Center, Indonesia' }}
                        </span>
                    </div>

                    <div>
                        <i data-lucide="phone"></i>

                        <span>
                            <small>Telepon</small>
                            {{ $profil?->phone ?: '+62 812 3456 7890' }}
                        </span>
                    </div>

                    <div>
                        <i data-lucide="mail"></i>

                        <span>
                            <small>Email</small>
                            {{ $profil?->email ?: 'salam@islamicschoolcenter.id' }}
                        </span>
                    </div>
                    <div>
                        <i data-lucide="clock"></i>

                        <span>
                            <small>Jam layanan</small>
                            {{ site('site.footer_hours') }}
                        </span>
                    </div>
                </div>

                @php
                    $waDigits = preg_replace('/\D+/', '', (string) site('contact.whatsapp'));
                    $mapUrl = site('contact.map_url');
                @endphp

                @if($waDigits || $mapUrl)
                    <div class="contact-actions">
                        @if($waDigits)
                            <a class="btn btn-primary" href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener">
                                <i data-lucide="message-circle"></i>
                                Chat WhatsApp
                            </a>
                        @endif

                        @if($mapUrl)
                            <a class="btn btn-muted" href="{{ $mapUrl }}" target="_blank" rel="noopener">
                                <i data-lucide="map"></i>
                                Buka peta
                            </a>
                        @endif
                    </div>
                @endif
            </div>
            <form
                class="contact-form"
                method="POST"
                action="{{ route('contact.store') }}"
            >
                @csrf

                @if(session('success'))
                    <div class="alert success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert error">
                        Mohon periksa kembali data yang Anda isi.
                    </div>
                @endif

                <div class="form-row">
                    <label>
                        Nama lengkap

                        <input
                            name="name"
                            value="{{ old('name') }}"
                            required
                        >
                    </label>

                    <label>
                        Email

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                        >
                    </label>
                </div>

                <div class="form-row">
                    <label>
                        Nomor telepon

                        <input
                            name="phone"
                            value="{{ old('phone') }}"
                        >
                    </label>

                    <label>
                        Subjek

                        <input
                            name="subject"
                            value="{{ old('subject') }}"
                            required
                        >
                    </label>
                </div>

                <label>
                    Pesan

                    <textarea
                        name="message"
                        rows="6"
                        required
                    >{{ old('message') }}</textarea>
                </label>

                <button
                    class="btn btn-primary"
                    type="submit"
                >
                    Kirim pesan
                    <i data-lucide="send"></i>
                </button>
            </form>
        </div>
    </section>
@endsection

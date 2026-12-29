@extends('layouts.admin')

@section('title', 'Pengaturan Situs')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="eyebrow">Pengaturan</span>

            <h1>Pengaturan Situs</h1>

            <p>Ubah teks yang tampil di situs publik. Mengosongkan isian mengembalikan teks bawaan (terlihat sebagai contoh abu-abu).</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @foreach(\App\Support\SiteSettings::GROUPS as $group => $meta)
        @continue(($meta['page'] ?? true) === false)
        <section class="admin-panel setting-block" id="{{ $group }}">
            <div class="panel-head">
                <div>
                    <h2>{{ $meta['label'] }}</h2>

                    <p>{{ $meta['hint'] }}</p>
                </div>
            </div>

            @include('admin.settings._site-group', ['group' => $group, 'profil' => $profil, 'withExtras' => in_array($group, ['beranda', 'situs'], true)])
        </section>
    @endforeach
@endsection

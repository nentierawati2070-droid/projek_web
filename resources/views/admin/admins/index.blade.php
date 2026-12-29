@extends('layouts.admin')

@section('title', 'Kelola Admin')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="eyebrow">Akun</span>

            <h1>Kelola Admin</h1>

            <p>Siapa saja yang bisa masuk ke panel ini. Setiap admin bisa punya foto profil sendiri.</p>
        </div>

        <a class="btn btn-primary" href="{{ route('admin.admins.create') }}">
            <i data-lucide="plus"></i>
            Tambah manual
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @if($pending->count())
        <section class="admin-panel pending-box">
            <div class="panel-head">
                <div>
                    <h2>Menunggu persetujuan ({{ $pending->count() }})</h2>

                    <p>Orang-orang ini sudah mendaftar tetapi belum bisa masuk. Setujui hanya yang Anda kenal.</p>
                </div>
            </div>

            <ul class="row-list admin-list">
                @foreach($pending as $person)
                    <li class="row-item">
                        <span class="avatar" aria-hidden="true">
                            @if($person->photoUrl())<img src="{{ $person->photoUrl() }}" alt="">@else{{ $person->initial() }}@endif
                        </span>

                        <div class="row-main">
                            <strong>{{ $person->name }} <small>&#64;{{ $person->username }}</small></strong>

                            <small>{{ $person->email }} · mendaftar {{ $person->created_at?->diffForHumans() }}</small>
                        </div>

                        <div class="row-actions">
                            <form method="POST" action="{{ route('admin.admins.approve', $person) }}">
                                @csrf
                                @method('PATCH')

                                <button class="btn btn-primary" type="submit"><i data-lucide="check"></i> Setujui</button>
                            </form>

                            @if(auth()->user()->isMain())
                                <form method="POST" action="{{ route('admin.admins.destroy', $person) }}" data-confirm="Tolak pendaftaran {{ $person->name }}? Datanya akan dihapus.">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger" type="submit"><i data-lucide="x"></i> Tolak</button>
                                </form>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @unless(auth()->user()->isMain())
        <p class="where-note">
            <i data-lucide="shield-check"></i>
            <span>Hanya <strong>admin utama</strong> yang bisa menghapus data admin. Anda tetap bisa menyetujui pendaftar dan mengubah akun Anda sendiri.</span>
        </p>
    @endunless

    <section class="admin-panel">
        <div class="panel-head">
            <div>
                <h2>Pendaftaran admin</h2>

                <p>Atur apakah orang bisa mendaftar sendiri lewat halaman pendaftaran.</p>
            </div>
        </div>

        <form class="reg-form" method="POST" action="{{ route('admin.admins.registration') }}">
            @csrf
            @method('PUT')

            <label>
                Mode pendaftaran

                <select name="mode" data-reg-mode>
                    @foreach($modes as $key => $label)
                        <option value="{{ $key }}" @selected(old('mode', $mode) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <label data-reg-code @if(old('mode', $mode) !== 'code') hidden @endif>
                Kode undangan

                <input type="text" name="code" value="{{ old('code', $code) }}" maxlength="60" placeholder="Contoh: ISC-2026-gabung">

                <small class="field-hint">Bagikan kode ini hanya kepada orang yang boleh menjadi admin.</small>

                @error('code')<small class="field-error">{{ $message }}</small>@enderror
            </label>

            @if($mode !== 'off')
                <div class="reg-link">
                    <span>Alamat halaman pendaftaran:</span>

                    <code>{{ route('admin.register') }}</code>

                    <button type="button" class="btn btn-muted" data-copy="{{ route('admin.register') }}"><i data-lucide="copy"></i> Salin</button>
                </div>
            @endif

            <div class="form-actions">
                <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Simpan</button>
            </div>
        </form>
    </section>

    <section class="admin-panel">
        <ul class="row-list admin-list">
            @foreach($items as $admin)
                <li class="row-item">
                    <span class="avatar" aria-hidden="true">
                        @if($admin->photoUrl())<img src="{{ $admin->photoUrl() }}" alt="">@else{{ $admin->initial() }}@endif
                    </span>

                    <div class="row-main">
                        <strong>
                            {{ $admin->name }}
                            @if($admin->isMain())<em class="badge-main">Admin utama</em>@endif
                            @if($admin->is(auth()->user()))<em class="badge-you">Anda</em>@endif
                        </strong>

                        <small>{{ $admin->email }} · bergabung {{ $admin->created_at?->translatedFormat('d M Y') ?? '—' }}</small>
                    </div>

                    <div class="row-actions">
                        <a class="icon-btn" href="{{ $admin->is(auth()->user()) ? route('admin.akun.edit') : route('admin.admins.edit', $admin) }}" aria-label="Ubah {{ $admin->name }}">
                            <i data-lucide="pencil"></i>
                        </a>

                        @if(auth()->user()->isMain() && ! $admin->is(auth()->user()) && ! $admin->isMain())
                            <form method="POST" action="{{ route('admin.admins.destroy', $admin) }}" data-confirm="Hapus admin {{ $admin->name }}? Akun ini tidak bisa masuk lagi.">
                                @csrf
                                @method('DELETE')

                                <button class="icon-btn is-danger" type="submit" aria-label="Hapus {{ $admin->name }}">
                                    <i data-lucide="trash-2"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
@endsection

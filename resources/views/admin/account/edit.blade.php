@extends('layouts.admin')

@section('title', 'Akun Saya')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="eyebrow">Akun</span>

            <h1>Akun Saya</h1>

            <p>Nama dan foto Anda tampil di dashboard dan bilah atas panel admin.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    <section class="admin-panel account-card">
        <span class="avatar avatar-lg" aria-hidden="true">
            @if($admin->photoUrl())<img src="{{ $admin->photoUrl() }}" alt="">@else{{ $admin->initial() }}@endif
        </span>

        <div>
            <strong>{{ $admin->name }}</strong>

            <small>{{ $admin->email }}</small>
        </div>
    </section>

    <form class="admin-form admin-panel" method="POST" enctype="multipart/form-data" action="{{ route('admin.akun.update') }}" data-ajax>
        @csrf
        @method('PUT')

        <div class="form-grid">
            <label>
                Nama

                <input name="name" value="{{ old('name', $admin->name) }}" required maxlength="100" autocomplete="name">
            </label>

            <label>
                Username

                <input name="username" value="{{ old('username', $admin->username) }}" required minlength="3" maxlength="30" autocapitalize="none" pattern="[a-zA-Z0-9._]+" autocomplete="username">

                <small class="field-hint">Huruf kecil, angka, titik, atau garis bawah. Bisa dipakai untuk masuk.</small>
            </label>

            <label>
                Email (untuk masuk)

                <input type="email" name="email" value="{{ old('email', $admin->email) }}" required maxlength="150" autocomplete="email">
            </label>

            <x-image-upload :item="new \App\Support\PhotoSet($admin->photo)" label="Foto profil" aspect="1:1" :multiple="false" />

            <div class="full form-section">
                <h2>Ganti kata sandi</h2>

                <p>Kosongkan bagian ini bila tidak ingin mengganti kata sandi.</p>
            </div>

            <label class="full">
                Kata sandi saat ini

                <input type="password" name="current_password" autocomplete="current-password">
            </label>

            <label>
                Kata sandi baru

                <input type="password" name="password" minlength="8" autocomplete="new-password">

                <small class="field-hint">Minimal 8 karakter.</small>
            </label>

            <label>
                Ulangi kata sandi baru

                <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password">
            </label>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">
                <i data-lucide="save"></i>
                Simpan
            </button>
        </div>
    </form>
@endsection

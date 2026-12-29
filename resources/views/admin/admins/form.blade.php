@extends('layouts.admin')

@section('title', $item->exists ? 'Ubah Admin' : 'Tambah Admin')

@section('content')
    <div class="admin-heading">
        <div>
            <a class="back-link" href="{{ route('admin.admins.index') }}">
                <i data-lucide="arrow-left"></i>
                Kembali
            </a>

            <h1>{{ $item->exists ? 'Ubah admin' : 'Tambah admin' }}</h1>

            <p>{{ $item->exists ? 'Kosongkan kata sandi bila tidak ingin menggantinya.' : 'Admin baru bisa langsung masuk dengan email dan kata sandi ini.' }}</p>
        </div>
    </div>

    <form class="admin-form admin-panel" method="POST" enctype="multipart/form-data" data-ajax
          action="{{ $item->exists ? route('admin.admins.update', $item) : route('admin.admins.store') }}">
        @csrf
        @if($item->exists)@method('PUT')@endif

        <div class="form-grid">
            <label>
                Nama <b>*</b>

                <input name="name" value="{{ old('name', $item->name) }}" required maxlength="100">
            </label>

            <label>
                Username <b>*</b>

                <input name="username" value="{{ old('username', $item->username) }}" required minlength="3" maxlength="30" autocapitalize="none" pattern="[a-zA-Z0-9._]+">
            </label>

            <label>
                Email <b>*</b>

                <input type="email" name="email" value="{{ old('email', $item->email) }}" required maxlength="150">
            </label>

            <label>
                Kata sandi {!! $item->exists ? '' : '<b>*</b>' !!}

                <input type="password" name="password" minlength="8" {{ $item->exists ? '' : 'required' }} autocomplete="new-password">

                <small class="field-hint">Minimal 8 karakter.</small>
            </label>

            <label>
                Ulangi kata sandi

                <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password">
            </label>

            <x-image-upload :item="new \App\Support\PhotoSet($item->photo)" label="Foto profil (opsional, tampil profesional di dashboard)" aspect="1:1" :multiple="false" />
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">
                <i data-lucide="save"></i>
                Simpan
            </button>
        </div>
    </form>
@endsection

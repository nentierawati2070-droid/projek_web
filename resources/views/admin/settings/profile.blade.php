@extends('layouts.admin')

@section('title', 'Profil Sekolah')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="eyebrow">Pengaturan</span>

            <h1>Profil Islamic School Center</h1>

            <p>
                Informasi ini digunakan pada halaman publik.
            </p>
        </div>
    </div>

    <form
        class="admin-form admin-panel"
        method="POST"
        enctype="multipart/form-data"
        action="{{ route('admin.profil.update') }}"
    >
        @csrf
        @method('PUT')

        <div class="form-grid">
            <label>
                Nama lembaga

                <input
                    name="name"
                    value="{{ old('name', $profil->name) }}"
                    required
                >
            </label>

            <label class="full">
                Tagline (paragraf di hero beranda)

                <textarea
                    name="tagline"
                    rows="3"
                    maxlength="255"
                    placeholder="Contoh: Mendampingi generasi muda mengenal Islam dengan jernih, mengamalkannya dengan tulus, dan memberi manfaat bagi sesama."
                    data-preview-target="#tagline-preview-profil"
                >{{ old('tagline', $profil->tagline) }}</textarea>

                <small class="field-hint">Minimal 30 karakter. Kosongkan untuk memakai kalimat bawaan di beranda.</small>

                @error('tagline')
                    <small class="field-error">{{ $message }}</small>
                @enderror

                <p class="tagline-preview" id="tagline-preview-profil" aria-live="polite"></p>
            </label>

            <label class="full">
                Tentang

                <textarea
                    name="about"
                    rows="7"
                >{{ old('about', $profil->about) }}</textarea>
            </label>

            <label class="full">
                Visi

                <textarea
                    name="vision"
                    rows="4"
                >{{ old('vision', $profil->vision) }}</textarea>
            </label>

            <label class="full">
                Misi

                <textarea
                    name="mission"
                    rows="6"
                >{{ old('mission', $profil->mission) }}</textarea>
            </label>

            <p class="full form-note">
                Alamat, telepon, email, dan WhatsApp sekarang diatur di menu
                <a href="{{ route('admin.kontak.edit') }}">Hubungi Kami</a>.
            </p>

            <x-image-upload :item="$profil" label="Foto profil / hero (boleh lebih dari satu)" aspect="16:9" />
        </div>

        <div class="form-actions">
            <button class="btn btn-primary">
                <i data-lucide="save"></i>
                Simpan profil
            </button>
        </div>
    </form>
@endsection

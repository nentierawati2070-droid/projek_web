@extends('layouts.admin')

@section('title', 'Aplikasi PRAYTIME')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="eyebrow">Pengaturan</span>

            <h1>Aplikasi PRAYTIME</h1>

            <p>
                Atur informasi promosi dan tautan unduhan aplikasi.
            </p>
        </div>
    </div>

    <form
        class="admin-form admin-panel"
        method="POST"
        enctype="multipart/form-data"
        action="{{ route('admin.aplikasi.update') }}"
    >
        @csrf
        @method('PUT')

        <div class="form-grid">
            <label>
                Nama aplikasi

                <input
                    name="name"
                    value="{{ old('name', $aplikasi->name) }}"
                    required
                >
            </label>

            <label>
                Versi

                <input
                    name="version"
                    value="{{ old('version', $aplikasi->version) }}"
                >
            </label>

            <label class="full">
                Tagline

                <input
                    name="tagline"
                    value="{{ old('tagline', $aplikasi->tagline) }}"
                >
            </label>

            <label class="full">
                Deskripsi

                <textarea
                    name="description"
                    rows="7"
                >{{ old('description', $aplikasi->description) }}</textarea>
            </label>

            <label class="full">
                URL download

                <input
                    type="url"
                    name="download_url"
                    value="{{ old('download_url', $aplikasi->download_url) }}"
                >
            </label>

            <x-image-upload :item="$aplikasi" label="Gambar aplikasi (boleh lebih dari satu)" aspect="9:16" />

            <label class="toggle-field full">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', $aplikasi->is_active))
                >

                <span></span>

                <div>
                    <strong>Aplikasi aktif</strong>

                    <small>
                        Tampilkan halaman promosi PRAYTIME.
                    </small>
                </div>
            </label>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary">
                <i data-lucide="save"></i>
                Simpan pengaturan
            </button>
        </div>
    </form>
@endsection

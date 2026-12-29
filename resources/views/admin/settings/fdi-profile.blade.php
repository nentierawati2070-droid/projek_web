@extends('layouts.admin')

@section('title', 'Tentang FDI')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="eyebrow">Halaman publik</span>

            <h1>Tentang FDI</h1>

            <p>Ceritakan Forum Dakwah Islam: siapa kita, apa tujuannya, dan kegiatannya. Tampil di halaman <strong>FDI → Tentang FDI</strong>.</p>
        </div>

        <a class="btn btn-primary" href="{{ route('eskul.index') }}" target="_blank" rel="noopener">
            <i data-lucide="external-link"></i>
            Lihat halaman
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    <form class="admin-form admin-panel" method="POST" enctype="multipart/form-data" action="{{ route('admin.fdi-profil.update') }}" data-ajax>
        @csrf
        @method('PUT')

        <div class="form-grid">
            <label class="full">
                Judul

                <input name="headline" value="{{ old('headline', $fdi->headline) }}" maxlength="200" placeholder="Forum Dakwah Islam (FDI)">
            </label>

            <label class="full">
                Ringkasan (kalimat pembuka)

                <textarea name="summary" rows="2" maxlength="600">{{ old('summary', $fdi->summary) }}</textarea>

                <small class="field-hint">Satu atau dua kalimat yang tampil besar di bagian atas.</small>
            </label>

            <label class="full">
                Cerita tentang FDI

                <textarea name="body" rows="10">{{ old('body', $fdi->body) }}</textarea>

                <small class="field-hint">Pisahkan paragraf dengan satu baris kosong.</small>
            </label>

            <label class="full">
                Visi

                <textarea name="vision" rows="3">{{ old('vision', $fdi->vision) }}</textarea>
            </label>

            <label class="full">
                Misi

                <textarea name="mission" rows="5">{{ old('mission', $fdi->mission) }}</textarea>

                <small class="field-hint">Satu poin per baris.</small>
            </label>

            <x-image-upload :item="$fdi" label="Foto FDI (bisa digeser di halaman publik)" aspect="16:9" />
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">
                <i data-lucide="save"></i>
                Simpan
            </button>
        </div>
    </form>
@endsection

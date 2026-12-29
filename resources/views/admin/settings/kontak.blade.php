@extends('layouts.admin')

@section('title', 'Hubungi Kami')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="eyebrow">Halaman publik</span>

            <h1>Hubungi Kami</h1>

            <p>Informasi yang tampil di halaman <strong>Kontak</strong> dan footer. Pesan dari pengunjung masuk ke menu <strong>Pesan Kontak</strong>.</p>
        </div>

        <a class="btn btn-primary" href="{{ route('contact') }}" target="_blank" rel="noopener">
            <i data-lucide="external-link"></i>
            Lihat halaman
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    <form class="admin-form admin-panel" method="POST" action="{{ route('admin.kontak.update') }}" data-ajax>
        @csrf
        @method('PUT')

        <div class="form-grid">
            <label class="full">
                Alamat

                <textarea name="profil_address" rows="3" maxlength="500" placeholder="Jl. Contoh No. 1, Kota, Provinsi">{{ old('profil_address', $profil->address) }}</textarea>
            </label>

            <label>
                Telepon

                <input name="profil_phone" value="{{ old('profil_phone', $profil->phone) }}" maxlength="50" placeholder="+62 812 3456 7890">
            </label>

            <label>
                Email

                <input type="email" name="profil_email" value="{{ old('profil_email', $profil->email) }}" maxlength="150" placeholder="salam@sekolah.id">
            </label>

            @foreach(\App\Support\SiteSettings::forGroup('kontak') as $key => $def)
                @php $field = \App\Support\SiteSettings::field($key); @endphp

                <label class="{{ $def['type'] === 'textarea' ? 'full' : '' }}">
                    {{ $def['label'] }}

                    @if($def['type'] === 'textarea')
                        <textarea name="{{ $field }}" rows="3" maxlength="{{ $def['max'] }}" placeholder="{{ $def['default'] }}">{{ old($field, \App\Support\Settings::get($key)) }}</textarea>
                    @else
                        <input type="{{ $def['type'] === 'url' ? 'url' : 'text' }}" name="{{ $field }}" maxlength="{{ $def['max'] }}" value="{{ old($field, \App\Support\Settings::get($key)) }}" placeholder="{{ $def['default'] }}">
                    @endif

                    @if($def['help'])
                        <small class="field-hint">{{ $def['help'] }}</small>
                    @endif

                    @error($field)
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </label>
            @endforeach
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">
                <i data-lucide="save"></i>
                Simpan
            </button>
        </div>
    </form>
@endsection

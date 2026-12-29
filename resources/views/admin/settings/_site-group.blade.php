{{-- Form satu kelompok pengaturan situs. $group wajib; $only = daftar kunci yang ditampilkan (opsional); $withExtras = tagline + foto hero --}}
@php
    $defs = \App\Support\SiteSettings::forGroup($group);
    if (!empty($only)) {
        $defs = array_intersect_key($defs, array_flip($only));
    }
    $withExtras = $withExtras ?? false;
@endphp

<form
    method="POST"
    action="{{ route('admin.pengaturan.update', $group) }}"
    class="admin-form site-form"
    data-ajax
    data-site-group="{{ $group }}"
>
    @csrf
    @method('PUT')

    <div class="form-grid">
        @if($withExtras && $group === 'beranda')
            <label class="full">
                Tagline (paragraf di bawah judul beranda)

                <textarea
                    name="profil_tagline"
                    rows="3"
                    maxlength="255"
                    placeholder="Contoh: Mendampingi generasi muda mengenal Islam dengan jernih, mengamalkannya dengan tulus, dan memberi manfaat bagi sesama."
                    data-preview-target="#tagline-preview-{{ $group }}"
                >{{ old('profil_tagline', $profil->tagline ?? '') }}</textarea>

                <small class="field-hint">Minimal 30 karakter. Kosongkan untuk memakai kalimat bawaan.</small>

                <p class="tagline-preview" id="tagline-preview-{{ $group }}" aria-live="polite"></p>
            </label>
        @endif

        @foreach($defs as $key => $def)
            @php $field = \App\Support\SiteSettings::field($key); @endphp

            <label class="{{ $def['type'] === 'textarea' ? 'full' : '' }}">
                {{ $def['label'] }}

                @if($def['type'] === 'textarea')
                    <textarea name="{{ $field }}" rows="3" maxlength="{{ $def['max'] }}" placeholder="{{ $def['default'] }}">{{ old($field, \App\Support\Settings::get($key)) }}</textarea>
                @else
                    <input
                        type="{{ $def['type'] === 'url' ? 'url' : 'text' }}"
                        name="{{ $field }}"
                        maxlength="{{ $def['max'] }}"
                        value="{{ old($field, \App\Support\Settings::get($key)) }}"
                        placeholder="{{ $def['default'] }}"
                    >
                @endif

                @if($def['help'])
                    <small class="field-hint">{{ $def['help'] }}</small>
                @endif

                @error($field)
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </label>
        @endforeach

        @if($withExtras && $group === 'beranda')
            <x-image-upload :item="$profil" label="Foto hero beranda (opsional)" aspect="16:9" />
        @endif

        @if($withExtras && $group === 'situs')
            <x-image-upload :item="new \App\Support\PhotoSet(\App\Support\Settings::get('site.logo'))" label="Logo situs (opsional)" aspect="1:1" :multiple="false" />
        @endif
    </div>

    <div class="form-actions">
        <button class="btn btn-primary" type="submit">
            <i data-lucide="save"></i>
            Simpan
        </button>
    </div>
</form>

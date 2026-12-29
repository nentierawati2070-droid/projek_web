@props([
    'item' => null,
    'label' => 'Foto',
    'required' => false,
    // rasio crop bawaan: "16:9", "4:3", "3:4", "9:16", "1:1", atau "free"
    'aspect' => '16:9',
    'multiple' => true,
])

@php
    $photos = ($item && $item->exists) ? $item->photos : [];
    $captions = ($item && $item->exists && isset($item->image_captions) && is_array($item->image_captions)) ? $item->image_captions : [];
    $existing = collect($photos)->map(fn ($path) => ['path' => $path, 'url' => Storage::url($path), 'caption' => $captions[$path] ?? ''])->values();
@endphp

<div
    class="full upload-field"
    data-upload-field
    data-aspect="{{ $aspect }}"
    data-multiple="{{ $multiple ? '1' : '0' }}"
    data-existing="{{ $existing->toJson(JSON_UNESCAPED_SLASHES) }}"
>
    <span class="upload-title">
        {{ $label }}
        @if($required)
            <b>*</b>
        @endif
        @if($multiple)
            <span class="upload-hint">· rasio {{ $aspect === 'free' ? 'bebas' : $aspect }}, bisa diganti saat crop</span>
        @endif
    </span>

    <ul class="upload-list" data-upload-list aria-label="Daftar foto, seret untuk mengubah urutan"></ul>

    <label class="upload-drop" data-upload-drop>
        <input
            type="file"
            name="images[]"
            multiple
            accept="image/jpeg,image/png,image/webp"
            data-upload-input
        >

        <i data-lucide="image-plus"></i>
        <span>{{ $multiple ? 'Pilih atau seret foto ke sini — JPG, PNG, atau WebP. Setiap foto bisa dipotong sebelum disimpan.' : 'Pilih foto — JPG, PNG, atau WebP.' }}</span>
    </label>

    <small class="upload-hint" data-upload-help>
        @if($multiple)
            Foto pertama menjadi sampul. Seret untuk mengubah urutan. Isi kolom "Keterangan" bila foto perlu penjelasan.
            Maks. 20 foto, 3 MB per foto.
        @else
            Satu foto, dipotong sebelum disimpan. Memilih foto baru menggantikan yang lama.
        @endif
    </small>

    @foreach(array_unique(array_merge($errors->get('images'), $errors->get('images.*'))) as $message)
        <small class="field-error">{{ $message }}</small>
    @endforeach
</div>

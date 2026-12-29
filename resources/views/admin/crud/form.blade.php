@extends('layouts.admin')

@section('title', ($item->exists ? 'Edit ' : 'Tambah ') . $title)

@section('content')
    <div class="admin-heading">
        <div>
            <a
                class="back-link"
                href="{{ route('admin.' . $route . '.index') }}"
            >
                <i data-lucide="arrow-left"></i>
                Kembali
            </a>

            <h1>
                {{ $item->exists ? 'Edit' : 'Tambah' }} {{ $title }}
            </h1>

            <p>
                Lengkapi informasi dan simpan perubahan.
            </p>
            @php $menuInfo = \App\Support\AdminMenu::find($route); @endphp

            @if(!empty($menuInfo['where']))
                <p class="where-note">
                    <i data-lucide="eye"></i>
                    <span><strong>Tampil di:</strong> {{ $menuInfo['where'] }}</span>

                    @if(!empty($menuInfo['public']))
                        <a href="{{ route($menuInfo['public']) }}" target="_blank" rel="noopener">Lihat di situs</a>
                    @endif
                </p>
            @endif

        </div>
    </div>

    <form
        class="admin-form admin-panel"
        method="POST"
        enctype="multipart/form-data"
        action="{{ $item->exists
            ? route('admin.' . $route . '.update', $item)
            : route('admin.' . $route . '.store') }}"
    >
        @csrf

        @if($item->exists)
            @method('PUT')
        @endif

        <div class="form-grid">
            @include('admin.crud._fields', ['fields' => $fields, 'item' => $item])
        </div>

        <div class="form-actions">
            <a
                class="btn btn-muted"
                href="{{ route('admin.' . $route . '.index') }}"
            >
                Batal
            </a>

            <button
                class="btn btn-primary"
                type="submit"
            >
                <i data-lucide="save"></i>
                Simpan perubahan
            </button>
        </div>
    </form>
@endsection

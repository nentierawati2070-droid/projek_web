{{-- Fragmen form untuk modal dashboard (tanpa layout). Dikirim lewat AJAX oleh ajax-form.js --}}
<form
    class="modal-form"
    method="POST"
    enctype="multipart/form-data"
    data-ajax
    action="{{ $item->exists ? route('admin.' . $route . '.update', $item) : route('admin.' . $route . '.store') }}"
>
    @csrf

    @if($item->exists)
        @method('PUT')
    @endif

    <header class="modal-head">
        <h2 id="dash-modal-title">{{ $item->exists ? 'Edit' : 'Tambah' }} {{ $title }}</h2>

        <button type="button" class="crop-icon-btn" data-modal-close aria-label="Tutup">
            <i data-lucide="x"></i>
        </button>
    </header>

    <div class="modal-body">
        <div class="form-grid">
            @include('admin.crud._fields', ['fields' => $fields, 'item' => $item])
        </div>
    </div>

    <footer class="modal-foot">
        <a class="text-link" href="{{ $item->exists ? route('admin.' . $route . '.edit', $item) : route('admin.' . $route . '.create') }}">Buka halaman penuh</a>

        <span class="crop-spacer"></span>

        <button type="button" class="btn btn-muted" data-modal-close>Batal</button>

        <button type="submit" class="btn btn-primary">
            <i data-lucide="save"></i>
            Simpan
        </button>
    </footer>
</form>

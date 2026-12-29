@extends('layouts.admin')

@section('title', $title)

@section('content')
    <div class="admin-heading">
        <div>
            <span class="eyebrow">Kelola Konten</span>

            <h1>{{ $title }}</h1>

            <p>
                {{ \App\Support\AdminMenu::find($route)['desc'] ?? 'Tambah, perbarui, lihat, atau hapus data.' }}. Tambah, ubah, atau hapus di sini.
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

        <a
            class="btn btn-primary"
            href="{{ route('admin.' . $route . '.create') }}"
        >
            <i data-lucide="plus"></i>
            Tambah baru
        </a>
    </div>

    @php
        $publishedCount = $items->getCollection()->filter(fn ($i) => ($i->is_published ?? $i->is_active))->count();
        $draftCount = $items->getCollection()->count() - $publishedCount;
    @endphp

    <div class="stats-grid mini-stats">
        <div class="stat-card">
            <span><i data-lucide="layers"></i></span>
            <strong>{{ $items->total() }}</strong>
            <p>Total {{ $title }}</p>
        </div>

        <div class="stat-card">
            <span><i data-lucide="badge-check"></i></span>
            <strong>{{ $publishedCount }}</strong>
            <p>Terbit di halaman ini</p>
        </div>

        <div class="stat-card accent">
            <span><i data-lucide="file-pen-line"></i></span>
            <strong>{{ $draftCount }}</strong>
            <p>Draf di halaman ini</p>
        </div>
    </div>

    <div class="admin-panel table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Konten</th>
                    <th>Status</th>
                    <th>Diperbarui</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td class="cell-title">
                            <div class="table-title">
                                @if($item->image)
                                    <img
                                        src="{{ Storage::url($item->image) }}"
                                        alt=""
                                    >
                                @else
                                    <span>
                                        <i data-lucide="file-text"></i>
                                    </span>
                                @endif

                                <div>
                                    <strong>
                                        {{ \Illuminate\Support\Str::limit($item->title ?? $item->name ?? $item->text, 90) }}
                                    </strong>

                                    <small>
                                        @php
                                            $when = $item->event_at ?? $item->start_at ?? null;
                                        @endphp

                                        @if($when)
                                            <i data-lucide="calendar" class="inline-icon"></i>
                                            {{ $when->translatedFormat('d M Y, H:i') }}
                                            ·
                                        @endif

                                        {{ $item->category ?? $item->coach ?? $item->eskul?->name ?? 'Islamic School Center' }}
                                    </small>
                                </div>
                            </div>
                        </td>

                        <td data-label="Status">
                            <span
                                class="status-pill {{ ($item->is_published ?? $item->is_active) ? '' : 'draft' }}"
                            >
                                {{ ($item->is_published ?? $item->is_active) ? 'Terbit' : 'Draf' }}
                            </span>
                        </td>

                        <td data-label="Diperbarui">
                            {{ $item->updated_at->translatedFormat('d M Y') }}
                        </td>

                        <td class="cell-actions" data-label="Aksi">
                            <div class="table-actions">
                                <a
                                    title="Lihat"
                                    href="{{ route('admin.' . $route . '.show', $item) }}"
                                >
                                    <i data-lucide="eye"></i>
                                </a>

                                <a
                                    title="Edit"
                                    href="{{ route('admin.' . $route . '.edit', $item) }}"
                                >
                                    <i data-lucide="pencil"></i>
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.' . $route . '.destroy', $item) }}"
                                    data-confirm="Hapus data ini?"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button title="Hapus">
                                        <i data-lucide="trash-2"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td
                            colspan="4"
                            class="empty-cell"
                        >
                            Belum ada data.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $items->links() }}
        </div>
    </div>
@endsection

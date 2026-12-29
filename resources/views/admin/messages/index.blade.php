@extends('layouts.admin')

@section('title', 'Pesan Kontak')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="eyebrow">Kotak Masuk</span>

            <h1>Pesan Kontak</h1>

            <p>
                Pesan yang dikirim pengunjung website.
            </p>
        </div>
    </div>

    <div class="admin-panel message-list">
        @forelse($items as $item)
            <a
                href="{{ route('admin.pesan.show', $item) }}"
                class="{{ !$item->is_read ? 'unread' : '' }}"
            >
                <span
                    class="status-dot {{ $item->is_read ? 'read' : '' }}"
                ></span>

                <span class="msg-avatar" aria-hidden="true">
                    {{ Str::upper(Str::substr($item->name, 0, 1)) }}
                </span>

                <div>
                    <strong>
                        {{ $item->subject }}
                    </strong>

                    <p>
                        {{ $item->name }} ·
                        {{ Str::limit($item->message, 100) }}
                    </p>
                </div>

                <time>
                    {{ $item->created_at->diffForHumans() }}
                </time>
            </a>
        @empty
            <p class="empty-cell">
                Belum ada pesan masuk.
            </p>
        @endforelse

        <div class="pagination">
            {{ $items->links() }}
        </div>
    </div>
@endsection

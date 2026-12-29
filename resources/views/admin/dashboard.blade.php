@extends('layouts.admin')

@section('title', 'Dashboard')

@php
    use Illuminate\Support\Str;

    $statRoutes = [
        'Wawasan' => 'admin.wawasan.index', 'Artikel' => 'admin.artikel.index', 'Kegiatan' => 'admin.kegiatan.index',
        'Berita' => 'admin.berita.index', 'Galeri' => 'admin.galeri.index', 'Agenda' => 'admin.agenda.index',
        'Kegiatan FDI' => 'admin.eskul-kegiatan.index', 'Pesan Baru' => 'admin.pesan.index',
    ];
    $statIcons = [
        'Wawasan' => 'book-open', 'Artikel' => 'newspaper', 'Kegiatan' => 'sparkles', 'Berita' => 'radio',
        'Galeri' => 'images', 'Agenda' => 'calendar-days', 'Kegiatan FDI' => 'calendar-plus', 'Pesan Baru' => 'mail',
    ];
    $addMenu = collect(\App\Support\AdminMenu::addItems())->map(fn ($i) => [$i['key'], $i['label'], $i['icon'], $i['desc']])->all();
    $tz = \App\Support\ServerClock::label();
@endphp

@section('content')
<div data-dashboard>
    {{-- ===== Sapaan + tombol utama ===== --}}
    <div class="admin-heading is-hero">
        <div class="hero-person">
            <a href="{{ route('admin.akun.edit') }}" class="avatar" title="Ubah foto & nama saya" aria-label="Akun Saya">
                @if(auth()->user()->photoUrl())<img src="{{ auth()->user()->photoUrl() }}" alt="">@else{{ auth()->user()->initial() }}@endif
            </a>

            <div>
                <span class="eyebrow">Pusat kontrol</span>

                <h1>
                    Assalamu’alaikum,
                    <em>{{ auth()->user()->name }}</em>.
                </h1>

                <p>Tambah dan ubah semua yang tampil di situs dari sini.</p>
            </div>
        </div>

        <div class="hero-actions-admin">
            <div class="add-menu" data-add-menu>
                <button type="button" class="btn btn-primary" data-add-toggle aria-haspopup="true" aria-expanded="false">
                    <i data-lucide="plus"></i>
                    Tambah
                    <i data-lucide="chevron-down"></i>
                </button>

                <div class="add-list" role="menu" hidden>
                    @foreach($addMenu as [$res, $label, $icon, $desc])
                        <button type="button" role="menuitem" data-modal-url="{{ route('admin.' . $res . '.create', ['modal' => 1]) }}">
                            <i data-lucide="{{ $icon }}"></i>
                            <span><strong>{{ $label }}</strong><small>{{ $desc }}</small></span>
                        </button>
                    @endforeach
                </div>
            </div>

            <a class="btn btn-ghost" href="{{ route('home') }}" target="_blank" rel="noopener">
                <i data-lucide="external-link"></i>
                Lihat situs
            </a>
        </div>
    </div>

    @if($pendingAdmins)
        <a class="alert pending-alert" href="{{ route('admin.admins.index') }}">
            <i data-lucide="user-plus"></i>
            <span><strong>{{ $pendingAdmins }} pendaftar admin</strong> menunggu persetujuan Anda.</span>
            <b>Tinjau →</b>
        </a>
    @endif

    {{-- ===== Statistik ===== --}}
    <div class="stats-grid" data-dash="stats">
        @foreach($stats as $label => $value)
            <a href="{{ route($statRoutes[$label] ?? 'admin.dashboard') }}" class="stat-card {{ $label === 'Pesan Baru' ? 'accent' : '' }}">
                <span><i data-lucide="{{ $statIcons[$label] ?? 'layers' }}"></i></span>

                <strong>{{ $value }}</strong>

                <p>{{ $label }}</p>
            </a>
        @endforeach
    </div>

    <div class="dash-grid">
        {{-- ===== Jadwal mendatang ===== --}}
        <section class="admin-panel" data-dash="schedule">
            <div class="panel-head">
                <div>
                    <h2>Jadwal mendatang</h2>

                    <p>Terdekat di atas. Yang sudah lewat otomatis hilang dari situs.</p>
                </div>

                <div class="mini-add">
                    @foreach([['kegiatan', 'Kegiatan'], ['agenda', 'Agenda'], ['eskul-kegiatan', 'FDI']] as [$res, $label])
                        <button type="button" class="chip-btn" data-modal-url="{{ route('admin.' . $res . '.create', ['modal' => 1]) }}">
                            <i data-lucide="plus"></i> {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <ul class="row-list">
                @forelse($schedule as $row)
                    <li class="row-item">
                        <time class="date-chip" datetime="{{ $row['at']->toIso8601String() }}">
                            <strong>{{ $row['at']->format('d') }}</strong>
                            <span>{{ $row['at']->translatedFormat('M') }}</span>
                        </time>

                        <div class="row-main">
                            <strong>{{ $row['title'] }}</strong>

                            <small>{{ $row['type'] }} · {{ $row['at']->translatedFormat('l, H:i') }} {{ $tz }} · {{ $row['when'] }}</small>
                        </div>

                        <div class="row-actions">
                            <button type="button" class="status-toggle {{ $row['published'] ? 'is-on' : '' }}"
                                data-action="PATCH" data-url="{{ route('admin.toggle', [$row['route'], $row['id']]) }}"
                                title="Klik untuk {{ $row['published'] ? 'mengembalikan ke draf' : 'menerbitkan' }}">
                                {{ $row['published'] ? 'Terbit' : 'Draf' }}
                            </button>

                            <button type="button" class="icon-btn" aria-label="Edit {{ $row['title'] }}"
                                data-modal-url="{{ route('admin.' . $row['route'] . '.edit', [$row['id'], 'modal' => 1]) }}">
                                <i data-lucide="pencil"></i>
                            </button>

                            <button type="button" class="icon-btn is-danger" aria-label="Hapus {{ $row['title'] }}"
                                data-action="DELETE" data-url="{{ route('admin.' . $row['route'] . '.destroy', $row['id']) }}"
                                data-confirm="Hapus “{{ $row['title'] }}”? Tindakan ini tidak bisa dibatalkan.">
                                <i data-lucide="trash-2"></i>
                            </button>
                        </div>
                    </li>
                @empty
                    <li class="row-empty">
                        <i data-lucide="calendar-x"></i>

                        Belum ada jadwal mendatang. Gunakan tombol di atas untuk menambah kegiatan, agenda, atau kegiatan FDI.
                    </li>
                @endforelse
            </ul>
        </section>

        {{-- ===== Waktu sholat ===== --}}
        <section
            class="admin-panel prayer-panel"
            data-prayer-panel
            data-tz="{{ \App\Support\ServerClock::timezone() }}"
            data-tz-label="{{ \App\Support\ServerClock::label() }}"
            data-server-now="{{ \App\Support\ServerClock::nowMs() }}"
            data-sync-url="{{ route('api.waktu') }}"
            data-date="{{ \App\Support\ServerClock::now()->toDateString() }}"
            data-tomorrow-date="{{ \App\Support\ServerClock::now()->addDay()->toDateString() }}"
            data-times='@json($prayer['times'])'
            data-tomorrow='@json($prayer['tomorrow'])'
            data-labels='@json($prayer['labels'])'
            data-labels-tomorrow='@json($prayer['labelsTomorrow'])'
            data-enabled="{{ $prayer['enabled'] ? '1' : '0' }}"
            data-alert-minutes="{{ $prayer['alertMinutes'] }}"
        >
            <div class="panel-head">
                <div>
                    <h2>Waktu sholat hari ini</h2>

                    <p><span data-panel-status>&nbsp;</span></p>
                </div>

                <div class="prayer-panel-meta">
                    <b data-panel-clock>--:--:--</b>

                    <a href="{{ route('admin.sholat.edit') }}">Jadwal per hari</a>
                </div>
            </div>

            <div class="prayer-grid">
                @foreach($prayer['labels'] as $key => $label)
                    <div class="prayer-cell" data-prayer-row="{{ $key }}">
                        <small>{{ $label }}</small>

                        <strong>{{ $prayer['times'][$key] }}</strong>
                    </div>
                @endforeach
            </div>

            <details class="widget-form">
                <summary><i data-lucide="sliders-horizontal"></i> Atur lokasi, mode & koreksi</summary>

                <form method="POST" action="{{ route('admin.sholat.update') }}" class="admin-form" data-ajax>
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="method" value="{{ $prayerSettings['method'] }}">
                    @foreach(['imsak', 'terbit'] as $k)
                        <input type="hidden" name="adjust[{{ $k }}]" value="{{ $prayerSettings['adjust'][$k] }}">
                    @endforeach
                    @foreach($manualTimes as $k => $v)
                        <input type="hidden" name="manual[{{ $k }}]" value="{{ $v }}">
                    @endforeach

                    <div class="form-grid">
                        <label>
                            Zona waktu

                            <select name="timezone">
                                @foreach(\App\Support\ServerClock::ZONES as $zone => $zoneLabel)
                                    <option value="{{ $zone }}" @selected($timezone === $zone)>{{ $zoneLabel }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label>
                            Mode

                            <select name="mode">
                                <option value="otomatis" @selected($prayerSettings['mode'] === 'otomatis')>Otomatis (per tanggal)</option>
                                <option value="manual" @selected($prayerSettings['mode'] === 'manual')>Manual (jam tetap)</option>
                            </select>
                        </label>

                        <label>
                            Kota

                            <input type="text" name="city" value="{{ $prayerSettings['city'] }}" required>
                        </label>

                        <div class="form-row">
                            <label>
                                Lintang
                                <input type="number" step="0.0001" name="lat" value="{{ $prayerSettings['lat'] }}" required>
                            </label>

                            <label>
                                Bujur
                                <input type="number" step="0.0001" name="lng" value="{{ $prayerSettings['lng'] }}" required>
                            </label>
                        </div>

                        @foreach(['subuh' => 'Subuh', 'dzuhur' => 'Dzuhur', 'ashar' => 'Ashar', 'maghrib' => 'Maghrib', 'isya' => 'Isya'] as $k => $name)
                            <label class="adjust-field">
                                {{ $name }} (± menit)
                                <input type="number" name="adjust[{{ $k }}]" min="-30" max="30" value="{{ $prayerSettings['adjust'][$k] }}">
                            </label>
                        @endforeach

                        <label>
                            Lama peringatan (menit)

                            <input type="number" name="alert_minutes" min="1" max="120" value="{{ $prayerSettings['alert'] }}">
                        </label>

                        <label class="toggle-field full">
                            <input type="checkbox" name="prayer_reminder" value="1" @checked($prayer['enabled'])>

                            <span></span>

                            <div>
                                <strong>Peringatan waktu sholat</strong>

                                <small>Tampil di bilah atas situs selama 30 menit sejak waktu masuk.</small>
                            </div>
                        </label>
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Simpan</button>
                    </div>
                </form>
            </details>
        </section>
    </div>

    <div class="dash-grid">
        {{-- ===== Konten terbaru ===== --}}
        <section class="admin-panel" data-dash="recent">
            <div class="panel-head">
                <div>
                    <h2>Konten terbaru</h2>

                    <p>Ubah status terbit dengan satu klik.</p>
                </div>

                <label class="quick-search">
                    <i data-lucide="search"></i>
                    <input type="search" placeholder="Cari judul…" data-filter-target="#recent-list" aria-label="Cari konten terbaru">
                </label>
            </div>

            <ul class="row-list" id="recent-list">
                @forelse($recent as $row)
                    <li class="row-item" data-filter-text="{{ Str::lower($row['title'] . ' ' . $row['type']) }}">
                        <div class="row-main">
                            <strong>{{ $row['title'] }}</strong>

                            <small>{{ $row['type'] }} · diperbarui {{ $row['updated']->diffForHumans() }}</small>
                        </div>

                        <div class="row-actions">
                            <button type="button" class="status-toggle {{ $row['published'] ? 'is-on' : '' }}"
                                data-action="PATCH" data-url="{{ route('admin.toggle', [$row['route'], $row['id']]) }}"
                                title="Klik untuk {{ $row['published'] ? 'mengembalikan ke draf' : 'menerbitkan' }}">
                                {{ $row['published'] ? 'Terbit' : 'Draf' }}
                            </button>

                            @if($row['published'])
                                <a class="icon-btn" href="{{ $row['url'] }}" target="_blank" rel="noopener" aria-label="Lihat di situs">
                                    <i data-lucide="external-link"></i>
                                </a>
                            @endif

                            <button type="button" class="icon-btn" aria-label="Edit {{ $row['title'] }}"
                                data-modal-url="{{ route('admin.' . $row['route'] . '.edit', [$row['id'], 'modal' => 1]) }}">
                                <i data-lucide="pencil"></i>
                            </button>
                        </div>
                    </li>
                @empty
                    <li class="row-empty"><i data-lucide="file-plus"></i> Belum ada konten. Mulai dengan tombol “Tambah”.</li>
                @endforelse
            </ul>
        </section>

        {{-- ===== Pesan ===== --}}
        <section class="admin-panel" data-dash="messages">
            <div class="panel-head">
                <div>
                    <h2>Pesan masuk</h2>

                    <p>Dari formulir kontak situs.</p>
                </div>

                <a href="{{ route('admin.pesan.index') }}">Semua pesan</a>
            </div>

            <ul class="row-list">
                @forelse($messages as $message)
                    <li class="row-item {{ $message->is_read ? '' : 'is-unread' }}">
                        <div class="row-main">
                            <strong>{{ $message->subject }}</strong>

                            <small>{{ $message->name }} · {{ $message->created_at->diffForHumans() }}</small>
                        </div>

                        <div class="row-actions">
                            <a class="icon-btn" href="{{ route('admin.pesan.show', $message) }}" aria-label="Baca pesan"><i data-lucide="mail-open"></i></a>

                            <a class="icon-btn" href="{{ $message->replyLinks(auth()->user()->name)['mailto'] }}" aria-label="Balas lewat email" title="Balas lewat email"><i data-lucide="reply"></i></a>

                            <button type="button" class="icon-btn" data-action="PATCH" data-url="{{ route('admin.pesan.read', $message) }}"
                                aria-label="{{ $message->is_read ? 'Tandai belum dibaca' : 'Tandai sudah dibaca' }}"
                                title="{{ $message->is_read ? 'Tandai belum dibaca' : 'Tandai sudah dibaca' }}">
                                <i data-lucide="{{ $message->is_read ? 'mail' : 'check-check' }}"></i>
                            </button>

                            <button type="button" class="icon-btn is-danger" data-action="DELETE" data-url="{{ route('admin.pesan.destroy', $message) }}"
                                data-confirm="Hapus pesan dari {{ $message->name }}?" aria-label="Hapus pesan">
                                <i data-lucide="trash-2"></i>
                            </button>
                        </div>
                    </li>
                @empty
                    <li class="row-empty"><i data-lucide="inbox"></i> Belum ada pesan.</li>
                @endforelse
            </ul>
        </section>
    </div>

    {{-- ===== Widget pengaturan ===== --}}
    <div class="dash-grid dash-settings">
        <section class="admin-panel" data-dash="announcements">
            <div class="panel-head">
                <div>
                    <h2>Pengumuman (teks berjalan)</h2>

                    <p>Tampil di bilah atas situs. Yang terbaru muncul paling depan.</p>
                </div>

                <div class="mini-add">
                    <button type="button" class="chip-btn" data-modal-url="{{ route('admin.pengumuman.create', ['modal' => 1]) }}">
                        <i data-lucide="plus"></i> Tambah
                    </button>
                </div>
            </div>

            <ul class="row-list">
                @forelse($announcements as $row)
                    <li class="row-item">
                        <div class="row-main">
                            <strong>{{ $row->text }}</strong>

                            <small>
                                {{ $row->is_active ? 'Aktif' : 'Nonaktif' }}
                                @if($row->starts_at) · mulai {{ $row->starts_at->translatedFormat('d M, H:i') }} @endif
                                @if($row->ends_at) · sampai {{ $row->ends_at->translatedFormat('d M, H:i') }} @endif
                            </small>
                        </div>

                        <div class="row-actions">
                            <button type="button" class="status-toggle {{ $row->is_active ? 'is-on' : '' }}"
                                data-action="PATCH" data-url="{{ route('admin.toggle', ['pengumuman', $row->id]) }}"
                                title="Klik untuk {{ $row->is_active ? 'menonaktifkan' : 'mengaktifkan' }}">
                                {{ $row->is_active ? 'Aktif' : 'Mati' }}
                            </button>

                            <button type="button" class="icon-btn" aria-label="Edit pengumuman"
                                data-modal-url="{{ route('admin.pengumuman.edit', [$row->id, 'modal' => 1]) }}">
                                <i data-lucide="pencil"></i>
                            </button>

                            <button type="button" class="icon-btn is-danger" aria-label="Hapus pengumuman"
                                data-action="DELETE" data-url="{{ route('admin.pengumuman.destroy', $row->id) }}">
                                <i data-lucide="trash-2"></i>
                            </button>
                        </div>
                    </li>
                @empty
                    <li class="row-empty"><i data-lucide="megaphone"></i> Belum ada pengumuman. Klik “Tambah” untuk membuat teks berjalan pertama.</li>
                @endforelse
            </ul>
        </section>

        <section class="admin-panel">
            <div class="panel-head">
                <div>
                    <h2>Tampilan beranda</h2>

                    <p>Judul, tagline, kutipan, dan foto hero.</p>
                </div>

                <a href="{{ route('admin.pengaturan.edit') }}#beranda">Semua teks</a>
            </div>

            <details class="widget-form" open>
                <summary><i data-lucide="pencil-line"></i> Ubah tampilan hero</summary>

                @include('admin.settings._site-group', [
                    'group' => 'beranda',
                    'only' => ['home.title_1', 'home.title_2', 'home.quote', 'home.quote_source', 'home.cta_primary', 'home.cta_secondary'],
                    'withExtras' => true,
                    'profil' => $profil,
                ])
            </details>
        </section>

        <section class="admin-panel">
            <div class="panel-head">
                <div>
                    <h2>Aplikasi PRAYTIME</h2>

                    <p>Versi, tautan unduh, dan tangkapan layar.</p>
                </div>

                <a href="{{ route('admin.aplikasi.edit') }}">Halaman penuh</a>
            </div>

            <details class="widget-form">
                <summary><i data-lucide="smartphone"></i> Ubah informasi aplikasi</summary>

                <form method="POST" action="{{ route('admin.aplikasi.update') }}" class="admin-form" enctype="multipart/form-data" data-ajax>
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="name" value="{{ $aplikasi->name }}">
                    @if($aplikasi->is_active)
                        <input type="hidden" name="is_active" value="1">
                    @endif

                    <div class="form-grid">
                        <label>
                            Versi

                            <input type="text" name="version" value="{{ $aplikasi->version }}" placeholder="1.0.0">
                        </label>

                        <label>
                            Tautan unduh

                            <input type="url" name="download_url" value="{{ $aplikasi->download_url }}" placeholder="https://…">
                        </label>

                        <x-image-upload :item="$aplikasi" label="Tangkapan layar aplikasi" aspect="9:16" />
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Simpan</button>
                    </div>
                </form>
            </details>
        </section>
    </div>

    <section class="admin-panel setting-links">
        <div class="panel-head">
            <div>
                <h2>Pengaturan lain</h2>

                <p>Teks yang tidak ada di atas tetap bisa diubah dari halaman berikut.</p>
            </div>
        </div>

        <div class="link-grid">
            <a href="{{ route('admin.pengaturan.edit') }}#situs"><i data-lucide="globe"></i> Nama situs, logo, footer & media sosial</a>
            <a href="{{ route('admin.profil.edit') }}"><i data-lucide="building-2"></i> Profil sekolah, visi, misi, kontak</a>
            <a href="{{ route('admin.pengaturan.edit') }}#tentang"><i data-lucide="info"></i> Kotak “Est.” halaman Tentang</a>
            <a href="{{ route('admin.pengumuman.index') }}"><i data-lucide="megaphone"></i> Teks berjalan di bilah atas</a>
        </div>
    </section>
</div>
@endsection

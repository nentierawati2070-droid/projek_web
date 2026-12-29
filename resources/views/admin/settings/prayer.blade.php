@extends('layouts.admin')

@section('title', 'Jam Sholat')

@section('content')
    @php
        $label = \App\Support\ServerClock::label($timezone);
        $names = \App\Support\PrayerSchedule::NAMES;
        $prev = $month->copy()->subMonth()->format('Y-m');
        $next = $month->copy()->addMonth()->format('Y-m');
    @endphp

    <div class="admin-heading">
        <div>
            <span class="eyebrow">Pengaturan</span>

            <h1>Jam Sholat</h1>

            <p>
                Jadwal dihitung otomatis dari lokasi sekolah untuk setiap tanggal.
                Bila perlu, koreksi per waktu (ihtiyat) atau per hari.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.sholat.update') }}" class="admin-panel admin-form">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <label>
                Zona waktu situs

                <select name="timezone">
                    @foreach(\App\Support\ServerClock::ZONES as $zone => $zoneLabel)
                        <option value="{{ $zone }}" @selected(old('timezone', $timezone) === $zone)>
                            {{ $zoneLabel }} ({{ $zone }})
                        </option>
                    @endforeach
                </select>

                <small class="field-hint">Dipakai untuk jam di bilah atas, jadwal, dan semua tanggal acara.</small>
            </label>

            <label>
                Mode jadwal

                <select name="mode">
                    <option value="otomatis" @selected(old('mode', $settings['mode']) === 'otomatis')>Otomatis (dihitung per tanggal)</option>
                    <option value="manual" @selected(old('mode', $settings['mode']) === 'manual')>Manual (jam tetap setiap hari)</option>
                </select>
            </label>

            <label>
                Kota / lokasi

                <input type="text" name="city" value="{{ old('city', $settings['city']) }}" required>
            </label>

            <label>
                Metode perhitungan

                <select name="method">
                    @foreach($methods as $key => $method)
                        <option value="{{ $key }}" @selected(old('method', $settings['method']) === $key)>{{ $method['label'] }}</option>
                    @endforeach
                </select>
            </label>

            <label>
                Lintang (lat)

                <input type="number" step="0.0001" name="lat" value="{{ old('lat', $settings['lat']) }}" required>

                <small class="field-hint">Contoh Jakarta: -6.2088 (negatif = selatan khatulistiwa).</small>
            </label>

            <label>
                Bujur (long)

                <input type="number" step="0.0001" name="lng" value="{{ old('lng', $settings['lng']) }}" required>

                <small class="field-hint">Contoh Jakarta: 106.8456.</small>
            </label>

            <div class="full form-section">
                <h2>Koreksi ihtiyat</h2>

                <p>Tambah atau kurangi menit pada hasil perhitungan. Bawaan Kemenag RI: +2 menit, Terbit -2 menit.</p>
            </div>

            @foreach($names as $key => $name)
                <label class="adjust-field">
                    {{ $name }} (menit)

                    <input type="number" name="adjust[{{ $key }}]" min="-30" max="30" value="{{ old('adjust.' . $key, $settings['adjust'][$key]) }}">
                </label>
            @endforeach

            <div class="full form-section">
                <h2>Jam manual</h2>

                <p>Dipakai hanya bila mode = Manual. Terbit dan Imsak tetap dihitung otomatis.</p>
            </div>

            @foreach(\App\Models\Aplikasi::PRAYERS as $key => $name)
                <label class="adjust-field">
                    {{ $name }}

                    <input type="time" name="manual[{{ $key }}]" value="{{ old('manual.' . $key, $manual[$key]) }}">
                </label>
            @endforeach

            <label>
                Lama peringatan tampil (menit)

                <input type="number" name="alert_minutes" min="1" max="120" value="{{ old('alert_minutes', $alertMinutes) }}">

                <small class="field-hint">Berapa menit bilah atas menampilkan "Waktu … telah tiba" sejak waktu sholat masuk (1–120).</small>
            </label>

            <label class="toggle-field full">
                <input type="checkbox" name="prayer_reminder" value="1" @checked(old('prayer_reminder', $reminder))>

                <span></span>

                <div>
                    <strong>Peringatan waktu sholat</strong>

                    <small>Tampil di bilah atas situs selama 30 menit sejak waktu sholat masuk.</small>
                </div>
            </label>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">
                <i data-lucide="save"></i>
                Simpan pengaturan
            </button>
        </div>
    </form>

    <section class="admin-panel table-wrap prayer-month">
        <div class="panel-head">
            <div>
                <h2>{{ $month->translatedFormat('F Y') }}</h2>

                <p>Kosongkan kolom agar mengikuti hasil perhitungan. Baris bertanda emas = sudah dikoreksi manual. Zona {{ $label }}.</p>
            </div>

            <div class="month-nav">
                <a href="{{ route('admin.sholat.edit', ['bulan' => $prev]) }}" aria-label="Bulan sebelumnya"><i data-lucide="chevron-left"></i></a>
                <a href="{{ route('admin.sholat.edit', ['bulan' => $next]) }}" aria-label="Bulan berikutnya"><i data-lucide="chevron-right"></i></a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    @foreach($names as $name)
                        <th>{{ $name }}</th>
                    @endforeach
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($days as $row)
                    @php $isToday = $row['date']->isSameDay(\App\Support\ServerClock::now()); @endphp

                    <tr class="{{ $row['override'] ? 'is-overridden' : '' }} {{ $isToday ? 'is-today' : '' }}">
                        <td class="cell-title">
                            <strong>{{ $row['date']->format('d') }}</strong>
                            <small>{{ $row['date']->translatedFormat('D') }}</small>
                        </td>

                        @foreach(\App\Support\PrayerSchedule::KEYS as $key)
                            <td data-label="{{ \App\Support\PrayerSchedule::NAMES[$key] }}">
                                <input
                                    type="time"
                                    form="day-{{ $row['date']->format('Ymd') }}"
                                    name="times[{{ $key }}]"
                                    value="{{ $row['final'][$key] }}"
                                    title="Otomatis: {{ $row['auto'][$key] }}"
                                >
                            </td>
                        @endforeach

                        <td class="cell-actions" data-label="Simpan">
                            <div class="table-actions">
                                <button type="submit" form="day-{{ $row['date']->format('Ymd') }}" title="Simpan hari ini" aria-label="Simpan">
                                    <i data-lucide="check"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @foreach($days as $row)
            <form method="POST" id="day-{{ $row['date']->format('Ymd') }}" action="{{ route('admin.sholat.day', $row['date']->toDateString()) }}" hidden>
                @csrf
                @method('PUT')
            </form>
        @endforeach
    </section>
@endsection

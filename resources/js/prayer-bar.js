// Jam server + pengingat waktu sholat (bilah atas situs & panel dashboard admin).
// - Jam mengikuti SERVER, bukan jam perangkat: selisihnya (offset) dihitung ulang tiap 5 menit,
//   saat tab kembali aktif, dan saat halaman dipulihkan dari cache browser (pageshow).
// - Jadwal hari ini + besok dikirim server; lewat tengah malam data dimuat ulang dari /api/waktu.
const SYNC_EVERY_MS = 5 * 60 * 1000;

const pad = (n) => String(n).padStart(2, '0');
const parse = (el, name, fallback) => {
    try { return JSON.parse(el.dataset[name] || ''); } catch (e) { return fallback; }
};

function describeWait(totalMinutes) {
    const h = Math.floor(totalMinutes / 60);
    const m = totalMinutes % 60;
    if (h > 0) return `${h} j ${m} mnt lagi`;
    return m <= 0 ? 'sebentar lagi' : `${m} mnt lagi`;
}

export function initPrayerBar() {
    // aman dipanggil berulang (mis. setelah navigasi tanpa reload): tiap elemen hanya diinisialisasi sekali
    const bar = document.querySelector('[data-prayer-bar]:not([data-ready])');
    const panel = document.querySelector('[data-prayer-panel]:not([data-ready])');
    const source = bar || panel;
    if (!source) return;
    if (bar) bar.dataset.ready = '1';
    if (panel) panel.dataset.ready = '1';

    const state = {
        tz: source.dataset.tz || 'Asia/Jakarta',
        label: source.dataset.tzLabel || 'WIB',
        date: source.dataset.date || '',
        tomorrowDate: source.dataset.tomorrowDate || '',
        times: parse(source, 'times', {}),
        tomorrow: parse(source, 'tomorrow', {}),
        labels: parse(source, 'labels', {}),
        labelsTomorrow: parse(source, 'labelsTomorrow', {}),
        enabled: (source.dataset.enabled || '1') !== '0',
        alertMinutes: parseInt(source.dataset.alertMinutes || '30', 10) || 30,
        offset: 0,
    };
    const syncUrl = source.dataset.syncUrl;
    const serverNow = parseInt(source.dataset.serverNow || '', 10);
    if (!Number.isNaN(serverNow)) state.offset = serverNow - Date.now();

    const el = {
        clock: bar?.querySelector('[data-clock]'),
        clockLabel: bar?.querySelector('[data-clock-label]'),
        today: bar?.querySelector('[data-today]'),
        alertBox: bar?.querySelector('[data-prayer-alert]'),
        alertText: bar?.querySelector('[data-alert-text]'),
        ticker: bar?.querySelector('[data-ticker]'),
        nextBox: bar?.querySelector('[data-prayer-next]'),
        nextText: bar?.querySelector('[data-next-text]'),
    };

    const fmt = new Intl.DateTimeFormat('en-CA', {
        timeZone: state.tz, year: 'numeric', month: '2-digit', day: '2-digit',
        hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23',
    });
    let fmtTz = state.tz;
    const dateFmtId = (tz) => new Intl.DateTimeFormat('id-ID', {
        timeZone: tz, weekday: 'long', day: '2-digit', month: 'long', year: 'numeric',
    });
    let longDate = dateFmtId(state.tz);
    const phone = document.querySelector('[data-prayer-phone]');
    let hijri = null;
    try { hijri = new Intl.DateTimeFormat('id-u-ca-islamic-umalqura', { timeZone: state.tz, day: 'numeric', month: 'long', year: 'numeric' }); } catch (e) { hijri = null; }

    const nowParts = () => {
        const p = Object.fromEntries(fmt.formatToParts(new Date(Date.now() + state.offset)).map((x) => [x.type, x.value]));
        return {
            date: `${p.year}-${p.month}-${p.day}`,
            h: parseInt(p.hour, 10) % 24, m: parseInt(p.minute, 10), s: parseInt(p.second, 10),
        };
    };
    const toMin = (hhmm) => { const [h, m] = String(hhmm).split(':').map(Number); return h * 60 + m; };

    let syncing = false;
    async function sync() {
        if (!syncUrl || syncing) return;
        syncing = true;
        try {
            const t0 = Date.now();
            const res = await fetch(syncUrl, { cache: 'no-store', credentials: 'same-origin' });
            if (!res.ok) return;
            const d = await res.json();
            const t1 = Date.now();
            state.offset = d.now + (t1 - t0) / 2 - t1; // koreksi separuh waktu perjalanan
            Object.assign(state, {
                tz: d.tz, label: d.label, date: d.date, tomorrowDate: d.tomorrowDate,
                times: d.times, tomorrow: d.tomorrow, labels: d.labels, labelsTomorrow: d.labelsTomorrow,
                enabled: d.enabled, alertMinutes: d.alertMinutes || 30,
            });
            if (fmtTz !== state.tz) location.reload(); // zona waktu diganti admin
            if (el.clockLabel) el.clockLabel.textContent = state.label;
        } catch (e) { /* offline: pakai offset terakhir */ } finally { syncing = false; }
    }

    // Susun jadwal gabungan hari ini + besok dalam menit sejak 00:00 hari ini
    function schedule(today) {
        const useToday = today === state.date;
        const base = useToday ? state.times : state.tomorrow;     // bila tanggal sudah lewat tengah malam & data belum diperbarui
        const baseLabels = useToday ? state.labels : state.labelsTomorrow;
        const nextTimes = useToday ? state.tomorrow : {};
        const nextLabels = useToday ? state.labelsTomorrow : {};
        const list = [];
        Object.keys(baseLabels).forEach((k) => base[k] && list.push({ key: k, label: baseLabels[k], time: base[k], min: toMin(base[k]), day: 0 }));
        Object.keys(nextLabels).forEach((k) => nextTimes[k] && list.push({ key: k, label: nextLabels[k], time: nextTimes[k], min: 1440 + toMin(nextTimes[k]), day: 1 }));
        return list.sort((a, b) => a.min - b.min);
    }

    let timer; let syncTimer;

    function tick() {
        if (!bar && panel && !panel.isConnected) { clearInterval(timer); clearInterval(syncTimer); return; } // panel sudah diganti halaman lain
        const t = nowParts();
        if (t.date !== state.date) sync(); // lewat tengah malam: muat jadwal hari baru

        const nowSec = t.h * 3600 + t.m * 60 + t.s;
        const nowMin = Math.floor(nowSec / 60);
        const list = schedule(t.date);
        const current = list.find((p) => p.day === 0 && nowMin >= p.min && nowMin < p.min + state.alertMinutes) || null;
        const next = list.find((p) => p.min * 60 > nowSec) || null;
        const waitMin = next ? Math.ceil((next.min * 60 - nowSec) / 60) : 0;

        if (el.clock) el.clock.textContent = `${pad(t.h)}:${pad(t.m)}:${pad(t.s)}`;
        if (bar) {
            const dateText = longDate.format(new Date(Date.now() + state.offset));
            bar.querySelectorAll('[data-today]').forEach((n) => { if (n.textContent !== dateText) n.textContent = dateText; });
        }

        if (bar && state.enabled) {
            if (current) {
                el.alertText.textContent = `Waktu ${current.label} telah tiba (${current.time} ${state.label}) — mari segera tunaikan sholat.`;
                el.alertBox.hidden = false;
                if (el.ticker) el.ticker.classList.add('is-away');
                bar.classList.add('is-prayer-time');
            } else {
                el.alertBox.hidden = true;
                if (el.ticker) el.ticker.classList.remove('is-away');
                bar.classList.remove('is-prayer-time');
            }
            if (next && el.nextBox) {
                el.nextText.textContent = `${next.label} ${next.time}${next.day ? ' (besok)' : ''} · ${describeWait(waitMin)}`;
                el.nextBox.hidden = false;
            }
        }

        if (phone) { // tampilan aplikasi di halaman PRAYTIME ikut berjalan real-time (hari ini -> besok)
            const tomorrow = !!next && next.day === 1;
            const times = tomorrow ? state.tomorrow : state.times;
            const labels = tomorrow ? state.labelsTomorrow : state.labels;
            const set = (sel, text) => { const n = phone.querySelector(sel); if (n && n.textContent !== text) n.textContent = text; };
            set('[data-phone-next-title]', `Salat berikutnya${tomorrow ? ' (besok)' : ''}`);
            if (next) { set('[data-phone-next-label]', next.label.toUpperCase()); set('[data-phone-next-time]', next.time); }
            ['subuh', 'dzuhur', 'maghrib'].forEach((k) => { set(`[data-phone-label="${k}"]`, labels[k] || k); set(`[data-phone-time="${k}"]`, times[k] || '--:--'); });
            const when = new Date(Date.now() + state.offset);
            let dateText = longDate.format(when);
            if (hijri) { try { dateText = hijri.format(when).replace(/\s*AH$/, ' H'); } catch (e) { /* pakai tanggal biasa */ } }
            set('[data-phone-date]', dateText);
        }

        if (panel) {
            panel.querySelectorAll('[data-prayer-row]').forEach((row) => {
                const key = row.dataset.prayerRow;
                row.classList.toggle('is-now', !!current && current.key === key);
                row.classList.toggle('is-next', !current && !!next && next.day === 0 && next.key === key);
            });
            const clockEl = panel.querySelector('[data-panel-clock]');
            if (clockEl) clockEl.textContent = `${pad(t.h)}:${pad(t.m)}:${pad(t.s)} ${state.label}`;
            const status = panel.querySelector('[data-panel-status]');
            if (status) {
                status.textContent = current
                    ? `Waktu ${current.label} telah tiba`
                    : next ? `${next.label} ${next.time}${next.day ? ' (besok)' : ''} · ${describeWait(waitMin)}` : '';
            }
        }
    }

    // Teks berjalan mulus & tanpa celah: isi diulang sampai satu rombongan selalu lebih lebar dari layar,
    // lalu dua rombongan yang sama persis digeser -50% sehingga ujungnya menyambung. Kecepatan tetap (~60 px/detik).
    const SPEED = 60;
    let tickerSignature = '';
    function tuneTicker() {
        const ticker = bar?.querySelector('[data-ticker]');
        const track = ticker?.querySelector('.ticker-track');
        const groups = track ? [...track.querySelectorAll('.ticker-group')] : [];
        if (groups.length < 2) return;

        const base = [...groups[0].children].filter((n) => !n.dataset.fill);
        const need = ticker.clientWidth + 40;
        let guard = 0;
        while (groups[0].scrollWidth < need && guard++ < 30) {
            groups.forEach((g) => base.forEach((n) => { const c = n.cloneNode(true); c.dataset.fill = '1'; g.append(c); }));
        }

        const duration = Math.max(15, groups[0].scrollWidth / SPEED);
        const signature = `${groups[0].children.length}:${Math.round(duration)}`;
        if (signature !== tickerSignature) { // ubah hanya bila perlu, agar gerakan tidak tersentak
            tickerSignature = signature;
            track.style.setProperty('--ticker-duration', `${duration}s`);
        }
    }

    tick();
    tuneTicker();
    timer = setInterval(tick, 1000);
    syncTimer = setInterval(sync, SYNC_EVERY_MS);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) sync(); });
    window.addEventListener('pageshow', (e) => { if (e.persisted) sync(); });
    window.addEventListener('resize', tuneTicker);
    window.addEventListener('load', tuneTicker);
    document.fonts?.ready.then(tuneTicker);
    sync();
}

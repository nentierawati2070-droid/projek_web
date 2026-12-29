// Dashboard pusat kontrol: menu "+ Tambah", modal form (tanpa pindah halaman), aksi cepat
// (terbit/draf, tandai dibaca, hapus dengan urungkan), pencarian cepat, dan penyegaran
// bagian daftar tanpa reload.
import { createIcons, icons } from 'lucide';
import { toast, lockScroll, unlockScroll, trapFocus } from './ui';
import { initImageFields } from './image-field';
import { enhanceForms } from './ajax-form';
import { initLivePreview } from './live-preview';

let modal;
let release;
let lastFocus;
let ready = false;
let refreshing = false;

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || '';

/* ---------- modal form ---------- */

function buildModal() {
    if (modal) return modal;
    modal = document.createElement('div');
    modal.className = 'dash-modal';
    modal.hidden = true;
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.setAttribute('aria-labelledby', 'dash-modal-title');
    modal.innerHTML = '<div class="dash-backdrop" data-modal-close></div><div class="dash-dialog" data-modal-body></div>';
    document.body.append(modal);
    return modal;
}

function closeModal() {
    if (!modal || modal.hidden) return;
    modal.hidden = true;
    modal.querySelector('[data-modal-body]').innerHTML = '';
    release?.();
    unlockScroll();
    lastFocus?.focus?.();
}

async function openModal(url) {
    buildModal();
    lastFocus = document.activeElement;
    const body = modal.querySelector('[data-modal-body]');
    body.innerHTML = '<div class="modal-loading" role="status"><span class="skeleton"></span><span class="skeleton short"></span><span class="skeleton"></span></div>';
    modal.hidden = false;
    lockScroll();
    release = trapFocus(modal);

    try {
        const res = await fetch(url, {
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' },
        });
        if (res.redirected && new URL(res.url).pathname.startsWith('/admin/login')) {
            location.href = res.url;
            return;
        }
        if (!res.ok) throw new Error(String(res.status));

        body.innerHTML = await res.text();
        createIcons({ icons });
        initImageFields(body);
        enhanceForms(body);
        initLivePreview(body);
        (body.querySelector('input:not([type=hidden]):not([type=checkbox]), textarea, select') || body.querySelector('button'))?.focus();
    } catch (e) {
        closeModal();
        toast('Form tidak bisa dimuat. Coba lagi atau buka halaman penuhnya.', 'error');
    }
}

/* ---------- penyegaran bagian dashboard ---------- */

/** Ganti bagian [data-dash] dengan versi terbaru dari server, tanpa reload. */
export async function refreshDashboard() {
    if (refreshing) return;
    refreshing = true;
    try {
        const res = await fetch(location.href, {
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' },
        });
        if (!res.ok) return;

        const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
        document.querySelectorAll('[data-dash]').forEach((el) => {
            const fresh = doc.querySelector(`[data-dash="${el.dataset.dash}"]`);
            if (fresh) el.replaceWith(document.importNode(fresh, true));
        });

        // baris yang masih menunggu hapus tetap tersembunyi di DOM yang baru
        pendingDeletes.forEach((_, url) => hideRow(url, true));

        createIcons({ icons });
        applyFilters();
    } catch (e) {
        // biarkan tampilan lama
    } finally {
        refreshing = false;
    }
}

/* ---------- hapus dengan urungkan ---------- */

const UNDO_MS = 7000;
const pendingDeletes = new Map(); // url -> timer

function send(url, method, keepalive = false) {
    return fetch(url, {
        method: 'POST',
        credentials: 'same-origin',
        keepalive,
        headers: {
            'X-CSRF-TOKEN': csrf(),
            'X-Requested-With': 'XMLHttpRequest',
            Accept: 'application/json',
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({ _method: method }),
    });
}

/** Semua baris yang punya tombol hapus dengan URL ini (bisa lebih dari satu bagian). */
function rowsFor(url) {
    return [...document.querySelectorAll('[data-action="DELETE"]')]
        .filter((btn) => btn.dataset.url === url)
        .map((btn) => btn.closest('.row-item'))
        .filter(Boolean);
}

function hideRow(url, hidden) {
    rowsFor(url).forEach((row) => {
        row.hidden = hidden;
        if (hidden) row.dataset.pending = '1';
        else delete row.dataset.pending;
    });
}

async function commit(url) {
    if (!pendingDeletes.has(url)) return;
    pendingDeletes.delete(url);
    try {
        const res = await send(url, 'DELETE');
        if (!res.ok) throw new Error(String(res.status));
        await refreshDashboard();
    } catch (e) {
        hideRow(url, false);
        toast('Gagal menghapus. Data dikembalikan.', 'error');
    }
}

function deleteWithUndo(btn) {
    const url = btn.dataset.url;
    if (pendingDeletes.has(url)) return;

    const label = (btn.closest('.row-item')?.querySelector('.row-main strong')?.textContent || 'Data').trim();
    hideRow(url, true);

    const timer = setTimeout(() => commit(url), UNDO_MS);
    pendingDeletes.set(url, timer);

    toast(`“${label}” dihapus.`, 'success', UNDO_MS, {
        label: 'Urungkan',
        onClick: () => {
            clearTimeout(timer);
            pendingDeletes.delete(url);
            hideRow(url, false);
        },
    });
}

// Halaman ditutup: kirim semua penghapusan yang tertunda secara keepalive.
window.addEventListener('pagehide', () => {
    pendingDeletes.forEach((timer, url) => {
        clearTimeout(timer);
        send(url, 'DELETE', true);
    });
    pendingDeletes.clear();
});

/* ---------- aksi cepat ---------- */

async function quickAction(btn) {
    if (btn.dataset.action === 'DELETE' && btn.closest('.row-item')) {
        deleteWithUndo(btn);
        return;
    }
    if (btn.dataset.confirm && !confirm(btn.dataset.confirm)) return;

    btn.disabled = true;
    try {
        const res = await fetch(btn.dataset.url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'X-CSRF-TOKEN': csrf(),
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'application/json',
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({ _method: btn.dataset.action }),
        });
        const json = await res.json().catch(() => ({}));
        if (res.status === 401 || res.status === 419) {
            location.href = json.login || '/admin/login';
            return;
        }
        if (!res.ok) throw new Error(json.message || res.status);

        toast(json.message || 'Tersimpan.');
        await refreshDashboard();
    } catch (e) {
        toast('Aksi gagal. Muat ulang halaman lalu coba lagi.', 'error');
        btn.disabled = false;
    }
}

/* ---------- pencarian cepat ---------- */

function filterList(box) {
    const list = document.querySelector(box.dataset.filterTarget);
    if (!list) return;
    const q = box.value.trim().toLowerCase();
    list.querySelectorAll('[data-filter-text]').forEach((row) => {
        if (row.dataset.pending) return; // jangan munculkan baris yang sedang menunggu hapus
        row.hidden = q !== '' && !row.dataset.filterText.includes(q);
    });
}

function applyFilters() {
    document.querySelectorAll('[data-filter-target]').forEach(filterList);
}

/* ---------- menu "+ Tambah" ---------- */

function setMenu(open) {
    const wrap = document.querySelector('[data-add-menu]');
    if (!wrap) return;
    wrap.querySelector('.add-list').hidden = !open;
    wrap.querySelector('[data-add-toggle]').setAttribute('aria-expanded', open ? 'true' : 'false');
}

/* ---------- init ---------- */

export function initDashboard() {
    if (ready) return;
    ready = true;

    document.addEventListener('click', (e) => {
        if (!document.querySelector('[data-dashboard]')) return;

        const toggle = e.target.closest('[data-add-toggle]');
        if (toggle) {
            setMenu(toggle.getAttribute('aria-expanded') !== 'true');
            return;
        }
        if (!e.target.closest('[data-add-menu]')) setMenu(false);

        const opener = e.target.closest('[data-modal-url]');
        if (opener) {
            e.preventDefault();
            setMenu(false);
            openModal(opener.dataset.modalUrl);
            return;
        }

        if (e.target.closest('[data-modal-close]')) {
            closeModal();
            return;
        }

        const action = e.target.closest('[data-action][data-url]');
        if (action) quickAction(action);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        setMenu(false);
        // modal crop punya prioritas; Esc di sana tidak boleh ikut menutup modal form
        if (modal && !modal.hidden && !document.querySelector('.crop-modal:not([hidden])')) {
            e.preventDefault();
            closeModal();
        }
    });

    document.addEventListener('input', (e) => {
        const box = e.target.closest('[data-filter-target]');
        if (box) filterList(box);
    });

    // form di dalam modal: simpan berhasil -> tutup, toast, segarkan daftar
    document.addEventListener('ajax:success', (e) => {
        if (!e.target.closest?.('.dash-modal')) return;
        e.preventDefault();
        closeModal();
        toast(e.detail?.message || 'Tersimpan.');
        refreshDashboard();
    });
}

// Navigasi admin tanpa reload penuh: sidebar & topbar TIDAK dirender ulang,
// hanya isi <main class="admin-content"> yang diganti. Tidak ada kedipan.
import { createIcons, icons } from 'lucide';
import { initImageFields } from './image-field';
import { enhanceForms } from './ajax-form';
import { showQueuedToast } from './ui';
import { initLivePreview } from './live-preview';
import { initPrayerBar } from './prayer-bar';
import { closeAllPanels } from './drawer';

const ADMIN_PREFIX = '/admin';
const prefetched = new Map(); // url -> { at, promise }
let navId = 0;

const isAdminUrl = (u) => u.origin === location.origin
    && u.pathname.startsWith(ADMIN_PREFIX + '/')
    && !u.pathname.startsWith(ADMIN_PREFIX + '/login');

function fetchPage(url) {
    return fetch(url, {
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
    });
}

function setActive(pathname) {
    document.querySelectorAll('.sidebar nav a, .bottom-nav a[href]').forEach((a) => {
        const p = new URL(a.href, location.origin).pathname;
        a.classList.toggle('active', pathname === p || pathname.startsWith(p + '/'));
    });
}

function afterSwap() {
    createIcons({ icons });
    initImageFields();
    enhanceForms();
    showQueuedToast();
    initLivePreview();
    initPrayerBar();
    closeAllPanels();
}

async function go(url, push = true) {
    const id = ++navId;
    const main = document.querySelector('.admin-content');
    if (!main) { location.href = url; return; }

    main.classList.add('is-leaving');
    document.body.classList.add('is-loading');

    try {
        const cached = prefetched.get(url);
        prefetched.delete(url);
        const res = await (cached && Date.now() - cached.at < 10000 ? cached.promise : fetchPage(url));
        if (id !== navId) return; // ada klik yang lebih baru

        const final = new URL(res.url);
        if (final.pathname.startsWith(ADMIN_PREFIX + '/login')) { location.href = final.href; return; } // sesi habis
        const type = res.headers.get('content-type') || '';
        if (!res.ok || !type.includes('text/html') || !isAdminUrl(final)) {
            location.href = url; // mis. sesi habis -> halaman login, atau error: biarkan browser menangani
            return;
        }

        const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
        const next = doc.querySelector('.admin-content');
        if (!next || !doc.querySelector('[data-sidebar]')) { location.href = url; return; }

        if (push) history.pushState({ pjax: true }, '', final.href);
        document.title = doc.title;

        const fresh = document.importNode(next, true);
        main.replaceWith(fresh); // elemen baru => animasi fade-in diputar ulang
        window.scrollTo(0, 0);
        setActive(final.pathname);
        afterSwap();
    } catch (e) {
        location.href = url;
    } finally {
        if (id === navId) {
            document.body.classList.remove('is-loading');
            document.querySelector('.admin-content')?.classList.remove('is-leaving');
        }
    }
}

export function initAdminNav() {
    if (!document.querySelector('[data-sidebar]')) return;

    history.replaceState({ pjax: true }, '', location.href);

    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const a = e.target.closest('a[href]');
        if (!a || a.target === '_blank' || a.hasAttribute('download') || a.hasAttribute('data-no-pjax')) return;

        const u = new URL(a.href, location.href);
        if (!isAdminUrl(u)) return;
        if (u.pathname === location.pathname && u.search === location.search) {
            e.preventDefault(); // klik menu yang sedang aktif: tidak perlu memuat ulang
            return;
        }

        e.preventDefault();
        setActive(u.pathname);
        go(u.href);
    });

    // Muat lebih awal saat kursor di atas tautan sidebar -> terasa instan
    document.querySelector('.sidebar nav')?.addEventListener('mouseover', (e) => {
        const a = e.target.closest('a[href]');
        if (!a) return;
        const u = new URL(a.href, location.href);
        if (!isAdminUrl(u) || prefetched.has(u.href)) return;
        prefetched.set(u.href, { at: Date.now(), promise: fetchPage(u.href) });
    });

    window.addEventListener('popstate', () => go(location.href, false));

    // Kirim form = muat ulang penuh (sesuai perilaku Laravel); buang cache prefetch
    document.addEventListener('submit', () => prefetched.clear());
}

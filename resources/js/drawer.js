// Drawer menu (sidebar off-canvas) + bottom sheet "Tambah konten" untuk layar HP.
// Aksesibel: fokus terjebak di dalam panel, Esc & klik latar menutup, scroll halaman dikunci,
// fokus kembali ke tombol pemicu. Berfungsi walau isi halaman diganti oleh navigasi tanpa reload.
import { lockScroll, unlockScroll, trapFocus } from './ui';

const state = { drawer: null, sheet: null };   // { release, opener }

const q = (s) => document.querySelector(s);

function setExpanded(open) {
    document.querySelectorAll('[data-sidebar-toggle]').forEach((b) => b.setAttribute('aria-expanded', open ? 'true' : 'false'));
}

export function openDrawer(opener) {
    const side = q('[data-sidebar]');
    if (!side || state.drawer) return;
    side.classList.add('open');
    q('[data-drawer-backdrop]').hidden = false;
    setExpanded(true);
    lockScroll();
    state.drawer = { release: trapFocus(side), opener: opener || document.activeElement };
    side.querySelector('nav a.active, nav a')?.focus();
}

export function closeDrawer() {
    const side = q('[data-sidebar]');
    if (!side) return;
    side.classList.remove('open');
    const back = q('[data-drawer-backdrop]');
    if (back) back.hidden = true;
    setExpanded(false);
    if (state.drawer) {
        state.drawer.release();
        unlockScroll();
        state.drawer.opener?.focus?.();
        state.drawer = null;
    }
}

export function openSheet(name, opener) {
    const sheet = q(`[data-sheet="${name}"]`);
    if (!sheet || state.sheet) return;
    sheet.hidden = false;
    q('[data-sheet-backdrop]').hidden = false;
    lockScroll();
    state.sheet = { sheet, release: trapFocus(sheet), opener: opener || document.activeElement };
    sheet.querySelector('a, button')?.focus();
}

export function closeSheet() {
    if (!state.sheet) return;
    const { sheet, release, opener } = state.sheet;
    sheet.hidden = true;
    const back = q('[data-sheet-backdrop]');
    if (back) back.hidden = true;
    release();
    unlockScroll();
    opener?.focus?.();
    state.sheet = null;
}

export function closeAllPanels() {
    closeSheet();
    closeDrawer();
}

export function initDrawer() {
    if (!q('[data-sidebar]')) return;

    document.addEventListener('click', (e) => {
        const toggle = e.target.closest('[data-sidebar-toggle]');
        if (toggle) { state.drawer ? closeDrawer() : openDrawer(toggle); return; }
        if (e.target.closest('[data-drawer-close], [data-drawer-backdrop]')) { closeDrawer(); return; }

        const opener = e.target.closest('[data-sheet-open]');
        if (opener) { openSheet(opener.dataset.sheetOpen, opener); return; }
        if (e.target.closest('[data-sheet-close], [data-sheet-backdrop]')) { closeSheet(); return; }

        // memilih menu/tautan di dalam panel menutup panelnya
        if (state.drawer && e.target.closest('[data-sidebar] nav a')) closeDrawer();
        if (state.sheet && e.target.closest('[data-sheet] a')) closeSheet();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        if (document.querySelector('.crop-modal:not([hidden]), .dash-modal:not([hidden])')) return; // modal punya penangan sendiri
        if (state.sheet) { e.preventDefault(); closeSheet(); } else if (state.drawer) { e.preventDefault(); closeDrawer(); }
    });

    // layar dilebarkan ke desktop saat panel terbuka -> tutup
    window.matchMedia('(min-width: 981px)').addEventListener('change', (m) => { if (m.matches) closeAllPanels(); });
}

// Utilitas UI bersama: toast, kunci scroll (bisa bertumpuk), jebakan fokus.
let lockCount = 0;
let savedOverflow = '';

export function lockScroll() {
    if (lockCount++ === 0) {
        savedOverflow = document.body.style.overflow;
        const gap = window.innerWidth - document.documentElement.clientWidth;
        document.body.style.overflow = 'hidden';
        if (gap > 0) document.body.style.paddingRight = `${gap}px`;
    }
}

export function unlockScroll() {
    if (lockCount > 0 && --lockCount === 0) {
        document.body.style.overflow = savedOverflow;
        document.body.style.paddingRight = '';
    }
}

const FOCUSABLE = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

/** Tab berputar di dalam `root`. Kembalikan fungsi pelepas. */
export function trapFocus(root) {
    const onKey = (e) => {
        if (e.key !== 'Tab') return;
        const nodes = [...root.querySelectorAll(FOCUSABLE)].filter((n) => n.offsetParent !== null);
        if (!nodes.length) return;
        const first = nodes[0];
        const last = nodes[nodes.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    };
    root.addEventListener('keydown', onKey);
    return () => root.removeEventListener('keydown', onKey);
}

function host() {
    let el = document.querySelector('.toast-host');
    if (!el) {
        el = document.createElement('div');
        el.className = 'toast-host';
        el.setAttribute('role', 'status');
        el.setAttribute('aria-live', 'polite');
        document.body.append(el);
    }
    return el;
}

export function toast(message, type = 'success', timeout = 4500, action = null) {
    const el = document.createElement('div');
    el.className = `toast toast-${type}`;
    const text = document.createElement('span');
    text.textContent = message;
    el.append(text);
    if (action) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'toast-action';
        btn.textContent = action.label;
        btn.addEventListener('click', (e) => { e.stopPropagation(); el.remove(); action.onClick(); });
        el.append(btn);
    }
    el.addEventListener('click', () => el.remove());
    host().append(el);
    if (timeout) setTimeout(() => el.remove(), timeout);
    return el;
}

// Pesan yang harus tampil setelah halaman berpindah (mis. setelah simpan lewat AJAX)
export function queueToast(message, type = 'success') {
    try { sessionStorage.setItem('isc.toast', JSON.stringify({ message, type })); } catch (e) { /* abaikan */ }
}

export function showQueuedToast() {
    try {
        const raw = sessionStorage.getItem('isc.toast');
        if (!raw) return;
        sessionStorage.removeItem('isc.toast');
        const { message, type } = JSON.parse(raw);
        if (message) toast(message, type);
    } catch (e) { /* abaikan */ }
}

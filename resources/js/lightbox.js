// Lightbox foto: klik foto di [data-lightbox] -> tampil besar, panah kiri/kanan, Esc menutup.
import { createIcons, icons } from 'lucide';
import { lockScroll, unlockScroll, trapFocus } from './ui';

let root; let img; let counter; let text; let items = []; let index = 0; let release; let lastFocus;

function build() {
    if (root) return;
    root = document.createElement('div');
    root.className = 'lightbox';
    root.hidden = true;
    root.setAttribute('role', 'dialog');
    root.setAttribute('aria-modal', 'true');
    root.setAttribute('aria-label', 'Penampil foto');
    root.innerHTML = `
        <button type="button" class="lb-btn lb-close" data-lb="close" aria-label="Tutup"><i data-lucide="x"></i></button>
        <button type="button" class="lb-btn lb-prev" data-lb="prev" aria-label="Foto sebelumnya"><i data-lucide="chevron-left"></i></button>
        <figure class="lb-figure"><img alt="" draggable="false"><figcaption class="lb-caption"><span class="lb-text"></span><span class="lb-count"></span></figcaption></figure>
        <button type="button" class="lb-btn lb-next" data-lb="next" aria-label="Foto berikutnya"><i data-lucide="chevron-right"></i></button>`;
    document.body.append(root);
    createIcons({ icons });
    img = root.querySelector('img');
    counter = root.querySelector('.lb-count');
    text = root.querySelector('.lb-text');

    // geser jari/mouse ke kiri-kanan untuk berpindah foto
    let sx = 0; let sy = 0; let tracking = false;
    root.addEventListener('pointerdown', (e) => { if (e.target.closest('.lb-btn')) return; tracking = true; sx = e.clientX; sy = e.clientY; });
    root.addEventListener('pointerup', (e) => {
        if (!tracking) return;
        tracking = false;
        const dx = e.clientX - sx; const dy = e.clientY - sy;
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.2) show(index + (dx < 0 ? 1 : -1));
    });
    root.addEventListener('pointercancel', () => { tracking = false; });
    root.addEventListener('click', (e) => {
        const act = e.target.closest('[data-lb]')?.dataset.lb;
        if (act === 'close' || e.target === root || e.target.classList.contains('lb-figure')) close();
        else if (act === 'prev') show(index - 1);
        else if (act === 'next') show(index + 1);
    });
}

function show(i) {
    index = (i + items.length) % items.length;
    const a = items[index];
    img.src = a.href;
    img.alt = a.querySelector('img')?.alt || '';
    const caption = a.dataset.caption || '';
    text.textContent = caption;
    text.hidden = caption === '';
    counter.textContent = items.length > 1 ? `${index + 1} / ${items.length}` : '';
    root.classList.toggle('single', items.length < 2);
}

function open(list, i) {
    build();
    items = list;
    lastFocus = document.activeElement;
    root.hidden = false;
    lockScroll();
    release = trapFocus(root);
    show(i);
    root.querySelector('.lb-close').focus();
}

function close() {
    if (!root || root.hidden) return;
    root.hidden = true;
    img.removeAttribute('src');
    release?.();
    unlockScroll();
    lastFocus?.focus?.();
}

export function initLightbox() {
    document.addEventListener('click', (e) => {
        const a = e.target.closest('[data-lightbox-item]');
        if (!a) return;
        e.preventDefault();
        const list = [...a.closest('[data-lightbox]').querySelectorAll('[data-lightbox-item]')];
        open(list, list.indexOf(a));
    });
    document.addEventListener('keydown', (e) => {
        if (!root || root.hidden) return;
        if (e.key === 'Escape') { e.preventDefault(); close(); }
        else if (e.key === 'ArrowLeft') show(index - 1);
        else if (e.key === 'ArrowRight') show(index + 1);
    });
}

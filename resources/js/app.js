import './bootstrap';
import { createIcons, icons } from 'lucide';
import { initImageFields } from './image-field';
import { enhanceForms } from './ajax-form';
import { showQueuedToast } from './ui';
import { initLivePreview } from './live-preview';
import { initDashboard } from './dashboard';
import { initLightbox } from './lightbox';
import { initAdminNav } from './admin-nav';
import { initPrayerBar } from './prayer-bar';
import { initDrawer } from './drawer';

document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });
    initImageFields();
    enhanceForms();
    showQueuedToast();
    initLivePreview();
    initDashboard();
    initLightbox();
    initAdminNav();
    initPrayerBar();
    initDrawer();

    document.querySelector('[data-menu-toggle]')?.addEventListener('click', () => document.querySelector('[data-menu]')?.classList.toggle('open'));
    document.querySelectorAll('.nav-group > button').forEach(button => button.addEventListener('click', () => button.parentElement.classList.toggle('open')));

    // Delegasi event: tetap bekerja untuk konten yang diganti oleh navigasi tanpa reload
    document.addEventListener('submit', (event) => {
        const form = event.target.closest?.('form[data-confirm]');
        if (form && !confirm(form.dataset.confirm)) event.preventDefault();
    });
});

// Tombol "Salin" (data-copy) + tampilkan kolom kode hanya pada mode kode undangan
document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-copy]');
    if (!btn) return;
    try {
        await navigator.clipboard.writeText(btn.dataset.copy);
        const { toast } = await import('./ui');
        toast('Tautan disalin.');
    } catch (err) { window.prompt('Salin tautan ini:', btn.dataset.copy); }
});
document.addEventListener('change', (e) => {
    const sel = e.target.closest('[data-reg-mode]');
    if (!sel) return;
    const box = document.querySelector('[data-reg-code]');
    if (box) box.hidden = sel.value !== 'code';
});

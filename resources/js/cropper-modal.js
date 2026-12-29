// Modal crop foto (Cropper.js, dibundel Vite — bukan CDN).
// cropImage(fileOrBlob, {aspect, name, position, total}) -> Promise<{ file } | { skip: true } | null>
import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';
import { createIcons, icons } from 'lucide';
import { lockScroll, unlockScroll, trapFocus } from './ui';

const RATIOS = [
    ['16:9', 16 / 9], ['4:3', 4 / 3], ['1:1', 1], ['3:4', 3 / 4], ['9:16', 9 / 16], ['free', NaN],
];
export const MAX_EDGE = 1600;
export const MAX_FILE = 3 * 1024 * 1024;
const QUALITIES = [0.85, 0.75, 0.65, 0.55];

const ratioOf = (aspect) => {
    const hit = RATIOS.find(([k]) => k === aspect);
    return hit ? hit[1] : 16 / 9;
};

let root; let imgEl; let cropper; let release; let lastFocus; let objectUrl; let resolver; let flipX = 1; let flipY = 1;

function icon(name) { return `<i data-lucide="${name}"></i>`; }

function build() {
    if (root) return;
    root = document.createElement('div');
    root.className = 'crop-modal';
    root.hidden = true;
    root.setAttribute('role', 'dialog');
    root.setAttribute('aria-modal', 'true');
    root.setAttribute('aria-labelledby', 'crop-title');
    root.innerHTML = `
        <div class="crop-backdrop" data-crop-cancel></div>
        <div class="crop-dialog">
            <header class="crop-head">
                <h2 id="crop-title">Potong foto</h2>
                <span class="crop-count" data-crop-count></span>
                <button type="button" class="crop-icon-btn" data-crop-cancel aria-label="Tutup tanpa memakai foto ini">${icon('x')}</button>
            </header>
            <div class="crop-stage"><img alt="Foto yang akan dipotong"></div>
            <div class="crop-tools">
                <div class="crop-group" role="group" aria-label="Rasio">
                    ${RATIOS.map(([k]) => `<button type="button" class="crop-chip" data-ratio="${k}" aria-pressed="false">${k === 'free' ? 'Bebas' : k}</button>`).join('')}
                </div>
                <div class="crop-group" role="group" aria-label="Alat">
                    <button type="button" class="crop-icon-btn" data-act="zoom-out" aria-label="Perkecil">${icon('zoom-out')}</button>
                    <button type="button" class="crop-icon-btn" data-act="zoom-in" aria-label="Perbesar">${icon('zoom-in')}</button>
                    <button type="button" class="crop-icon-btn" data-act="rotate-left" aria-label="Putar kiri">${icon('rotate-ccw')}</button>
                    <button type="button" class="crop-icon-btn" data-act="rotate-right" aria-label="Putar kanan">${icon('rotate-cw')}</button>
                    <button type="button" class="crop-icon-btn" data-act="flip-h" aria-label="Balik horizontal">${icon('flip-horizontal-2')}</button>
                    <button type="button" class="crop-icon-btn" data-act="flip-v" aria-label="Balik vertikal">${icon('flip-vertical-2')}</button>
                    <button type="button" class="crop-icon-btn" data-act="reset" aria-label="Atur ulang">${icon('refresh-cw')}</button>
                </div>
            </div>
            <footer class="crop-foot">
                <button type="button" class="btn btn-muted" data-crop-skip>Lewati crop</button>
                <span class="crop-spacer"></span>
                <button type="button" class="btn btn-muted" data-crop-cancel>Batal</button>
                <button type="button" class="btn btn-primary" data-crop-apply>Pakai</button>
            </footer>
        </div>`;
    document.body.append(root);
    imgEl = root.querySelector('img');
    createIcons({ icons });

    root.addEventListener('click', (e) => {
        const t = e.target.closest('button, [data-crop-cancel]');
        if (!t || !cropper && !t.hasAttribute('data-crop-cancel')) return;
        if (t.hasAttribute('data-crop-cancel')) return finish(null);
        if (t.hasAttribute('data-crop-skip')) return finish({ skip: true });
        if (t.hasAttribute('data-crop-apply')) return apply();
        if (t.dataset.ratio) {
            cropper.setAspectRatio(ratioOf(t.dataset.ratio));
            markRatio(t.dataset.ratio);
            return;
        }
        switch (t.dataset.act) {
            case 'zoom-in': cropper.zoom(0.1); break;
            case 'zoom-out': cropper.zoom(-0.1); break;
            case 'rotate-left': cropper.rotate(-90); break;
            case 'rotate-right': cropper.rotate(90); break;
            case 'flip-h': flipX *= -1; cropper.scaleX(flipX); break;
            case 'flip-v': flipY *= -1; cropper.scaleY(flipY); break;
            case 'reset': flipX = 1; flipY = 1; cropper.reset(); break;
            default:
        }
    });

    // Esc menutup modal crop saja (tidak ikut menutup modal di belakangnya); fase capture agar jalan walau fokus hilang
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && root && !root.hidden) { e.stopImmediatePropagation(); e.preventDefault(); finish(null); }
    }, true);
}

function markRatio(aspect) {
    root.querySelectorAll('[data-ratio]').forEach((b) => b.setAttribute('aria-pressed', b.dataset.ratio === aspect ? 'true' : 'false'));
}

function finish(result) {
    if (!resolver) return;
    const done = resolver;
    resolver = null;
    cropper?.destroy();
    cropper = null;
    if (objectUrl) URL.revokeObjectURL(objectUrl);
    objectUrl = null;
    root.hidden = true;
    release?.();
    unlockScroll();
    lastFocus?.focus?.();
    done(result);
}

function toBlob(canvas, type, quality) {
    return new Promise((resolve) => canvas.toBlob(resolve, type, quality));
}

/** Canvas -> File (WebP kualitas ~0,85; JPEG bila WebP tidak didukung); mengecil bertahap bila > 3 MB. */
export async function canvasToFile(canvas, baseName) {
    let work = canvas;
    for (let shrink = 0; shrink < 4; shrink++) {
        for (const q of QUALITIES) {
            let blob = await toBlob(work, 'image/webp', q);
            let ext = 'webp';
            if (!blob || blob.type !== 'image/webp') {
                const flat = document.createElement('canvas');
                flat.width = work.width; flat.height = work.height;
                const ctx = flat.getContext('2d');
                ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, flat.width, flat.height); ctx.drawImage(work, 0, 0);
                blob = await toBlob(flat, 'image/jpeg', q);
                ext = 'jpg';
            }
            if (blob && blob.size <= MAX_FILE) {
                return new File([blob], `${baseName}.${ext}`, { type: blob.type, lastModified: Date.now() });
            }
        }
        const smaller = document.createElement('canvas');
        smaller.width = Math.round(work.width * 0.8); smaller.height = Math.round(work.height * 0.8);
        smaller.getContext('2d').drawImage(work, 0, 0, smaller.width, smaller.height);
        work = smaller;
    }
    return null;
}

async function apply() {
    const canvas = cropper.getCroppedCanvas({ maxWidth: MAX_EDGE, maxHeight: MAX_EDGE, imageSmoothingQuality: 'high' });
    if (!canvas) return;
    const btn = root.querySelector('[data-crop-apply]');
    btn.disabled = true;
    const base = (root.dataset.name || 'foto').replace(/\.[^.]+$/, '').replace(/[^\w-]+/g, '-').slice(0, 60) || 'foto';
    const file = await canvasToFile(canvas, base);
    btn.disabled = false;
    finish(file ? { file } : { error: 'Foto terlalu besar. Coba potong area yang lebih kecil.' });
}

export function cropImage(blob, { aspect = '16:9', name = 'foto', position = 1, total = 1 } = {}) {
    build();
    if (resolver) finish(null);

    return new Promise((resolve) => {
        resolver = resolve;
        lastFocus = document.activeElement;
        root.dataset.name = name;
        root.querySelector('[data-crop-count]').textContent = total > 1 ? `Foto ${position} dari ${total}` : '';
        flipX = 1; flipY = 1;
        objectUrl = URL.createObjectURL(blob);
        root.hidden = false;
        lockScroll();
        release = trapFocus(root);
        markRatio(aspect);

        imgEl.onload = () => {
            cropper?.destroy();
            cropper = new Cropper(imgEl, {
                viewMode: 1, dragMode: 'move', autoCropArea: 1, background: false, responsive: true,
                checkOrientation: true, aspectRatio: ratioOf(aspect), guides: true, center: true, highlight: false,
                toggleDragModeOnDblclick: false,
            });
            root.querySelector('[data-crop-apply]').focus();
        };
        imgEl.onerror = () => finish({ error: 'File ini tidak bisa dibuka sebagai gambar.' });
        imgEl.src = objectUrl;

    });
}

// Pengelola foto di form: pilih/seret -> crop satu per satu -> daftar thumbnail yang bisa
// diurutkan (seret), dihapus, dan di-crop ulang. Foto pertama = sampul.
import { createIcons, icons } from 'lucide';
import { cropImage, canvasToFile, MAX_EDGE, MAX_FILE } from './cropper-modal';
import { toast } from './ui';

const ALLOWED = ['image/jpeg', 'image/png', 'image/webp'];
const MAX_COUNT = 20;
const MAX_TOTAL = 7.5 * 1024 * 1024; // di bawah post_max_size PHP bawaan (8 MB)
const MAX_ORIGINAL = 25 * 1024 * 1024; // foto asli boleh besar; hasil crop yang dibatasi 3 MB
const mb = (n) => `${(n / 1024 / 1024).toFixed(1)} MB`;
let uid = 0;

function initField(field) {
    if (field.dataset.imageReady) return;
    field.dataset.imageReady = '1';

    const input = field.querySelector('[data-upload-input]');
    const list = field.querySelector('[data-upload-list]');
    const drop = field.querySelector('[data-upload-drop]');
    if (!input || !list) return;

    const aspect = field.dataset.aspect || '16:9';
    const single = field.dataset.multiple === '0'; // mis. logo: hanya satu gambar, foto baru menggantikan yang lama
    const maxCount = single ? 1 : MAX_COUNT;
    const hidden = document.createElement('div');
    hidden.hidden = true;
    field.append(hidden);

    let existing = [];
    try { existing = JSON.parse(field.dataset.existing || '[]'); } catch (e) { existing = []; }

    let items = existing.map((p) => ({ id: ++uid, kind: 'existing', path: p.path, url: p.url, name: p.path.split('/').pop(), caption: p.caption || '' }));
    const removed = new Set();
    let busy = false;

    const newItems = () => items.filter((i) => i.kind === 'new');
    const totalNew = () => newItems().reduce((n, i) => n + i.file.size, 0);

    function sync() {
        // file baru (urut sesuai daftar) -> input[type=file]
        try {
            const dt = new DataTransfer();
            newItems().forEach((i) => dt.items.add(i.file));
            input.files = dt.files;
        } catch (e) { /* browser lama */ }

        let n = 0;
        const order = items.map((i) => (i.kind === 'existing' ? `e:${i.path}` : `n:${n++}`));
        hidden.innerHTML = '';
        removed.forEach((path) => {
            const h = document.createElement('input');
            h.type = 'hidden'; h.name = 'remove_images[]'; h.value = path;
            hidden.append(h);
        });
        const o = document.createElement('input');
        o.type = 'hidden'; o.name = 'images_order'; o.value = JSON.stringify(order);
        hidden.append(o);

        // keterangan per foto: token yang sama dengan images_order
        const caps = {};
        let k = 0;
        items.forEach((i) => { const token = i.kind === 'existing' ? `e:${i.path}` : `n:${k++}`; caps[token] = (i.caption || '').trim(); });
        const c = document.createElement('input');
        c.type = 'hidden'; c.name = 'images_captions'; c.value = JSON.stringify(caps);
        hidden.append(c);
    }

    function render() {
        list.innerHTML = '';
        items.forEach((item, index) => {
            const li = document.createElement('li');
            li.className = `upload-thumb${index === 0 ? ' is-cover' : ''}`;
            li.draggable = true;
            li.dataset.id = item.id;
            li.innerHTML = `
                <img alt="Foto ${index + 1}" loading="lazy">
                ${index === 0 && !single ? '<em>Sampul</em>' : ''}
                <span class="thumb-name"></span>
                ${single ? '' : `<input type="text" class="thumb-caption" maxlength="200" placeholder="Keterangan foto (opsional)" aria-label="Keterangan foto ${index + 1}">`}
                <div class="thumb-actions">
                    <button type="button" data-do="left" aria-label="Geser ke kiri" ${index === 0 ? 'disabled' : ''}><i data-lucide="arrow-left"></i></button>
                    <button type="button" data-do="right" aria-label="Geser ke kanan" ${index === items.length - 1 ? 'disabled' : ''}><i data-lucide="arrow-right"></i></button>
                    <button type="button" data-do="crop" aria-label="Potong ulang"><i data-lucide="crop"></i></button>
                    <button type="button" data-do="remove" class="is-danger" aria-label="Hapus foto"><i data-lucide="trash-2"></i></button>
                </div>`;
            li.querySelector('img').src = item.url;
            const capInput = li.querySelector('.thumb-caption');
            if (capInput) {
                capInput.value = item.caption || '';
                capInput.draggable = false;
                capInput.addEventListener('input', () => { item.caption = capInput.value; sync(); });
                capInput.addEventListener('mousedown', (e) => e.stopPropagation()); // agar teks bisa dipilih tanpa memicu seret
            }
            li.querySelector('.thumb-name').textContent = item.kind === 'new' ? `${item.name} · ${mb(item.file.size)}` : 'Tersimpan';
            list.append(li);
        });
        createIcons({ icons });
        sync();
    }

    function move(from, to) {
        if (to < 0 || to >= items.length || from === to) return;
        items.splice(to, 0, items.splice(from, 1)[0]);
        render();
    }

    list.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-do]');
        const li = e.target.closest('.upload-thumb');
        if (!btn || !li || busy) return;
        const index = items.findIndex((i) => String(i.id) === li.dataset.id);
        const item = items[index];
        switch (btn.dataset.do) {
            case 'left': move(index, index - 1); break;
            case 'right': move(index, index + 1); break;
            case 'remove':
                if (item.kind === 'existing') removed.add(item.path); else URL.revokeObjectURL(item.url);
                items.splice(index, 1);
                render();
                break;
            case 'crop': await recrop(index); break;
            default:
        }
    });

    async function recrop(index) {
        const item = items[index];
        busy = true;
        try {
            let blob;
            if (item.kind === 'new') blob = item.file;
            else {
                const res = await fetch(item.url, { credentials: 'same-origin' });
                if (!res.ok) throw new Error('fetch');
                blob = await res.blob();
            }
            const out = await cropImage(blob, { aspect, name: item.name });
            if (!out) return;
            if (out.error) { toast(out.error, 'error'); return; }
            const file = out.skip ? await fromOriginal(blob, item.name) : out.file;
            if (!file) { toast('Foto terlalu besar.', 'error'); return; }
            if (totalNew() - (item.kind === 'new' ? item.file.size : 0) + file.size > MAX_TOTAL) {
                toast(`Total ukuran foto baru melebihi ${mb(MAX_TOTAL)}. Simpan dulu, lalu tambah sisanya.`, 'error');
                return;
            }
            if (item.kind === 'existing') removed.add(item.path); else URL.revokeObjectURL(item.url);
            items[index] = { id: ++uid, kind: 'new', file, url: URL.createObjectURL(file), name: file.name, caption: item.caption || '' };
            render();
        } catch (e) {
            toast('Foto tidak bisa dibuka untuk dipotong ulang.', 'error');
        } finally { busy = false; }
    }

    // "Lewati crop": pakai foto apa adanya; bila > 3 MB atau bukan format yang diizinkan, kecilkan otomatis
    async function fromOriginal(blob, name) {
        const type = blob.type;
        if (ALLOWED.includes(type) && blob.size <= MAX_FILE) {
            return blob instanceof File ? blob : new File([blob], name, { type });
        }
        const bitmap = await createImageBitmap(blob);
        const scale = Math.min(1, MAX_EDGE / Math.max(bitmap.width, bitmap.height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(bitmap.width * scale); canvas.height = Math.round(bitmap.height * scale);
        canvas.getContext('2d').drawImage(bitmap, 0, 0, canvas.width, canvas.height);
        return canvasToFile(canvas, name.replace(/\.[^.]+$/, '') || 'foto');
    }

    async function addFiles(fileList) {
        if (busy) return;
        const files = Array.from(fileList);
        if (!files.length) return;
        busy = true;
        const problems = [];
        let position = 0;
        try {
            for (const original of files) {
                position++;
                if (!ALLOWED.includes(original.type)) { problems.push(`${original.name}: format harus JPG, PNG, atau WebP`); continue; }
                if (original.size > MAX_ORIGINAL) { problems.push(`${original.name}: ${mb(original.size)} terlalu besar (maks. 25 MB)`); continue; }
                if (!single && items.length >= maxCount) { problems.push(`${original.name}: maksimal ${maxCount} foto`); continue; }

                const out = await cropImage(original, { aspect, name: original.name, position, total: files.length });
                if (!out) continue; // dibatalkan
                if (out.error) { problems.push(`${original.name}: ${out.error}`); continue; }
                const file = out.skip ? await fromOriginal(original, original.name) : out.file;
                if (!file) { problems.push(`${original.name}: tidak bisa dikecilkan di bawah 3 MB`); continue; }
                if (totalNew() + file.size > MAX_TOTAL) { problems.push(`${original.name}: total ukuran foto baru melebihi ${mb(MAX_TOTAL)} — simpan dulu lalu tambah sisanya`); continue; }

                if (single) { // ganti gambar lama
                    items.forEach((i) => { if (i.kind === 'existing') removed.add(i.path); else URL.revokeObjectURL(i.url); });
                    items = [];
                }
                items.push({ id: ++uid, kind: 'new', file, url: URL.createObjectURL(file), name: file.name, caption: '' });
                render();
            }
        } finally {
            busy = false;
            input.value = '';
            render();
        }
        if (problems.length) toast(problems.join('\n'), 'error', 9000);
    }

    input.addEventListener('change', () => {
        // `change` juga terpicu saat kita menulis ulang input.files; hanya proses pilihan baru dari pengguna
        if (busy) return;
        const picked = Array.from(input.files).filter((f) => !newItems().some((i) => i.file === f));
        addFiles(picked);
    });

    if (drop) {
        ['dragenter', 'dragover'].forEach((t) => drop.addEventListener(t, (e) => { if (e.dataTransfer?.types?.includes('Files')) { e.preventDefault(); drop.classList.add('is-drag'); } }));
        ['dragleave', 'drop'].forEach((t) => drop.addEventListener(t, (e) => { e.preventDefault(); drop.classList.remove('is-drag'); }));
        drop.addEventListener('drop', (e) => { if (e.dataTransfer?.files?.length) addFiles(e.dataTransfer.files); });
    }

    // Seret thumbnail untuk mengubah urutan
    let dragId = null;
    list.addEventListener('dragstart', (e) => {
        const li = e.target.closest('.upload-thumb');
        if (!li) return;
        dragId = li.dataset.id;
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', dragId);
        li.classList.add('is-dragging');
    });
    list.addEventListener('dragend', () => { dragId = null; list.querySelectorAll('.is-dragging').forEach((n) => n.classList.remove('is-dragging')); render(); });
    list.addEventListener('dragover', (e) => {
        if (dragId === null) return;
        e.preventDefault();
        const over = e.target.closest('.upload-thumb');
        if (!over || over.dataset.id === dragId) return;
        const from = items.findIndex((i) => String(i.id) === dragId);
        const to = items.findIndex((i) => String(i.id) === over.dataset.id);
        if (from !== to) {
            items.splice(to, 0, items.splice(from, 1)[0]);
            // pindahkan node langsung agar drag tidak terputus (render penuh saat dragend)
            const dragged = [...list.children].find((n) => n.dataset.id === dragId);
            list.insertBefore(dragged, from < to ? over.nextSibling : over);
        }
    });

    render();
}

export function initImageFields(root = document) {
    root.querySelectorAll('[data-upload-field]').forEach(initField);
}

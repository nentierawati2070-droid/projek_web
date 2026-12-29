// Form admin lewat XHR: progres unggah, galat validasi per field, toast sukses.
// Aktif untuk form yang memuat foto atau punya atribut data-ajax. Controller tidak perlu diubah:
// redirect dari server dijadikan JSON oleh middleware JsonifyRedirects.
import { toast, queueToast } from './ui';

function clearErrors(form) {
    form.querySelectorAll('[data-ajax-error]').forEach((n) => n.remove());
}

function showErrors(form, errors) {
    clearErrors(form);
    let first = null;
    Object.entries(errors).forEach(([key, messages]) => {
        const base = key.split('.')[0];
        const control = form.querySelector(`[name="${base}"], [name="${base}[]"], [name^="${base}["]`);
        const host = base === 'images' ? form.querySelector('[data-upload-field]') : control?.closest('label, .upload-field');
        const small = document.createElement('small');
        small.className = 'field-error';
        small.dataset.ajaxError = '1';
        small.textContent = messages[0];
        (host || form).append(small);
        if (!first && control) first = control;
        else if (!first && host) first = host;
    });
    first?.scrollIntoView?.({ block: 'center', behavior: 'smooth' });
    if (first?.focus) first.focus({ preventScroll: true });
}

function progressBar(form) {
    let bar = form.querySelector('.upload-progress');
    if (!bar) {
        bar = document.createElement('div');
        bar.className = 'upload-progress';
        bar.setAttribute('role', 'progressbar');
        bar.setAttribute('aria-valuemin', '0');
        bar.setAttribute('aria-valuemax', '100');
        bar.innerHTML = '<span></span><b></b>';
        (form.querySelector('.form-actions') || form).before(bar);
    }
    return bar;
}

function setProgress(bar, percent, label) {
    bar.hidden = false;
    bar.querySelector('span').style.width = `${percent}%`;
    bar.querySelector('b').textContent = label ?? `${percent}%`;
    bar.setAttribute('aria-valuenow', String(percent));
}

function onSubmit(event) {
    const form = event.currentTarget;
    event.preventDefault();
    if (form.dataset.confirm && !confirm(form.dataset.confirm)) return;
    if (form.dataset.busy) return;

    const data = new FormData(form);
    const hasFiles = [...data.entries()].some(([, v]) => v instanceof File && v.size > 0);
    const buttons = form.querySelectorAll('[type="submit"]');
    const bar = progressBar(form);
    clearErrors(form);

    form.dataset.busy = '1';
    buttons.forEach((b) => { b.disabled = true; });
    setProgress(bar, 0, hasFiles ? 'Mengunggah… 0%' : 'Menyimpan…');

    const xhr = new XMLHttpRequest();
    xhr.open('POST', form.action);
    xhr.setRequestHeader('Accept', 'application/json');
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

    if (xhr.upload && hasFiles) {
        xhr.upload.onprogress = (e) => {
            if (e.lengthComputable) setProgress(bar, Math.round((e.loaded / e.total) * 100), `Mengunggah… ${Math.round((e.loaded / e.total) * 100)}%`);
        };
    }

    const finish = () => {
        delete form.dataset.busy;
        buttons.forEach((b) => { b.disabled = false; });
        bar.hidden = true;
    };

    xhr.onload = () => {
        let json = {};
        try { json = JSON.parse(xhr.responseText); } catch (e) { /* bukan JSON */ }

        if (xhr.status >= 200 && xhr.status < 300) {
            setProgress(bar, 100, 'Selesai');
            const detail = { ...json, form };
            const evt = new CustomEvent('ajax:success', { bubbles: true, cancelable: true, detail });
            form.dispatchEvent(evt);
            finish();
            if (evt.defaultPrevented) return; // pemanggil (mis. modal dashboard) menangani sendiri
            queueToast(json.message || 'Tersimpan.');
            const target = json.redirect;
            if (!target || target === location.href) location.reload(); else location.assign(target);
            return;
        }

        finish();
        if (xhr.status === 401 || xhr.status === 419) { location.assign(json.login || '/admin/login'); return; }
        if (xhr.status === 422 && json.errors) {
            showErrors(form, json.errors);
            toast('Periksa kembali isian yang bertanda merah.', 'error');
            return;
        }
        if (xhr.status === 413) { toast('Total ukuran file terlalu besar untuk server. Kurangi jumlah foto lalu coba lagi.', 'error', 8000); return; }
        toast(json.message || `Terjadi kesalahan di server (kode ${xhr.status}).`, 'error', 8000);
    };
    xhr.onerror = () => { finish(); toast('Koneksi terputus. Periksa jaringan lalu coba lagi.', 'error', 8000); };

    xhr.send(data);
}

export function enhanceForms(root = document) {
    root.querySelectorAll('form').forEach((form) => {
        if (form.dataset.ajaxReady) return;
        if (!form.hasAttribute('data-ajax') && !form.querySelector('[data-upload-field]')) return;
        form.dataset.ajaxReady = '1';
        form.addEventListener('submit', onSubmit);
    });
}

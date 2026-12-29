// Pratinjau langsung teks hero: <textarea data-preview-target="#id"> -> tampil seperti di beranda.
export function initLivePreview(root = document) {
    root.querySelectorAll('[data-preview-target]').forEach((field) => {
        if (field.dataset.previewReady) return;
        field.dataset.previewReady = '1';
        const target = document.querySelector(field.dataset.previewTarget);
        if (!target) return;

        const update = () => {
            const text = field.value.trim();
            target.classList.toggle('is-short', text.length > 0 && text.length < 30);
            target.textContent = text
                ? text
                : 'Pratinjau: kalimat bawaan beranda akan dipakai.';
            target.dataset.count = `${text.length}/255`;
        };
        field.addEventListener('input', update);
        update();
    });
}

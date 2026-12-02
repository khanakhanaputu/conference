import Quill from 'quill';

// Sidebar mobile
const sidebar = document.getElementById('admin-sidebar');
const backdrop = document.getElementById('admin-backdrop');
const openBtn = document.getElementById('sidebar-open');
const closeSidebar = () => {
    sidebar?.classList.add('-translate-x-full');
    backdrop?.classList.add('hidden');
};
openBtn?.addEventListener('click', () => {
    sidebar?.classList.remove('-translate-x-full');
    backdrop?.classList.remove('hidden');
});
backdrop?.addEventListener('click', closeSidebar);

// Konfirmasi hapus
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

// Pratinjau gambar yang baru dipilih
document.querySelectorAll('input[type="file"][data-preview]').forEach((input) => {
    input.addEventListener('change', () => {
        const target = document.getElementById(input.dataset.preview);
        const file = input.files?.[0];
        if (!target || !file) return;
        target.src = URL.createObjectURL(file);
        target.closest('[data-preview-wrap]')?.classList.remove('hidden');
    });
});

// Editor teks kaya: setiap <textarea data-editor> diubah menjadi editor Quill.
document.querySelectorAll('textarea[data-editor]').forEach((textarea) => {
    const holder = document.createElement('div');
    textarea.after(holder);
    textarea.classList.add('hidden');

    const quill = new Quill(holder, {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ header: [2, 3, false] }],
                ['bold', 'italic', 'underline'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['blockquote', 'link'],
                ['clean'],
            ],
        },
    });

    if (textarea.value.trim()) {
        quill.clipboard.dangerouslyPasteHTML(textarea.value);
    }

    // getSemanticHTML() menghasilkan <ul>/<ol> standar, bukan format internal Quill.
    textarea.form?.addEventListener('submit', () => {
        textarea.value = quill.getText().trim() === '' && !quill.root.querySelector('img')
            ? ''
            : quill.getSemanticHTML().replace(/&nbsp;/g, ' ');
    });
});

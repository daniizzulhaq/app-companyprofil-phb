import './bootstrap';
import Alpine from 'alpinejs';
import Sortable from 'sortablejs';

window.Alpine = Alpine;
window.Sortable = Sortable;

// Validasi dilakukan di server (pesan tampil per field & per tab bahasa); hindari browser memblokir submit karena field di tab tersembunyi.
document.addEventListener('DOMContentLoaded', () => document.querySelectorAll('main form').forEach((form) => (form.noValidate = true)));

document.addEventListener('alpine:init', () => {
    // Toast notifikasi
    Alpine.data('toasts', (initial = []) => ({
        items: [],
        init() {
            initial.forEach((t) => this.push(t));
            window.addEventListener('toast', (e) => this.push(e.detail));
        },
        push({ type = 'success', message = '' }) {
            if (!message) return;
            const id = Date.now() + Math.random();
            this.items.push({ id, type, message });
            setTimeout(() => this.remove(id), 5000);
        },
        remove(id) {
            this.items = this.items.filter((t) => t.id !== id);
        },
    }));

    // Modal konfirmasi hapus (global)
    Alpine.data('confirmDialog', () => ({
        open: false,
        form: null,
        message: '',
        ask(detail) {
            this.form = detail.form;
            this.message = detail.message || 'Data yang dihapus tidak dapat dikembalikan.';
            this.open = true;
        },
        confirm() {
            if (this.form) this.form.submit();
            this.open = false;
        },
    }));

    // Preview gambar sebelum upload
    Alpine.data('imagePreview', (current = null) => ({
        preview: current,
        error: '',
        pick(event, maxKb = 4096) {
            const file = event.target.files[0];
            this.error = '';
            if (!file) return;
            if (file.size > maxKb * 1024) {
                this.error = `Ukuran file maksimal ${Math.round(maxKb / 1024)} MB.`;
                event.target.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => (this.preview = e.target.result);
            reader.readAsDataURL(file);
        },
    }));

    // Preview banyak gambar (galeri)
    Alpine.data('multiPreview', () => ({
        previews: [],
        pick(event) {
            this.previews = [];
            [...event.target.files].forEach((file) => {
                const reader = new FileReader();
                reader.onload = (e) => this.previews.push(e.target.result);
                reader.readAsDataURL(file);
            });
        },
    }));

    // Urutan section beranda (drag & drop). Urutan & visibilitas dibaca dari DOM saat form dikirim.
    Alpine.data('sectionSorter', () => ({
        init() {
            Sortable.create(this.$refs.list, { handle: '[data-handle]', animation: 180, ghostClass: 'opacity-40', forceFallback: true, fallbackOnBody: true });
            this.$el.closest('form')?.addEventListener('submit', () => {
                this.$refs.input.value = JSON.stringify(
                    [...this.$refs.list.children].map((li) => ({ key: li.dataset.key, visible: li.dataset.visible === 'true' })),
                );
            });
        },
    }));

    // Statistik hero (repeater)
    Alpine.data('repeater', (rows = [], blank = {}) => ({
        rows,
        add() {
            this.rows.push({ ...blank });
        },
        remove(index) {
            this.rows.splice(index, 1);
        },
    }));

    // Slug otomatis dari judul
    Alpine.data('slugger', (initialSlug = '', locked = false) => ({
        slug: initialSlug,
        touched: locked,
        fromTitle(title) {
            if (this.touched) return;
            this.slug = title
                .toString()
                .normalize('NFKD')
                .replace(/[̀-ͯ]/g, '')
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/[\s_-]+/g, '-')
                .replace(/^-+|-+$/g, '');
        },
    }));
});

// Rich text editor (TinyMCE dari CDN, dimuat hanya di halaman yang membutuhkan)
window.initEditors = function (uploadUrl, csrf) {
    if (!window.tinymce) return;
    window.tinymce.init({
        selector: 'textarea[data-editor]',
        license_key: 'gpl',
        height: 420,
        menubar: false,
        branding: false,
        promotion: false,
        plugins: 'link lists image table code autoresize media',
        toolbar: 'undo redo | blocks | bold italic underline | bullist numlist blockquote | link image media table | code',
        block_formats: 'Paragraf=p; Judul 2=h2; Judul 3=h3; Judul 4=h4',
        content_style: 'body{font-family:Inter,system-ui,sans-serif;font-size:15px;line-height:1.7}',
        relative_urls: false,
        convert_urls: false,
        images_upload_handler: (blobInfo) =>
            new Promise((resolve, reject) => {
                const data = new FormData();
                data.append('file', blobInfo.blob(), blobInfo.filename());
                window.axios
                    .post(uploadUrl, data, { headers: { 'X-CSRF-TOKEN': csrf } })
                    .then((res) => resolve(res.data.location))
                    .catch((err) => reject(err.response?.data?.message || 'Upload gagal'));
            }),
        setup: (editor) => editor.on('change', () => editor.save()),
    });
};

Alpine.start();

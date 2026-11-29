/**
 * Gallery manager: drag & drop / multi-select upload with progress,
 * client-side downscaling of very large phone photos (saves mobile data),
 * caption editing, delete, and reorder (drag or ← → buttons).
 * The server re-validates and re-encodes every file; this is only UX.
 */
import shrink from './shrink-image';

const ACCEPTED = ['image/jpeg', 'image/png', 'image/webp'];

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

function send(method, url, body, onProgress) {
    return new Promise((resolve) => {
        const xhr = new XMLHttpRequest();
        xhr.open(method, url);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-CSRF-TOKEN', csrf());
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        if (onProgress) xhr.upload.onprogress = (e) => e.lengthComputable && onProgress(e.loaded / e.total);
        xhr.onload = () => {
            let data = {};
            try { data = JSON.parse(xhr.responseText); } catch { /* non-JSON error page */ }
            resolve({ ok: xhr.status >= 200 && xhr.status < 300, status: xhr.status, data });
        };
        xhr.onerror = () => resolve({ ok: false, status: 0, data: {} });
        xhr.send(body);
    });
}

export default (config) => ({
    images: config.images,
    max: config.max,
    maxBytes: config.maxKb * 1024,
    m: config.messages,
    uploading: false,
    done: 0,
    total: 0,
    progress: 0,
    errors: [],
    notice: '',
    dragOver: false,
    dragIndex: null,

    get remaining() { return Math.max(0, this.max - this.images.length); },

    pick(event) { this.upload([...event.target.files]); event.target.value = ''; },
    drop(event) { this.dragOver = false; this.upload([...event.dataTransfer.files]); },

    async upload(files) {
        this.errors = [];
        this.notice = '';
        files = files.filter((f) => {
            if (!ACCEPTED.includes(f.type)) { this.errors.push(`${f.name}: ${this.m.invalid}`); return false; }
            return true;
        });
        if (files.length > this.remaining) {
            this.errors.push(this.m.limit);
            files = files.slice(0, this.remaining);
        }
        if (!files.length) return;

        this.uploading = true;
        this.total = files.length;
        this.done = 0;

        for (const original of files) {
            const file = await shrink(original);
            if (file.size > this.maxBytes) { this.errors.push(`${original.name}: ${this.m.tooBig}`); this.done++; continue; }

            const body = new FormData();
            body.append('photos[]', file);
            const res = await send('POST', config.uploadUrl, body, (p) => { this.progress = Math.round(p * 100); });
            if (res.ok) {
                this.images.push(...(res.data.images || []));
            } else {
                const first = res.data.errors ? Object.values(res.data.errors)[0][0] : (res.data.message || this.m.network);
                this.errors.push(`${original.name}: ${first}`);
            }
            this.done++;
            this.progress = 0;
        }

        this.uploading = false;
        if (this.done - this.errors.length > 0) this.notice = this.m.uploaded;
    },

    async remove(index) {
        if (!confirm(this.m.confirm)) return;
        const image = this.images[index];
        const res = await send('DELETE', image.delete_url, null);
        if (res.ok) this.images.splice(index, 1);
        else this.errors = [this.m.network];
    },

    async caption(image, value) {
        const body = new FormData();
        body.append('_method', 'PUT');
        body.append('caption_mr', value);
        const res = await send('POST', image.update_url, body);
        if (!res.ok) this.errors = [this.m.network];
    },

    move(from, to) {
        if (to < 0 || to >= this.images.length || from === to) return;
        const [item] = this.images.splice(from, 1);
        this.images.splice(to, 0, item);
        this.saveOrder();
    },

    dragStart(index) { this.dragIndex = index; },
    dropOn(index) { if (this.dragIndex !== null) this.move(this.dragIndex, index); this.dragIndex = null; },

    async saveOrder() {
        const body = new FormData();
        body.append('_method', 'PUT');
        this.images.forEach((img) => body.append('order[]', img.id));
        const res = await send('POST', config.reorderUrl, body);
        if (!res.ok) this.errors = [this.m.network];
    },
});

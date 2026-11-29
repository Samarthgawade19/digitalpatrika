/**
 * Single photo slot (bride / groom / couple / cover): instant upload on select,
 * preview, remove. Falls back to a normal form submit without JavaScript.
 */
import shrinkImage from './shrink-image';

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

export default (config) => ({
    url: config.url,
    busy: false,
    error: '',

    async upload(event) {
        const picked = event.target.files[0];
        if (!picked) return;
        this.busy = true;
        const file = await shrinkImage(picked);
        this.error = '';
        const body = new FormData();
        body.append('photo', file);
        try {
            const res = await fetch(config.uploadUrl, {
                method: 'POST', body, credentials: 'same-origin',
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok) this.url = data.url;
            else this.error = data.errors ? Object.values(data.errors)[0][0] : (data.message || config.networkError);
        } catch {
            this.error = config.networkError;
        }
        this.busy = false;
        event.target.value = '';
    },

    async remove() {
        this.busy = true;
        const body = new FormData();
        body.append('_method', 'DELETE');
        const res = await fetch(config.deleteUrl, {
            method: 'POST', body, credentials: 'same-origin',
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
        }).catch(() => null);
        if (res && res.ok) this.url = null;
        else this.error = config.networkError;
        this.busy = false;
    },
});

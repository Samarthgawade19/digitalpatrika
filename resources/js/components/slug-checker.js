/**
 * Live availability check for the invitation link (slug).
 * Calls the throttled server endpoint; the server is still the source of truth
 * and re-validates on save.
 */
export default (checkUrl, initial, messages = {}) => ({
    slug: initial,
    status: 'idle', // idle | checking | ok | bad
    message: '',
    url: '',
    suggestion: null,
    timer: null,

    check() {
        clearTimeout(this.timer);
        this.status = 'checking';
        this.message = messages.checking || '';
        this.timer = setTimeout(async () => {
            if (!this.slug) {
                this.status = 'idle';
                this.message = '';
                return;
            }
            try {
                const response = await fetch(`${checkUrl}?slug=${encodeURIComponent(this.slug)}`, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                const data = await response.json();
                this.status = data.available ? 'ok' : 'bad';
                this.message = data.message;
                this.url = data.url;
                this.suggestion = data.suggestion;
            } catch {
                this.status = 'idle';
                this.message = '';
            }
        }, 400);
    },

    useSuggestion() {
        this.slug = this.suggestion;
        this.check();
    },
});

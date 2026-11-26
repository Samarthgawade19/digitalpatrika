/**
 * Autosave for builder forms.
 *
 * - Saves (JSON) ~1.2s after the user stops typing, via the form's own action/method.
 * - Shows Marathi status text supplied by the server-rendered `messages`.
 * - Renders validation errors next to fields ([data-error-for="field"]).
 * - Warns before leaving the page while changes are unsaved.
 * - The normal submit buttons keep working without JavaScript.
 */
export default (messages = {}) => ({
    state: 'idle', // idle | dirty | saving | saved | error
    message: '',
    timer: null,
    controller: null,

    init() {
        this.$el.addEventListener('input', () => this.queue());
        this.$el.addEventListener('change', () => this.queue());
        this.$el.addEventListener('submit', () => {
            // A real submit is happening; do not warn about unsaved changes.
            this.state = 'saving';
            window.removeEventListener('beforeunload', this.beforeUnload);
        });

        this.beforeUnload = (event) => {
            if (this.state === 'dirty' || this.state === 'saving' || this.state === 'error') {
                event.preventDefault();
                event.returnValue = messages.unsaved || '';
            }
        };
        window.addEventListener('beforeunload', this.beforeUnload);
    },

    queue() {
        this.state = 'dirty';
        this.message = '';
        clearTimeout(this.timer);
        this.timer = setTimeout(() => this.save(), 1200);
    },

    async save() {
        if (this.controller) this.controller.abort();
        this.controller = new AbortController();
        this.state = 'saving';
        this.message = messages.saving || '';

        const form = this.$el;
        const body = new FormData(form);
        body.delete('next');

        try {
            const response = await fetch(form.action, {
                method: 'POST', // Laravel reads the spoofed _method (PUT) from the body
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body,
                signal: this.controller.signal,
                credentials: 'same-origin',
            });

            this.clearErrors();

            if (response.status === 422) {
                const data = await response.json();
                this.showErrors(data.errors || {});
                this.state = 'error';
                this.message = messages.failed || '';
                return;
            }
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const data = await response.json();
            this.state = 'saved';
            this.message = data.message || messages.saved || '';
            this.$dispatch('autosaved', data);
        } catch (error) {
            if (error.name === 'AbortError') return;
            this.state = 'error';
            this.message = messages.network || '';
        }
    },

    clearErrors() {
        this.$el.querySelectorAll('[data-error-for]').forEach((el) => {
            el.textContent = '';
            el.hidden = true;
        });
        this.$el.querySelectorAll('[aria-invalid="true"]').forEach((el) => el.removeAttribute('aria-invalid'));
    },

    showErrors(errors) {
        Object.entries(errors).forEach(([field, list]) => {
            const target = this.$el.querySelector(`[data-error-for="${CSS.escape(field)}"]`);
            if (target) {
                target.textContent = list[0];
                target.hidden = false;
            }
            const input = this.$el.querySelector(`[name="${CSS.escape(field)}"]`);
            if (input) input.setAttribute('aria-invalid', 'true');
        });
    },
});

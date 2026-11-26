import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';

// Alpine powers small interactive bits of the dashboard (menus, autosave, uploads).
// The public invitation pages do NOT load this bundle — they use their own tiny script.
Alpine.plugin(focus);
window.Alpine = Alpine;
Alpine.start();

import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import autosaveForm from './components/autosave-form';
import slugChecker from './components/slug-checker';

// Alpine powers small interactive bits of the dashboard (menus, autosave, uploads).
// The public invitation pages do NOT load this bundle — they use their own tiny script.
Alpine.plugin(focus);
Alpine.data('autosaveForm', autosaveForm);
Alpine.data('slugChecker', slugChecker);

window.Alpine = Alpine;
Alpine.start();

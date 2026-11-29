// Print buttons (used by the printable QR card). Kept external for the CSP.
document.querySelectorAll('[data-print]').forEach((el) => el.addEventListener('click', () => window.print()));

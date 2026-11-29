/**
 * Public invitation runtime (vanilla JS, no framework, a few KB).
 * Features: countdown, background video care, music toggle, scroll reveal,
 * gallery lightbox, scroll hint. Every feature degrades gracefully without JS.
 */
const DEVANAGARI = ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'];
const toDevanagari = (n) => String(n).padStart(2, '0').replace(/\d/g, (d) => DEVANAGARI[d]);
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.documentElement.classList.add('js'); // also set inline in <head> to avoid a flash

/* ---------- Countdown (target is an absolute ISO-8601 time with offset, e.g. +05:30) ---------- */
function initCountdowns() {
    document.querySelectorAll('[data-countdown]').forEach((el) => {
        const target = Date.parse(el.dataset.target);
        if (Number.isNaN(target)) return;
        const units = {};
        el.querySelectorAll('[data-unit]').forEach((u) => { units[u.dataset.unit] = u; });
        const grid = el.querySelector('.inv-countdown-grid');
        const done = el.querySelector('[data-countdown-done]');

        const tick = () => {
            const diff = target - Date.now();
            if (diff <= 0) {
                if (grid) grid.hidden = true;
                if (done) done.hidden = false;
                return false;
            }
            const s = Math.floor(diff / 1000);
            const values = { days: Math.floor(s / 86400), hours: Math.floor((s % 86400) / 3600), minutes: Math.floor((s % 3600) / 60), seconds: s % 60 };
            Object.entries(values).forEach(([k, v]) => { if (units[k]) units[k].textContent = toDevanagari(v); });
            return true;
        };
        if (tick()) {
            const timer = setInterval(() => { if (!tick()) clearInterval(timer); }, 1000);
        }
    });
}

/* ---------- Background videos: play only while visible, respect reduced motion ---------- */
function initBackgroundVideos() {
    const videos = document.querySelectorAll('video[data-bg-video]');
    if (!videos.length) return;
    if (reducedMotion) { videos.forEach((v) => { v.pause(); v.removeAttribute('autoplay'); }); return; }
    if (!('IntersectionObserver' in window)) return;
    const io = new IntersectionObserver((entries) => {
        entries.forEach(({ target, isIntersecting }) => {
            if (isIntersecting) target.play().catch(() => {});
            else target.pause();
        });
    }, { threshold: 0.1 });
    videos.forEach((v) => io.observe(v));
}

/* ---------- Music: browsers block audible autoplay, so start on first interaction ---------- */
function initMusic() {
    const audio = document.getElementById('inv-music');
    const btn = document.getElementById('inv-music-toggle');
    if (!audio || !btn) return;

    const setState = (playing) => {
        btn.setAttribute('aria-pressed', playing ? 'true' : 'false');
        btn.setAttribute('aria-label', playing ? btn.dataset.labelPause : btn.dataset.labelPlay);
    };
    const play = () => audio.play().then(() => setState(true)).catch(() => setState(false));

    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        if (audio.paused) play(); else { audio.pause(); setState(false); }
    });
    audio.addEventListener('pause', () => setState(false));
    audio.addEventListener('play', () => setState(true));

    if (audio.dataset.autoplay === '1') {
        audio.volume = 0.6;
        play(); // may be blocked; fall back to the first user gesture
        const startOnGesture = () => { if (audio.paused) play(); remove(); };
        const events = ['pointerdown', 'keydown', 'touchstart'];
        const remove = () => events.forEach((ev) => window.removeEventListener(ev, startOnGesture));
        events.forEach((ev) => window.addEventListener(ev, startOnGesture, { once: true, passive: true }));
    }
}

/* ---------- Scroll reveal ---------- */
function initReveal() {
    const items = document.querySelectorAll('.reveal');
    if (reducedMotion || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) { entry.target.classList.add('is-visible'); io.unobserve(entry.target); }
        });
    }, { rootMargin: '0px 0px -8% 0px' });
    items.forEach((el) => io.observe(el));
}

/* ---------- Gallery lightbox (native <dialog>, swipe + keyboard) ---------- */
function initLightbox() {
    const dialog = document.getElementById('inv-lightbox');
    const links = [...document.querySelectorAll('[data-lightbox]')];
    if (!dialog || !links.length || typeof dialog.showModal !== 'function') return;
    const img = document.getElementById('inv-lightbox-img');
    let index = 0;

    const show = (i) => {
        index = (i + links.length) % links.length;
        const thumb = links[index].querySelector('img');
        img.src = links[index].href;
        img.alt = thumb ? thumb.alt : '';
    };
    links.forEach((link, i) => link.addEventListener('click', (e) => { e.preventDefault(); show(i); dialog.showModal(); }));
    dialog.querySelector('[data-lightbox-close]').addEventListener('click', () => dialog.close());
    dialog.querySelector('[data-lightbox-prev]').addEventListener('click', () => show(index - 1));
    dialog.querySelector('[data-lightbox-next]').addEventListener('click', () => show(index + 1));
    dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
    dialog.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') show(index - 1);
        if (e.key === 'ArrowRight') show(index + 1);
    });
    let startX = null;
    dialog.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
    dialog.addEventListener('touchend', (e) => {
        if (startX === null) return;
        const dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
        startX = null;
    });
}

/* ---------- Scroll hint: hide once the guest starts scrolling ---------- */
function initScrollHint() {
    const hint = document.querySelector('[data-scroll-hint]');
    if (!hint) return;
    const onScroll = () => {
        if (window.scrollY > 120) { hint.classList.add('is-hidden'); window.removeEventListener('scroll', onScroll); }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
}

/* ---------- Share analytics: fire-and-forget beacon (survives navigation to WhatsApp) ---------- */
function initShareTracking() {
    document.querySelectorAll('[data-share-endpoint]').forEach((el) => {
        el.addEventListener('click', () => {
            const body = new URLSearchParams({ channel: el.dataset.shareChannel || 'other' });
            if (navigator.sendBeacon) navigator.sendBeacon(el.dataset.shareEndpoint, body);
            else fetch(el.dataset.shareEndpoint, { method: 'POST', body, keepalive: true }).catch(() => {});
        });
    });
}

initCountdowns();
initShareTracking();
initBackgroundVideos();
initMusic();
initReveal();
initLightbox();
initScrollHint();

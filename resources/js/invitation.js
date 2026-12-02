/**
 * Public invitation runtime (vanilla JS, no framework, a few KB).
 * Features: opening cover (with ?to= guest name), akshata blessing shower, countdown,
 * background video care, music toggle, scroll reveal, gallery lightbox, scroll hint.
 * Every feature degrades gracefully without JS (the cover is only shown when JS runs).
 */
const DEVANAGARI = ['०', '१', '२', '३', '४', '५', '६', '७', '८', '९'];
const toDevanagari = (n) => String(n).padStart(2, '0').replace(/\d/g, (d) => DEVANAGARI[d]);
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.documentElement.classList.add('js'); // also set inline in <head> to avoid a flash

/* ---------- Opening cover: doors / curtain / envelope, personalised with ?to=Guest ---------- */
function initOpener() {
    const opener = document.querySelector('[data-opener]');
    if (!opener) return;
    const root = document.documentElement;

    // Guest name is untrusted input: textContent only, whitespace-collapsed, max 60 characters.
    const guest = (new URLSearchParams(window.location.search).get('to') || '').replace(/\s+/g, ' ').trim().slice(0, 60);
    if (guest) {
        opener.querySelector('[data-opener-guest-name]').textContent = guest;
        opener.querySelector('[data-opener-guest]').hidden = false;
    }

    // Same visit, same page: don't make the guest open it again after a reload.
    const key = `inv-opened:${window.location.pathname}`;
    let seen = false;
    try { seen = sessionStorage.getItem(key) === '1'; } catch { /* storage blocked */ }
    if (seen && !guest) { opener.classList.add('is-gone'); return; }

    root.classList.add('inv-locked');
    const open = () => {
        if (opener.classList.contains('is-opening')) return;
        try { sessionStorage.setItem(key, '1'); } catch { /* storage blocked */ }
        opener.classList.add('is-opening');

        // Opening is a user gesture, so phones allow the music to start now.
        const audio = document.getElementById('inv-music');
        if (audio && audio.dataset.autoplay === '1' && audio.paused) audio.play().catch(() => {});

        setTimeout(() => {
            root.classList.remove('inv-locked');
            root.classList.add('inv-entering');
            window.dispatchEvent(new CustomEvent('inv:opened'));
        }, reducedMotion ? 50 : 850);
        setTimeout(() => opener.classList.add('is-gone'), reducedMotion ? 350 : 2700);
        setTimeout(() => root.classList.remove('inv-entering'), 4500);
    };

    opener.querySelector('[data-opener-open]').addEventListener('click', open);
    opener.addEventListener('click', (e) => { if (!e.target.closest('.inv-op-card')) open(); });
    opener.addEventListener('keydown', (e) => { if (e.key === 'Escape') open(); });
    opener.querySelector('[data-opener-open]').focus({ preventScroll: true });
}

/* ---------- Akshata: guests shower rice grains and petals on the couple ---------- */
function initAkshata() {
    const btn = document.querySelector('[data-akshata]');
    if (!btn) return;
    const toast = document.querySelector('[data-akshata-toast]');
    const grains = ['#fff4d6', '#fbe7b0', '#ffffff', '#f6d77a', '#e9b23a', '#d6283f'];
    const petals = ['#e8344e', '#f06b8c', '#ff9f1c', '#d81b60', '#ffd23f', '#ff6f3c'];
    const pick = (list) => list[Math.floor(Math.random() * list.length)];
    const rand = (min, max) => min + Math.random() * (max - min);

    const shower = (count) => {
        if (reducedMotion) return;
        const layer = document.createElement('div');
        layer.className = 'inv-akshata-layer';
        layer.setAttribute('aria-hidden', 'true');
        for (let i = 0; i < count; i++) {
            const p = document.createElement('span');
            const petal = Math.random() < 0.35;
            p.className = `inv-akshata-p ${petal ? 'petal' : 'grain'}`;
            p.style.setProperty('--x', `${rand(-2, 100)}vw`);
            p.style.setProperty('--dx', `${rand(-70, 70)}px`);
            p.style.setProperty('--r', `${rand(-600, 600)}deg`);
            p.style.setProperty('--d', `${rand(2.2, 4.2)}s`);
            p.style.setProperty('--delay', `${rand(0, 0.9)}s`);
            p.style.setProperty('--c', petal ? pick(petals) : pick(grains));
            layer.appendChild(p);
        }
        document.body.appendChild(layer);
        setTimeout(() => layer.remove(), 6000);
    };

    let toastTimer;
    btn.addEventListener('click', () => {
        shower(90);
        if (navigator.vibrate) navigator.vibrate(25);
        btn.classList.add('is-compact');
        if (toast) {
            toast.hidden = true;
            void toast.offsetWidth; // restart the CSS animation
            toast.hidden = false;
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => { toast.hidden = true; }, 3300);
        }
    });
    // A welcome shower as the cover opens, and the button introduces itself for a few seconds
    // (an icon the rest of the time, so it never covers the invitation).
    let used = false;
    btn.addEventListener('click', () => { used = true; }, { once: true });
    const introduce = () => {
        shower(45);
        btn.classList.remove('is-compact');
        setTimeout(() => btn.classList.add('is-compact'), 4500);
    };
    if (document.querySelector('[data-opener]:not(.is-gone)')) window.addEventListener('inv:opened', introduce, { once: true });
    else setTimeout(() => { if (!used) { btn.classList.remove('is-compact'); setTimeout(() => btn.classList.add('is-compact'), 4500); } }, 1500);
}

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

initOpener();
initAkshata();
initCountdowns();
initShareTracking();
initBackgroundVideos();
initMusic();
initReveal();
initLightbox();
initScrollHint();

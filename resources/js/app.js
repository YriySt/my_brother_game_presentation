// Header gets a solid background once the page is scrolled.
const header = document.querySelector('[data-header]');

if (header) {
    const update = () => header.toggleAttribute('data-scrolled', window.scrollY > 24);
    update();
    window.addEventListener('scroll', update, { passive: true });
}

// Mobile menu: a toggle button opens the panel under the header; a link click or Esc closes it.
const menuToggle = document.querySelector('[data-menu-toggle]');
const menu = document.querySelector('[data-menu]');

if (menuToggle && menu) {
    const setOpen = (open) => {
        menu.hidden = !open;
        menuToggle.setAttribute('aria-expanded', String(open));
        menuToggle.setAttribute('aria-label', open ? menuToggle.dataset.labelClose : menuToggle.dataset.labelOpen);
        header?.toggleAttribute('data-menu-open', open);
    };

    menuToggle.addEventListener('click', () => setOpen(menu.hidden));
    menu.addEventListener('click', (event) => {
        if (event.target.closest('a')) setOpen(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.hidden) {
            setOpen(false);
            menuToggle.focus();
        }
    });
    // The panel is for small screens only: close it when the window grows to the desktop layout.
    window.matchMedia('(min-width: 64rem)').addEventListener('change', (event) => event.matches && setOpen(false));
}

// Click-to-load trailer: the YouTube player (and its cookies) loads only after the visitor presses play.
document.querySelectorAll('[data-trailer]').forEach((button) => {
    button.addEventListener('click', () => {
        const iframe = document.createElement('iframe');
        iframe.src = button.dataset.trailer;
        iframe.title = button.getAttribute('aria-label') ?? 'Trailer';
        iframe.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
        iframe.allowFullscreen = true;
        iframe.className = 'absolute inset-0 size-full';
        button.replaceWith(iframe);
    });
});

// Screenshot lightbox built on the native <dialog> element (Esc and focus trapping come for free).
const lightbox = document.querySelector('[data-lightbox]');
const items = [...document.querySelectorAll('[data-lightbox-item]')];

if (lightbox && items.length > 0) {
    const image = lightbox.querySelector('[data-lightbox-image]');
    const counter = lightbox.querySelector('[data-lightbox-counter]');
    let current = 0;

    const show = (index) => {
        current = (index + items.length) % items.length;
        const link = items[current];
        image.src = link.href;
        image.alt = link.querySelector('img')?.alt ?? '';
        counter.textContent = `${current + 1} / ${items.length}`;
    };

    items.forEach((link, index) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            show(index);
            lightbox.showModal();
        });
    });

    lightbox.querySelector('[data-lightbox-prev]').addEventListener('click', () => show(current - 1));
    lightbox.querySelector('[data-lightbox-next]').addEventListener('click', () => show(current + 1));

    lightbox.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') show(current - 1);
        if (event.key === 'ArrowRight') show(current + 1);
    });

    // A click on the dark area around the image closes the lightbox.
    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox || event.target.hasAttribute('data-lightbox-stage')) {
            lightbox.close();
        }
    });

    if (items.length === 1) {
        lightbox.querySelectorAll('[data-lightbox-prev], [data-lightbox-next]').forEach((button) => button.remove());
    }
}

// Admin panel: forms with data-confirm="…" ask before submitting (deletes).
document.addEventListener('submit', (event) => {
    const message = event.target.dataset?.confirm;

    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

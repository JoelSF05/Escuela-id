const menuButton = document.querySelector('.menu-toggle');
const mobileMenu = document.querySelector('.mobile-menu');
const searchButton = document.querySelector('.search-toggle');
const searchForm = document.querySelector('.search-form');

menuButton?.addEventListener('click', () => {
    const expanded = menuButton.getAttribute('aria-expanded') === 'true';
    menuButton.setAttribute('aria-expanded', String(!expanded));
    menuButton.setAttribute('aria-label', expanded ? 'Abrir menú de navegación' : 'Cerrar menú de navegación');
    mobileMenu.hidden = expanded;
    searchForm?.classList.remove('is-open');
    searchButton?.setAttribute('aria-expanded', 'false');
});

searchButton?.addEventListener('click', () => {
    const expanded = searchButton.getAttribute('aria-expanded') === 'true';
    searchButton.setAttribute('aria-expanded', String(!expanded));
    searchButton.setAttribute('aria-label', expanded ? 'Abrir búsqueda' : 'Cerrar búsqueda');
    searchForm?.classList.toggle('is-open', !expanded);
    mobileMenu.hidden = true;
    menuButton?.setAttribute('aria-expanded', 'false');
    menuButton?.setAttribute('aria-label', 'Abrir menú de navegación');
    if (!expanded) searchForm?.querySelector('input')?.focus();
});

mobileMenu?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        mobileMenu.hidden = true;
        menuButton?.setAttribute('aria-expanded', 'false');
        menuButton?.setAttribute('aria-label', 'Abrir menú de navegación');
    });
});

document.querySelectorAll('[data-filter-control]').forEach((button) => {
    button.addEventListener('click', () => {
        const group = button.dataset.filterControl;
        const list = document.querySelector(`[data-filter-list="${group}"]`);

        if (!list) return;

        const category = button.dataset.filterCategory;
        const controls = document.querySelectorAll(`[data-filter-control="${group}"]`);
        const cards = list.querySelectorAll(`[data-filter-card="${group}"]`);
        const emptyState = document.querySelector(`[data-filter-empty="${group}"]`);
        const count = document.querySelector(`[data-filter-count="${group}"]`);
        let visibleCount = 0;

        cards.forEach((card) => {
            const matches = category === '*' || card.dataset.filterCategory === category;
            card.hidden = !matches;
            if (matches) visibleCount += 1;
        });

        controls.forEach((control) => {
            const active = control === button;
            control.classList.toggle('active', active);
            control.setAttribute('aria-pressed', String(active));
        });

        if (emptyState) emptyState.hidden = visibleCount > 0;
        if (count) count.textContent = String(visibleCount);
    });
});

const videoDialog = document.querySelector('.video-dialog');
const videoFrame = document.querySelector('.video-frame');
const videoTitle = document.querySelector('.video-dialog-title');

document.querySelectorAll('.js-play-video').forEach((button) => {
    button.addEventListener('click', () => {
        const videoId = button.dataset.videoId;
        const title = button.dataset.videoTitle;
        videoTitle.textContent = title;
        videoFrame.replaceChildren();

        try {
            if (!/^[A-Za-z0-9_-]{11}$/.test(videoId || '')) {
                throw new Error('Pega el enlace de YouTube de este webinar en config/learning.php para habilitar la reproducción.');
            }

            const iframe = document.createElement('iframe');
            iframe.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(videoId)}?autoplay=1&rel=0`;
            iframe.title = title;
            iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
            iframe.referrerPolicy = 'strict-origin-when-cross-origin';
            iframe.allowFullscreen = true;
            videoFrame.append(iframe);
        } catch (error) {
            const message = document.createElement('p');
            message.className = 'video-error';
            message.textContent = error.message || 'No se pudo cargar el video.';
            videoFrame.append(message);
        }

        videoDialog.showModal();
    });
});

document.querySelector('.video-close')?.addEventListener('click', () => videoDialog.close());
videoDialog?.addEventListener('close', () => videoFrame.replaceChildren());
videoDialog?.addEventListener('click', (event) => {
    if (event.target === videoDialog) videoDialog.close();
});

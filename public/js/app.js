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

const authDialog = document.querySelector('.auth-dialog');
const authTabs = document.querySelectorAll('[data-auth-tab]');
const authPanels = document.querySelectorAll('[data-auth-panel]');
const authSuccess = document.querySelector('[data-auth-success]');
const idCardDialog = document.querySelector('.id-card-dialog');

const setAuthMode = (mode) => {
    authTabs.forEach((tab) => {
        const selected = tab.dataset.authTab === mode;
        tab.setAttribute('aria-selected', String(selected));
    });

    authPanels.forEach((panel) => {
        panel.hidden = panel.dataset.authPanel !== mode;
    });

    if (authSuccess) authSuccess.hidden = true;
    authDialog?.querySelector('.auth-tabs')?.removeAttribute('hidden');
};

document.querySelectorAll('[data-auth-open]').forEach((button) => {
    button.addEventListener('click', () => {
        mobileMenu.hidden = true;
        menuButton?.setAttribute('aria-expanded', 'false');
        menuButton?.setAttribute('aria-label', 'Abrir menú de navegación');
        setAuthMode(button.dataset.authOpen || 'login');
        authDialog?.showModal();
    });
});

authTabs.forEach((tab) => {
    tab.addEventListener('click', () => setAuthMode(tab.dataset.authTab || 'login'));
});

document.querySelector('.auth-close')?.addEventListener('click', () => authDialog.close());
authDialog?.addEventListener('click', (event) => {
    if (event.target === authDialog) authDialog.close();
});

document.querySelectorAll('[data-id-card-open]').forEach((button) => {
    button.addEventListener('click', () => idCardDialog?.showModal());
});

document.querySelector('.id-card-close')?.addEventListener('click', () => idCardDialog?.close());
idCardDialog?.addEventListener('click', (event) => {
    if (event.target === idCardDialog) idCardDialog.close();
});

if (idCardDialog?.dataset.idCardAutoOpen === 'true') {
    idCardDialog.showModal();
}

if (authDialog?.dataset.authRegistrationSuccess === 'true') {
    authPanels.forEach((panel) => { panel.hidden = true; });
    authTabs.forEach((tab) => tab.setAttribute('aria-selected', 'false'));
    authDialog.querySelector('.auth-tabs')?.setAttribute('hidden', '');
    authDialog.showModal();
} else if (authDialog?.dataset.authErrors === 'true') {
    setAuthMode(authDialog.dataset.authStart || 'login');
    authDialog.showModal();
} else {
    authPanels.forEach((panel) => { panel.hidden = true; });
}

const certificateDialog = document.querySelector('.certificate-dialog');
const certificateForm = document.querySelector('.certificate-form');
const certificateResult = document.querySelector('.certificate-result');
const certificateRecipientInput = certificateForm?.elements.namedItem('recipient');
const certificateReasonInput = certificateForm?.elements.namedItem('reason');
const certificateCourseInput = certificateForm?.elements.namedItem('course_title');
const certificateCourseName = document.querySelector('.certificate-course-name');
const certificateDownloadStatus = document.querySelector('.certificate-download-status');
const certificateSubmitButton = document.querySelector('.certificate-submit');
const certificatePreviewFrame = document.querySelector('.certificate-preview-frame');
let certificatePdfUrl = null;

const clearCertificatePdf = () => {
    certificatePreviewFrame?.removeAttribute('src');
    if (certificatePdfUrl) URL.revokeObjectURL(certificatePdfUrl);
    certificatePdfUrl = null;
};

const downloadCertificatePdf = () => {
    if (!certificatePdfUrl) {
        certificateDownloadStatus.textContent = 'El PDF no está disponible. Genera el certificado nuevamente.';
        certificateDownloadStatus.hidden = false;
        certificateDownloadStatus.classList.add('is-error');
        return;
    }

    const link = document.createElement('a');
    link.href = certificatePdfUrl;
    link.download = 'certificado-simulacion.pdf';
    document.body.append(link);
    link.click();
    link.remove();
};

document.querySelectorAll('.js-simulate-certificate').forEach((button) => {
    button.addEventListener('click', () => {
        const title = button.dataset.courseTitle || '';
        const category = button.dataset.courseCategory || '';

        certificateForm?.reset();
        certificateRecipientInput?.setCustomValidity('');
        certificateReasonInput?.setCustomValidity('');
        clearCertificatePdf();
        if (certificateForm) certificateForm.hidden = false;
        if (certificateResult) certificateResult.hidden = true;
        if (certificateCourseName) certificateCourseName.textContent = title;
        if (certificateCourseInput) certificateCourseInput.value = title;
        if (certificateDownloadStatus) {
            certificateDownloadStatus.hidden = true;
            certificateDownloadStatus.textContent = '';
            certificateDownloadStatus.classList.remove('is-error');
        }
        if (certificateReasonInput) {
            certificateReasonInput.value = `por fortalecer sus conocimientos en el área de ${category} y aplicar estos aprendizajes a su comunidad.`;
        }

        certificateDialog?.showModal();
        certificateRecipientInput?.focus();
    });
});

certificateForm?.addEventListener('submit', async (event) => {
    event.preventDefault();

    const recipient = certificateRecipientInput.value.trim();
    const reason = certificateReasonInput.value.trim();
    certificateRecipientInput.setCustomValidity(recipient ? '' : 'Ingresa el nombre de la persona.');
    certificateReasonInput.setCustomValidity(reason ? '' : 'Ingresa el motivo del certificado.');

    if (!certificateForm.reportValidity()) return;

    certificateSubmitButton.disabled = true;
    certificateDownloadStatus.hidden = false;
    certificateDownloadStatus.textContent = 'Generando el PDF…';
    certificateDownloadStatus.classList.remove('is-error');

    try {
        const response = await fetch(certificateForm.action, {
            method: 'POST',
            body: new FormData(certificateForm),
            headers: { Accept: 'application/json' },
        });

        if (!response.ok) {
            const contentType = response.headers.get('content-type') || '';
            const message = contentType.includes('application/json')
                ? (await response.json()).message
                : null;

            throw new Error(message || `No se pudo generar el PDF (HTTP ${response.status}).`);
        }

        const pdf = await response.blob();
        if (pdf.type !== 'application/pdf') {
            throw new Error('El servidor no devolvió un archivo PDF válido.');
        }

        certificatePdfUrl = URL.createObjectURL(pdf);
        certificatePreviewFrame.src = `${certificatePdfUrl}#toolbar=0&navpanes=0&scrollbar=0&view=FitH`;
        certificateForm.hidden = true;
        certificateResult.hidden = false;
        document.querySelector('.certificate-download').focus();
    } catch (error) {
        console.error('No se pudo generar el certificado PDF.', error);
        certificateDownloadStatus.textContent = error instanceof Error
            ? error.message
            : 'No se pudo generar el PDF. Inténtalo nuevamente.';
        certificateDownloadStatus.classList.add('is-error');
    } finally {
        certificateSubmitButton.disabled = false;
    }
});

certificateRecipientInput?.addEventListener('input', () => certificateRecipientInput.setCustomValidity(''));
certificateReasonInput?.addEventListener('input', () => certificateReasonInput.setCustomValidity(''));

document.querySelector('.certificate-close')?.addEventListener('click', () => certificateDialog.close());
document.querySelector('.certificate-cancel')?.addEventListener('click', () => certificateDialog.close());
document.querySelector('.certificate-edit')?.addEventListener('click', () => {
    clearCertificatePdf();
    certificateResult.hidden = true;
    certificateForm.hidden = false;
    certificateRecipientInput.focus();
});
document.querySelector('.certificate-download')?.addEventListener('click', downloadCertificatePdf);
certificateDialog?.addEventListener('close', clearCertificatePdf);
certificateDialog?.addEventListener('click', (event) => {
    if (event.target === certificateDialog) certificateDialog.close();
});

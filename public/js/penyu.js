'use strict';

(() => {
    const header = document.querySelector('.site-header');
    if (header && document.body.classList.contains('home-page')) {
        const updateHeader = () => header.classList.toggle('is-scrolled', window.scrollY > 80);
        header.dataset.scrollHeader = 'true';
        window.addEventListener('scroll', updateHeader, { passive: true });
        updateHeader();
    }
    const heroImage = document.querySelector('[data-hero-image]');
    if (heroImage) {
        const hideFailedHero = () => { heroImage.hidden = true; };
        heroImage.addEventListener('error', hideFailedHero);
        if (heroImage.complete && heroImage.naturalWidth === 0) hideFailedHero();
    }
    document.querySelectorAll('[data-bulih-image]').forEach((photo) => {
        const showFallback = () => {
            const frame = photo.closest('[data-image-frame]');
            if (!frame) return;
            photo.hidden = true;
            const fallback = frame.querySelector('[data-image-fallback]');
            if (fallback) fallback.hidden = false;
            frame.dataset.imageUnavailable = 'true';
        };
        photo.addEventListener('error', showFallback);
        if (photo.complete && photo.naturalWidth === 0) showFallback();
    });
    const route = document.querySelector('[data-visit-route]');
    if (route && typeof window.IntersectionObserver === 'function') {
        const chapters = [...route.querySelectorAll('.visit-chapter')];
        const photos = chapters.map(chapter => chapter.querySelector('.photo-frame'));
        const homes = photos.map(photo => ({ parent: photo.parentNode, next: photo.nextSibling }));
        const animatedRoute = window.matchMedia('(min-width: 1025px) and (min-height: 600px) and (prefers-reduced-motion: no-preference) and (forced-colors: none)');
        let stage = null;
        let observer = null;
        let active = -1;
        const showRoute = (index) => {
            if (active === index) return;
            active = index;
            photos.forEach((photo, photoIndex) => {
                photo.classList.toggle('is-active', photoIndex === active);
                photo.inert = photoIndex !== active;
                photo.setAttribute('aria-hidden', String(photoIndex !== active));
            });
        };
        const updateRoute = () => {
            // Keep a focused image link stable until the visitor moves focus away.
            if (!stage || stage.contains(document.activeElement)) return;
            let nearest = 0;
            let distance = Infinity;
            chapters.forEach((chapter, index) => {
                const bounds = chapter.getBoundingClientRect();
                const offset = Math.abs(bounds.top + bounds.height / 2 - window.innerHeight / 2);
                if (offset < distance) { distance = offset; nearest = index; }
            });
            showRoute(nearest);
        };
        const syncRoute = () => {
            const focused = photos.some(photo => photo.contains(document.activeElement)) ? document.activeElement : null;
            if (animatedRoute.matches && !stage) {
                stage = document.createElement('div');
                stage.className = 'visit-stage';
                stage.append(...photos);
                stage.addEventListener('focusout', () => queueMicrotask(updateRoute));
                route.prepend(stage);
                route.classList.add('is-enhanced');
                observer = new IntersectionObserver(updateRoute, { rootMargin: '-20% 0px -20% 0px', threshold: [0, 0.25, 0.5, 1] });
                chapters.forEach(chapter => observer.observe(chapter));
                if (focused) showRoute(photos.findIndex(photo => photo.contains(focused)));
                else updateRoute();
                focused?.focus({ preventScroll: true });
            } else if (!animatedRoute.matches && stage) {
                observer.disconnect();
                photos.forEach((photo, index) => {
                    homes[index].parent.insertBefore(photo, homes[index].next);
                    photo.classList.remove('is-active');
                    photo.inert = false;
                    photo.removeAttribute('aria-hidden');
                });
                stage.remove();
                stage = null;
                active = -1;
                route.classList.remove('is-enhanced');
                focused?.focus({ preventScroll: true });
            }
        };
        animatedRoute.addEventListener('change', syncRoute);
        window.addEventListener('resize', updateRoute);
        syncRoute();
    }
    const emailDraft = document.querySelector('[data-email-draft]');
    if (emailDraft) {
        emailDraft.hidden = false;
        emailDraft.addEventListener('submit', (event) => {
            event.preventDefault();
            if (!emailDraft.reportValidity()) return;
            const fields = emailDraft.elements;
            const body = [
                fields.name.labels[0].textContent.trim() + ': ' + fields.name.value.trim(),
                fields.email.labels[0].textContent.trim() + ': ' + fields.email.value.trim(),
                '', fields.message.value,
            ].join('\n');
            const destination = 'mailto:' + emailDraft.dataset.recipient
                + '?subject=' + encodeURIComponent(emailDraft.dataset.subject)
                + '&body=' + encodeURIComponent(body);
            // The user's email client opens a draft; this does not send or store a message.
            window.location.assign(destination);
        });
    }
    const menu = document.querySelector('[data-menu]');
    const menuSummary = menu?.querySelector('summary');
    const languageMenu = document.querySelector('[data-language-menu]');
    const languageSummary = languageMenu?.querySelector('summary');
    const desktopNavigation = window.matchMedia('(min-width: 64rem)');
    const closeResponsiveMenu = () => {
        if (!desktopNavigation.matches || !menu?.open) return;
        const focusWasInMenu = menu.contains(document.activeElement);
        menu.open = false;
        if (focusWasInMenu) {
            (document.querySelector('.desktop-nav a[aria-current="page"]')
                || document.querySelector('.desktop-nav a'))?.focus();
        }
    };
    desktopNavigation.addEventListener('change', closeResponsiveMenu);
    closeResponsiveMenu();
    document.addEventListener('focusin', (event) => {
        if (menu?.open && !menu.contains(event.target)) menu.open = false;
        if (languageMenu?.open && !languageMenu.contains(event.target)) languageMenu.open = false;
    });
    menu?.addEventListener('toggle', () => {
        if (menu.open && languageMenu?.open) languageMenu.open = false;
    });
    languageMenu?.addEventListener('toggle', () => {
        if (languageMenu.open && menu?.open) menu.open = false;
    });
    document.addEventListener('pointerdown', (event) => {
        if (languageMenu?.open && !languageMenu.contains(event.target)) languageMenu.open = false;
    });

    const form = document.querySelector('[data-inquiry-form]');
    const dialog = document.querySelector('[data-language-dialog]');
    const cancelLanguage = dialog?.querySelector('[data-language-cancel]');
    const confirmLanguage = dialog?.querySelector('[data-language-confirm]');
    let dirty = form?.dataset.unsent === 'true';
    let pendingLanguageUrl = null;
    let languageTrigger = null;
    let submitting = false;

    if (form) {
        // Track only whether a field changed. Never copy personal values into JavaScript or storage.
        form.addEventListener('input', () => { dirty = true; });
        form.addEventListener('change', () => { dirty = true; });
        form.addEventListener('submit', (event) => {
            if (event.defaultPrevented || !form.checkValidity()) return;
            if (submitting) {
                event.preventDefault();
                return;
            }
            submitting = true;
            const button = form.querySelector('[data-submit-button]');
            const status = form.querySelector('[data-submit-status]');
            if (button) button.disabled = true;
            if (status) status.hidden = false;
            form.setAttribute('aria-busy', 'true');
            // Let the browser perform the real POST; only repeated submissions are stopped.
        });
    }

    document.querySelectorAll('[data-language-link]').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (!form || !dirty || submitting || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            if (!dialog || typeof dialog.showModal !== 'function') {
                if (dialog && !window.confirm(dialog.querySelector('p').textContent)) event.preventDefault();
                return;
            }
            event.preventDefault();
            pendingLanguageUrl = link.href;
            languageTrigger = link;
            dialog.showModal();
            cancelLanguage?.focus();
        });
    });

    cancelLanguage?.addEventListener('click', () => dialog.close());
    confirmLanguage?.addEventListener('click', () => {
        const destination = pendingLanguageUrl;
        dialog.close();
        if (destination) window.location.assign(destination);
    });
    dialog?.addEventListener('close', () => {
        pendingLanguageUrl = null;
        languageTrigger?.focus();
        languageTrigger = null;
    });
    // Native dialog Escape closes without navigation and restores the language-link focus.
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !dialog?.open && languageMenu?.open) {
            languageMenu.open = false;
            languageSummary?.focus();
        } else if (event.key === 'Escape' && !dialog?.open && menu?.open) {
            menu.open = false;
            menuSummary?.focus();
        }
    });

    const navigationForms = document.querySelectorAll('[data-navigation-form]');
    navigationForms.forEach((navigationForm) => {
        navigationForm.addEventListener('submit', (event) => {
            if (event.defaultPrevented || !navigationForm.checkValidity()) return;
            const status = navigationForm.querySelector('[data-navigation-status]');
            if (status) status.hidden = false;
            navigationForm.setAttribute('aria-busy', 'true');
        });
    });

    window.addEventListener('pageshow', () => {
        submitting = false;
        if (form) {
            const button = form.querySelector('[data-submit-button]');
            const status = form.querySelector('[data-submit-status]');
            if (button) button.disabled = false;
            if (status) status.hidden = true;
            form.removeAttribute('aria-busy');
        }
        navigationForms.forEach((navigationForm) => {
            const status = navigationForm.querySelector('[data-navigation-status]');
            if (status) status.hidden = true;
            navigationForm.removeAttribute('aria-busy');
        });
    });

    (() => {
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        const forcedColors = window.matchMedia('(forced-colors: active)');
        if (document.documentElement.dataset.motion === 'off' || reducedMotion.matches || forcedColors.matches
            || typeof window.IntersectionObserver !== 'function' || typeof Element.prototype.animate !== 'function') return;

        const excluded = '[data-enter], .error-page, .error-summary, .state-panel, [role="alert"], [role="status"], [hidden]';
        const candidates = [...document.querySelectorAll([
            '#main-content section',
            '#main-content .page-heading:not([data-enter])',
            '#main-content .detail-heading',
            '#main-content .bulih-gallery',
            '#main-content .initiative-feature',
            '#main-content .contact-aside',
            '#main-content .visit-details > .section-heading',
            '#main-content .visit-chapter-copy',
            '#main-content .visit-process',
            '.site-footer > .home-visit-band',
        ].join(','))].filter(section => !section.matches('.visit-details') && !section.closest(excluded)
            && !section.querySelector('[data-error-summary], .error-summary, [role="alert"]'));
        const pending = new Set(candidates.filter(section => !candidates.some(parent => parent !== section && parent.contains(section))
            && section.getBoundingClientRect().bottom > 0 && !section.contains(document.activeElement)));
        if (!pending.size) return;
        const running = new Map();
        const cleanup = () => {
            if (pending.size || running.size) return;
            observer.disconnect();
            document.removeEventListener('focusin', onFocus);
            reducedMotion.removeEventListener('change', onPreference);
            forcedColors.removeEventListener('change', onPreference);
            window.removeEventListener('beforeprint', finishAll);
            window.removeEventListener('pagehide', finishAll);
        };
        const finish = (section) => {
            pending.delete(section);
            observer.unobserve(section);
            running.get(section)?.cancel();
            running.delete(section);
            cleanup();
        };
        const finishAll = () => {
            pending.clear();
            running.forEach(animation => animation.cancel());
            running.clear();
            cleanup();
        };
        const onPreference = () => { if (reducedMotion.matches || forcedColors.matches) finishAll(); };
        const onFocus = (event) => {
            [...pending, ...running.keys()].forEach(section => { if (section.contains(event.target)) finish(section); });
        };
        const observer = new IntersectionObserver(entries => {
            entries.forEach(({ target: section, isIntersecting }) => {
                if (!isIntersecting || !pending.has(section)) return;
                pending.delete(section);
                observer.unobserve(section);
                if (reducedMotion.matches || forcedColors.matches || section.contains(document.activeElement)) {
                    cleanup();
                    return;
                }
                try {
                    const distance = window.innerWidth < 640 ? 12 : 20;
                    const animation = section.animate([
                        { opacity: 0.35, transform: `translateY(${distance}px)` },
                        { opacity: 1, transform: 'none' },
                    ], { duration: 450, easing: 'cubic-bezier(.22, 1, .36, 1)', fill: 'none' });
                    running.set(section, animation);
                    animation.finished.then(() => finish(section), () => finish(section));
                } catch {
                    // A decorative effect must not block the section or the site's controls.
                    finish(section);
                }
            });
        }, { threshold: 0, rootMargin: '0px 0px -48px 0px' });
        document.addEventListener('focusin', onFocus);
        reducedMotion.addEventListener('change', onPreference);
        forcedColors.addEventListener('change', onPreference);
        window.addEventListener('beforeprint', finishAll);
        window.addEventListener('pagehide', finishAll);
        pending.forEach(section => observer.observe(section));
    })();

    document.querySelector('[data-error-summary]')?.focus();
})();

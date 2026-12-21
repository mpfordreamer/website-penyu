'use strict';
(() => {
    const passwordToggle = document.querySelector('[data-password-toggle]');
    const passwordField = document.querySelector('#password');
    if (passwordToggle && passwordField) {
        const setPasswordVisible = visible => {
            passwordField.type = visible ? 'text' : 'password';
            passwordToggle.setAttribute('aria-label', visible ? 'Sembunyikan password' : 'Tampilkan password');
            passwordToggle.querySelector('[data-password-slash]').toggleAttribute('hidden', !visible);
        };
        passwordToggle.hidden = false;
        passwordToggle.addEventListener('click', () => setPasswordVisible(passwordField.type === 'password'));
        window.addEventListener('pageshow', () => setPasswordVisible(false));
    }
    const articleMenus = document.querySelectorAll('[data-article-menu]');
    articleMenus.forEach(menu => {
        menu.addEventListener('toggle', () => {
            if (menu.open) articleMenus.forEach(other => { if (other !== menu) other.open = false; });
        });
    });
    for (const eventName of ['pointerdown', 'focusin']) {
        document.addEventListener(eventName, event => {
            articleMenus.forEach(menu => { if (menu.open && !menu.contains(event.target)) menu.open = false; });
        });
    }
    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape') return;
        articleMenus.forEach(menu => {
            if (!menu.open) return;
            const focusWasInside = menu.contains(document.activeElement);
            menu.open = false;
            if (focusWasInside) menu.querySelector('summary').focus();
        });
    });
    const sections = document.querySelector('[data-sections]');
    const reindex = () => sections?.querySelectorAll('[data-section]').forEach((section, index) => {
        for (const [field, marker] of [['heading', 'heading'], ['text', 'text']]) {
            const input = section.querySelector(`[data-section-${marker}]`);
            const label = input.closest('label');
            input.name = `sections[${index}][${field}]`;
            input.id = `section-${field}-${index}`;
            label.htmlFor = input.id;
        }
        section.querySelector('[data-remove-section]').disabled = sections.children.length === 1;
    });
    document.querySelector('[data-add-section]')?.addEventListener('click', () => {
        if (sections.children.length >= 40) return;
        const section = sections.firstElementChild.cloneNode(true);
        section.querySelectorAll('input,textarea').forEach(input => { input.value = ''; });
        sections.append(section);
        reindex();
        section.querySelector('input').focus();
    });
    sections?.addEventListener('click', event => {
        const button = event.target.closest('[data-remove-section]');
        if (!button || sections.children.length === 1) return;
        button.closest('[data-section]').remove();
        reindex();
        document.querySelector('[data-add-section]').focus();
    });
    reindex();
    document.querySelectorAll('[data-admin-form]').forEach(form => {
        let saving = false;
        form.addEventListener('submit', event => {
            if (event.defaultPrevented || !form.checkValidity()) return;
            if (saving) { event.preventDefault(); return; }
            saving = true;
            form.setAttribute('aria-busy', 'true');
            const status = form.querySelector('[data-save-status]');
            if (status) status.hidden = false;
        });
        window.addEventListener('pageshow', () => { saving = false; form.removeAttribute('aria-busy'); const status = form.querySelector('[data-save-status]'); if (status) status.hidden = true; });
    });
    document.querySelector('[data-admin-errors]')?.focus();
})();


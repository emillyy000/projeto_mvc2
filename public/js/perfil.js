(() => {
    const page = document.querySelector('.perfil-page');
    if (!page) return;

    const dialog = page.querySelector('.pf-dialog');
    const form = dialog.querySelector('form');
    const name = form.elements.display_name;
    const file = form.elements.avatar;
    const removal = form.elements.remove_avatar;
    const save = form.querySelector('[type="submit"]');
    const remove = form.querySelector('[data-perfil-remove]');
    const error = form.querySelector('[data-perfil-error]');
    const removalStatus = form.querySelector('[data-perfil-removal]');
    const notification = page.querySelector('.pf-notification');
    const preview = form.querySelector('[data-perfil-avatar]');
    const heroImage = page.querySelector('.pf-hero [data-perfil-avatar]');
    const headerImage = document.querySelector('[data-header-avatar]');
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    let originalName = name.value;
    let originalImage = heroImage.getAttribute('src');
    let objectUrl = null;
    let trigger = null;
    let saving = false;
    let startedOutside = false;
    let notificationTimer;

    function showImage(image, src) {
        image.hidden = !src;
        if (src) {
            if (image.getAttribute('src') !== src) image.src = src;
        } else {
            image.removeAttribute('src');
        }
    }

    page.addEventListener('error', (event) => {
        if (event.target.matches?.('[data-perfil-avatar]')) {
            event.target.hidden = true;
            if (event.target === preview && objectUrl) {
                file.value = '';
                showError('Não foi possível visualizar a imagem. Escolha outra foto.');
                updatePreview();
            }
        }
    }, true);
    if (originalImage && heroImage.complete && !heroImage.naturalWidth) heroImage.hidden = true;
    heroImage.addEventListener('load', () => { heroImage.hidden = false; });
    preview.addEventListener('load', () => {
        preview.hidden = false;
        if (objectUrl && !reducedMotion.matches) {
            preview.animate([{transform: 'scale(.94)'}, {transform: 'scale(1)'}], {duration: 220, easing: 'ease-out'});
        }
    });

    function showError(message = '') {
        error.textContent = message;
        error.hidden = !message;
    }

    function updatePreview() {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = file.files[0] ? URL.createObjectURL(file.files[0]) : null;
        const removing = removal.value === '1';
        showImage(preview, objectUrl || (removing ? null : originalImage));
        remove.hidden = !originalImage && !objectUrl;
        remove.textContent = removing ? 'Manter foto' : 'Remover foto';
        removalStatus.hidden = !removing;
    }

    function closeEditor() {
        if (!dialog.open || saving || dialog.hasAttribute('data-closing')) return;
        if (reducedMotion.matches) {
            dialog.close();
            return;
        }
        dialog.setAttribute('data-closing', '');
        const animation = dialog.getAnimations().find((item) => item.animationName === 'dialog-out');
        if (animation) {
            animation.finished.then(() => dialog.close(), () => dialog.close());
        } else {
            dialog.close();
        }
    }

    page.querySelectorAll('[data-perfil-edit]').forEach((button) => {
        button.addEventListener('click', () => {
            trigger = button;
            name.value = originalName;
            updatePreview();
            dialog.showModal();
        });
        button.hidden = false;
    });
    dialog.querySelectorAll('[data-perfil-close]').forEach((button) => button.addEventListener('click', closeEditor));
    dialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        closeEditor();
    });
    dialog.addEventListener('pointerdown', (event) => {
        startedOutside = event.target === dialog;
    });
    dialog.addEventListener('click', (event) => {
        if (startedOutside && event.target === dialog) closeEditor();
    });
    dialog.addEventListener('keydown', (event) => {
        if (event.key !== 'Tab') return;
        const focusable = Array.from(form.querySelectorAll('button:not(:disabled), input:not(:disabled)'))
            .filter((item) => !item.hidden && item.type !== 'hidden');
        const first = focusable[0];
        const last = focusable.at(-1);
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });
    dialog.addEventListener('close', () => {
        dialog.removeAttribute('data-closing');
        file.value = '';
        removal.value = '0';
        updatePreview();
        showError();
        trigger?.focus({preventScroll: true});
    });

    form.querySelector('[data-perfil-choose]').addEventListener('click', () => file.click());
    file.addEventListener('change', () => {
        const selected = file.files[0];
        if (selected && (selected.size > 5 * 1024 * 1024 ||
            (selected.type && !['image/jpeg', 'image/png', 'image/webp'].includes(selected.type)))) {
            file.value = '';
            showError('Escolha uma imagem JPEG, PNG ou WebP de até 5 MB.');
        } else if (selected) {
            removal.value = '0';
            showError();
        }
        updatePreview();
    });
    remove.addEventListener('click', () => {
        file.value = '';
        removal.value = originalImage && removal.value === '0' ? '1' : '0';
        showError();
        updatePreview();
        if (remove.hidden) form.querySelector('[data-perfil-choose]').focus();
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (saving || dialog.hasAttribute('data-closing')) return;

        const body = new FormData(form);
        saving = true;
        form.setAttribute('aria-busy', 'true');
        const controls = form.querySelectorAll('button, input');
        controls.forEach((control) => { control.disabled = true; });
        dialog.tabIndex = -1;
        dialog.focus({preventScroll: true});
        save.textContent = 'Salvando…';
        showError();

        let success = false;
        try {
            const response = await fetch(form.action, {method: 'POST', body, headers: {Accept: 'application/json'}});
            const result = await response.json().catch(() => null);
            if (!response.ok || !result?.visibleName) {
                throw new Error(result?.message || 'Não foi possível salvar. Tente novamente.');
            }

            originalName = result.displayName;
            originalImage = result.avatarUrl;
            showImage(heroImage, originalImage);
            if (headerImage && headerImage.getAttribute('src') !== originalImage) {
                headerImage.removeAttribute('data-loaded');
                showImage(headerImage, originalImage);
            }
            page.querySelector('[data-perfil-name]').textContent = result.visibleName;
            clearTimeout(notificationTimer);
            notification.textContent = result.message;
            notificationTimer = setTimeout(() => { notification.textContent = ''; }, 4500);
            success = true;
        } catch (failure) {
            showError(failure instanceof TypeError ? 'Confira sua conexão e tente novamente.' : failure.message);
        } finally {
            controls.forEach((control) => { control.disabled = false; });
            dialog.removeAttribute('tabindex');
            saving = false;
            form.removeAttribute('aria-busy');
            save.textContent = 'Salvar alterações';
        }
        if (success) closeEditor();
        else save.focus();
    });
})();

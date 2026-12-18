

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('submit', event => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || form.dataset.skipLoading !== undefined) {
        return;
    }

    const button = event.submitter;
    if (!(button instanceof HTMLButtonElement) || !button.dataset.loadingLabel) {
        return;
    }

    button.disabled = true;
    button.textContent = button.dataset.loadingLabel;
    button.setAttribute('aria-busy', 'true');
});

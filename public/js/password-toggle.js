document.addEventListener('click', (event) => {
    const button = event.target instanceof Element
        ? event.target.closest('[data-password-toggle]')
        : null;

    if (!button) {
        return;
    }

    const input = document.getElementById(button.dataset.passwordToggle);

    if (!input) {
        return;
    }

    const isVisible = input.type === 'password';

    input.type = isVisible ? 'text' : 'password';
    button.setAttribute('aria-pressed', String(isVisible));
    button.setAttribute('aria-label', `${isVisible ? 'Hide' : 'Show'} password`);
    button.setAttribute('title', `${isVisible ? 'Hide' : 'Show'} password`);
});

(() => {
    const toggle = document.querySelector('.auth-layout .auth-password-toggle');
    if (!toggle) {
        return;
    }

    const password = document.getElementById(toggle.getAttribute('aria-controls'));
    const icon = toggle.querySelector('i');
    toggle.hidden = false;
    toggle.addEventListener('click', () => {
        const visible = password.type === 'password';
        password.type = visible ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(visible));
        toggle.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        icon.classList.toggle('bi-eye', !visible);
        icon.classList.toggle('bi-eye-slash', visible);
    });
})();

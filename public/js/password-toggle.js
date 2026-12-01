document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.dataset.passwordToggle);

    button.addEventListener('click', () => {
        const isVisible = input.type === 'password';

        input.type = isVisible ? 'text' : 'password';
        button.textContent = isVisible ? 'Sembunyikan' : 'Lihat';
        button.setAttribute('aria-label', isVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        button.setAttribute('aria-pressed', String(isVisible));
        input.focus();
    });
});
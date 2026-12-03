// Tombol mata kata sandi di halaman login. Tidak menyimpan apa pun;
// hanya mengganti tipe input dan status aksesibilitas.
document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.dataset.target);

    if (!input) {
        return;
    }

    const iconShow = button.querySelector('[data-icon-show]');
    const iconHide = button.querySelector('[data-icon-hide]');

    button.addEventListener('click', () => {
        const show = input.type === 'password';

        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(show));
        button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        iconShow?.classList.toggle('hidden', show);
        iconHide?.classList.toggle('hidden', !show);
        input.focus({ preventScroll: true });
    });
});

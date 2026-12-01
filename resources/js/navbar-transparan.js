// Navbar transparan di landing page: menjadi solid (atribut data-solid) setelah halaman di-scroll.
// Dipakai oleh <x-navbar.public transparan> / <x-layouts.public navbar-transparan>.
const BATAS_SCROLL = 24; // piksel

document.querySelectorAll('[data-navbar-transparan]').forEach((navbar) => {
    const perbarui = () => navbar.toggleAttribute('data-solid', window.scrollY > BATAS_SCROLL);

    perbarui(); // langsung cek saat halaman dibuka (mis. dibuka dari tautan #laporan)
    window.addEventListener('scroll', perbarui, { passive: true });
});
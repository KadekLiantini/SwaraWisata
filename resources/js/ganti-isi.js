// Ganti sebagian halaman tanpa reload (dipakai filter periode Top 3 di landing page).
// Markup: <a href="?periode=30-hari#destinasi" data-ganti-isi="#grafik-top3">30 Hari</a>
// Halaman tujuan diambil di latar belakang, lalu hanya isi elemen target yang diganti.
document.addEventListener('click', async (event) => {
    const link = event.target.closest('a[data-ganti-isi]');
    if (!link || event.ctrlKey || event.metaKey || event.shiftKey) return;

    const target = document.querySelector(link.dataset.gantiIsi);
    if (!target) return;
    event.preventDefault();

    target.setAttribute('aria-busy', 'true');
    target.classList.add('opacity-60', 'transition-opacity');

    try {
        const respons = await fetch(link.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        if (!respons.ok) throw new Error(`Status ${respons.status}`);

        const halaman = new DOMParser().parseFromString(await respons.text(), 'text/html');
        const baru = halaman.querySelector(link.dataset.gantiIsi);
        if (!baru) throw new Error('Elemen target tidak ditemukan');

        target.innerHTML = baru.innerHTML;
        history.replaceState(null, '', link.href);
    } catch (error) {
        console.error('[ganti-isi]', error);
        window.location.href = link.href; // cadangan: buka halaman biasa
    } finally {
        target.removeAttribute('aria-busy');
        target.classList.remove('opacity-60');
    }
});
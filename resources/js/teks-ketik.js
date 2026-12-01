// Efek mengetik untuk teks bergradasi di hero.
// Markup: <span data-ketik='["Kalimat 1","Kalimat 2"]'> ... <span data-ketik-teks>Kalimat 1</span> ... </span>
// Satu kalimat: diketik sekali lalu kursor berkedip. Beberapa kalimat: diketik, dihapus, berganti terus.
const KECEPATAN_KETIK = 95; // ms per huruf
const KECEPATAN_HAPUS = 45; // ms per huruf
const JEDA_SELESAI = 2200; // ms sebelum kalimat dihapus
const JEDA_MULAI = 300; // ms sebelum kalimat berikutnya diketik

const tunggu = (ms) => new Promise((selesai) => setTimeout(selesai, ms));

document.querySelectorAll("[data-ketik]").forEach(async (wadah) => {
    const teks = wadah.querySelector("[data-ketik-teks]");
    if (!teks) return;

    let daftar;
    try {
        daftar = JSON.parse(wadah.dataset.ketik);
    } catch {
        daftar = [];
    }
    if (!Array.isArray(daftar) || daftar.length === 0)
        daftar = [teks.textContent.trim()];

    // Pengguna yang memilih "kurangi gerakan": tampilkan kalimat pertama tanpa animasi
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

    teks.textContent = "";
    await tunggu(JEDA_MULAI);

    for (let i = 0; ; i = (i + 1) % daftar.length) {
        const kalimat = daftar[i];

        for (let n = 1; n <= kalimat.length; n++) {
            teks.textContent = kalimat.slice(0, n);
            await tunggu(KECEPATAN_KETIK);
        }

        if (daftar.length === 1) return; // cukup diketik sekali

        await tunggu(JEDA_SELESAI);
        for (let n = kalimat.length - 1; n >= 0; n--) {
            teks.textContent = kalimat.slice(0, n);
            await tunggu(KECEPATAN_HAPUS);
        }
        await tunggu(JEDA_MULAI);
    }
});

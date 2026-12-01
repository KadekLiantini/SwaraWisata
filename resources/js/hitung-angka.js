// Animasi angka statistik: naik dari 0 sampai nilai sebenarnya saat halaman dibuka/di-refresh.
// Markup: <p data-hitung="1480">1.480</p>  (teks awal = angka akhir, tetap tampil bila JS mati)
const DURASI = 1980; // ms
const format = new Intl.NumberFormat("id-ID");
const melambat = (t) => 1 - Math.pow(1 - t, 3); // cepat di awal, melambat di akhir

document.querySelectorAll("[data-hitung]").forEach((elemen) => {
    const target = Number(elemen.dataset.hitung) || 0;

    // Angka 0, atau pengguna memilih "kurangi gerakan": langsung tampilkan angka akhir
    if (
        target <= 0 ||
        window.matchMedia("(prefers-reduced-motion: reduce)").matches
    )
        return;

    let mulai = null;
    const langkah = (waktu) => {
        mulai ??= waktu;
        const progres = Math.min((waktu - mulai) / DURASI, 1);
        elemen.textContent = format.format(
            Math.round(target * melambat(progres)),
        );
        if (progres < 1) requestAnimationFrame(langkah);
    };

    elemen.textContent = "0";
    requestAnimationFrame(langkah);
});

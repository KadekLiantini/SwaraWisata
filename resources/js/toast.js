// Notifikasi (toast) yang hilang otomatis.
// - [data-toast]            : dari komponen <x-flash> (pesan session success/error/info)
// - [data-hilang-otomatis]  : elemen lain apa pun, mis. popup buatan sendiri: data-hilang-otomatis="4000"
// Waktu berhenti saat kursor di atas notifikasi, lalu lanjut saat kursor pergi.

function pasangHilangOtomatis(elemen, durasi, { animasi = true } = {}) {
    const garis = elemen.querySelector("[data-toast-sisa]");
    let sisa = durasi;
    let mulai;
    let timer;

    const tutup = () => {
        clearTimeout(timer);
        if (animasi) {
            elemen.removeAttribute("data-tampil");
            elemen.addEventListener("transitionend", () => elemen.remove(), {
                once: true,
            });
            setTimeout(() => elemen.remove(), 400); // cadangan bila transisi tidak berjalan
        } else {
            elemen.remove();
        }
    };

    const jalan = () => {
        mulai = Date.now();
        timer = setTimeout(tutup, sisa);
        if (garis) {
            garis.style.transition = `transform ${sisa}ms linear`;
            garis.style.transform = "scaleX(0)";
        }
    };

    const jeda = () => {
        clearTimeout(timer);
        sisa -= Date.now() - mulai;
        if (garis) {
            const skala =
                garis.getBoundingClientRect().width /
                elemen.getBoundingClientRect().width;
            garis.style.transition = "none";
            garis.style.transform = `scaleX(${skala})`;
        }
    };

    elemen.addEventListener("mouseenter", jeda);
    elemen.addEventListener("mouseleave", jalan);
    elemen.addEventListener("focusin", jeda);
    elemen.addEventListener("focusout", jalan);
    elemen
        .querySelector("[data-toast-tutup]")
        ?.addEventListener("click", tutup);

    requestAnimationFrame(() => {
        elemen.setAttribute("data-tampil", "");
        jalan();
    });
}

document.querySelectorAll("[data-toast]").forEach((toast) => {
    pasangHilangOtomatis(toast, Number(toast.dataset.durasi) || 4000);
});

document.querySelectorAll("[data-hilang-otomatis]").forEach((elemen) => {
    pasangHilangOtomatis(
        elemen,
        Number(elemen.dataset.hilangOtomatis) || 4000,
        { animasi: false },
    );
});

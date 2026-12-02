// Animasi loading:
// 1) Garis progres tipis di paling atas layar saat pindah halaman atau mengirim formulir.
// 2) Tombol kirim berubah jadi "Memproses..." dengan ikon berputar, dan tidak bisa diklik dua kali.
// Lewati: formulir/link yang sudah ditangani JavaScript lain (fetch tanpa reload),
//         atau elemen bertanda data-tanpa-loading.

let garis;
let timer;

function mulaiLoading() {
    if (!garis) {
        garis = document.createElement("div");
        garis.setAttribute("aria-hidden", "true");
        garis.className =
            "fixed inset-x-0 top-0 z-[70] h-[3px] origin-left bg-gradient-to-r from-primary via-secondary to-primary shadow-[0_0_8px_rgba(0,95,73,0.5)] transition-transform duration-300 ease-out";
        document.body.append(garis);
    }
    clearInterval(timer);
    let progres = 0.08;
    garis.style.opacity = "1";
    garis.style.transform = `scaleX(${progres})`;
    // Maju cepat di awal, makin pelan mendekati 90% sampai halaman baru selesai dimuat
    timer = setInterval(() => {
        progres += (0.9 - progres) * 0.08;
        garis.style.transform = `scaleX(${progres})`;
    }, 200);
}

function selesaiLoading() {
    if (!garis) return;
    clearInterval(timer);
    garis.style.transform = "scaleX(1)";
    setTimeout(() => {
        garis.style.opacity = "0";
    }, 250);
    setTimeout(() => {
        garis.style.transform = "scaleX(0)";
    }, 550);
}

// Dipakai juga oleh script lain yang memuat data tanpa reload: window.loading.mulai() / .selesai()
window.loading = { mulai: mulaiLoading, selesai: selesaiLoading };

function tombolMemproses(form, pengirim) {
    const tombol =
        pengirim ??
        form.querySelector('button[type="submit"], button:not([type])');
    if (!tombol || tombol.dataset.tanpaLoading !== undefined) return;

    tombol.dataset.isiAsli = tombol.innerHTML;
    tombol.disabled = true;
    tombol.setAttribute("aria-busy", "true");
    tombol.classList.add("cursor-wait", "opacity-80");
    tombol.innerHTML = `<span class="material-symbols-outlined animate-spin" style="font-size:18px" aria-hidden="true">progress_activity</span><span>${tombol.dataset.teksLoading ?? "Memproses..."}</span>`;
}

function pulihkanTombol() {
    document.querySelectorAll('button[aria-busy="true"]').forEach((tombol) => {
        if (tombol.dataset.isiAsli !== undefined)
            tombol.innerHTML = tombol.dataset.isiAsli;
        tombol.disabled = false;
        tombol.removeAttribute("aria-busy");
        tombol.classList.remove("cursor-wait", "opacity-80");
    });
}

// Formulir dikirim (login, registrasi, kirim laporan, logout, simpan, hapus, ...)
document.addEventListener("submit", (event) => {
    const form = event.target;
    // Tunggu sejenak: bila script lain sudah membatalkan (mis. live search), jangan tampilkan loading
    setTimeout(() => {
        if (
            event.defaultPrevented ||
            form.dataset.tanpaLoading !== undefined ||
            form.target === "_blank"
        )
            return;
        mulaiLoading();
        tombolMemproses(form, event.submitter);
    });
});

// Klik link ke halaman lain di website ini
document.addEventListener("click", (event) => {
    const link = event.target.closest("a[href]");
    if (
        !link ||
        event.button !== 0 ||
        event.ctrlKey ||
        event.metaKey ||
        event.shiftKey ||
        event.altKey
    )
        return;
    if (
        link.target === "_blank" ||
        link.hasAttribute("download") ||
        link.dataset.tanpaLoading !== undefined
    )
        return;

    const tujuan = new URL(link.href, location.href);
    if (tujuan.origin !== location.origin) return; // situs lain
    if (
        tujuan.pathname === location.pathname &&
        tujuan.search === location.search
    )
        return; // hanya #anchor

    setTimeout(() => {
        if (!event.defaultPrevented) mulaiLoading();
    });
});

// Kembali dengan tombol Back: pastikan garis & tombol kembali normal
window.addEventListener("pageshow", () => {
    selesaiLoading();
    pulihkanTombol();
});

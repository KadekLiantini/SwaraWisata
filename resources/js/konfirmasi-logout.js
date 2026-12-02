// Minta konfirmasi sebelum logout. Bekerja untuk SEMUA form yang mengarah ke route('logout')
// (navbar, sidebar, halaman profil, dsb.), modalnya dari <x-dialog.konfirmasi-logout>.
const dialog = document.getElementById("dialog-logout");

if (dialog) {
    const pathLogout = new URL(dialog.dataset.urlLogout, location.href)
        .pathname;
    let formTertunda = null;

    // capture: true agar berjalan sebelum script lain (mis. loading.js)
    document.addEventListener(
        "submit",
        (event) => {
            const form = event.target;
            if (new URL(form.action, location.href).pathname !== pathLogout)
                return;
            if (form.dataset.terkonfirmasi) return; // sudah dikonfirmasi: lanjutkan logout

            event.preventDefault();
            formTertunda = form;
            form.closest("details")?.removeAttribute("open"); // tutup dropdown navbar bila ada
            dialog.showModal();
        },
        true,
    );

    dialog.querySelector("[data-logout-ya]").addEventListener("click", () => {
        if (!formTertunda) return;
        formTertunda.dataset.terkonfirmasi = "ya";
        dialog.close();
        formTertunda.requestSubmit(); // kirim ulang form logout yang asli (beserta token CSRF)
    });

    dialog
        .querySelector("[data-logout-batal]")
        .addEventListener("click", () => dialog.close());

    // Klik area gelap di luar kotak = batal
    dialog.addEventListener("click", (event) => {
        if (event.target === dialog) dialog.close();
    });

    dialog.addEventListener("close", () => {
        formTertunda = null;
    });
}

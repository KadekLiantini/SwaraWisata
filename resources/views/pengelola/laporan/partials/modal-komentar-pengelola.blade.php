
{{-- =========================================================
     MODAL KOMENTAR PENGELOLA 
     Isi daftar komentar diambil JavaScript dari <template>
     di bagian bawah file ini, sesuai data-riwayat-id tombol.
========================================================== --}}

<div
    id="modal-komentar-pengelola"
    class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/50 p-4"
>
    <div class="flex h-[684px] max-h-[90vh] w-full max-w-[672px] flex-col overflow-hidden rounded-2xl bg-white shadow-xl">

        {{-- Header --}}
        <div class="flex shrink-0 items-start justify-between gap-4 border-b border-line px-5 py-4 bg-soft">
            <div class="min-w-0">
                <h2 class="flex items-center gap-2 font-heading text-lg font-bold text-ink">
                    <x-icon name="forum" size="22" class="shrink-0 text-primary" />
                    Ruang Tanggapan & Komentar Penanganan
                </h2>

                <p
                    id="komentar-pengelola-tahap"
                    class="mt-1.5 text-sm font-medium text-primary"
                ></p>
            </div>

            <button
                type="button"
                data-tutup-komentar-pengelola
                aria-label="Tutup modal"
                class="rounded-lg p-2 text-subtle transition hover:bg-soft cursor-pointer"
            >
                <x-icon name="close" size="16" />
            </button>
        </div>

        {{-- Area diskusi --}}
        <div class="min-h-0 flex-1 overflow-y-auto px-5 py-4">
            <div
                id="daftar-komentar-pengelola"
                class="space-y-4"
            >
                <p class="text-sm text-subtle">
                    Belum ada komentar pada tahap penanganan ini.
                </p>
            </div>
        </div>

        {{-- Footer form --}}
        <div class="shrink-0 border-t border-line px-5 py-4 bg-soft">
            <form
                id="form-balasan-komentar-pengelola"
                method="POST"
                action=""
            >
                @csrf

                <div>
                    <div class="mb-2 flex items-center justify-between gap-3">
                        <label
                            for="isi-balasan-pengelola"
                            class="text-xs font-semibold text-ink"
                        >
                            Tulis Tanggapan Anda:
                        </label>

                        <div class="shrink-0 text-xs text-subtle">
                            <span id="jumlah-karakter-balasan">0</span> / 300
                        </div>
                    </div>

                    <textarea
                        id="isi-balasan-pengelola"
                        name="isi"
                        rows="2"
                        maxlength="300"
                        placeholder="Pilih komentar yang ingin dibalas terlebih dahulu..."
                        class="w-full resize-none rounded-xl border border-line bg-white px-3 py-1 text-sm leading-5 text-ink placeholder:text-sm placeholder:text-placeholder focus:border-line focus:outline-none focus:ring-1 focus:ring-line place-content-center"
                        required
                        disabled
                    ></textarea>
                </div>

                {{-- Tombol --}}
                <div class="mt-3 flex flex-col-reverse justify-end gap-3 sm:flex-row">
                    <button
                        type="button"
                        data-tutup-komentar-pengelola
                        class="rounded-xl bg-soft-blue px-3 py-1 text-sm font-semibold text-ink transition hover:opacity-80 cursor-pointer"
                    >
                        Batal
                    </button>

                    <x-button type="submit" size="md" icon-left="send" class="text-sm px-3 py-1 cursor-pointer">
                        Kirim Tanggapan
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================================================
     TEMPLATE KOMENTAR BERDASARKAN RIWAYAT PENANGANAN
========================================================== --}}

@foreach ($laporan->riwayat as $riwayat)
    <template data-komentar-riwayat="{{ $riwayat->id_riwayat }}">

        @forelse ($riwayat->komentar as $komentar)

            {{-- Komentar utama --}}
            <div
                data-komentar-induk="{{ $komentar->id_komentar }}"
                data-balasan-action="{{ route('pengelola.laporan.komentar.balasan.store', [
                    $laporan->id_laporan,
                    $riwayat->id_riwayat,
                    $komentar->id_komentar,
                ]) }}"
                class="rounded-xl  bg-soft p-4"
            >
                @php
                    $namaProfil = trim($komentar->penulis->username ?? 'Pengguna');

                    if (preg_match('/^(.).*?(\d+)$/u', $namaProfil, $cocok)) {
                        $inisialProfil = mb_strtoupper($cocok[1]) . $cocok[2];
                    } else {
                        $bagianNama = preg_split('/\s+/u', $namaProfil, -1, PREG_SPLIT_NO_EMPTY);

                        $inisialProfil = mb_strtoupper(
                            mb_substr($bagianNama[0] ?? 'P', 0, 1) .
                            (count($bagianNama) > 1
                                ? mb_substr(end($bagianNama), 0, 1)
                                : '')
                        );
                    }

                    // Warna avatar berdasarkan ID akun wisatawan.
                    $warnaProfil = [
                        'bg-soft-blue',
                        'bg-mint/50',
                        'bg-peach',
                        'bg-soft-strong',
                        'bg-secondary/20',
                    ];

                    $indeksWarna = crc32((string) ($komentar->id_akun ?? 0)) % count($warnaProfil);
                    $backgroundProfil = $warnaProfil[$indeksWarna];
                @endphp
                {{-- Informasi penulis komentar --}}
                <div class="flex items-center justify-between gap-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $backgroundProfil }} text-xs font-semibold text-ink">
                            {{ $inisialProfil }}
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-semibold text-ink">
                                    {{ $komentar->penulis->username ?? 'Pengguna' }}
                                </span>

                                @if ((int) $komentar->id_akun === (int) $laporan->id_akun)
                                    <span class="rounded-full bg-mint/50 px-2 py-0.5 text-xs font-semibold text-primary">
                                        Pelapor
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <p class="shrink-0 text-right text-[11px] text-subtle">
                        {{ $komentar->created_at->timezone('Asia/Makassar')->locale('id')->translatedFormat('j F Y, H:i') }} WITA
                    </p>
                </div>

                {{-- Isi komentar utama --}}
                <p class="mt-0 whitespace-pre-line break-words text-sm leading-relaxed text-ink">
                    {{ $komentar->isi }}
                </p>

                {{-- =================================================
                     DAFTAR BALASAN PENGELOLA
                ================================================== --}}
                <div data-daftar-balasan>

                    @foreach ($komentar->balasan as $balasan)

                        <div
                            data-komentar-item="{{ $balasan->id_komentar }}"
                            class="mt-3 rounded-lg bg-mint/30 border-1 border-subtle/40 p-3">

                            {{-- Identitas pengelola --}}
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex min-w-0 items-center gap-2">
                                    <x-icon name="reply" class="text-primary" />
                                    <p class="text-sm font-semibold text-primary">
                                        {{ $balasan->penulis->username ?? 'Pengelola' }}
                                    </p>

                                    <span class="inline-flex items-center rounded-full bg-primary px-2 py-0.5 text-xs font-medium text-white">
                                        Tanggapan Resmi
                                    </span>
                                </div>

                                <p class="shrink-0 text-right text-[11px] text-subtle">
                                    {{ $balasan->created_at?->timezone('Asia/Makassar')->locale('id')->translatedFormat('j F Y, H:i') ?? '-' }} WITA
                                </p>
                            </div>

                            {{-- Isi balasan --}}
                            <p
                                data-komentar-isi
                                class="mt-2 whitespace-pre-line break-words text-sm leading-relaxed text-ink"
                            >{{ $balasan->isi }}</p>

                            {{-- Tombol edit dan hapus hanya untuk pemilik balasan --}}
                            @if ((int) $balasan->id_akun === (int) auth()->user()->id_akun)

                                <div class="mt-1 flex justify-end gap-1">

                                    {{-- Edit --}}
                                    <button
                                        type="button"
                                        data-edit-komentar
                                        data-update-url="{{ route('pengelola.laporan.komentar.balasan.update', [
                                            $laporan->id_laporan,
                                            $riwayat->id_riwayat,
                                            $balasan->id_komentar,
                                        ]) }}"
                                        aria-label="Edit tanggapan"
                                        title="Edit tanggapan"
                                        class="flex h-6 w-6 items-center justify-center p-0 text-primary transition hover:opacity-80 cursor-pointer rounded-md bg-soft-blue"
                                    >
                                        <x-icon name="edit" size="16" />
                                    </button>

                                    {{-- Hapus --}}
                                    <button
                                        type="button"
                                        data-hapus-komentar
                                        data-delete-url="{{ route('pengelola.laporan.komentar.balasan.destroy', [
                                            $laporan->id_laporan,
                                            $riwayat->id_riwayat,
                                            $balasan->id_komentar,
                                        ]) }}"
                                        aria-label="Hapus tanggapan"
                                        title="Hapus tanggapan"
                                        class="flex h-6 w-6 items-center justify-center p-0 text-danger transition hover:opacity-80 cursor-pointer rounded-md bg-danger-soft"
                                    >
                                        <x-icon name="delete" size="16" />
                                    </button>

                                </div>
                            @endif

                        </div>

                    @endforeach

                </div>
                {{-- Akhir daftar balasan --}}

                {{-- Status atau tombol balas komentar --}}
                <div data-status-balasan class="mt-3 flex justify-end">

                    @if ($komentar->balasan->isNotEmpty())

                        <span class="rounded-full bg-soft-blue px-3 py-1 text-xs font-semibold text-muted/80">
                            Sudah Ditanggapi
                        </span>

                    @else

                        <button
                            type="button"
                            data-pilih-komentar
                            data-action="{{ route('pengelola.laporan.komentar.balasan.store', [
                                $laporan->id_laporan,
                                $riwayat->id_riwayat,
                                $komentar->id_komentar,
                            ]) }}"
                            class="rounded-lg bg-primary px-3 py-2 text-xs font-semibold text-white transition hover:bg-primary-hover cursor-pointer"
                        >
                            Balas Komentar
                        </button>

                    @endif

                </div>

            </div>

        @empty

            <p class="rounded-xl bg-soft p-4 text-sm text-subtle">
                Belum ada komentar pada tahap penanganan ini.
            </p>

        @endforelse

    </template>
@endforeach

{{-- =========================================================
     SCRIPT MODAL KOMENTAR PENGELOLA
     Buka/tutup modal, balas, edit, dan hapus tanggapan.
========================================================== --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modalKomentar = document.getElementById('modal-komentar-pengelola');

        if (!modalKomentar) {
            return;
        }

        const tombolBukaKomentar = document.querySelectorAll('[data-buka-komentar-pengelola]');
        const tombolTutupKomentar = document.querySelectorAll('[data-tutup-komentar-pengelola]');

        const tahapKomentar = document.getElementById('komentar-pengelola-tahap');
        const daftarKomentar = document.getElementById('daftar-komentar-pengelola');
        const formBalasan = document.getElementById('form-balasan-komentar-pengelola');
        const textareaBalasan = document.getElementById('isi-balasan-pengelola');
        const jumlahKarakterBalasan = document.getElementById('jumlah-karakter-balasan');

        // Simpan komentar yang sedang dipilih.
        let komentarAktif = null;
        let riwayatAktifId = null;

        // Ambil token CSRF.
        function ambilTokenCsrf() {
            return formBalasan?.querySelector('input[name="_token"]')?.value;
        }

        // Baca respons server.
        async function bacaRespons(response) {
            try {
                return await response.json();
            } catch (error) {
                return {};
            }
        }

        // Ambil template komentar milik riwayat yang sedang dibuka.
        function ambilTemplateAktif() {
            return document.querySelector(
                'template[data-komentar-riwayat="' + riwayatAktifId + '"]'
            );
        }

        // Sinkronkan komentar di modal ke template agar tetap tampil
        // ketika modal ditutup dan dibuka kembali.
        function sinkronkanKeTemplate(komentarInduk) {
            const komentarTemplate = ambilTemplateAktif()?.content.querySelector(
                '[data-komentar-induk="' + komentarInduk.dataset.komentarInduk + '"]'
            );

            if (komentarTemplate) {
                komentarTemplate.replaceWith(komentarInduk.cloneNode(true));
            }
        }

        // Ubah angka jumlah komentar pada tombol pembuka modal.
        function ubahJumlahKomentar(selisih) {
            const jumlahKomentar = document.querySelector(
                '[data-komentar-jumlah="' + riwayatAktifId + '"]'
            );

            if (!jumlahKomentar) {
                return;
            }

            const jumlahSaatIni = Number(jumlahKomentar.textContent.trim()) || 0;

            jumlahKomentar.textContent = String(Math.max(0, jumlahSaatIni + selisih));
            jumlahKomentar.classList.remove('hidden');
        }

        // Tutup modal.
        function tutupModalKomentar() {
            modalKomentar.classList.add('hidden');
            modalKomentar.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }


        // =========================================
        // BUKA MODAL DAN TAMPILKAN KOMENTAR
        // =========================================

        tombolBukaKomentar.forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                riwayatAktifId = this.dataset.riwayatId;

                const templateKomentar = ambilTemplateAktif();

                if (tahapKomentar) {
                    tahapKomentar.textContent = this.dataset.tahap || '';
                }

                if (daftarKomentar) {
                    daftarKomentar.innerHTML = '';

                    if (templateKomentar) {
                        daftarKomentar.appendChild(
                            templateKomentar.content.cloneNode(true)
                        );
                    } else {
                        daftarKomentar.innerHTML = `
                            <p class="text-sm text-subtle">
                                Belum ada komentar pada tahap penanganan ini.
                            </p>
                        `;
                    }
                }

                // Reset formulir setiap modal dibuka.
                komentarAktif = null;

                if (formBalasan && textareaBalasan) {
                    formBalasan.action = '';
                    textareaBalasan.value = '';
                    textareaBalasan.disabled = true;
                    textareaBalasan.placeholder =
                        'Pilih komentar yang ingin dibalas terlebih dahulu...';

                    const tombolKirim = formBalasan.querySelector('button[type="submit"]');

                    if (tombolKirim) {
                        tombolKirim.disabled = true;
                    }
                }

                if (jumlahKarakterBalasan) {
                    jumlahKarakterBalasan.textContent = '0';
                }

                modalKomentar.classList.remove('hidden');
                modalKomentar.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            });
        });


        // =========================================
        // EVENT KOMENTAR: BALAS, EDIT, DAN HAPUS
        // =========================================

        if (daftarKomentar) {
            daftarKomentar.addEventListener('click', async function (event) {
                const target = event.target instanceof Element ? event.target : null;

                if (!target) {
                    return;
                }

                // ---------- Pilih komentar yang ingin dibalas ----------
                const tombolBalas = target.closest('[data-pilih-komentar]');

                if (tombolBalas) {
                    komentarAktif = tombolBalas.closest('[data-komentar-induk]');

                    if (!formBalasan || !textareaBalasan || !komentarAktif) {
                        return;
                    }

                    const tombolKirim = formBalasan.querySelector('button[type="submit"]');

                    formBalasan.action = tombolBalas.dataset.action || '';
                    textareaBalasan.disabled = false;
                    textareaBalasan.placeholder = 'Tulis tanggapan Anda di sini...';
                    textareaBalasan.focus();

                    if (tombolKirim) {
                        tombolKirim.disabled = false;
                    }

                    return;
                }


                // ---------- Edit tanggapan ----------
                const tombolEdit = target.closest('[data-edit-komentar]');

                if (tombolEdit) {
                    const item = tombolEdit.closest('[data-komentar-item]');
                    const elemenIsi = item?.querySelector('[data-komentar-isi]');
                    const komentarInduk = item?.closest('[data-komentar-induk]');

                    if (!item || !elemenIsi || !komentarInduk) {
                        return;
                    }

                    // Cegah editor dibuat lebih dari satu kali.
                    if (item.querySelector('[data-editor-komentar]')) {
                        return;
                    }
                    // Sembunyikan tombol Edit dan Hapus selama mode edit.
                    const areaAksi = tombolEdit.parentElement;
                    areaAksi.classList.add('hidden');

                    const isiAwal = elemenIsi.textContent.trim();

                    const editor = document.createElement('div');
                    editor.className = 'mt-3 space-y-2';
                    editor.setAttribute('data-editor-komentar', '');

                    const inputIsi = document.createElement('textarea');
                    inputIsi.value = isiAwal;
                    inputIsi.maxLength = 300;
                    inputIsi.rows = 3;
                    inputIsi.className =
                        'w-full resize-none rounded-lg border border-line px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';

                    const tombolBatal = document.createElement('button');
                    tombolBatal.type = 'button';
                    tombolBatal.textContent = 'Batal';
                    tombolBatal.className =
                        'rounded-lg bg-soft-blue px-3 py-1.5 text-xs font-semibold text-ink cursor-pointer';

                    const tombolSimpan = document.createElement('button');
                    tombolSimpan.type = 'button';
                    tombolSimpan.textContent = 'Simpan';
                    tombolSimpan.className =
                        'rounded-lg bg-primary px-3 py-1.5 text-xs font-semibold text-white cursor-pointer';

                    const areaTombol = document.createElement('div');
                    areaTombol.className = 'flex justify-end gap-2';
                    areaTombol.append(tombolBatal, tombolSimpan);

                    editor.append(inputIsi, areaTombol);

                    elemenIsi.after(editor);
                    elemenIsi.classList.add('hidden');
                    // Scroll otomatis agar tombol Batal dan Simpan terlihat.
                    requestAnimationFrame(() => {
                        let containerScroll = daftarKomentar.parentElement;

                        while (
                            containerScroll &&
                            containerScroll !== modalKomentar &&
                            containerScroll.scrollHeight <= containerScroll.clientHeight
                        ) {
                            containerScroll = containerScroll.parentElement;
                        }

                        if (
                            containerScroll &&
                            containerScroll !== modalKomentar &&
                            containerScroll.scrollHeight > containerScroll.clientHeight
                        ) {
                            const posisiEditor = editor.getBoundingClientRect();
                            const posisiContainer = containerScroll.getBoundingClientRect();

                            const jarakBawah =
                                posisiEditor.bottom - (posisiContainer.bottom - 16);

                            if (jarakBawah > 0) {
                                containerScroll.scrollBy({
                                    top: jarakBawah,
                                    behavior: 'smooth'
                                });
                            }
                        }
                    });

                    // Batalkan perubahan.
                    tombolBatal.addEventListener('click', function () {
                        elemenIsi.classList.remove('hidden');
                        areaAksi.classList.remove('hidden');
                        editor.remove();
                    });
    

                    // Simpan perubahan.
                    tombolSimpan.addEventListener('click', async function () {
                        const isiBaru = inputIsi.value.trim();

                        if (!isiBaru) {
                            alert('Tanggapan tidak boleh kosong.');
                            inputIsi.focus();
                            return;
                        }

                        tombolSimpan.disabled = true;

                        try {
                            const response = await fetch(tombolEdit.dataset.updateUrl, {
                                method: 'PUT',
                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': ambilTokenCsrf(),
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                credentials: 'same-origin',
                                body: JSON.stringify({ isi: isiBaru })
                            });

                            const data = await bacaRespons(response);

                            if (!response.ok) {
                                throw new Error(data.message || 'Gagal memperbarui tanggapan.');
                            }

                           elemenIsi.textContent = data.komentar?.isi || isiBaru;
                            elemenIsi.classList.remove('hidden');
                            areaAksi.classList.remove('hidden');
                            editor.remove();

                            sinkronkanKeTemplate(komentarInduk);

                        } catch (error) {
                            alert(error.message);

                            tombolSimpan.disabled = false;
                            tombolSimpan.textContent = 'Simpan';
                        }
                    });

                    inputIsi.focus();

                    return;
                }


                // ---------- Hapus tanggapan ----------
                const tombolHapus = target.closest('[data-hapus-komentar]');

                if (tombolHapus) {
                    event.preventDefault();

                    if (!confirm('Apakah kamu yakin ingin menghapus tanggapan ini?')) {
                        return;
                    }

                    const item = tombolHapus.closest('[data-komentar-item]');
                    const komentarInduk = item?.closest('[data-komentar-induk]');

                    if (!item || !komentarInduk) {
                        return;
                    }

                    tombolHapus.disabled = true;

                    try {
                        const response = await fetch(tombolHapus.dataset.deleteUrl, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': ambilTokenCsrf(),
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            credentials: 'same-origin'
                        });

                        const data = await bacaRespons(response);

                        if (!response.ok) {
                            throw new Error(data.message || 'Gagal menghapus tanggapan.');
                        }

                        // Hapus tanggapan dari tampilan.
                        item.remove();

                        const daftarBalasan = komentarInduk.querySelector('[data-daftar-balasan]');
                        const statusBalasan = komentarInduk.querySelector('[data-status-balasan]');
                        const masihAdaBalasan = daftarBalasan?.querySelector('[data-komentar-item]');

                        // Tampilkan tombol balas jika tanggapan sudah kosong.
                        if (daftarBalasan && statusBalasan && !masihAdaBalasan) {
                            const tombolBaru = document.createElement('button');

                            tombolBaru.type = 'button';
                            tombolBaru.dataset.pilihKomentar = '';
                            tombolBaru.dataset.action = komentarInduk.dataset.balasanAction || '';
                            tombolBaru.className =
                                'rounded-lg bg-primary px-3 py-2 text-xs font-semibold text-white transition hover:bg-primary-hover cursor-pointer';
                            tombolBaru.textContent = 'Balas Komentar';

                            statusBalasan.replaceChildren(tombolBaru);
                        }

                        sinkronkanKeTemplate(komentarInduk);
                        ubahJumlahKomentar(-1);

                    } catch (error) {
                        alert(error.message);
                        tombolHapus.disabled = false;
                    }

                    return;
                }
            });
        }


        // =========================================
        // KIRIM TANGGAPAN TANPA RELOAD
        // =========================================

        if (formBalasan) {
            formBalasan.addEventListener('submit', async function (event) {
                event.preventDefault();

                const isi = textareaBalasan?.value.trim();

                if (!komentarAktif || !formBalasan.action || !isi) {
                    return;
                }

                const tombolKirim = formBalasan.querySelector('button[type="submit"]');

                if (tombolKirim) {
                    tombolKirim.disabled = true;
                }

                try {
                    const response = await fetch(formBalasan.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': ambilTokenCsrf(),
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({ isi: isi })
                    });

                    const data = await bacaRespons(response);

                    if (!response.ok) {
                        throw new Error(data.message || 'Gagal mengirim tanggapan.');
                    }

                    const balasan = data.balasan;

                    const daftarBalasan = komentarAktif.querySelector('[data-daftar-balasan]');
                    const statusBalasan = komentarAktif.querySelector('[data-status-balasan]');

                    if (
                        !balasan ||
                        !daftarBalasan ||
                        !statusBalasan ||
                        !balasan.update_url ||
                        !balasan.delete_url
                    ) {
                        throw new Error('Data tanggapan tidak lengkap.');
                    }

                    // Buat elemen tanggapan baru.
                    const item = document.createElement('div');
                    item.dataset.komentarItem = balasan.id;
                    item.className = 'mt-3 rounded-lg bg-mint/30 border-1 border-subtle/40 p-3';

                    // Identitas pengelola.
                    const identitas = document.createElement('div');
                    identitas.className = 'flex items-start justify-between gap-2';

                    const bagianNama = document.createElement('div');
                    bagianNama.className = 'flex min-w-0 items-center gap-2';

                    const ikonBalasan = document.createElement('span');
                    ikonBalasan.className = 'material-symbols-outlined text-primary';
                    ikonBalasan.textContent = 'reply';

                    const nama = document.createElement('p');
                    nama.className = 'text-sm font-semibold text-primary';
                    nama.textContent = balasan.penulis || 'Pengelola';

                    const labelResmi = document.createElement('span');
                    labelResmi.className =
                        'inline-flex items-center rounded-full bg-primary px-2 py-0.5 text-xs font-medium text-white';
                    labelResmi.textContent = 'Tanggapan Resmi';

                    bagianNama.append(ikonBalasan, nama, labelResmi);

                    // Tanggal dan waktu tanggapan.
                    const waktu = document.createElement('p');
                    waktu.className = 'shrink-0 text-right text-[11px] text-subtle';
                    waktu.textContent = (balasan.created_at || '-') + ' WITA';

                    identitas.append(bagianNama, waktu);

                    // Isi tanggapan.
                    const isiBalasan = document.createElement('p');
                    isiBalasan.dataset.komentarIsi = '';
                    isiBalasan.className =
                        'mt-2 whitespace-pre-line break-words text-sm leading-relaxed text-ink';
                    isiBalasan.textContent = balasan.isi;

                    // Area tombol edit dan hapus.
                    const areaTombol = document.createElement('div');
                    areaTombol.className = 'mt-1 flex justify-end gap-2';

                    // Tombol edit.
                    const tombolEdit = document.createElement('button');
                    tombolEdit.type = 'button';
                    tombolEdit.dataset.editKomentar = '';
                    tombolEdit.dataset.updateUrl = balasan.update_url;
                    tombolEdit.title = 'Edit tanggapan';
                    tombolEdit.setAttribute('aria-label', 'Edit tanggapan');
                    tombolEdit.className =
                        'flex h-6 w-6 items-center justify-center p-0 text-primary transition hover:opacity-80 cursor-pointer rounded-md bg-soft-blue';
                    tombolEdit.innerHTML =
                        '<span class="material-symbols-outlined" style="font-size:16px">edit</span>';

                    // Tombol hapus.
                    const tombolHapus = document.createElement('button');
                    tombolHapus.type = 'button';
                    tombolHapus.dataset.hapusKomentar = '';
                    tombolHapus.dataset.deleteUrl = balasan.delete_url;
                    tombolHapus.title = 'Hapus tanggapan';
                    tombolHapus.setAttribute('aria-label', 'Hapus tanggapan');
                    tombolHapus.className =
                        'flex h-6 w-6 items-center justify-center p-0 text-danger transition hover:opacity-80 cursor-pointer rounded-md bg-danger-soft';
                    tombolHapus.innerHTML =
                        '<span class="material-symbols-outlined" style="font-size:16px">delete</span>';

                    areaTombol.append(tombolEdit, tombolHapus);

                    // Susun seluruh elemen tanggapan.
                    item.append(identitas, isiBalasan, areaTombol);

                    daftarBalasan.appendChild(item);

                    // Scroll otomatis ke tanggapan terbaru setelah berhasil dikirim.
                    requestAnimationFrame(() => {
                        const wrapperKomentar = daftarKomentar.parentElement;

                        if (!wrapperKomentar) return;

                        wrapperKomentar.scrollTo({
                            top: wrapperKomentar.scrollHeight,
                            behavior: 'smooth'
                        });
                    });

                    // Perbarui status komentar.
                    const status = document.createElement('span');
                    status.className =
                        'rounded-full bg-soft-blue px-3 py-1 text-xs font-semibold text-muted/80';
                    status.textContent = 'Sudah Ditanggapi';

                    statusBalasan.replaceChildren(status);

                    sinkronkanKeTemplate(komentarAktif);
                    ubahJumlahKomentar(1);

                    // Kosongkan formulir setelah berhasil.
                    textareaBalasan.value = '';
                    textareaBalasan.disabled = true;
                    textareaBalasan.placeholder =
                        'Pilih komentar yang ingin dibalas terlebih dahulu...';

                    formBalasan.action = '';
                    komentarAktif = null;

                    if (jumlahKarakterBalasan) {
                        jumlahKarakterBalasan.textContent = '0';
                    }

                } catch (error) {
                    alert(error.message);

                } finally {
                    if (tombolKirim) {
                        tombolKirim.disabled = !textareaBalasan || textareaBalasan.disabled;
                    }
                }
            });
        }


        // =========================================
        // TUTUP MODAL KOMENTAR
        // =========================================

        tombolTutupKomentar.forEach(function (tombol) {
            tombol.addEventListener('click', tutupModalKomentar);
        });

        // Tutup modal jika area luar diklik.
        document.addEventListener('keydown', function (event) {
            if (
                event.key === 'Escape' &&
                !modalKomentar.classList.contains('hidden')
            ) {
                tutupModalKomentar();

                if (document.activeElement instanceof HTMLElement) {
                    document.activeElement.blur();
                }
            }
        });


        // =========================================
        // HITUNG JUMLAH KARAKTER BALASAN
        // =========================================

        if (textareaBalasan && jumlahKarakterBalasan) {
            textareaBalasan.addEventListener('input', function () {
                jumlahKarakterBalasan.textContent = this.value.length;
            });
        }
    });
</script>
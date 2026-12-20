    {{-- ============================================================
        TEMPLATE KOMENTAR BERDASARKAN RIWAYAT PENANGANAN
        Tindak lanjut dan penyelesaian memakai struktur yang sama
        (mengikuti modal-komentar-pengelola).
    ============================================================ --}}
    @php
        $daftarRiwayatKomentar = collect($riwayatTindakLanjut)
            ->concat(collect([$riwayatPenyelesaian])->filter());
    @endphp

    @foreach ($daftarRiwayatKomentar as $riwayat)
        <template id="komentar-template-{{ $riwayat->id_riwayat }}">

            @forelse ($riwayat->komentar as $komentar)

                {{-- Komentar utama --}}
                <div
                    data-komentar-item="{{ $komentar->id_komentar }}"
                    class="rounded-xl bg-soft p-4"
                >

                    {{-- Informasi penulis komentar --}}
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-3">
                            @php
                                $namaProfil = trim($komentar->penulis?->username ?? 'Pengguna');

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

                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $backgroundProfil }} text-xs font-semibold text-ink">
                                {{ $inisialProfil }}
                            </div>

                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-sm font-semibold text-ink">
                                        {{ $komentar->penulis?->username ?? 'Pengguna' }}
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
                            {{ $komentar->created_at?->timezone('Asia/Makassar')->locale('id')->translatedFormat('j F Y, H:i') }} WITA
                        </p>
                    </div>

                    {{-- Isi komentar utama --}}
                    <p
                        data-komentar-isi
                        class="mt-4 whitespace-pre-line break-words text-sm leading-relaxed text-ink"
                    >{{ $komentar->isi }}</p>

                    {{-- Tombol edit dan hapus hanya untuk pemilik komentar --}}
                        @if (
                            (int) $komentar->id_akun === (int) auth()->user()->id_akun &&
                            !$komentar->balasan->contains(
                                fn ($balasan) => $balasan->penulis?->role === \App\Models\Akun::ROLE_PENGELOLA
                            )
                        )                        
                        <div class="mt-1 flex justify-end gap-2">

                            {{-- Edit --}}
                            <button
                                type="button"
                                data-edit-komentar
                                data-update-url="{{ route('laporan.komentar.update', [
                                    $laporan->id_laporan,
                                    $riwayat->id_riwayat,
                                    $komentar->id_komentar,
                                ]) }}"
                                aria-label="Edit komentar"
                                title="Edit komentar"
                                class="flex h-6 w-6 items-center justify-center p-0 text-primary transition hover:opacity-80 cursor-pointer rounded-md bg-soft-blue"
                            >
                                <x-icon name="edit" size="16" />
                            </button>

                            {{-- Hapus --}}
                            <button
                                type="button"
                                data-hapus-komentar
                                data-delete-url="{{ route('laporan.komentar.destroy', [
                                    $laporan->id_laporan,
                                    $riwayat->id_riwayat,
                                    $komentar->id_komentar,
                                ]) }}"
                                aria-label="Hapus komentar"
                                title="Hapus komentar"
                                class="flex h-6 w-6 items-center justify-center p-0 text-danger transition hover:opacity-80 cursor-pointer rounded-md bg-danger-soft"
                            >
                                <x-icon name="delete" size="16" />
                            </button>

                        </div>
                    @endif

                    {{-- =================================================
                        DAFTAR BALASAN PENGELOLA
                    ================================================== --}}
                    <div data-daftar-balasan>

                        @foreach ($komentar->balasan as $balasan)

                            <div
                                data-komentar-item="{{ $balasan->id_komentar }}"
                                class="mt-1 rounded-lg bg-mint/30 border-1 border-subtle/40 p-3">

                                {{-- Identitas pengelola --}}
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <x-icon name="reply" class="text-primary" />
                                        <p class="text-sm font-semibold text-primary">
                                            {{ $balasan->penulis?->username ?? 'Pengguna' }}
                                        </p>

                                        @if ($balasan->penulis?->role === \App\Models\Akun::ROLE_PENGELOLA)
                                            <span class="inline-flex items-center rounded-full bg-primary px-2 py-0.5 text-xs font-medium text-white">
                                                Tanggapan Resmi
                                            </span>
                                        @endif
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

                                    <div class="mt-1 flex justify-end gap-2">

                                        {{-- Edit --}}
                                        <button
                                            type="button"
                                            data-edit-komentar
                                            data-update-url="{{ route('laporan.komentar.balasan.update', [
                                                $laporan->id_laporan,
                                                $riwayat->id_riwayat,
                                                $balasan->id_komentar,
                                            ]) }}"
                                            aria-label="Edit tanggapan"
                                            title="Edit tanggapan"
                                            class="flex h-6 w-6 items-center justify-center p-0 text-primary transition hover:text-primary cursor-pointer"
                                        >
                                            <x-icon name="edit" size="16" />
                                        </button>

                                        {{-- Hapus --}}
                                        <button
                                            type="button"
                                            data-hapus-komentar
                                            data-delete-url="{{ route('laporan.komentar.balasan.destroy', [
                                                $laporan->id_laporan,
                                                $riwayat->id_riwayat,
                                                $balasan->id_komentar,
                                            ]) }}"
                                            aria-label="Hapus tanggapan"
                                            title="Hapus tanggapan"
                                            class="flex h-6 w-6 items-center justify-center p-0 text-danger transition hover:text-danger cursor-pointer"
                                        >
                                            <x-icon name="delete" size="16" />
                                        </button>

                                    </div>
                                @endif

                            </div>

                        @endforeach

                    </div>
                    

                </div>

            @empty

                <p class="rounded-xl bg-soft p-4 text-sm text-subtle">
                    Belum ada komentar pada tahap penanganan ini.
                </p>

            @endforelse

        </template>
    @endforeach


    {{-- ============================================================
        MODAL KOMENTAR
        Berisi daftar diskusi dan formulir pengiriman komentar.
    ============================================================ --}}
    <div
        id="modal-komentar"
        class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/50 p-4"
    >
        <div class="flex h-[684px] max-h-[90vh] w-full max-w-[672px] flex-col overflow-hidden rounded-2xl bg-white shadow-xl">

            {{-- Header modal dan informasi tahap penanganan --}}
            <div class="flex shrink-0 items-start justify-between gap-4 border-b border-line bg-soft px-5 py-4">
                <div class="min-w-0">
                    <h2 class="flex items-center gap-2 font-heading text-lg font-bold text-ink">
                        <x-icon name="forum" size="22" class="shrink-0 text-primary" />
                        Ruang Tanggapan & Komentar Penanganan
                    </h2>

                    {{-- Nama tahap penanganan diisi melalui JavaScript --}}
                    <p id="komentar-tahap" class="mt-1.5 text-sm font-medium text-primary"></p>
                </div>

                {{-- Tombol tutup modal --}}
                <button
                    type="button"
                    data-tutup-komentar
                    aria-label="Tutup modal"
                    class="cursor-pointer rounded-lg p-2 text-subtle transition hover:bg-soft"
                >
                    <x-icon name="close" size="16" />
                </button>
            </div>

            {{-- Area untuk menampilkan daftar komentar --}}
            <div id="daftar-komentar-wrapper" class="min-h-0 flex-1 overflow-y-auto px-5 py-4">
                <div id="daftar-komentar" class="space-y-4">
                    <p class="text-sm text-subtle">
                        Belum ada komentar pada tahap penanganan ini.
                    </p>
                </div>
            </div>

            {{-- Footer modal: formulir penulisan komentar --}}
            <div class="shrink-0 border-t border-line bg-soft px-5 py-4">
                <form id="form-komentar" method="POST" action="">
                    @csrf

                    {{-- Input komentar dan penghitung karakter --}}
                    <div>
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <label for="isi-komentar" class="text-sm font-semibold text-ink">
                                Tulis Tanggapan / Masukan Anda:
                            </label>

                            <div class="shrink-0 text-xs text-subtle">
                                <span id="jumlah-karakter">0</span> / 300
                            </div>
                        </div>

                        <textarea
                            id="isi-komentar"
                            name="isi"
                            rows="2"
                            maxlength="300"
                            placeholder="Tulis komentar, masukan, atau konfirmasi terkait progres penanganan ini..."
                            class="w-full resize-none rounded-xl border border-line bg-white px-3 py-1 text-sm leading-5 text-ink placeholder:text-sm placeholder:text-placeholder focus:border-line focus:outline-none focus:ring-1 focus:ring-line place-content-center"
                            required
                        >{{ old('isi') }}</textarea>
                    </div>

                    {{-- Tombol aksi formulir --}}
                    <div class="mt-2 flex flex-col-reverse justify-end gap-3 sm:flex-row">

                        {{-- Tombol batal dan tutup modal --}}
                        <button
                            type="button"
                            data-tutup-komentar
                            class="rounded-xl bg-soft-blue px-3 py-1 text-sm font-semibold text-ink transition hover:opacity-80 cursor-pointer"
                        >
                            Batal
                        </button>

                        {{-- Tombol kirim komentar --}}
                        <x-button
                            type="submit"
                            size="md"
                            icon-left="send"
                            class="text-sm px-3 py-1 cursor-pointer"
                        >
                            Kirim Komentar
                        </x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- ============================================================
        JAVASCRIPT MODAL KOMENTAR
        Mengatur pembukaan modal, AJAX, CRUD komentar, dan interaksi.
    ============================================================ --}}
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // ========================================================
            // 1. INISIALISASI ELEMEN DOM
            // ========================================================

            const modalKomentar = document.getElementById('modal-komentar');
            const formKomentar = document.getElementById('form-komentar');
            const tahapKomentar = document.getElementById('komentar-tahap');
            const daftarKomentar = document.getElementById('daftar-komentar');
            const textareaKomentar = document.getElementById('isi-komentar');
            const jumlahKarakter = document.getElementById('jumlah-karakter');

            // Pastikan seluruh elemen utama tersedia sebelum script dijalankan.
            if (
                !modalKomentar ||
                !formKomentar ||
                !tahapKomentar ||
                !daftarKomentar ||
                !textareaKomentar
            ) {
                return;
            }

            // ========================================================
            // 2. VARIABEL DAN KONFIGURASI
            // ========================================================

            let actionKomentarUtama = '';
            let templateKomentarAktif = null;

                    // Perbarui jumlah komentar pada tombol riwayat.
                    function sinkronkanJumlahKomentar() {
                        if (!templateKomentarAktif) return;

                        const jumlah = daftarKomentar.querySelectorAll(
                            '[data-komentar-item]'
                        ).length;

                        const tombol = document.querySelector(
                            `[data-komentar-template="${templateKomentarAktif.id}"]`
                        );

                        const angka = tombol?.querySelector('[data-jumlah-komentar]');

                        if (angka) {
                            angka.textContent = jumlah;
                        }
                    }

            // Tombol submit formulir komentar.
            const tombolSubmit = formKomentar.querySelector(
                'button[type="submit"]'
            );

            // ========================================================
            // 3. FUNGSI AJAX DAN PENANGANAN RESPONS
            // ========================================================

            // Mengambil token CSRF dari formulir.
            function ambilTokenCsrf() {
                return formKomentar.querySelector('input[name="_token"]')?.value;
            }

            // Membaca respons server dalam format JSON.
            async function bacaRespons(response) {
                try {
                    return await response.json();
                } catch (error) {
                    return {};
                }
            }

            // Mengirim request AJAX ke server.
            // Parameter isi bersifat opsional untuk request DELETE.
            async function kirimRequest(url, method, isi = null) {
                const konfigurasi = {
                    method: method,
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': ambilTokenCsrf(),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                };

                // Sertakan isi komentar jika tersedia.
                if (isi !== null) {
                    konfigurasi.body = JSON.stringify({
                        isi: isi
                    });
                }

                const response = await fetch(url, konfigurasi);
                const data = await bacaRespons(response);

                // Lempar error jika server mengembalikan status gagal.
                if (!response.ok) {
                    throw new Error(
                        data.errors?.isi?.[0] ||
                        data.message ||
                        'Terjadi kesalahan. Silakan coba kembali.'
                    );
                }

                return data;
            }


            // ========================================================
            // 4. PEMBUATAN ELEMEN TOMBOL AKSI
            // ========================================================

            // Membuat satu tombol aksi berdasarkan jenis atributnya.
            function buatTombolAksi(label, atribut, url) {
                const tombol = document.createElement('button');

                tombol.type = 'button';
                tombol.setAttribute(atribut, '');

                // Konfigurasi tombol edit.
                if (atribut === 'data-edit-komentar') {
                    tombol.dataset.updateUrl = url;
                    tombol.title = 'Edit komentar';
                    tombol.setAttribute('aria-label', 'Edit komentar');

                    tombol.className =
                        'flex h-6 w-6 items-center justify-center p-0 text-primary transition hover:opacity-80 cursor-pointer rounded-md bg-soft-blue';

                    tombol.innerHTML =
                        '<span class="material-symbols-outlined" style="font-size:16px">edit</span>';

                // Konfigurasi tombol hapus.
                } else {
                    tombol.dataset.deleteUrl = url;
                    tombol.title = 'Hapus komentar';
                    tombol.setAttribute('aria-label', 'Hapus komentar');

                    tombol.className =
                        'flex h-6 w-6 items-center justify-center p-0 text-danger transition hover:opacity-80 cursor-pointer rounded-md bg-danger-soft';

                    tombol.innerHTML =
                        '<span class="material-symbols-outlined" style="font-size:16px">delete</span>';
                }

                return tombol;
            }

            // Membuat wadah yang berisi tombol edit dan hapus.
            function buatAreaAksi(updateUrl, deleteUrl) {
                const areaAksi = document.createElement('div');

                areaAksi.className = 'mt-1 flex justify-end gap-2';

                areaAksi.append(
                    buatTombolAksi('Edit', 'data-edit-komentar', updateUrl),
                    buatTombolAksi('Hapus', 'data-hapus-komentar', deleteUrl)
                );

                return areaAksi;
            }


            // ========================================================
            // 5. PEMBUATAN KARTU KOMENTAR
            // Membuat tampilan komentar baru dari respons server.
            // ========================================================

            function buatKomentar(data) {
                // Wadah utama komentar.
                const kartu = document.createElement('div');

                kartu.dataset.komentarItem = data.id;
                kartu.className = 'rounded-xl bg-soft p-4';

                // ----------------------------------------------------
                // 5.1 Header komentar: avatar, nama, dan waktu.
                // ----------------------------------------------------

                const header = document.createElement('div');
                header.className = 'flex items-start justify-between gap-3';

                const identitas = document.createElement('div');
                identitas.className = 'flex min-w-0 items-center gap-3';

                // Avatar berdasarkan huruf pertama nama penulis.
                const avatar = document.createElement('div');

                avatar.className =
                    'flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-soft-blue font-semibold text-ink';

                avatar.textContent = (data.penulis || 'P')
                    .substring(0, 1)
                    .toUpperCase();

                // Informasi penulis.
                const informasi = document.createElement('div');
                informasi.className = 'min-w-0';

                const nama = document.createElement('p');
                nama.className = 'text-sm font-semibold text-ink';
                nama.textContent = data.penulis || 'Pengguna';

                // Wadah nama dan badge pelapor.
                const labelIdentitas = document.createElement('div');
                labelIdentitas.className = 'flex flex-wrap items-center gap-2';
                labelIdentitas.appendChild(nama);

                // Tampilkan badge jika penulis merupakan pelapor.
                if (data.is_pelapor) {
                    const badgePelapor = document.createElement('span');

                    badgePelapor.className =
                        'rounded-full bg-mint/50 px-2 py-0.5 text-xs font-medium text-primary';

                    badgePelapor.textContent = 'Pelapor';

                    labelIdentitas.appendChild(badgePelapor);
                }

                // Waktu komentar.
                const waktu = document.createElement('p');

                waktu.className = 'mt-0.5 text-[11px] text-subtle';
                waktu.textContent = `${data.created_at || ''} WITA`;

                informasi.append(labelIdentitas, waktu);
                identitas.append(avatar, informasi);

                // Nomor komentar tidak ditampilkan (sama dengan modal pengelola).
                header.append(identitas);

                // ----------------------------------------------------
                // 5.2 Isi komentar.
                // ----------------------------------------------------

                const isi = document.createElement('p');

                isi.dataset.komentarIsi = '';
                isi.className =
                    'mt-4 whitespace-pre-line break-words text-sm leading-relaxed text-ink';

                isi.textContent = data.isi;

                // ----------------------------------------------------
                // 5.3 Tombol edit dan hapus.
                // ----------------------------------------------------

                const areaAksi = buatAreaAksi(
                    data.update_url,
                    data.delete_url
                );

                // ----------------------------------------------------
                // 5.4 Wadah untuk balasan (tanpa class tambahan).
                // ----------------------------------------------------

                const daftarBalasan = document.createElement('div');

                daftarBalasan.dataset.daftarBalasan = '';

                // Gabungkan seluruh bagian kartu komentar.
                kartu.append(
                    header,
                    isi,
                    areaAksi,
                    daftarBalasan
                );

                return kartu;
            }


            // ========================================================
            // 6. MEMBUKA MODAL DAN MEMUAT TEMPLATE
            // ========================================================

            document.querySelectorAll('[data-buka-komentar]').forEach(function (tombol) {
                tombol.addEventListener('click', function () {

                    // Ambil ID template dan elemen template.
                    const templateId = this.dataset.komentarTemplate;
                    const templateKomentar = document.getElementById(templateId);

                    // Simpan informasi tahap yang sedang dibuka.
                    daftarKomentar.dataset.komentarTemplate = templateId;
                    templateKomentarAktif = templateKomentar;

                    // Atur URL pengiriman komentar utama.
                    actionKomentarUtama = this.dataset.komentarAction || '';
                    formKomentar.action = actionKomentarUtama;

                    // Tampilkan nama tahap penanganan.
                    tahapKomentar.textContent =
                        this.dataset.komentarTahap || '';

                    // Kosongkan daftar sebelum memuat template baru.
                    daftarKomentar.replaceChildren();

                    // Muat isi template yang sesuai.
                    if (templateKomentar) {
                        daftarKomentar.appendChild(
                            templateKomentar.content.cloneNode(true)
                        );

                    // Tampilkan pesan jika template tidak ditemukan.
                    } else {
                        const pesan = document.createElement('p');

                        pesan.className =
                            'rounded-xl bg-soft p-4 text-sm text-subtle';

                        pesan.textContent =
                            'Belum ada komentar pada tahap penanganan ini.';

                        daftarKomentar.appendChild(pesan);
                    }

                    // Reset isi formulir dan penghitung karakter.
                    textareaKomentar.value = '';
                    textareaKomentar.placeholder = 'Tulis komentar Anda...';

                    if (jumlahKarakter) {
                        jumlahKarakter.textContent = '0';
                    }

                    // Tampilkan modal, kunci scroll halaman, dan fokuskan textarea.
                    modalKomentar.classList.remove('hidden');
                    modalKomentar.classList.add('flex');
                    document.body.classList.add('overflow-hidden');

                    textareaKomentar.focus();
                });
            });


            // ========================================================
            // 7. MENGIRIM KOMENTAR UTAMA
            // ========================================================

            formKomentar.addEventListener('submit', async function (event) {
                event.preventDefault();

                const isi = textareaKomentar.value.trim();

                // Validasi komentar kosong.
                if (!isi) {
                    alert('Komentar tidak boleh kosong.');
                    textareaKomentar.focus();
                    return;
                }

                // Validasi batas karakter.
                if (isi.length > 300) {
                    alert('Komentar maksimal 300 karakter.');
                    return;
                }

                // Nonaktifkan tombol selama request berjalan.
                if (tombolSubmit) {
                    tombolSubmit.disabled = true;
                }

                try {
                    // Kirim komentar ke server.
                    const data = await kirimRequest(
                        actionKomentarUtama,
                        'POST',
                        isi
                    );

                    // Pastikan server mengembalikan data komentar.
                    if (!data.komentar) {
                        throw new Error('Data komentar tidak ditemukan.');
                    }

                    // Buat kartu komentar berdasarkan respons server.
                    const komentarBaru = buatKomentar(data.komentar);

                    // Hapus pesan kosong jika belum ada komentar.
                    if (!daftarKomentar.querySelector('[data-komentar-item]')) {
                        daftarKomentar.replaceChildren();
                    }

                    // Tambahkan komentar baru ke modal.
                    daftarKomentar.appendChild(komentarBaru);

                    // Scroll otomatis ke komentar terbaru setelah berhasil dikirim.
                    requestAnimationFrame(() => {
                        const wrapperKomentar = document.getElementById('daftar-komentar-wrapper');

                        if (!wrapperKomentar) return;

                        wrapperKomentar.scrollTo({
                            top: wrapperKomentar.scrollHeight,
                            behavior: 'smooth'
                        });
                    });

                    // Sinkronkan template agar perubahan tetap tampil
                    // ketika modal dibuka kembali.
                    if (templateKomentarAktif) {
                        const templateKosong =
                            templateKomentarAktif.content.querySelector('p');

                        if (
                            templateKosong &&
                            templateKosong.textContent.includes('Belum ada komentar')
                        ) {
                            templateKosong.remove();
                        }

                        templateKomentarAktif.content.appendChild(
                            komentarBaru.cloneNode(true)
                        );
                    }
                    sinkronkanJumlahKomentar();
                    // Kosongkan formulir setelah berhasil.
                    textareaKomentar.value = '';
                    textareaKomentar.placeholder = 'Tulis komentar Anda...';

                    if (jumlahKarakter) {
                        jumlahKarakter.textContent = '0';
                    }

                } catch (error) {
                    // Tampilkan pesan jika request gagal.
                    alert(error.message);

                } finally {
                    // Aktifkan kembali tombol submit.
                    if (tombolSubmit) {
                        tombolSubmit.disabled = false;
                    }
                }
            });


            // ========================================================
            // 8. EVENT DELEGATION KOMENTAR
            // Menangani edit dan hapus pada komentar maupun balasan.
            // ========================================================

            daftarKomentar.addEventListener('click', async function (event) {
                // Pastikan target merupakan elemen HTML.
                const target = event.target instanceof Element
                    ? event.target
                    : null;

                if (!target) {
                    return;
                }


                // ----------------------------------------------------
                // 8.1 EDIT KOMENTAR DAN BALASAN
                // ----------------------------------------------------

                const tombolEdit = target.closest('[data-edit-komentar]');

                if (tombolEdit) {
                    // Cari kartu dan elemen isi yang akan diedit.
                    const item = tombolEdit.closest('[data-komentar-item]');

                    const elemenIsi = item?.querySelector('[data-komentar-isi]');

                    if (!item || !elemenIsi) {
                        return;
                    }

                    // Cegah pembuatan editor lebih dari satu kali.
                    if (item.querySelector('[data-editor-komentar]')) {
                        return;
                    }
                    // Ambil wadah tombol Edit dan Hapus.
                    const areaAksi = tombolEdit.parentElement;

                    // Sembunyikan tombol Edit dan Hapus selama mode edit.
                    areaAksi.classList.add('hidden');

                    const isiAwal = elemenIsi.textContent.trim();

                    // Buat wadah editor.
                    const editor = document.createElement('div');

                    editor.className = 'mt-3 space-y-2';
                    editor.dataset.editorKomentar = '';

                    // Input untuk mengubah isi komentar.
                    const inputIsi = document.createElement('textarea');

                    inputIsi.value = isiAwal;
                    inputIsi.maxLength = 300;
                    inputIsi.rows = 3;

                    inputIsi.className =
                        'w-full resize-none rounded-lg border border-line px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';

                    // Tombol batal edit.
                    const tombolBatal = document.createElement('button');

                    tombolBatal.type = 'button';
                    tombolBatal.textContent = 'Batal';

                    tombolBatal.className =
                        'rounded-lg bg-soft-blue px-3 py-1.5 text-xs font-semibold text-ink cursor-pointer';

                    // Tombol simpan perubahan.
                    const tombolSimpan = document.createElement('button');

                    tombolSimpan.type = 'button';
                    tombolSimpan.textContent = 'Simpan';

                    tombolSimpan.className =
                        'rounded-lg bg-primary px-3 py-1.5 text-xs font-semibold text-white cursor-pointer';

                    // Wadah tombol editor.
                    const areaTombol = document.createElement('div');

                    areaTombol.className = 'flex justify-end gap-2';
                    areaTombol.append(tombolBatal, tombolSimpan);

                    // Gabungkan input dan tombol ke editor.
                    editor.append(inputIsi, areaTombol);

                    // Tampilkan editor dan sembunyikan isi sebelumnya.
                    elemenIsi.after(editor);
                    elemenIsi.classList.add('hidden');

                   // Scroll setelah editor selesai dirender.
                    requestAnimationFrame(() => {
                        const wrapperKomentar = document.getElementById('daftar-komentar-wrapper');

                        if (!wrapperKomentar) return;

                        const posisiEditor = editor.getBoundingClientRect();
                        const posisiWrapper = wrapperKomentar.getBoundingClientRect();

                        const jarakBawah = posisiEditor.bottom - posisiWrapper.bottom;

                        if (jarakBawah > 0) {
                            wrapperKomentar.scrollTo({
                                top: wrapperKomentar.scrollTop + jarakBawah + 24,
                                behavior: 'smooth'
                            });
                        }
                    });

                    // Batalkan perubahan dan kembalikan tampilan awal.
                    tombolBatal.addEventListener('click', function () {
                        elemenIsi.classList.remove('hidden');
                        areaAksi.classList.remove('hidden');
                        editor.remove();
                    
                    
                    });

                    // Simpan perubahan komentar.
                    tombolSimpan.addEventListener('click', async function () {
                        const isiBaru = inputIsi.value.trim();

                        // Validasi isi komentar.
                        if (!isiBaru) {
                            alert('Komentar tidak boleh kosong.');
                            inputIsi.focus();
                            return;
                        }

                        if (isiBaru.length > 300) {
                            alert('Komentar maksimal 300 karakter.');
                            return;
                        }

                        tombolSimpan.disabled = true;

                        try {
                            // Kirim perubahan ke server.
                            const data = await kirimRequest(
                                tombolEdit.dataset.updateUrl,
                                'PUT',
                                isiBaru
                            );

                            if (!data.komentar) {
                                throw new Error('Data komentar tidak ditemukan.');
                            }

                            // Perbarui isi komentar pada modal.
                            elemenIsi.textContent = data.komentar.isi;

                            // Cari template yang sedang aktif.
                            const templateAktif = document.getElementById(
                                daftarKomentar.dataset.komentarTemplate
                            );

                            // Cari komentar yang sama di dalam template.
                            const itemTemplate = templateAktif?.content.querySelector(
                                `[data-komentar-item="${item.dataset.komentarItem}"]`
                            );

                            const isiTemplate = itemTemplate?.querySelector(
                                '[data-komentar-isi]'
                            );

                            // Sinkronkan isi template.
                            if (isiTemplate) {
                                isiTemplate.textContent = data.komentar.isi;
                            }

                            // Tutup editor setelah berhasil.
                            elemenIsi.classList.remove('hidden');
                            areaAksi.classList.remove('hidden');
                            editor.remove();

                        } catch (error) {
                            // Tampilkan error dan aktifkan kembali tombol.
                            alert(error.message);
                            tombolSimpan.disabled = false;
                        }
                    });

                    // Fokuskan kursor ke input editor.
                    inputIsi.focus();

                    return;
                }


                // ----------------------------------------------------
                // 8.2 HAPUS KOMENTAR DAN BALASAN
                // ----------------------------------------------------

                const tombolHapus = target.closest('[data-hapus-komentar]');

                if (tombolHapus) {
                    event.preventDefault();

                    // Konfirmasi sebelum menghapus komentar.
                    if (!confirm('Apakah kamu yakin ingin menghapus komentar ini?')) {
                        return;
                    }

                    const item = tombolHapus.closest('[data-komentar-item]');

                    if (!item) {
                        return;
                    }

                    tombolHapus.disabled = true;

                    try {
                        // Kirim request penghapusan ke server.
                        await kirimRequest(
                            tombolHapus.dataset.deleteUrl,
                            'DELETE'
                        );

                        // Hapus komentar dari tampilan modal.
                        item.remove();

                        // Cari template yang sedang aktif.
                        const templateAktif = document.getElementById(
                            daftarKomentar.dataset.komentarTemplate
                        );

                        // Hapus komentar dari template.
                        const itemTemplate = templateAktif?.content.querySelector(
                            `[data-komentar-item="${item.dataset.komentarItem}"]`
                        );

                        itemTemplate?.remove();
                        sinkronkanJumlahKomentar();

                        // Tampilkan pesan jika daftar komentar sudah kosong.
                        if (!daftarKomentar.querySelector('[data-komentar-item]')) {
                            const pesan = document.createElement('p');

                            pesan.className =
                                'rounded-xl bg-soft p-4 text-sm text-subtle';

                            pesan.textContent =
                                'Belum ada komentar pada tahap penanganan ini.';

                            daftarKomentar.appendChild(pesan);
                        }

                        // Modal tetap terbuka setelah penghapusan berhasil.

                    } catch (error) {
                        // Tampilkan error dan aktifkan kembali tombol.
                        alert(error.message);
                        tombolHapus.disabled = false;
                    }

                    return;
                }
            });


            // ========================================================
            // 9. MENUTUP MODAL KOMENTAR
            // Menangani tombol tutup, klik area luar, dan tombol Escape.
            // ========================================================

            // Fungsi utama untuk menyembunyikan modal.
            function tutupModalKomentar() {
                modalKomentar.classList.add('hidden');
                modalKomentar.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }

            // Tutup modal melalui tombol yang memiliki atribut data-tutup-komentar.
            document.querySelectorAll('[data-tutup-komentar]').forEach(function (tombol) {
                tombol.addEventListener('click', tutupModalKomentar);
            });

            // Tutup modal jika pengguna mengklik area di luar kotak modal.
            modalKomentar.addEventListener('click', function (event) {
                if (event.target === modalKomentar) {
                    tutupModalKomentar();
                }
            });

            // Tutup modal ketika tombol Escape ditekan.
            document.addEventListener('keydown', function (event) {
                if (
                    event.key === 'Escape' &&
                    !modalKomentar.classList.contains('hidden')
                ) {
                    tutupModalKomentar();
                }
            });


            // ========================================================
            // 10. PENGHITUNG JUMLAH KARAKTER
            // ========================================================

            textareaKomentar.addEventListener('input', function () {
                if (jumlahKarakter) {
                    jumlahKarakter.textContent = this.value.length;
                }
            });

        });
    </script>
    @endpush
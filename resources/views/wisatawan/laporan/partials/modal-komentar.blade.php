
{{-- Template komentar untuk setiap riwayat tindak lanjut --}}
@foreach ($riwayatTindakLanjut as $riwayat)
    <template id="komentar-template-{{ $riwayat->id_riwayat }}">
        @forelse ($riwayat->komentar as $komentar)
            <div data-komentar-item="{{ $komentar->id_komentar }}" class="rounded-xl border border-line bg-white p-4">
                {{-- Header komentar utama --}}
                <div class="flex items-start justify-between gap-3">
                    <div class="flex min-w-0 items-start gap-3">
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-bold uppercase text-white">
                            {{ strtoupper(substr($komentar->penulis?->username ?? 'P', 0, 2)) }}
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-semibold text-ink">{{ $komentar->penulis?->username ?? 'Pengguna' }}</p>
                                @if ((int) $komentar->id_akun === (int) $laporan->id_akun)
                                    <span class="rounded-full bg-mint/50 px-2 py-0.5 text-[10px] font-semibold text-primary">Pelapor</span>
                                @endif
                            </div>

                            <p class="mt-1 text-xs text-subtle">
                                {{ $komentar->created_at?->locale('id')->translatedFormat('j F Y, H:i') }} WITA
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Isi komentar utama --}}
                <p data-komentar-isi class="mt-3 whitespace-pre-line text-sm leading-6 text-muted">{{ $komentar->isi }}</p>

                {{-- Edit dan hapus komentar milik sendiri --}}
                @if ((int) $komentar->id_akun === (int) auth()->user()->id_akun)
                    <div class="mt-1 flex justify-end gap-0">
                        <button type="button" data-edit-komentar
                            data-update-url="{{ route('laporan.komentar.update', [$laporan->id_laporan, $riwayat->id_riwayat, $komentar->id_komentar]) }}"
                            aria-label="Edit komentar" title="Edit komentar"
                            class="flex h-6 w-6 cursor-pointer items-center justify-center text-primary/80 transition hover:text-primary">
                            <x-icon name="edit" size="16" />
                        </button>

                        <button type="button" data-hapus-komentar
                            data-delete-url="{{ route('laporan.komentar.destroy', [$laporan->id_laporan, $riwayat->id_riwayat, $komentar->id_komentar]) }}"
                            aria-label="Hapus komentar" title="Hapus komentar"
                            class="flex h-6 w-6 cursor-pointer items-center justify-center text-danger/80 transition hover:text-danger">
                            <x-icon name="delete" size="16" />
                        </button>
                    </div>
                @endif

                {{-- Tanggapan Pengelola --}}
                <div data-daftar-balasan class="mt-3 space-y-3">
                    @foreach ($komentar->balasan as $balasan)
                        <div data-komentar-item="{{ $balasan->id_komentar }}" class="rounded-lg bg-soft p-3">
                            <div class="flex min-w-0 items-start gap-2">
                                <x-icon name="reply" size="16" class="mt-0.5 shrink-0 text-subtle" />

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                        <p class="text-xs font-semibold text-ink">{{ $balasan->penulis?->username ?? 'Pengguna' }}</p>

                                        @if ($balasan->penulis?->role === \App\Models\Akun::ROLE_PENGELOLA)
                                            <span class="rounded-full bg-mint/50 px-2 py-0.5 text-[10px] font-semibold text-primary">Tanggapan Resmi</span>
                                        @endif
                                    </div>

                                    <p class="mt-1 text-[11px] text-subtle">
                                        {{ $balasan->created_at?->locale('id')->translatedFormat('j F Y, H:i') }} WITA
                                    </p>

                                    <p data-komentar-isi class="mt-3 whitespace-pre-line text-sm leading-5 text-muted">{{ $balasan->isi }}</p>

                                    {{-- Edit dan hapus tanggapan milik sendiri --}}
                                    @if ((int) $balasan->id_akun === (int) auth()->user()->id_akun)
                                        <div class="mt-1 flex justify-end gap-0">
                                            <button type="button" data-edit-komentar
                                                data-update-url="{{ route('laporan.komentar.balasan.update', [$laporan->id_laporan, $riwayat->id_riwayat, $balasan->id_komentar]) }}"
                                                aria-label="Edit tanggapan" title="Edit tanggapan"
                                                class="flex h-6 w-6 cursor-pointer items-center justify-center text-primary/80 transition hover:text-primary">
                                                <x-icon name="edit" size="16" />
                                            </button>

                                            <button type="button" data-hapus-komentar
                                                data-delete-url="{{ route('laporan.komentar.balasan.destroy', [$laporan->id_laporan, $riwayat->id_riwayat, $balasan->id_komentar]) }}"
                                                aria-label="Hapus tanggapan" title="Hapus tanggapan"
                                                class="flex h-6 w-6 cursor-pointer items-center justify-center text-danger/80 transition hover:text-danger">
                                                <x-icon name="delete" size="16" />
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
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

{{-- Template diskusi penyelesaian --}}
@if ($riwayatPenyelesaian)
    <template id="komentar-template-{{ $riwayatPenyelesaian->id_riwayat }}">
        @forelse ($riwayatPenyelesaian->komentar as $komentar)
            <div data-komentar-item="{{ $komentar->id_komentar }}" class="rounded-xl border border-line bg-white p-4">
                {{-- Informasi penulis komentar --}}
                <div class="flex items-start justify-between gap-3">
                    <div class="flex min-w-0 items-start gap-3">
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-bold text-white">
                            {{ strtoupper(substr($komentar->penulis?->username ?? 'P', 0, 2)) }}
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-sm font-semibold text-ink">{{ $komentar->penulis?->username ?? 'Pengguna' }}</p>

                                @if ((int) $komentar->id_akun === (int) $laporan->id_akun)
                                    <span class="rounded-full bg-mint/50 px-2 py-0.5 text-[10px] font-semibold text-primary">Pelapor</span>
                                @endif
                            </div>

                            <p class="mt-1 text-xs text-subtle">
                                {{ $komentar->created_at?->locale('id')->translatedFormat('j F Y, H:i') }} WITA
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Isi komentar utama --}}
                <p data-komentar-isi class="mt-1 whitespace-pre-line text-sm leading-6 text-muted">{{ $komentar->isi }}</p>

                {{-- Edit dan hapus komentar milik sendiri --}}
                @if ((int) $komentar->id_akun === (int) auth()->user()->id_akun)
                    <div class="mt-1 flex justify-end gap-0">
                        <button type="button" data-edit-komentar
                            data-update-url="{{ route('laporan.komentar.update', [$laporan->id_laporan, $riwayatPenyelesaian->id_riwayat, $komentar->id_komentar]) }}"
                            aria-label="Edit komentar" title="Edit komentar"
                            class="flex h-6 w-6 cursor-pointer items-center justify-center text-primary/80 transition hover:text-primary">
                            <x-icon name="edit" size="16" />
                        </button>

                        <button type="button" data-hapus-komentar
                            data-delete-url="{{ route('laporan.komentar.destroy', [$laporan->id_laporan, $riwayatPenyelesaian->id_riwayat, $komentar->id_komentar]) }}"
                            aria-label="Hapus komentar" title="Hapus komentar"
                            class="flex h-6 w-6 cursor-pointer items-center justify-center text-danger/80 transition hover:text-danger">
                            <x-icon name="delete" size="16" />
                        </button>
                    </div>
                @endif

                {{-- Tanggapan Pengelola --}}
                @if ($komentar->balasan->isNotEmpty())
                    <div data-daftar-balasan class="mt-3 space-y-3">
                        @foreach ($komentar->balasan as $balasan)
                            <div data-komentar-item="{{ $balasan->id_komentar }}" class="rounded-lg bg-soft p-3">
                                <div class="flex min-w-0 items-start gap-2">
                                    <x-icon name="reply" size="16" class="mt-0.5 shrink-0 text-subtle" />

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                            <p class="text-xs font-semibold text-ink">{{ $balasan->penulis?->username ?? 'Pengguna' }}</p>

                                            @if ($balasan->penulis?->role === \App\Models\Akun::ROLE_PENGELOLA)
                                                <span class="rounded-full bg-mint/50 px-2 py-0.5 text-[10px] font-semibold text-primary">Tanggapan Resmi</span>
                                            @endif
                                        </div>

                                        <p class="mt-1 text-[11px] text-subtle">
                                            {{ $balasan->created_at?->locale('id')->translatedFormat('j F Y, H:i') }} WITA
                                        </p>

                                        <p data-komentar-isi class="mt-1 whitespace-pre-line text-sm leading-5 text-muted">{{ $balasan->isi }}</p>
                                    </div>

                                    @if ($balasan->penulis?->role === \App\Models\Akun::ROLE_PENGELOLA)
                                        <span class="shrink-0 rounded-md bg-mint/50 px-2 py-0.5 text-[10px] font-semibold text-primary">
                                            Sudah Ditanggapi
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <p class="rounded-xl bg-soft p-4 text-sm text-subtle">
                Belum ada komentar pada tahap penanganan ini.
            </p>
        @endforelse
    </template>
@endif

{{-- Modal komentar --}}
<div id="modal-komentar" class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/50 p-4">
    <div class="flex h-[684px] max-h-[90vh] w-full max-w-[672px] flex-col overflow-hidden rounded-2xl bg-white shadow-xl">

        {{-- Header --}}
        <div class="flex shrink-0 items-start justify-between gap-4 border-b border-line px-5 py-4">
            <div class="min-w-0">
                <h2 class="flex items-center gap-2 font-heading text-lg font-bold text-ink">
                    <x-icon name="forum" size="22" class="shrink-0 text-primary" />
                    Ruang Tanggapan & Komentar Penanganan
                </h2>

                <p id="komentar-tahap" class="mt-1.5 text-sm font-medium text-primary"></p>
            </div>

            <button type="button" data-tutup-komentar aria-label="Tutup modal"
                class="rounded-lg p-2 text-subtle transition hover:bg-soft cursor-pointer">
                <x-icon name="close" size="20" />
            </button>
        </div>

        {{-- Area diskusi --}}
        <div id="daftar-komentar-wrapper" class="min-h-0 flex-1 overflow-y-auto px-5 py-4">
            <div id="daftar-komentar" class="space-y-4">
                <p class="text-sm text-subtle">
                    Belum ada komentar pada tahap penanganan ini.
                </p>
            </div>
        </div>

        {{-- Footer form --}}
        <div class="shrink-0 border-t border-line px-5 py-4">
            <form id="form-komentar" method="POST" action="">
                @csrf

                <div>
                    <div class="mb-2 flex items-center justify-between gap-3">
                        <label for="isi-komentar" class="text-sm font-semibold text-ink">
                            Tulis Tanggapan / Masukan Anda:
                        </label>

                        <div class="shrink-0 text-xs text-subtle">
                            <span id="jumlah-karakter">0</span> / 300
                        </div>
                    </div>

                    <textarea id="isi-komentar" name="isi" rows="2" maxlength="300"
                        placeholder="Tulis komentar, masukan, atau konfirmasi terkait progres penanganan ini..."
                        class="w-full resize-none rounded-xl border border-line bg-white px-4 py-2 text-sm leading-5 text-ink placeholder:text-sm placeholder:text-placeholder focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                        required>{{ old('isi') }}</textarea>
                </div>

                {{-- Tombol --}}
                <div class="mt-3 flex flex-col-reverse justify-end gap-3 sm:flex-row">
                    <button type="button" data-tutup-komentar
                        class="rounded-xl bg-soft-blue px-4 py-2 text-sm font-semibold text-ink transition hover:opacity-80 cursor-pointer">
                        Batal
                    </button>

                    <x-button type="submit" size="md" icon-left="send" class="cursor-pointer">
                        Kirim Komentar
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // =========================================
        // MODAL KOMENTAR WISATAWAN
        // =========================================

        const modalKomentar = document.getElementById('modal-komentar');
        const formKomentar = document.getElementById('form-komentar');
        const tahapKomentar = document.getElementById('komentar-tahap');
        const daftarKomentar = document.getElementById('daftar-komentar');
        const textareaKomentar = document.getElementById('isi-komentar');
        const jumlahKarakter = document.getElementById('jumlah-karakter');

        if (
            !modalKomentar ||
            !formKomentar ||
            !tahapKomentar ||
            !daftarKomentar ||
            !textareaKomentar
        ) {
            return;
        }

        // Simpan action komentar utama dan mode formulir.
        let actionKomentarUtama = '';

        // Simpan template komentar yang sedang aktif.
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

        const tombolSubmit = formKomentar.querySelector(
            'button[type="submit"]'
        );

        // Ambil token CSRF.
        function ambilTokenCsrf() {
            return formKomentar.querySelector('input[name="_token"]')?.value;
        }

        // Baca respons server.
        async function bacaRespons(response) {
            try {
                return await response.json();
            } catch (error) {
                return {};
            }
        }

        // Kirim request AJAX.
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

            if (isi !== null) {
                konfigurasi.body = JSON.stringify({
                    isi: isi
                });
            }

            const response = await fetch(url, konfigurasi);
            const data = await bacaRespons(response);

            if (!response.ok) {
                throw new Error(
                    data.errors?.isi?.[0] ||
                    data.message ||
                    'Terjadi kesalahan. Silakan coba kembali.'
                );
            }

            return data;
        }


        // =========================================
        // FUNGSI MEMBUAT ELEMEN KOMENTAR
        // =========================================

        function buatTombolAksi(label, atribut, url) {
            const tombol = document.createElement('button');

            tombol.type = 'button';
            tombol.setAttribute(atribut, '');

            if (atribut === 'data-edit-komentar') {
                tombol.dataset.updateUrl = url;
                tombol.title = 'Edit komentar';
                tombol.setAttribute('aria-label', 'Edit komentar');
                tombol.className =
                    'flex h-6 w-6 cursor-pointer items-center justify-center text-primary/80 transition hover:text-primary';

                tombol.innerHTML =
                    '<span class="material-symbols-outlined" style="font-size:16px">edit</span>';
            } else {
                tombol.dataset.deleteUrl = url;
                tombol.title = 'Hapus komentar';
                tombol.setAttribute('aria-label', 'Hapus komentar');
                tombol.className =
                    'flex h-6 w-6 cursor-pointer items-center justify-center text-danger/80 transition hover:text-danger';

                tombol.innerHTML =
                    '<span class="material-symbols-outlined" style="font-size:16px">delete</span>';
            }

            return tombol;
        }


        // Membuat area aksi edit dan hapus.
        function buatAreaAksi(updateUrl, deleteUrl) {
            const areaAksi = document.createElement('div');

            areaAksi.className = 'mt-1 flex justify-end gap-0';

            areaAksi.append(
                buatTombolAksi(
                    'Edit',
                    'data-edit-komentar',
                    updateUrl
                ),
                buatTombolAksi(
                    'Hapus',
                    'data-hapus-komentar',
                    deleteUrl
                )
            );

            return areaAksi;
        }


        // Membuat komentar utama baru.
        function buatKomentar(data) {
            const kartu = document.createElement('div');

            kartu.dataset.komentarItem = data.id;
            kartu.className = 'rounded-xl border border-line bg-white p-4';

            // Header komentar.
            const header = document.createElement('div');
            header.className =
                'flex items-start justify-between gap-3';

            const identitas = document.createElement('div');
            identitas.className =
                'flex min-w-0 items-start gap-3';

            const avatar = document.createElement('div');
            avatar.className =
                'flex size-10 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-bold uppercase text-white';
            avatar.textContent = (data.penulis || 'P')
                .substring(0, 2)
                .toUpperCase();

            const informasi = document.createElement('div');
            informasi.className = 'min-w-0';

            const nama = document.createElement('p');
            nama.className = 'text-sm font-semibold text-ink';
            nama.textContent = data.penulis || 'Pengguna';

            const labelIdentitas = document.createElement('div');
            labelIdentitas.className = 'flex flex-wrap items-center gap-2';
            labelIdentitas.appendChild(nama);

            if (data.is_pelapor) {
                const badgePelapor = document.createElement('span');
                badgePelapor.className =
                    'rounded-full bg-mint/50 px-2 py-0.5 text-[10px] font-semibold text-primary';
                badgePelapor.textContent = 'Pelapor';

                labelIdentitas.appendChild(badgePelapor);
            }

            const waktu = document.createElement('p');
            waktu.className = 'mt-1 text-xs text-subtle';
            waktu.textContent = `${data.created_at || ''} WITA`;

            informasi.append(labelIdentitas, waktu);
            identitas.append(avatar, informasi);

            const nomor = document.createElement('span');
            nomor.className = 'shrink-0 text-xs text-subtle';
            nomor.textContent = '#' + data.id;

            header.append(identitas, nomor);

            // Isi komentar.
            const isi = document.createElement('p');
            isi.dataset.komentarIsi = '';
            isi.className =
                'mt-3 whitespace-pre-line text-sm leading-6 text-muted';
            isi.textContent = data.isi;

            // Tombol edit dan hapus.
            const areaAksi = buatAreaAksi(
                data.update_url,
                data.delete_url
            );

            // Daftar balasan.
            const daftarBalasan = document.createElement('div');
            daftarBalasan.dataset.daftarBalasan = '';
            daftarBalasan.className =
                'mt-3 space-y-3 border-l-2 border-line pl-4';

            kartu.append(
                header,
                isi,
                areaAksi,
                daftarBalasan
            );

            return kartu;
        }




        // =========================================
        // BUKA MODAL DAN TAMPILKAN KOMENTAR
        // =========================================

        document.querySelectorAll('[data-buka-komentar]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                const templateId = this.dataset.komentarTemplate;
                const templateKomentar = document.getElementById(templateId);

                daftarKomentar.dataset.komentarTemplate = templateId;
                templateKomentarAktif = templateKomentar;
                actionKomentarUtama = this.dataset.komentarAction || '';
                formKomentar.action = actionKomentarUtama;

                tahapKomentar.textContent =
                    this.dataset.komentarTahap || '';

                daftarKomentar.replaceChildren();

                if (templateKomentar) {
                    daftarKomentar.appendChild(
                        templateKomentar.content.cloneNode(true)
                    );
                } else {
                    const pesan = document.createElement('p');

                    pesan.className =
                        'rounded-xl bg-soft p-4 text-sm text-subtle';
                    pesan.textContent =
                        'Belum ada komentar pada tahap penanganan ini.';

                    daftarKomentar.appendChild(pesan);
                }

                // Reset formulir.
                textareaKomentar.value = '';
                textareaKomentar.placeholder = 'Tulis komentar Anda...';

                if (jumlahKarakter) {
                    jumlahKarakter.textContent = '0';
                }

                modalKomentar.classList.remove('hidden');
                modalKomentar.classList.add('flex');

                textareaKomentar.focus();
            });
        });


        // =========================================
        // KIRIM KOMENTAR UTAMA
        // =========================================

        formKomentar.addEventListener('submit', async function (event) {
            event.preventDefault();

            const isi = textareaKomentar.value.trim();

            if (!isi) {
                alert('Komentar tidak boleh kosong.');
                textareaKomentar.focus();
                return;
            }

            if (isi.length > 300) {
                alert('Komentar maksimal 300 karakter.');
                return;
            }

            if (tombolSubmit) {
                tombolSubmit.disabled = true;
            }

            try {
                const data = await kirimRequest(
                    actionKomentarUtama,
                    'POST',
                    isi
                );

                if (!data.komentar) {
                    throw new Error('Data komentar tidak ditemukan.');
                }

                const komentarBaru = buatKomentar(data.komentar);

                // Tampilkan komentar baru di modal.
                if (!daftarKomentar.querySelector('[data-komentar-item]')) {
                    daftarKomentar.replaceChildren();
                }

                daftarKomentar.appendChild(komentarBaru);

                // Sinkronkan template agar komentar tetap muncul
                // ketika modal ditutup dan dibuka kembali.
                if (templateKomentarAktif) {
                    const templateKosong = templateKomentarAktif.content.querySelector('p');

                    if (
                        templateKosong &&
                        templateKosong.textContent.includes('Belum ada komentar')
                    ) {
                        templateKosong.remove();
                    }

                    templateKomentarAktif.content.appendChild(
                        komentarBaru.cloneNode(true)
                    );

                    sinkronkanJumlahKomentar();
                }

                textareaKomentar.value = '';
                textareaKomentar.placeholder = 'Tulis komentar Anda...';

                if (jumlahKarakter) {
                    jumlahKarakter.textContent = '0';
                }

            } catch (error) {
                alert(error.message);

            } finally {
                if (tombolSubmit) {
                    tombolSubmit.disabled = false;
                }
            }
        });


        // =========================================
        // EVENT KOMENTAR: BALAS, EDIT, DAN HAPUS
        // =========================================

        daftarKomentar.addEventListener('click', async function (event) {
            const target = event.target instanceof Element
                ? event.target
                : null;

            if (!target) {
                return;
            }


            // -------------------------------------
            // EDIT KOMENTAR DAN BALASAN
            // -------------------------------------

            const tombolEdit = target.closest('[data-edit-komentar]');

            if (tombolEdit) {
                const item = tombolEdit.closest('[data-komentar-item]');
                const elemenIsi = item?.querySelector('[data-komentar-isi]');

                if (!item || !elemenIsi) {
                    return;
                }

                // Cegah editor dibuat lebih dari satu kali.
                if (item.querySelector('[data-editor-komentar]')) {
                    return;
                }

                const isiAwal = elemenIsi.textContent.trim();

                const editor = document.createElement('div');
                editor.className = 'mt-3 space-y-2';
                editor.dataset.editorKomentar = '';

                const inputIsi = document.createElement('textarea');
                inputIsi.value = isiAwal;
                inputIsi.maxLength = 300;
                inputIsi.rows = 3;
                inputIsi.className =
                    'w-full resize-none rounded-lg border border-line px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';

                // Tombol batal.
                const tombolBatal = document.createElement('button');
                tombolBatal.type = 'button';
                tombolBatal.textContent = 'Batal';
                tombolBatal.className =
                    'rounded-lg bg-soft-blue px-3 py-1.5 text-xs font-semibold text-ink cursor-pointer';

                // Tombol simpan.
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

                // Batalkan edit.
                tombolBatal.addEventListener('click', function () {
                    elemenIsi.classList.remove('hidden');
                    editor.remove();
                });

                // Simpan edit.
                tombolSimpan.addEventListener('click', async function () {
                    const isiBaru = inputIsi.value.trim();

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
                        const data = await kirimRequest(
                            tombolEdit.dataset.updateUrl,
                            'PUT',
                            isiBaru
                        );

                        if (!data.komentar) {
                            throw new Error('Data komentar tidak ditemukan.');
                        }

                        elemenIsi.textContent = data.komentar.isi;

                        const templateAktif = document.getElementById(
                            daftarKomentar.dataset.komentarTemplate
                        );

                        const itemTemplate = templateAktif?.content.querySelector(
                            `[data-komentar-item="${item.dataset.komentarItem}"]`
                        );

                        const isiTemplate = itemTemplate?.querySelector('[data-komentar-isi]');

                        if (isiTemplate) {
                            isiTemplate.textContent = data.komentar.isi;
                        }

                        elemenIsi.classList.remove('hidden');
                        editor.remove();

                    } catch (error) {
                        alert(error.message);
                        tombolSimpan.disabled = false;
                    }
                });

                inputIsi.focus();

                return;
            }


            // -------------------------------------
            // HAPUS KOMENTAR DAN BALASAN
            // -------------------------------------

            const tombolHapus = target.closest('[data-hapus-komentar]');

            if (tombolHapus) {
                event.preventDefault();

                if (!confirm('Apakah kamu yakin ingin menghapus komentar ini?')) {
                    return;
                }

                const item = tombolHapus.closest('[data-komentar-item]');

                if (!item) {
                    return;
                }

                tombolHapus.disabled = true;

                try {
                    await kirimRequest(
                        tombolHapus.dataset.deleteUrl,
                        'DELETE'
                    );

                    item.remove();

                    const templateAktif = document.getElementById(
                        daftarKomentar.dataset.komentarTemplate
                    );

                    const itemTemplate = templateAktif?.content.querySelector(
                        `[data-komentar-item="${item.dataset.komentarItem}"]`
                    );

                    itemTemplate?.remove();

                    sinkronkanJumlahKomentar();
                    
                    // Tampilkan pesan jika komentar utama sudah kosong.
                    if (!daftarKomentar.querySelector('[data-komentar-item]')) {
                        const pesan = document.createElement('p');

                        pesan.className =
                            'rounded-xl bg-soft p-4 text-sm text-subtle';
                        pesan.textContent =
                            'Belum ada komentar pada tahap penanganan ini.';

                        daftarKomentar.appendChild(pesan);
                    }

                    // Modal tetap terbuka.

                } catch (error) {
                    alert(error.message);
                    tombolHapus.disabled = false;
                }

                return;
            }
        });


        // =========================================
        // MENUTUP MODAL KOMENTAR
        // =========================================

        function tutupModalKomentar() {
            modalKomentar.classList.add('hidden');
            modalKomentar.classList.remove('flex');
        }

        document.querySelectorAll('[data-tutup-komentar]').forEach(function (tombol) {
            tombol.addEventListener('click', tutupModalKomentar);
        });

        // Tutup modal jika area luar diklik.
        modalKomentar.addEventListener('click', function (event) {
            if (event.target === modalKomentar) {
                tutupModalKomentar();
            }
        });

        // Tutup modal dengan Escape.
        document.addEventListener('keydown', function (event) {
            if (
                event.key === 'Escape' &&
                !modalKomentar.classList.contains('hidden')
            ) {
                tutupModalKomentar();
            }
        });


        // =========================================
        // HITUNG JUMLAH KARAKTER
        // =========================================

        textareaKomentar.addEventListener('input', function () {
            if (jumlahKarakter) {
                jumlahKarakter.textContent = this.value.length;
            }
        });

    });
</script>
@endpush
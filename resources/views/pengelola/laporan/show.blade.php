<x-layouts.pengelola title="Detail Laporan">
    @php
        $jumlahFoto = $laporan->foto->count();
        $riwayatTerurut = $laporan->riwayat->sortBy('created_at');
        $riwayatTerakhir = $laporan->riwayat->sortByDesc('updated_at')->first();
        $tabAktif = old('jenis_tindakan', 'tindak_lanjut');
        $sudahSelesai = $laporan->status === \App\Models\Laporan::STATUS_SELESAI;
    @endphp

    <div class="space-y-6">

        {{-- Header halaman --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2 text-sm">
                    <a
                        href="{{ route('pengelola.laporan.index') }}"
                        class="text-muted transition hover:text-primary"
                    >
                        Daftar Laporan
                    </a>

                    <x-icon name="chevron_right" size="16" class="text-subtle" />

                    <span class="font-semibold text-ink">
                        Detail Laporan
                    </span>
                </div>

                <div class="mt-1 flex flex-wrap items-center gap-3">
                    <h1 class="font-heading text-xl font-bold text-ink">
                        Detail Laporan Insiden Sarana Wisata
                    </h1>

                    @php
                        $statusLaporan = [
                            'belum_dilihat' => [
                                'label' => 'Belum Dilihat',
                                'class' => 'bg-soft-strong text-muted',
                            ],
                            'dilihat' => [
                                'label' => 'Dilihat',
                                'class' => 'bg-soft-blue text-primary',
                            ],
                            'ditindaklanjuti' => [
                                'label' => 'Ditindaklanjuti',
                                'class' => 'bg-peach text-secondary-ink',
                            ],
                            'selesai' => [
                                'label' => 'Selesai',
                                'class' => 'bg-mint text-primary',
                            ],
                        ];

                        $statusAktif = $statusLaporan[$laporan->status] ?? [
                            'label' => ucfirst(str_replace('_', ' ', $laporan->status)),
                            'class' => 'bg-soft-strong text-muted',
                        ];
                    @endphp

                    <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-bold {{ $statusAktif['class'] }}">
                        <span class="h-2 w-2 rounded-full bg-current"></span>
                        {{ $statusAktif['label'] }}
                    </span>
                </div>
            </div>

            <x-button
                :href="route('pengelola.laporan.index')"
                variant="ghost"
                size="sm"
                icon-left="arrow_back"
                class="!text-ink bg-soft hover:bg-soft-strong"
            >
                Kembali ke Daftar Laporan
            </x-button>
        </div>

        {{-- Konten utama --}}
        <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-5 xl:gap-6">

            {{-- Kolom kiri: informasi laporan --}}
            <div class="space-y-5 xl:col-span-3">
                <x-card>
                    <div class="space-y-5">

                        {{-- Kategori dan judul --}}
                        <div>
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-primary">
                                <x-icon name="category" size="18" />
                                <span>Kategori:</span>
                                <span>
                                    {{ $laporan->kategoriKerusakan?->nama ?? 'Kategori tidak tersedia' }}
                                </span>
                            </div>

                            <h2 class="mt-2 font-heading text-xl font-bold text-ink">
                                {{ $laporan->judul }}
                            </h2>

                            <p class="mt-1 text-sm text-muted">
                                ID Laporan: #{{ $laporan->id_laporan }}
                            </p>
                        </div>

                        <div class="border-t border-line pt-4">

                            {{-- Judul bukti kerusakan --}}
                            <h3 class="mb-3 flex items-center gap-2 font-heading text-sm font-bold text-ink">
                                <img
                                    src="{{ asset('images/icon-foto.svg') }}"
                                    alt=""
                                    class="h-5 w-5 shrink-0"
                                >
                                Bukti Kerusakan Terotentikasi
                                <span class="font-normal text-muted">
                                    ({{ $jumlahFoto }} Berkas Foto)
                                </span>
                            </h3>

                            @if ($laporan->foto->isNotEmpty())
                                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                    @foreach ($laporan->foto as $foto)
                                        <button
                                            type="button"
                                            data-foto-preview="{{ $foto->url }}"
                                            aria-label="Lihat foto kerusakan"
                                            class="group overflow-hidden rounded-xl text-left"
                                        >
                                            <img
                                                src="{{ $foto->url }}"
                                                alt="Foto bukti kerusakan"
                                                class="h-36 w-full rounded-xl object-cover transition group-hover:scale-105"
                                            >
                                        </button>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-muted">
                                    Belum ada foto kerusakan.
                                </p>
                            @endif
                        </div>

                        {{-- Informasi laporan --}}
                        <div class="grid grid-cols-1 gap-x-5 gap-y-5 rounded-2xl bg-soft p-5 sm:grid-cols-2 xl:grid-cols-3">

                            {{-- Destinasi --}}
                            <div>
                                <p class="text-xs font-semibold text-muted">
                                    Destinasi Terikat
                                </p>
                                <p class="mt-1 flex items-center gap-1.5 text-sm font-semibold text-ink">
                                    <x-icon name="landscape" size="18" class="text-primary" />
                                    {{ $laporan->destinasi?->nama ?? '-' }}
                                </p>
                            </div>

                            {{-- Lokasi --}}
                            <div>
                                <p class="text-xs font-semibold text-muted">
                                    Lokasi Spesifik
                                </p>
                                <p class="mt-1 flex items-center gap-1.5 text-sm font-semibold text-ink">
                                    <x-icon name="location_on" size="18" class="text-primary" />
                                    {{ $laporan->lokasi_spesifik ?? '-' }}
                                </p>
                            </div>

                            {{-- Identitas Pelapor --}}
                            <div>
                                <p class="text-xs font-semibold text-muted">
                                    Identitas Pelapor
                                </p>
                                <p class="mt-1 flex items-center gap-1.5 text-sm font-semibold text-ink">
                                    <x-icon name="account_circle" size="20" class="text-primary" />
                                    @ {{ $laporan->pelapor?->username ?? 'pengguna' }}
                                </p>
                            </div>

                            {{-- Waktu Pengiriman --}}
                            <div>
                                <p class="text-xs font-semibold text-muted">
                                    Waktu Pengiriman
                                </p>
                                <p class="mt-1 text-sm font-semibold text-ink">
                                    {{ $laporan->created_at?->timezone('Asia/Makassar')->format('d M Y, H:i') ?? '-' }}
                                    WITA
                                </p>
                            </div>

                            {{-- Pembaruan Terakhir --}}
                            <div>
                                <p class="text-xs font-semibold text-muted">
                                    Pembaruan Terakhir
                                </p>
                                <p class="mt-1 text-sm font-semibold text-primary">
                                    {{ $riwayatTerakhir?->updated_at?->timezone('Asia/Makassar')->format('d M Y, H:i') ?? '-' }}
                                    @if ($riwayatTerakhir)
                                        WITA
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- Deskripsi laporan --}}
                        <div>
                            <h3 class="mb-3 flex items-center gap-2 font-heading text-sm font-bold text-ink">
                                <x-icon name="description" size="20" class="text-primary" />
                                Deskripsi Kerusakan Aduan Wisatawan
                            </h3>

                            <blockquote class="rounded-2xl border-l-4 border-primary bg-soft p-4 text-sm italic leading-7 text-ink">
                                "{{ $laporan->deskripsi }}"
                            </blockquote>
                        </div>
                    </div>
                </x-card>
            </div>


            {{-- =========================================================
                 KOLOM KANAN: AKSI PENGELOLA DAN TIMELINE PENANGANAN
            ========================================================== --}}
            <div class="space-y-5 xl:col-span-2">

                {{-- =====================================================
                     1. KARTU AKSI PENGELOLA
                     Tombol untuk membuka formulir tindak lanjut
                     dan formulir penyelesaian laporan.
                ====================================================== --}}
                <x-card>
                    <div class="space-y-4">
                        <div>
                            <h2 class="font-heading font-bold text-ink">
                                Aksi Tanggap Pengelola
                            </h2>

                            <p class="mt-1 text-xs text-muted">
                                {{ $laporan->destinasi?->nama ?? 'Destinasi Anda' }}
                            </p>
                        </div>

                        {{-- Tombol pilihan jenis tindakan --}}
                        <div class="grid grid-cols-2 gap-2">
                            <button
                                type="button"
                                data-pilih-tab="tindak_lanjut"
                                class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-3 py-3 text-center text-xs font-semibold text-white transition hover:bg-primary-hover cursor-pointer"
                            >
                                <x-icon name="edit_note" size="18" />
                                <span>Isi Tindak Lanjut</span>
                            </button>

                            <button
                                type="button"
                                data-pilih-tab="penyelesaian"
                                class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-3 py-3 text-center text-xs font-semibold text-white transition hover:brightness-95 cursor-pointer"
                            >
                                <x-icon name="task_alt" size="18" />
                                <span>Isi Penyelesaian</span>
                            </button>
                        </div>
                    </div>
                </x-card>


                {{-- =====================================================
                     2. TIMELINE PENANGANAN LAPORAN
                     Menampilkan urutan aktivitas sejak laporan dikirim
                     sampai proses tindak lanjut dan penyelesaian.
                ====================================================== --}}
                <x-card>
                    <div class="space-y-5">

                        {{-- Judul timeline --}}
                        <h2 class="flex items-center gap-3 border-b border-line pb-4 font-heading text-lg font-bold text-ink">
                            <x-icon name="history" size="25" class="text-primary" />
                            Jejak Penanganan Terverifikasi
                        </h2>

                        {{-- Area utama timeline --}}
                        <div class="relative space-y-6 pl-6">

                            {{-- Garis penghubung antaraktivitas timeline --}}
                            <div class="absolute bottom-4 left-[8px] top-3 w-[2px] rounded-full bg-line/50"></div>


                            {{-- =================================================
                                 2.1. AKTIVITAS LAPORAN DIKIRIM WISATAWAN
                            ================================================== --}}
                            <div class="relative">

                                {{-- Titik timeline --}}
                                <div class="absolute -left-6 top-1 z-10 flex h-4 w-4 items-center justify-center rounded-full bg-primary ring-4 ring-white">
                                    <span class="h-2 w-2 rounded-full bg-white"></span>
                                </div>

                                {{-- Judul aktivitas dan waktu pengiriman --}}
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <p class="font-heading text-xs font-bold text-ink">
                                        Laporan Dikirimkan Wisatawan
                                    </p>

                                    <span class="text-[11px] font-bold text-muted">
                                        {{ $laporan->created_at?->timezone('Asia/Makassar')->format('d M Y, H:i') ?? '-' }} WITA
                                    </span>
                                </div>

                                {{-- Informasi pelapor dan jumlah foto --}}
                                <p class="mt-1 text-[13px] leading-[18px] text-muted">
                                    Diserahkan oleh wisatawan
                                    <span class="font-semibold">
                                        {{ '@' . ($laporan->pelapor?->username ?? 'wisatawan') }}
                                    </span>
                                    beserta {{ $jumlahFoto }} lampiran foto.
                                </p>
                            </div>


                            {{-- =================================================
                                 2.2. STATUS LAPORAN DILIHAT PENGELOLA
                            ================================================== --}}
                            <div class="relative">

                                {{-- Titik status dilihat --}}
                                <div class="absolute -left-6 top-1 z-10 flex h-4 w-4 items-center justify-center rounded-full {{ $laporan->dilihat_pada ? 'bg-primary' : 'bg-soft-strong' }} ring-4 ring-white">
                                    @if ($laporan->dilihat_pada)
                                        <x-icon name="check" size="11" class="text-white" />
                                    @else
                                        <span class="h-2 w-2 rounded-full bg-subtle"></span>
                                    @endif
                                </div>

                                {{-- Judul status dan waktu dilihat --}}
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <p class="font-heading text-xs font-bold text-ink">
                                        {{ $laporan->dilihat_pada ? 'Dilihat oleh Pengelola' : 'Menunggu Dilihat' }}
                                    </p>

                                    <span class="text-[11px] font-bold text-muted">
                                        {{ $laporan->dilihat_pada?->timezone('Asia/Makassar')->format('d M Y, H:i') ?? '-' }}

                                        @if ($laporan->dilihat_pada)
                                            WITA
                                        @endif
                                    </span>
                                </div>

                                {{-- Keterangan status laporan --}}
                                <p class="mt-1 text-[13px] leading-[18px] text-muted">
                                    @if ($laporan->dilihat_pada)
                                        Laporan telah dibuka oleh pengelola destinasi.
                                    @else
                                        Laporan belum dilihat oleh pengelola.
                                    @endif
                                </p>
                            </div>


                            {{-- =================================================
                                 3. PENGAMBILAN DATA RIWAYAT PENANGANAN
                                 Mengambil data penyelesaian dan tindak lanjut
                                 dari riwayat laporan.
                            ================================================== --}}
                            @php
                                $riwayatPenyelesaian = $laporan->riwayat
                                    ->firstWhere('jenis_tindakan', 'penyelesaian');

                                $riwayatTindakLanjut = $riwayatTerurut
                                    ->where('jenis_tindakan', 'tindak_lanjut');
                            @endphp


                            {{-- =================================================
                                 4. RIWAYAT TINDAK LANJUT
                                 Menampilkan seluruh entri tindak lanjut
                                 yang telah dikirim oleh pengelola.
                            ================================================== --}}
                            @forelse ($riwayatTindakLanjut as $riwayat)

                                <div class="relative min-w-0">

                                    {{-- Titik timeline tindak lanjut --}}
                                    <div class="absolute -left-6 top-2 z-10 flex h-4 w-4 items-center justify-center rounded-full bg-secondary-ink ring-4 ring-white">
                                        <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                    </div>

                                    {{-- Kartu informasi tindak lanjut --}}
                                    <div class="min-w-0 rounded-xl bg-soft p-3 sm:p-4">

                                        {{-- Judul entri, identitas pengelola, tombol komentar, dan status --}}
                                        <div class="flex flex-wrap items-start justify-between gap-2">

                                            {{-- Kolom judul dan identitas pengelola --}}
                                            <div class="min-w-0 flex-1 basis-[140px]">

                                                <p class="break-words font-heading text-[11px] font-bold uppercase leading-none tracking-[0.55px] text-secondary-ink">
                                                    ENTRI TINDAK LANJUT #{{ $laporan->id_laporan }}
                                                </p>

                                                {{-- Identitas pengelola dan waktu pembaruan --}}
                                                <p class="mt-1 break-words text-[10px] font-semibold leading-tight text-muted">
                                                    {{ $riwayat->pengelola?->username ?? 'Pengelola' }},
                                                    {{ $riwayat->created_at?->timezone('Asia/Makassar')->format('H:i') ?? '-' }} WITA
                                                </p>

                                            </div>

                                            {{-- Tombol komentar dan status --}}
                                            <div class="flex shrink-0 flex-nowrap items-center gap-1.5">

                                                {{-- Tombol komentar tindak lanjut --}}
                                                @if ($riwayat)
                                                    <button
                                                        type="button"
                                                        aria-label="Lihat komentar"
                                                        title="Lihat komentar dan berikan tanggapan"
                                                        data-buka-komentar-pengelola
                                                        data-riwayat-id="{{ $riwayat->id_riwayat }}"
                                                        data-tahap="Tahap: Ditindaklanjuti"
                                                        class="inline-flex h-7 shrink-0 items-center justify-center gap-1 whitespace-nowrap rounded-md bg-mint/50 px-2 text-primary shadow-sm transition hover:opacity-80 cursor-pointer"
                                                    >
                                                        <x-icon name="chat" size="15" />

                                                        <span
                                                            data-komentar-jumlah="{{ $riwayat->id_riwayat }}"
                                                            class="{{ $riwayat->komentar->count() > 0 ? '' : 'hidden' }} text-[11px] font-bold"
                                                        >
                                                            {{ $riwayat->komentar->sum(fn ($komentar) => 1 + $komentar->balasan->count()) }}
                                                        </span>

                                                        <span
                                                            data-komentar-label="{{ $riwayat->id_riwayat }}"
                                                            class="{{ $riwayat->komentar->count() > 0 ? 'hidden' : '' }} text-[11px] font-semibold"
                                                        >
                                                            Beri Komentar
                                                        </span>
                                                    </button>
                                                @endif

                                                {{-- Status tindak lanjut --}}
                                                <span class="whitespace-nowrap rounded bg-peach px-1.5 py-1 text-[10px] font-bold text-secondary-ink">
                                                    Aktif
                                                </span>

                                            </div>
                                        </div>

                                        {{-- Deskripsi tindak lanjut --}}
                                        <p class="whitespace-pre-line leading-none wrap-break-word text-sm text-ink">
                                            {{ $riwayat->deskripsi }}
                                        </p>

                                        {{-- Foto bukti tindak lanjut --}}
                                        @if ($riwayat->foto->isNotEmpty())
                                            <div class="mt-4 grid grid-cols-2 gap-2">
                                                @foreach ($riwayat->foto as $foto)
                                                    <button
                                                        type="button"
                                                        data-foto-preview="{{ asset('storage/' . $foto->path) }}"
                                                        aria-label="Lihat foto bukti penanganan"
                                                        class="min-w-0 overflow-hidden rounded-lg bg-soft-strong cursor-pointer"
                                                    >
                                                        <img
                                                            src="{{ asset('storage/' . $foto->path) }}"
                                                            alt="Foto bukti penanganan"
                                                            class="h-28 w-full object-cover transition hover:scale-105 sm:h-32"
                                                        />
                                                    </button>
                                                @endforeach
                                            </div>
                                        @endif

                                        {{-- -----------------------------------------
                                             4.1. TOMBOL EDIT DAN HAPUS TINDAK LANJUT
                                        ------------------------------------------ --}}
                                        <div class="mt-4 grid grid-cols-2 gap-2 border-t border-line/50 pt-3">

                                            {{-- Tombol edit tindak lanjut --}}
                                            <button
                                                type="button"
                                                data-toggle-edit="{{ $riwayat->id_riwayat }}"
                                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-3 py-2 text-center text-[11px] font-bold text-white transition hover:bg-primary-hover cursor-pointer"
                                            >
                                                <x-icon name="edit" size="15" class="shrink-0 text-white" />
                                                <span>Edit</span>
                                            </button>

                                            {{-- Form hapus tindak lanjut --}}
                                            <form
                                                action="{{ route('pengelola.laporan.riwayat.destroy', [$laporan->id_laporan, $riwayat->id_riwayat]) }}"
                                                method="POST"
                                                class="w-full"
                                                onsubmit="return confirm('Yakin ingin menghapus pembaruan ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-danger-soft px-3 py-2 text-center text-[11px] font-bold text-danger transition hover:brightness-95 cursor-pointer"
                                                >
                                                    <x-icon name="delete" size="15" class="shrink-0" />
                                                    <span>Hapus</span>
                                                </button>
                                            </form>

                                        </div>

                                        {{-- -----------------------------------------
                                             4.2. FORM EDIT TINDAK LANJUT
                                             Form untuk memperbarui deskripsi dan
                                             mengganti foto bukti tindak lanjut.
                                        ------------------------------------------ --}}
                                        <div
                                            id="edit-riwayat-{{ $riwayat->id_riwayat }}"
                                            class="mt-4 hidden min-w-0 border-t border-line pt-4"
                                        >
                                            <form
                                                action="{{ route('pengelola.laporan.riwayat.update', [$laporan->id_laporan, $riwayat->id_riwayat]) }}"
                                                method="POST"
                                                enctype="multipart/form-data"
                                                class="min-w-0 space-y-3"
                                            >
                                                @csrf
                                                @method('PUT')

                                                {{-- Input edit deskripsi --}}
                                                <x-form.textarea
                                                    name="deskripsi"
                                                    label="Edit Deskripsi"
                                                    rows="4"
                                                    required
                                                    maxlength="500"
                                                    :value="$riwayat->deskripsi"
                                                    placeholder="Jelaskan pembaruan penanganan..."
                                                />

                                                {{-- Input penggantian foto bukti --}}
                                                <x-form.input
                                                    name="foto[]"
                                                    type="file"
                                                    label="Ganti Foto Bukti (Opsional)"
                                                    multiple
                                                    accept="image/jpeg,image/png"
                                                    hint="JPG atau PNG, maksimal 2 MB per foto. Foto lama akan diganti."
                                                />

                                                {{-- Tombol simpan dan batal edit --}}
                                                <div class="flex flex-wrap gap-2">
                                                    <x-button type="submit" size="sm" icon-left="save" class="cursor-pointer">
                                                        Simpan Perubahan
                                                    </x-button>

                                                    <button
                                                        type="button"
                                                        data-toggle-edit="{{ $riwayat->id_riwayat }}"
                                                        class="rounded-lg px-4 py-2 text-sm font-semibold text-muted hover:bg-soft cursor-pointer"
                                                    >
                                                        Batal
                                                    </button>
                                                </div>
                                            </form>
                                        </div>

                                    </div>
                                </div>

                            {{-- Tampilan apabila belum ada tindak lanjut --}}
                            @empty

                                <div class="relative min-w-0 opacity-60">

                                    {{-- Titik timeline kosong --}}
                                    <div class="absolute -left-6 top-2 z-10 flex h-4 w-4 items-center justify-center rounded-full bg-line ring-4 ring-white">
                                        <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                    </div>

                                    {{-- Kartu informasi belum ada tindak lanjut --}}
                                    <div class="min-w-0 rounded-xl border border-line bg-soft p-3 sm:p-4">

                                        <div class="flex flex-wrap items-start justify-between gap-2">
                                            <p class="min-w-0 flex-1 basis-[140px] break-words font-heading text-[11px] font-bold uppercase leading-4 tracking-[0.55px] text-subtle">
                                                ENTRI TINDAK LANJUT #{{ $laporan->id_laporan }}
                                            </p>

                                            <div class="flex shrink-0 flex-nowrap items-center gap-1.5">

                                                {{-- Tombol komentar nonaktif --}}
                                                <button
                                                    type="button"
                                                    disabled
                                                    aria-label="Komentar"
                                                    title="Fitur komentar akan tersedia pada pengembangan berikutnya"
                                                    data-komentar-placeholder
                                                    class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-soft-strong text-subtle shadow-sm disabled:cursor-not-allowed"
                                                >
                                                    <x-icon name="chat" size="15" />
                                                </button>

                                                <span class="max-w-[60px] text-right text-[10px] font-bold leading-tight text-subtle">
                                                    Tahap Berikutnya
                                                </span>
                                            </div>
                                        </div>

                                        {{-- Keterangan belum ada tindak lanjut --}}
                                        <p class="mt-2 break-words text-[13px] leading-[18px] text-subtle">
                                            Belum ada entri tindak lanjut dari pengelola.
                                            Pembaruan penanganan akan muncul di bagian ini.
                                        </p>
                                    </div>
                                </div>

                            @endforelse


                            {{-- =================================================
                                 5. VERIFIKASI AKHIR DAN PENYELESAIAN
                                 Menampilkan status penyelesaian laporan beserta
                                 deskripsi dan foto bukti hasil perbaikan.
                            ================================================== --}}
                            <div class="relative min-w-0 {{ $sudahSelesai ? '' : 'opacity-70' }}">

                                {{-- Titik timeline penyelesaian --}}
                                <div class="absolute -left-6 top-2 z-10 flex h-4 w-4 items-center justify-center rounded-full {{ $sudahSelesai ? 'bg-primary' : 'bg-line' }} ring-4 ring-white">
                                    @if ($sudahSelesai)
                                        <x-icon name="check" size="12" class="text-white" />
                                    @else
                                        <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                    @endif
                                </div>

                                {{-- Kartu informasi penyelesaian --}}
                                <div class="min-w-0 rounded-xl {{ $sudahSelesai ? 'bg-soft p-3 sm:p-4' : 'border border-line bg-soft p-3 sm:p-4' }}">

                                    {{-- Judul entri, identitas pengelola, tombol komentar, dan status --}}
                                    <div class="flex flex-nowrap items-start justify-between gap-2">

                                        {{-- Kolom judul dan identitas pengelola --}}
                                        <div class="min-w-0 flex-1 basis-[140px]">

                                            <p class="break-words font-heading text-[11px] font-bold uppercase leading-4 tracking-[0.55px] {{ $sudahSelesai ? 'text-ink' : 'text-subtle' }}">
                                                VERIFIKASI AKHIR & PENYELESAIAN #{{ $laporan->id_laporan }}
                                            </p>

                                            {{-- Identitas pengelola dan waktu penyelesaian --}}
                                            @if ($riwayatPenyelesaian)
                                                <p class="mt-1 whitespace-nowrap text-[10px] font-semibold leading-tight text-muted">
                                                    {{ $riwayatPenyelesaian->pengelola?->username ?? 'Pengelola' }},
                                                    {{ $riwayatPenyelesaian->created_at?->timezone('Asia/Makassar')->format('H:i') ?? '-' }} WITA
                                                </p>
                                            @endif

                                        </div>

                                        {{-- Tombol komentar dan status --}}
                                        <div class="flex shrink-0 flex-nowrap items-center gap-1.5">

                                            {{-- Tombol komentar penyelesaian --}}
                                            @if ($riwayatPenyelesaian)
                                                <button
                                                    type="button"
                                                    aria-label="Lihat komentar"
                                                    title="Lihat komentar dan berikan tanggapan"
                                                    data-buka-komentar-pengelola
                                                    data-riwayat-id="{{ $riwayatPenyelesaian->id_riwayat }}"
                                                    data-tahap="Tahap: Penyelesaian"
                                                    class="inline-flex h-7 shrink-0 items-center justify-center gap-1 whitespace-nowrap rounded-md bg-mint/50 px-2 text-primary shadow-sm transition hover:opacity-80 cursor-pointer"
                                                >
                                                    <x-icon name="chat" size="15" />

                                                    <span
                                                        data-komentar-jumlah="{{ $riwayatPenyelesaian->id_riwayat }}"
                                                        class="{{ $riwayatPenyelesaian->komentar->count() > 0 ? '' : 'hidden' }} text-[11px] font-bold"
                                                    >
                                                        {{ $riwayatPenyelesaian->komentar->sum(fn ($komentar) => 1 + $komentar->balasan->count()) }}
                                                    </span>

                                                    <span
                                                        data-komentar-label="{{ $riwayatPenyelesaian->id_riwayat }}"
                                                        class="{{ $riwayatPenyelesaian->komentar->count() > 0 ? 'hidden' : '' }} text-[11px] font-semibold"
                                                    >
                                                        Beri Komentar
                                                    </span>
                                                </button>
                                            @else

                                                {{-- Tombol komentar nonaktif --}}
                                                <button
                                                    type="button"
                                                    disabled
                                                    aria-label="Komentar"
                                                    title="Belum ada penyelesaian untuk dikomentari"
                                                    data-komentar-placeholder
                                                    class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-soft-strong text-subtle shadow-sm disabled:cursor-not-allowed"
                                                >
                                                    <x-icon name="chat" size="15" />
                                                </button>
                                            @endif

                                            {{-- Status penyelesaian --}}
                                            @if ($sudahSelesai)
                                                <span class="whitespace-nowrap rounded bg-mint px-1.5 py-1 text-[10px] font-bold text-primary">
                                                    Selesai
                                                </span>
                                            @else
                                                <span class="max-w-[60px] text-right text-[10px] font-bold leading-tight text-subtle">
                                                    Tahap Berikutnya
                                                </span>
                                            @endif

                                        </div>
                                    </div>

                                    {{-- Keterangan apabila belum selesai --}}
                                    @if (! $sudahSelesai)
                                        <p class="mt-2 break-words text-[13px] leading-[18px] text-subtle">
                                            Menunggu pelaporan pengerjaan rampung dengan bukti foto hasil perbaikan.
                                        </p>
                                    @endif

                                    {{-- Menampilkan detail jika data penyelesaian tersedia --}}
                                    @if ($riwayatPenyelesaian)

                                        {{-- Deskripsi hasil penyelesaian --}}
                                        <p class="whitespace-pre-line leading-none wrap-break-word text-sm text-ink">
                                            {{ $riwayatPenyelesaian->deskripsi }}
                                        </p>

                                        {{-- Foto bukti penyelesaian --}}
                                        @if ($riwayatPenyelesaian->foto->isNotEmpty())
                                            <div class="mt-4 grid grid-cols-2 gap-2">
                                                @foreach ($riwayatPenyelesaian->foto as $foto)
                                                    <button
                                                        type="button"
                                                        data-foto-preview="{{ asset('storage/' . $foto->path) }}"
                                                        aria-label="Lihat foto bukti penyelesaian"
                                                        class="min-w-0 overflow-hidden rounded-lg bg-soft-strong cursor-pointer"
                                                    >
                                                        <img
                                                            src="{{ asset('storage/' . $foto->path) }}"
                                                            alt="Foto bukti penyelesaian"
                                                            class="h-28 w-full object-cover transition hover:scale-105 sm:h-32"
                                                        />
                                                    </button>
                                                @endforeach
                                            </div>
                                        @endif

                                        {{-- -----------------------------------------
                                             5.1. TOMBOL EDIT DAN HAPUS PENYELESAIAN
                                        ------------------------------------------ --}}
                                        <div class="mt-4 grid grid-cols-2 gap-2 border-t border-line/50 pt-3">

                                            {{-- Tombol edit penyelesaian --}}
                                            <button
                                                type="button"
                                                data-toggle-edit="{{ $riwayatPenyelesaian->id_riwayat }}"
                                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-3 py-2 text-center text-[11px] font-bold text-white transition hover:bg-primary-hover cursor-pointer"
                                            >
                                                <x-icon name="edit" size="15" class="shrink-0 text-white" />
                                                <span>Edit</span>
                                            </button>

                                            {{-- Form hapus penyelesaian --}}
                                            <form
                                                action="{{ route('pengelola.laporan.riwayat.destroy', [$laporan->id_laporan, $riwayatPenyelesaian->id_riwayat]) }}"
                                                method="POST"
                                                class="w-full"
                                                onsubmit="return confirm('Yakin ingin menghapus bukti penyelesaian ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-danger-soft px-3 py-2 text-center text-[11px] font-bold text-danger transition hover:brightness-95 cursor-pointer"
                                                >
                                                    <x-icon name="delete" size="15" class="shrink-0" />
                                                    <span>Hapus</span>
                                                </button>
                                            </form>

                                        </div>

                                        {{-- -----------------------------------------
                                             5.2. FORM EDIT PENYELESAIAN
                                             Form untuk memperbarui deskripsi dan
                                             mengganti foto bukti hasil perbaikan.
                                        ------------------------------------------ --}}
                                        <div
                                            id="edit-riwayat-{{ $riwayatPenyelesaian->id_riwayat }}"
                                            class="mt-4 hidden min-w-0 border-t border-line pt-4"
                                        >
                                            <form
                                                action="{{ route('pengelola.laporan.riwayat.update', [$laporan->id_laporan, $riwayatPenyelesaian->id_riwayat]) }}"
                                                method="POST"
                                                enctype="multipart/form-data"
                                                class="min-w-0 space-y-3"
                                            >
                                                @csrf
                                                @method('PUT')

                                                {{-- Input edit deskripsi penyelesaian --}}
                                                <x-form.textarea
                                                    name="deskripsi"
                                                    label="Edit Deskripsi Penyelesaian"
                                                    rows="4"
                                                    required
                                                    maxlength="500"
                                                    :value="$riwayatPenyelesaian->deskripsi"
                                                    placeholder="Jelaskan hasil penyelesaian..."
                                                />

                                                {{-- Input penggantian foto bukti penyelesaian --}}
                                                <x-form.input
                                                    name="foto[]"
                                                    type="file"
                                                    label="Ganti Foto Bukti (Opsional)"
                                                    multiple
                                                    accept="image/jpeg,image/png"
                                                    hint="JPG atau PNG, maksimal 2 MB per foto. Foto lama akan diganti."
                                                />

                                                {{-- Tombol simpan dan batal edit --}}
                                                <div class="flex flex-wrap gap-2">
                                                    <x-button type="submit" size="sm" icon-left="save" class="cursor-pointer">
                                                        Simpan Perubahan
                                                    </x-button>

                                                    <button
                                                        type="button"
                                                        data-toggle-edit="{{ $riwayatPenyelesaian->id_riwayat }}"
                                                        class="rounded-lg px-4 py-2 text-sm font-semibold text-muted hover:bg-soft cursor-pointer"
                                                    >
                                                        Batal
                                                    </button>
                                                </div>
                                            </form>
                                        </div>

                                    @endif

                                </div>
                            </div>

                        </div>
                    </div>
                </x-card>

            </div>
        </div>


        {{-- FORM RESPON PENGELOLA --}}
        <div id="form-respons" class="scroll-mt-6">
            <x-card>
                <div class="space-y-5">

                    {{-- Header formulir dan navigasi pilihan formulir --}}
                    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">

                        {{-- Judul dan deskripsi formulir --}}
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <x-icon name="edit_note" size="24" class="text-primary" />

                                <h2 class="font-heading text-lg font-bold text-ink">
                                    Formulir Respons Pengelola
                                </h2>
                            </div>

                            <p class="mt-1 text-sm text-muted">
                                Sampaikan perkembangan penanganan laporan sesuai kondisi destinasi.
                            </p>
                        </div>

                        {{-- Tombol navigasi antara formulir tindak lanjut dan penyelesaian --}}
                        <div class="flex w-full min-w-0 rounded-xl bg-soft p-1 lg:w-auto lg:shrink-0">
                            <button
                                type="button"
                                data-tab-button="tindak_lanjut"
                                class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-primary px-4 py-3 text-sm font-semibold text-white transition lg:flex-none cursor-pointer"
                            >
                                <x-icon name="engineering" size="20" />
                                <span>Formulir 1: Tindak Lanjut</span>
                            </button>

                            <button
                                type="button"
                                data-tab-button="penyelesaian"
                                class="flex flex-1 items-center justify-center gap-2 rounded-lg px-4 py-3 text-sm font-semibold text-muted transition lg:flex-none cursor-pointer"
                            >
                                <x-icon name="verified" size="20" />
                                <span>Formulir 2: Penyelesaian</span>
                            </button>
                        </div>
                    </div>

                    {{-- Garis pemisah antara header dan isi formulir --}}
                    <div class="border-t border-line"></div>

                    {{-- Ringkasan informasi laporan yang sedang ditangani --}}
                    <div class="grid grid-cols-1 gap-4 rounded-xl bg-soft p-4 sm:grid-cols-3">

                        {{-- Identitas laporan --}}
                        <div>
                            <p class="text-xs font-medium text-muted">
                                Laporan Terkait
                            </p>

                            <p class="mt-1 text-sm font-bold text-ink">
                                #{{ $laporan->id_laporan }} - {{ $laporan->judul }}
                            </p>
                        </div>

                        {{-- Kategori kerusakan --}}
                        <div>
                            <p class="text-xs font-medium text-muted">
                                Kategori Kerusakan
                            </p>

                            <p class="mt-1 text-sm font-bold text-ink">
                                {{ $laporan->kategoriKerusakan?->nama ?? '-' }}
                            </p>
                        </div>

                        {{-- Lokasi pekerjaan --}}
                        <div>
                            <p class="text-xs font-medium text-muted">
                                Lokasi Target Pekerjaan
                            </p>

                            <p class="mt-1 text-sm font-bold text-ink">
                                {{ $laporan->lokasi_spesifik ?? $laporan->destinasi?->nama ?? '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- Header informasi jenis formulir yang sedang ditampilkan --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg bg-soft-strong px-4 py-3">
                        <div class="flex items-center gap-2">
                            <x-icon
                                name="construction"
                                size="20"
                                class="text-primary"
                            />

                            <h3
                                data-tab-heading
                                class="text-sm font-bold text-ink"
                            >
                                Formulir Tindak Lanjut
                            </h3>
                        </div>

                        <p class="text-xs font-medium text-muted">
                            Isi tindakan yang sudah atau sedang dikerjakan
                        </p>
                    </div>

                    {{-- FORMULIR 1: TINDAK LANJUT --}}
                    <form
                        id="tab-tindak_lanjut"
                        action="{{ route('pengelola.laporan.riwayat.store', $laporan->id_laporan) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="space-y-5"
                        data-tab-content="tindak_lanjut"
                    >
                        @csrf

                        {{-- Penanda jenis tindakan yang dikirim ke server --}}
                        <input type="hidden" name="jenis_tindakan" value="tindak_lanjut">

                        {{-- Pembagian formulir menjadi dua kolom --}}
                        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                            {{-- Kolom kiri: Jenis tindakan dan deskripsi --}}
                            <div class="space-y-4">

                                {{-- Informasi jenis tindakan yang terkunci otomatis --}}
                                <div>
                                    <div class="mb-2 flex items-center justify-between gap-2">
                                        <label class="text-sm font-semibold text-ink">
                                            Jenis Tindakan Respons
                                        </label>

                                        <span class="text-xs font-semibold text-primary">
                                            Terkunci Otomatis
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between rounded-xl bg-soft-strong px-4 py-3">
                                        <span class="text-sm font-medium text-ink">
                                            Tindak Lanjut Lapangan
                                        </span>

                                        <x-icon name="lock" size="20" class="text-primary" />
                                    </div>
                                </div>

                                {{-- Kolom input deskripsi tindakan pengerjaan --}}
                                <x-form.textarea
                                    name="deskripsi"
                                    label="Deskripsi Tindakan Pengerjaan"
                                    rows="6"
                                    required
                                    counter
                                    maxlength="500"
                                    placeholder="Jelaskan tindakan yang dilakukan, misalnya pemasangan barikade tali kuning, pengukuran dimensi balok, dan penarikan material..."
                                />

                            </div>
                            {{-- Akhir kolom kiri --}}

                            {{-- Kolom kanan: Upload foto bukti tindak lanjut --}}
                            <div class="space-y-3">

                                {{-- Label dan ketentuan unggah foto --}}
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <label for="foto-tindak-lanjut" class="text-sm font-semibold text-ink">
                                        Unggah Foto Bukti Proses Penanganan
                                        <span class="text-danger">*</span>
                                    </label>

                                    <span class="text-xs font-semibold text-muted">
                                        Min. 1 Foto (JPG/PNG maks. 2MB)
                                    </span>
                                </div>

                                {{-- Input file untuk memilih foto bukti --}}
                                <input
                                    type="file"
                                    name="foto[]"
                                    id="foto-tindak-lanjut"
                                    accept="image/jpeg,image/png"
                                    multiple
                                    required
                                    class="sr-only"
                                >

                                {{-- Area untuk memilih atau menarik foto --}}
                                <label
                                    for="foto-tindak-lanjut"
                                    id="dropzone-tindak-lanjut"
                                    class="flex min-h-[200px] w-full cursor-pointer flex-col items-center justify-center rounded-2xl bg-soft px-5 py-4 text-center transition hover:bg-soft-strong"
                                >
                                    <span class="mb-3 flex h-[70px] w-[70px] items-center justify-center rounded-full bg-soft-strong">
                                        <x-icon name="add_a_photo" size="36" class="text-primary" />
                                    </span>

                                    <span class="font-heading text-base font-bold text-ink">
                                        Pilih Berkas Foto atau Tarik ke Sini
                                    </span>

                                    <span class="mt-1 text-sm font-medium text-muted">
                                        Format didukung: JPG, PNG dengan metadata lokasi
                                    </span>
                                </label>

                                {{-- Tempat menampilkan daftar foto yang dipilih --}}
                                <div id="daftar-foto-tindak-lanjut" class="space-y-2"></div>

                                {{-- Pesan validasi unggahan foto --}}
                                @error('foto')
                                    <p class="text-sm text-danger">{{ $message }}</p>
                                @enderror

                                @error('foto.*')
                                    <p class="text-sm text-danger">{{ $message }}</p>
                                @enderror

                            </div>
                            {{-- Akhir kolom kanan --}}

                        </div>
                        {{-- Akhir grid dua kolom formulir tindak lanjut --}}

                        {{-- Footer formulir tindak lanjut --}}
                        <div class="flex w-full flex-wrap items-center justify-between gap-3 border-t border-line pt-4">
                            <p class="flex items-center gap-2 text-xs font-medium text-muted">
                                <x-icon name="sync" size="17" class="text-primary" />
                                Status laporan otomatis berubah menjadi "Ditindaklanjuti" saat formulir dikirim.
                            </p>

                            {{-- Tombol aksi formulir --}}
                            <div class="flex gap-2">
                                <button
                                    type="reset"
                                    class="rounded-lg bg-soft px-4 py-2.5 text-sm font-semibold text-ink transition hover:bg-soft-strong cursor-pointer"
                                >
                                    Batal
                                </button>

                                <x-button type="submit" icon-left="send" class="cursor-pointer">
                                    Isi Tindak Lanjut
                                </x-button>
                            </div>
                        </div>
                    </form>
                    {{-- Akhir formulir tindak lanjut --}}

                    {{-- FORMULIR 2: PENYELESAIAN --}}
                    <form
                        id="tab-penyelesaian"
                        action="{{ route('pengelola.laporan.riwayat.store', $laporan->id_laporan) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="hidden space-y-5"
                        data-tab-content="penyelesaian"
                    >
                        @csrf

                        {{-- Penanda jenis tindakan yang dikirim ke server --}}
                        <input type="hidden" name="jenis_tindakan" value="penyelesaian">

                        {{-- Pembagian formulir menjadi dua kolom --}}
                        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                            {{-- Kolom kiri: Jenis tindakan dan deskripsi --}}
                            <div class="space-y-4">

                                {{-- Informasi jenis tindakan yang terkunci otomatis --}}
                                <div>
                                    <div class="mb-2 flex items-center justify-between gap-2">
                                        <label class="text-sm font-semibold text-ink">
                                            Jenis Tindakan Respons
                                        </label>

                                        <span class="text-xs font-semibold text-primary">
                                            Terkunci Otomatis
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between rounded-xl bg-soft-strong px-4 py-3">
                                        <span class="text-sm font-medium text-ink">
                                            Penyelesaian Kerusakan
                                        </span>

                                        <x-icon name="lock" size="20" class="text-primary" />
                                    </div>
                                </div>

                                {{-- Kolom input deskripsi hasil penyelesaian --}}
                                <x-form.textarea
                                    name="deskripsi"
                                    label="Deskripsi Hasil Penyelesaian"
                                    rows="6"
                                    required
                                    counter
                                    maxlength="500"
                                    placeholder="Jelaskan hasil penyelesaian kerusakan dan kondisi fasilitas setelah diperbaiki..."
                                />

                            </div>
                            {{-- Akhir kolom kiri --}}

                            {{-- Kolom kanan: Upload foto bukti penyelesaian --}}
                            <div class="space-y-3">

                                {{-- Label dan ketentuan unggah foto --}}
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <label for="foto-penyelesaian" class="text-sm font-semibold text-ink">
                                        Unggah Foto Bukti Hasil Penyelesaian
                                        <span class="text-danger">*</span>
                                    </label>

                                    <span class="text-xs font-semibold text-muted">
                                        Min. 1 Foto (JPG/PNG maks. 2MB)
                                    </span>
                                </div>

                                {{-- Input file untuk memilih foto bukti --}}
                                <input
                                    type="file"
                                    name="foto[]"
                                    id="foto-penyelesaian"
                                    accept="image/jpeg,image/png"
                                    multiple
                                    required
                                    class="sr-only"
                                />

                                {{-- Area untuk memilih atau menarik foto --}}
                                <label
                                    for="foto-penyelesaian"
                                    id="dropzone-penyelesaian"
                                    class="relative flex min-h-[200px] w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-2xl bg-soft px-5 py-4 text-center transition hover:bg-soft-strong"
                                >
                                    {{-- Tampilan awal sebelum foto dipilih --}}
                                    <div id="placeholder-foto-penyelesaian" class="flex flex-col items-center">
                                        <span class="mb-3 flex h-[70px] w-[70px] items-center justify-center rounded-full bg-soft-strong">
                                            <x-icon name="add_a_photo" size="36" class="text-primary" />
                                        </span>

                                        <span class="font-heading text-base font-bold text-ink">
                                            Pilih Berkas Foto atau Tarik ke Sini
                                        </span>

                                        <span class="mt-1 text-sm font-medium text-muted">
                                            Format didukung: JPG, PNG dengan metadata lokasi
                                        </span>
                                    </div>

                                    {{-- Preview foto yang telah dipilih --}}
                                    <div id="preview-foto-penyelesaian" class="hidden w-full">
                                        <div
                                            id="grid-preview-penyelesaian"
                                            class="grid grid-cols-2 gap-3"
                                        ></div>

                                        <p class="mt-3 text-xs font-semibold text-primary">
                                            Klik untuk menambahkan atau mengganti foto
                                        </p>
                                    </div>
                                </label>

                                {{-- Tempat menampilkan daftar foto yang dipilih --}}
                                <div id="daftar-foto-penyelesaian" class="space-y-2"></div>

                                {{-- Pesan validasi unggahan foto --}}
                                @error('foto')
                                    <p class="text-sm text-danger">{{ $message }}</p>
                                @enderror

                                @error('foto.*')
                                    <p class="text-sm text-danger">{{ $message }}</p>
                                @enderror

                            </div>
                            {{-- Akhir kolom kanan --}}

                        </div>
                        {{-- Akhir grid dua kolom formulir penyelesaian --}}

                        {{-- Footer formulir penyelesaian --}}
                        <div class="flex w-full flex-wrap items-center justify-between gap-3 border-t border-line pt-4">
                            <p class="flex items-center gap-2 text-xs font-medium text-muted">
                                <x-icon name="sync" size="17" class="text-primary" />
                                Status laporan otomatis berubah menjadi "Selesai" saat formulir dikirim.
                            </p>

                            {{-- Tombol aksi formulir --}}
                            <div class="flex gap-2">
                                <button
                                    type="reset"
                                    class="rounded-lg bg-soft px-4 py-2.5 text-sm font-semibold text-ink transition hover:bg-soft-strong cursor-pointer"
                                >
                                    Batal
                                </button>

                                <x-button type="submit" icon-left="send" class="cursor-pointer">
                                    Isi Penyelesaian
                                </x-button>
                            </div>
                        </div>
                    </form>
                    {{-- Akhir formulir penyelesaian --}}

                </div>
            </x-card>
        </div>
    </div>


    {{-- Modal untuk menampilkan preview foto bukti laporan --}}
    <dialog
        id="modal-foto-laporan"
        class="m-auto w-[calc(100%-2rem)] max-w-3xl rounded-2xl bg-white p-4 shadow-xl backdrop:bg-ink/70"
    >
        {{-- Header modal dan tombol tutup --}}
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-heading font-bold text-ink">
                Foto Bukti Laporan
            </h2>

            <button
                type="button"
                id="tutup-modal-foto"
                aria-label="Tutup foto"
                class="rounded-lg p-2 text-subtle transition hover:bg-soft hover:text-ink"
            >
                <x-icon name="close" size="22" />
            </button>
        </div>

        {{-- Area untuk menampilkan gambar yang diperbesar --}}
        <div class="mt-4 flex justify-center">
            <img
                id="gambar-preview-laporan"
                src=""
                alt="Preview foto"
                class="max-h-[75vh] max-w-full rounded-xl object-contain"
            >
        </div>
    </dialog>


    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // =========================================
            // MODAL PREVIEW FOTO
            // =========================================

            const modalFoto = document.getElementById('modal-foto-laporan');
            const gambarPreview = document.getElementById('gambar-preview-laporan');
            const tombolTutupFoto = document.getElementById('tutup-modal-foto');

            if (modalFoto && gambarPreview && tombolTutupFoto) {
                document.querySelectorAll('[data-foto-preview]').forEach(function (tombol) {
                    tombol.addEventListener('click', function () {
                        gambarPreview.src = this.dataset.fotoPreview;
                        modalFoto.showModal();
                    });
                });

                tombolTutupFoto.addEventListener('click', function () {
                    modalFoto.close();
                });

                modalFoto.addEventListener('click', function (event) {
                    if (event.target === modalFoto) {
                        modalFoto.close();
                    }
                });

                modalFoto.addEventListener('close', function () {
                    gambarPreview.src = '';
                });
            }


            // =========================================
            // TAB FORMULIR TINDAK LANJUT DAN PENYELESAIAN
            // =========================================

            const tombolTab = document.querySelectorAll('[data-tab-button]');
            const isiTab = document.querySelectorAll('[data-tab-content]');

            function pilihTab(jenis) {
                tombolTab.forEach(function (tombol) {
                    const aktif = tombol.dataset.tabButton === jenis;

                    tombol.classList.toggle('bg-primary', aktif);
                    tombol.classList.toggle('text-white', aktif);
                    tombol.classList.toggle('text-muted', !aktif);
                });

                isiTab.forEach(function (form) {
                    form.classList.toggle(
                        'hidden',
                        form.dataset.tabContent !== jenis
                    );
                });

                const judulForm = document.querySelector('[data-tab-heading]');

                if (judulForm) {
                    judulForm.textContent = jenis === 'penyelesaian'
                        ? 'Formulir Penyelesaian'
                        : 'Formulir Tindak Lanjut';
                }
            }

            tombolTab.forEach(function (tombol) {
                tombol.addEventListener('click', function () {
                    pilihTab(this.dataset.tabButton);
                });
            });

            document.querySelectorAll('[data-pilih-tab]').forEach(function (tombol) {
                tombol.addEventListener('click', function () {
                    pilihTab(this.dataset.pilihTab);

                    const formRespons = document.getElementById('form-respons');

                    if (formRespons) {
                        formRespons.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            pilihTab(@json($tabAktif));


            // =========================================
            // UPLOAD FOTO TINDAK LANJUT DAN PENYELESAIAN
            // =========================================

            function aktifkanUploadFoto(jenis) {
                const inputFoto = document.getElementById('foto-' + jenis);
                const dropzone = document.getElementById('dropzone-' + jenis);
                const daftarFoto = document.getElementById('daftar-foto-' + jenis);

                if (!inputFoto || !dropzone || !daftarFoto) {
                    return;
                }

                let files = [];

                // Simpan tampilan awal area upload.
                const tampilanAwal = dropzone.innerHTML;

                function tampilkanFile() {
                    daftarFoto.innerHTML = '';
                    dropzone.innerHTML = '';

                    if (files.length === 0) {
                        dropzone.innerHTML = tampilanAwal;
                        return;
                    }

                    // Area preview foto.
                    const containerPreview = document.createElement('div');
                    containerPreview.className = 'grid w-full grid-cols-2 gap-3';

                    files.forEach(function (file, index) {
                        const reader = new FileReader();

                        reader.onload = function (event) {
                            const itemPreview = document.createElement('div');
                            itemPreview.className = 'overflow-hidden rounded-xl bg-soft-strong';

                            const gambar = document.createElement('img');
                            gambar.src = event.target.result;
                            gambar.alt = 'Preview foto ' + (index + 1);
                            gambar.className = 'h-36 w-full rounded-xl object-cover';

                            itemPreview.appendChild(gambar);
                            containerPreview.appendChild(itemPreview);
                        };

                        reader.readAsDataURL(file);

                        // Tampilkan nama dan ukuran file.
                        const ukuran = (file.size / (1024 * 1024)).toFixed(1);

                        const itemFile = document.createElement('div');
                        itemFile.className =
                            'flex items-center justify-between gap-3 rounded-xl bg-soft-strong px-4 py-3';

                        const namaFile = document.createElement('span');
                        namaFile.className =
                            'min-w-0 truncate text-sm font-medium text-ink';
                        namaFile.textContent = file.name + ' (' + ukuran + ' MB)';

                        const tombolHapus = document.createElement('button');
                        tombolHapus.type = 'button';
                        tombolHapus.className =
                            'shrink-0 text-danger hover:opacity-70';
                        tombolHapus.innerHTML =
                            '<span class="material-symbols-outlined">close</span>';
                        tombolHapus.setAttribute('aria-label', 'Hapus ' + file.name);

                        tombolHapus.addEventListener('click', function () {
                            files.splice(index, 1);
                            sinkronkanInput();
                        });

                        itemFile.append(namaFile, tombolHapus);
                        daftarFoto.appendChild(itemFile);
                    });

                    dropzone.appendChild(containerPreview);

                    const keterangan = document.createElement('span');
                    keterangan.className = 'mt-3 text-xs font-semibold text-primary';
                    keterangan.textContent =
                        'Klik untuk menambahkan atau mengganti foto';

                    dropzone.appendChild(keterangan);
                }

                // Sinkronkan file dengan input.
                function sinkronkanInput() {
                    const transfer = new DataTransfer();

                    files.forEach(function (file) {
                        transfer.items.add(file);
                    });

                    inputFoto.files = transfer.files;
                    tampilkanFile();
                }

                // Tambahkan file yang valid dan belum dipilih.
                function tambahFile(fileBaru) {
                    const fileValid = fileBaru.filter(function (file) {
                        return ['image/jpeg', 'image/png'].includes(file.type);
                    });

                    fileValid.forEach(function (file) {
                        const sudahAda = files.some(function (existing) {
                            return existing.name === file.name &&
                                existing.size === file.size &&
                                existing.lastModified === file.lastModified;
                        });

                        if (!sudahAda) {
                            files.push(file);
                        }
                    });

                    sinkronkanInput();
                }

                // Pilih foto melalui input.
                inputFoto.addEventListener('change', function () {
                    tambahFile(Array.from(inputFoto.files));
                });

                // Efek saat file diseret ke area upload.
                ['dragenter', 'dragover'].forEach(function (jenisEvent) {
                    dropzone.addEventListener(jenisEvent, function (event) {
                        event.preventDefault();
                        dropzone.classList.add('ring-2', 'ring-primary');
                    });
                });

                ['dragleave', 'drop'].forEach(function (jenisEvent) {
                    dropzone.addEventListener(jenisEvent, function (event) {
                        event.preventDefault();
                        dropzone.classList.remove('ring-2', 'ring-primary');
                    });
                });

                // Tambahkan file melalui drag and drop.
                dropzone.addEventListener('drop', function (event) {
                    tambahFile(Array.from(event.dataTransfer.files));
                });

                // Reset daftar foto.
                if (inputFoto.form) {
                    inputFoto.form.addEventListener('reset', function () {
                        files = [];
                        inputFoto.value = '';
                        tampilkanFile();
                    });
                }
            }

            aktifkanUploadFoto('tindak-lanjut');
            aktifkanUploadFoto('penyelesaian');


            // =========================================
            // TAMPILKAN FORM EDIT RIWAYAT
            // =========================================

            document.querySelectorAll('[data-toggle-edit]').forEach(function (tombol) {
                tombol.addEventListener('click', function () {
                    const id = this.dataset.toggleEdit;
                    const formEdit = document.getElementById('edit-riwayat-' + id);

                    if (formEdit) {
                        formEdit.classList.toggle('hidden');
                    }
                });
            });


            // =========================================
            // MODAL KOMENTAR PENGELOLA
            // =========================================

            const modalKomentar = document.getElementById('modal-komentar-pengelola');

            const tombolBukaKomentar = document.querySelectorAll(
                '[data-buka-komentar-pengelola]'
            );

            const tombolTutupKomentar = document.querySelectorAll(
                '[data-tutup-komentar-pengelola]'
            );

            const tahapKomentar = document.getElementById('komentar-pengelola-tahap');
            const daftarKomentar = document.getElementById('daftar-komentar-pengelola');

            const formBalasan = document.getElementById(
                'form-balasan-komentar-pengelola'
            );

            const textareaBalasan = document.getElementById('isi-balasan-pengelola');

            const jumlahKarakterBalasan = document.getElementById(
                'jumlah-karakter-balasan'
            );

            if (modalKomentar) {

                // Simpan komentar yang sedang dipilih.
                let komentarAktif = null;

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

                // Buka modal dan tampilkan komentar sesuai riwayat.
                tombolBukaKomentar.forEach(function (tombol) {
                    tombol.addEventListener('click', function () {
                        const riwayatId = this.dataset.riwayatId;

                        const templateKomentar = document.querySelector(
                            'template[data-komentar-riwayat="' + riwayatId + '"]'
                        );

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

                            const tombolKirim = formBalasan.querySelector(
                                'button[type="submit"]'
                            );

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
                        const target = event.target instanceof Element
                            ? event.target
                            : null;

                        if (!target) {
                            return;
                        }

                        // Pilih komentar yang ingin dibalas.
                        const tombolBalas = target.closest('[data-pilih-komentar]');

                        if (tombolBalas) {
                            komentarAktif = tombolBalas.closest(
                                '[data-komentar-induk]'
                            );

                            if (!formBalasan || !textareaBalasan || !komentarAktif) {
                                return;
                            }

                            const tombolKirim = formBalasan.querySelector(
                                'button[type="submit"]'
                            );

                            formBalasan.action = tombolBalas.dataset.action || '';
                            textareaBalasan.disabled = false;

                            textareaBalasan.placeholder =
                                'Tulis tanggapan Anda di sini...';

                            textareaBalasan.focus();

                            if (tombolKirim) {
                                tombolKirim.disabled = false;
                            }

                            return;
                        }


                        // -------------------------------------
                        // EDIT TANGGAPAN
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
                            editor.setAttribute('data-editor-komentar', '');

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

                            // Batalkan perubahan.
                            tombolBatal.addEventListener('click', function () {
                                elemenIsi.classList.remove('hidden');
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
                                    const response = await fetch(
                                        tombolEdit.dataset.updateUrl,
                                        {
                                            method: 'PUT',
                                            headers: {
                                                'Accept': 'application/json',
                                                'Content-Type': 'application/json',
                                                'X-CSRF-TOKEN': ambilTokenCsrf(),
                                                'X-Requested-With': 'XMLHttpRequest'
                                            },
                                            credentials: 'same-origin',
                                            body: JSON.stringify({
                                                isi: isiBaru
                                            })
                                        }
                                    );

                                    const data = await bacaRespons(response);

                                    if (!response.ok) {
                                        throw new Error(
                                            data.message || 'Gagal memperbarui tanggapan.'
                                        );
                                    }

                                    // Perbarui isi tanpa reload.
                                    elemenIsi.textContent =
                                        data.komentar?.isi || isiBaru;

                                    elemenIsi.classList.remove('hidden');
                                    editor.remove();

                                } catch (error) {
                                    alert(error.message);

                                    tombolSimpan.disabled = false;
                                    tombolSimpan.textContent = 'Simpan';
                                }
                            });

                            inputIsi.focus();

                            return;
                        }


                        // -------------------------------------
                        // HAPUS TANGGAPAN
                        // -------------------------------------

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
                                const response = await fetch(
                                    tombolHapus.dataset.deleteUrl,
                                    {
                                        method: 'DELETE',
                                        headers: {
                                            'Accept': 'application/json',
                                            'X-CSRF-TOKEN': ambilTokenCsrf(),
                                            'X-Requested-With': 'XMLHttpRequest'
                                        },
                                        credentials: 'same-origin'
                                    }
                                );

                                const data = await bacaRespons(response);

                                if (!response.ok) {
                                    throw new Error(
                                        data.message || 'Gagal menghapus tanggapan.'
                                    );
                                }

                                // Hapus tanggapan dari tampilan.
                                item.remove();

                                const daftarBalasan = komentarInduk.querySelector(
                                    '[data-daftar-balasan]'
                                );

                                const statusBalasan = komentarInduk.querySelector(
                                    '[data-status-balasan]'
                                );

                                const masihAdaBalasan = daftarBalasan?.querySelector(
                                    '[data-komentar-item]'
                                );

                                // Tampilkan tombol balas jika tanggapan sudah kosong.
                                if (
                                    daftarBalasan &&
                                    statusBalasan &&
                                    !masihAdaBalasan
                                ) {
                                    const tombolBaru = document.createElement('button');

                                    tombolBaru.type = 'button';
                                    tombolBaru.dataset.pilihKomentar = '';
                                    tombolBaru.dataset.action =
                                        komentarInduk.dataset.balasanAction || '';

                                    tombolBaru.className =
                                        'rounded-lg bg-primary px-3 py-2 text-xs font-semibold text-white transition hover:bg-primary-hover cursor-pointer';

                                    tombolBaru.textContent = 'Balas Komentar';

                                    statusBalasan.replaceChildren(tombolBaru);
                                }

                                // Tidak menampilkan notifikasi sukses.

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
                        // Cegah submit biasa yang menyebabkan halaman dimuat ulang.
                        event.preventDefault();

                        const isi = textareaBalasan?.value.trim();

                        if (!komentarAktif || !formBalasan.action || !isi) {
                            return;
                        }

                        const tombolKirim = formBalasan.querySelector(
                            'button[type="submit"]'
                        );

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
                                body: JSON.stringify({
                                    isi: isi
                                })
                            });

                            const data = await bacaRespons(response);

                            if (!response.ok) {
                                throw new Error(
                                    data.message || 'Gagal mengirim tanggapan.'
                                );
                            }

                            const balasan = data.balasan;

                            const daftarBalasan = komentarAktif.querySelector(
                                '[data-daftar-balasan]'
                            );

                            const statusBalasan = komentarAktif.querySelector(
                                '[data-status-balasan]'
                            );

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
                            item.className = 'mt-3 rounded-lg bg-soft p-3';

                            // Identitas pengelola.
                            const identitas = document.createElement('div');
                            identitas.className =
                                'flex items-start justify-between gap-2';

                            const nama = document.createElement('p');
                            nama.className = 'text-xs font-semibold text-primary';
                            nama.textContent =
                                (balasan.penulis || 'Pengelola') + ' · Pengelola';

                            identitas.appendChild(nama);

                            // Isi tanggapan.
                            const isiBalasan = document.createElement('p');
                            isiBalasan.dataset.komentarIsi = '';
                            isiBalasan.className =
                                'mt-2 whitespace-pre-line break-words text-sm leading-relaxed text-ink';
                            isiBalasan.textContent = balasan.isi;

                            // Area tombol edit dan hapus.
                            const areaTombol = document.createElement('div');
                            areaTombol.className = 'mt-1 flex justify-end gap-0';

                            const tombolEdit = document.createElement('button');
                            tombolEdit.type = 'button';
                            tombolEdit.dataset.editKomentar = '';
                            tombolEdit.dataset.updateUrl = balasan.update_url;
                            tombolEdit.title = 'Edit tanggapan';
                            tombolEdit.setAttribute('aria-label', 'Edit tanggapan');
                            tombolEdit.className =
                                'flex h-6 w-6 items-center justify-center p-0 text-primary/80 transition hover:text-primary cursor-pointer';
                            tombolEdit.innerHTML =
                                '<span class="material-symbols-outlined" style="font-size:16px">edit</span>';

                            const tombolHapus = document.createElement('button');
                            tombolHapus.type = 'button';
                            tombolHapus.dataset.hapusKomentar = '';
                            tombolHapus.dataset.deleteUrl = balasan.delete_url;
                            tombolHapus.title = 'Hapus tanggapan';
                            tombolHapus.setAttribute('aria-label', 'Hapus tanggapan');
                            tombolHapus.className =
                                'flex h-6 w-6 items-center justify-center p-0 text-danger/80 transition hover:text-danger cursor-pointer';
                            tombolHapus.innerHTML =
                                '<span class="material-symbols-outlined" style="font-size:16px">delete</span>';

                            areaTombol.append(tombolEdit, tombolHapus);

                            item.append(identitas, isiBalasan, areaTombol);
                            daftarBalasan.appendChild(item);

                            // Perbarui status komentar.
                            const status = document.createElement('span');
                            status.className =
                                'rounded-lg bg-soft px-3 py-2 text-xs font-semibold text-muted';
                            status.textContent = 'Sudah Ditanggapi';

                            statusBalasan.replaceChildren(status);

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

                            // Modal tetap terbuka dan tidak ada notifikasi sukses.

                        } catch (error) {
                            alert(error.message);

                        } finally {
                            if (tombolKirim) {
                                tombolKirim.disabled = !textareaBalasan ||
                                    textareaBalasan.disabled;
                            }
                        }
                    });
                }


                // =========================================
                // TUTUP MODAL KOMENTAR
                // =========================================

                function tutupModalKomentar() {
                    modalKomentar.classList.add('hidden');
                    modalKomentar.classList.remove('flex');

                    document.body.classList.remove('overflow-hidden');
                }

                tombolTutupKomentar.forEach(function (tombol) {
                    tombol.addEventListener('click', tutupModalKomentar);
                });

                // Tutup modal jika area luar diklik.
                modalKomentar.addEventListener('click', function (event) {
                    if (event.target === modalKomentar) {
                        tutupModalKomentar();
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
            }
        });
    </script>

    @include('pengelola.laporan.partials.modal-komentar-pengelola')
</x-layouts.pengelola>
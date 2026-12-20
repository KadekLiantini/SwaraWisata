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

                    <span class="inline-flex shrink-0 items-center gap-2 rounded-full px-2.5 py-1 text-[11px] font-bold {{ $statusAktif['class'] }}">
                        <span class="h-2 w-2 rounded-full bg-current"></span>
                        {{ $statusAktif['label'] }}
                    </span>
                </div>
            </div>

            {{-- Tombol kembali --}}
            <x-button
                :href="route('pengelola.laporan.index')"
                variant="ghost"
                size="sm"
                icon-left="arrow_back"
                class="shrink-0 !text-xs !text-ink bg-soft hover:bg-soft-strong"
            >
                Kembali ke Daftar Laporan
            </x-button>
        </div>

        {{-- Konten utama --}}
        <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-5 xl:gap-6">

            {{-- Kolom kiri: informasi laporan --}}
            <div class="space-y-4 xl:col-span-3">
                <x-card>
                    <div class="space-y-4">

                        {{-- Kategori dan judul --}}
                        <div>
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-primary">
                                <x-icon name="category" size="16" />
                                <span>Kategori:</span>
                                <span>
                                    {{ $laporan->kategoriKerusakan?->nama ?? 'Kategori tidak tersedia' }}
                                </span>
                            </div>

                            <h2 class="mt-2 font-heading text-lg font-bold text-ink">
                                {{ $laporan->judul }}
                            </h2>

                            <p class="mt-1 text-xs text-muted">
                                ID Laporan: #{{ $laporan->id_laporan }}
                            </p>
                        </div>

                        <div class="border-t border-line pt-4">

                            {{-- Judul bukti kerusakan --}}
                            <h3 class="mb-2 flex items-center gap-2 font-heading text-sm font-bold text-ink">
                                <img
                                    src="{{ asset('images/icon-foto.svg') }}"
                                    alt=""
                                    class="h-4 w-4 shrink-0"
                                >
                                Bukti Kerusakan Terotentikasi
                                <span class="font-normal text-xs text-muted">
                                    ({{ $jumlahFoto }} Berkas Foto)
                                </span>
                            </h3>

                            @if ($laporan->foto->isNotEmpty())
                                <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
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
                                                class="h-28 w-full rounded-xl object-cover transition group-hover:scale-105"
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
                        <div class="grid grid-cols-1 gap-x-3 gap-y-3 rounded-xl bg-soft p-3 sm:grid-cols-2 xl:grid-cols-[1fr_1.5fr_1fr]">

                            {{-- Destinasi --}}
                            <div>
                                <p class="text-[11px] font-medium text-muted">
                                    Destinasi Terikat
                                </p>
                                <p class="mt-0.5 text-[11px] font-medium leading-4 text-ink">
                                    {{ $laporan->destinasi?->nama ?? '-' }}
                                </p>
                            </div>

                            {{-- Lokasi --}}
                            <div class="w-full min-w-0">
                                <p class="text-[11px] font-medium text-muted">
                                    Lokasi Spesifik
                                </p>
                                <p class="mt-0.5 text-[11px] font-medium leading-4 text-ink">
                                    {{ $laporan->lokasi_spesifik ?? '-' }}
                                </p>
                            </div>

                            {{-- Identitas Pelapor --}}
                            <div>
                                <p class="text-[11px] font-medium text-muted">
                                    Identitas Pelapor
                                </p>
                                <p class="mt-0.5 text-[11px] font-medium leading-4 text-ink">
                                    @ {{ $laporan->pelapor?->username ?? 'pengguna' }}
                                </p>
                            </div>

                            {{-- Waktu Pengiriman --}}
                            <div>
                                <p class="text-[11px] font-medium text-muted">
                                    Waktu Pengiriman
                                </p>
                                <p class="mt-0.5 whitespace-nowrap text-[11px] font-medium leading-4 text-ink">
                                    {{ $laporan->created_at?->timezone('Asia/Makassar')->format('d M Y, H:i') ?? '-' }}
                                    WITA
                                </p>
                            </div>

                            {{-- Pembaruan Terakhir --}}
                            <div>
                                <p class="text-[11px] font-normal text-muted">
                                    Pembaruan Terakhir
                                </p>
                                <p class="mt-0.5 text-[11px] font-semibold leading-5 text-primary">
                                    {{ $riwayatTerakhir?->updated_at?->timezone('Asia/Makassar')->format('d M Y, H:i') ?? '-' }}
                                    @if ($riwayatTerakhir)
                                        WITA
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- Deskripsi laporan --}}
                        <div>
                            <h3 class="mb-1.5 flex items-center gap-2 font-heading text-xs font-bold text-ink">
                                <x-icon name="description" size="18" class="text-primary" />
                                Deskripsi Kerusakan Aduan Wisatawan
                            </h3>

                            <blockquote class="rounded-xl border-l-4 border-primary bg-soft p-2.5 text-xs italic leading-5 text-ink">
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
                            <h2 class="font-heading text-base font-bold text-ink">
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

                            {{-- Garis penghubung antar aktivitas timeline --}}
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
                            @if ($riwayatTindakLanjut->isNotEmpty())
                                <div class="relative min-w-0">

                                    {{-- Titik timeline tindak lanjut --}}
                                    <div class="absolute -left-6 top-2 z-10 flex h-4 w-4 items-center justify-center rounded-full bg-secondary-ink ring-4 ring-white">
                                        <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                    </div>

                                    {{-- Satu kartu untuk seluruh pembaruan tindak lanjut --}}
                                    <div class="min-w-0 rounded-xl bg-soft p-3 sm:p-4">

                                        {{-- Judul kartu dan status --}}
                                        <div class="flex items-start justify-between gap-2">
                                            <p class="min-w-0 flex-1 break-words font-heading text-[11px] font-bold uppercase leading-4 tracking-[0.55px] text-secondary-ink">
                                                ENTRI TINDAK LANJUT #{{ $laporan->id_laporan }}
                                            </p>

                                            <span class="whitespace-nowrap rounded bg-peach px-1.5 py-0.5 text-[9px] font-bold text-secondary-ink">
                                                {{ $sudahSelesai ? 'Selesai' : 'Proses' }}
                                            </span>
                                        </div>

                                        {{-- Daftar pembaruan, masing-masing bisa dibuka sendiri --}}
                                        <div class="mt-3 space-y-4">

                                            @foreach ($riwayatTindakLanjut as $riwayat)
                                                <div data-detail-card data-jenis-detail="tindak_lanjut">

                                                    {{-- Identitas pengelola, waktu, dan tombol komentar --}}
                                                    <div class="flex items-center justify-between gap-2">
                                                        <p class="min-w-0 break-words text-[10px] font-semibold leading-tight text-muted">
                                                            {{ $riwayat->pengelola?->username ?? 'Pengelola' }},
                                                            {{ $riwayat->created_at?->timezone('Asia/Makassar')->format('d M Y, H:i') ?? '-' }} WITA
                                                        </p>

                                                        <button
                                                            type="button"
                                                            aria-label="Lihat komentar"
                                                            title="Lihat komentar dan berikan tanggapan"
                                                            data-buka-komentar-pengelola
                                                            data-riwayat-id="{{ $riwayat->id_riwayat }}"
                                                            data-tahap="#{{ $laporan->id_laporan }} · Tahap: Ditindaklanjuti"
                                                            class="inline-flex h-6 shrink-0 items-center justify-center gap-1 whitespace-nowrap rounded-md bg-mint/50 px-1.5 text-primary shadow-sm transition hover:opacity-80 cursor-pointer"
                                                        >
                                                            <x-icon name="chat" size="13" />

                                                            <span
                                                                data-komentar-jumlah="{{ $riwayat->id_riwayat }}"
                                                                class="{{ $riwayat->komentar->count() > 0 ? '' : 'hidden' }} text-[10px] font-bold"
                                                            >
                                                                {{ $riwayat->komentar->sum(fn ($komentar) => 1 + $komentar->balasan->count()) }}
                                                            </span>

                                                            <span
                                                                data-komentar-label="{{ $riwayat->id_riwayat }}"
                                                                class="{{ $riwayat->komentar->count() > 0 ? 'hidden' : '' }} text-[10px] font-semibold"
                                                            >
                                                                Beri Komentar
                                                            </span>
                                                        </button>
                                                    </div>

                                                    {{-- Baris toggle --}}
                                                    <button
                                                        type="button"
                                                        data-toggle-detail
                                                        aria-expanded="false"
                                                        aria-label="Tampilkan detail"
                                                        title="Tampilkan detail"
                                                        class="mt-2 flex w-full items-center justify-between gap-2 rounded-lg bg-white px-2 py-1 text-left transition hover:bg-soft-strong cursor-pointer"
                                                    >
                                                        <span class="flex min-w-0 items-center gap-2 text-[12px] font-semibold text-secondary-ink">
                                                            <span class="truncate">Tindakan di Lapangan #{{ $loop->iteration }}</span>
                                                        </span>

                                                        <span class="shrink-0 text-muted">
                                                            <span data-toggle-icon-open>
                                                                <x-icon name="expand_more" size="18" />
                                                            </span>
                                                            <span data-toggle-icon-close class="hidden">
                                                                <x-icon name="expand_less" size="18" />
                                                            </span>
                                                        </span>
                                                    </button>

                                                    {{-- Detail yang dapat dibuka dan ditutup --}}
                                                    <div data-detail-content class="hidden">

                                                        {{-- Deskripsi tindak lanjut --}}
                                                        <p class="mt-3 whitespace-pre-line break-words text-sm leading-[18px] text-ink">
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

                                                        {{-- Tombol edit dan hapus --}}
                                                        <div class="mt-4 grid grid-cols-2 gap-2 border-t border-line/50 pt-3">

                                                            <button
                                                                type="button"
                                                                data-toggle-edit="{{ $riwayat->id_riwayat }}"
                                                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-3 py-2 text-center text-[11px] font-bold text-white transition hover:bg-primary-hover cursor-pointer"
                                                            >
                                                                <x-icon name="edit" size="13" class="shrink-0 text-white" />
                                                                <span>Edit</span>
                                                            </button>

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
                                                                    <x-icon name="delete" size="13" class="shrink-0" />
                                                                    <span>Hapus</span>
                                                                </button>
                                                            </form>

                                                        </div>

                                                        {{-- Form edit tindak lanjut --}}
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

                                                                <x-form.textarea
                                                                    name="deskripsi"
                                                                    label="Edit Deskripsi"
                                                                    rows="4"
                                                                    required
                                                                    maxlength="500"
                                                                    :value="$riwayat->deskripsi"
                                                                    placeholder="Jelaskan pembaruan penanganan..."
                                                                />

                                                                <x-form.input
                                                                    name="foto[]"
                                                                    type="file"
                                                                    label="Ganti Foto Bukti (Opsional)"
                                                                    multiple
                                                                    accept="image/jpeg,image/png"
                                                                    hint="JPG atau PNG, maksimal 2 MB per foto. Foto lama akan diganti."
                                                                />

                                                                <div class="flex flex-wrap gap-2">
                                                                    <x-button type="submit" size="xs" icon-left="save" class="cursor-pointer">
                                                                        Simpan Perubahan
                                                                    </x-button>

                                                                    <button
                                                                        type="button"
                                                                        data-toggle-edit="{{ $riwayat->id_riwayat }}"
                                                                        class="rounded-lg px-4 py-2 text-xs font-semibold text-muted hover:bg-soft cursor-pointer"
                                                                    >
                                                                        Batal
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>

                                                    </div>
                                                </div>
                                            @endforeach

                                        </div>
                                    </div>
                                </div>

                            {{-- Tampilan apabila belum ada tindak lanjut --}}
                            @else
                                <div class="relative min-w-0 {{ $riwayatPenyelesaian ? '' : 'opacity-60' }}">

                                    {{-- Titik timeline --}}
                                    <div class="absolute -left-6 top-2 z-10 flex h-4 w-4 items-center justify-center rounded-full {{ $riwayatPenyelesaian ? 'bg-primary' : 'bg-line' }} ring-4 ring-white">
                                        @if ($riwayatPenyelesaian)
                                            <x-icon name="check" size="12" class="text-white" />
                                        @else
                                            <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                        @endif
                                    </div>

                                    {{-- Kartu informasi tindak lanjut --}}
                                    <div class="min-w-0 rounded-xl {{ $riwayatPenyelesaian ? 'bg-soft p-3 sm:p-4' : 'border border-line bg-soft p-3 sm:p-4' }}">

                                        <div class="flex flex-wrap items-start justify-between gap-2">

                                            <div class="min-w-0 flex-1 basis-[140px]">

                                                <p class="min-w-0 break-words font-heading text-[11px] font-bold uppercase leading-4 tracking-[0.55px] {{ $riwayatPenyelesaian ? 'text-secondary-ink' : 'text-muted' }}">
                                                    ENTRI TINDAK LANJUT #{{ $laporan->id_laporan }}
                                                </p>

                                                <button
                                                    type="button"
                                                    disabled
                                                    aria-label="Komentar"
                                                    title="Belum ada riwayat tindak lanjut untuk dikomentari"
                                                    data-komentar-placeholder
                                                    class="mt-2 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-soft-strong text-subtle shadow-sm disabled:cursor-not-allowed"
                                                >
                                                    <x-icon name="chat" size="13" />
                                                </button>

                                            </div>

                                            <div class="flex shrink-0 flex-nowrap items-center gap-1.5">

                                                @if ($riwayatPenyelesaian)
                                                    <span class="whitespace-nowrap rounded bg-mint px-1.5 py-0.5 text-[9px] font-bold text-primary">
                                                        Ditindaklanjuti
                                                    </span>
                                                @else
                                                    <span class="max-w-[60px] text-right text-[9px] font-bold leading-tight text-subtle">
                                                        Tahap Berikutnya
                                                    </span>
                                                @endif

                                            </div>
                                        </div>

                                        <p class="mt-2 break-words text-[13px] leading-[18px] {{ $riwayatPenyelesaian ? 'text-muted' : 'text-subtle' }}">
                                            @if ($riwayatPenyelesaian)
                                                Laporan telah selesai ditangani oleh pengelola.
                                            @else
                                                Belum ada entri tindak lanjut dari pengelola.
                                                Pembaruan penanganan akan muncul di bagian ini.
                                            @endif
                                        </p>

                                    </div>
                                </div>
                            @endif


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

                                    {{-- Judul kartu dan status --}}
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="min-w-0 flex-1 break-words font-heading text-[11px] font-bold uppercase leading-4 tracking-[0.55px] {{ $sudahSelesai ? 'text-ink' : 'text-subtle' }}">
                                            VERIFIKASI AKHIR & PENYELESAIAN #{{ $laporan->id_laporan }}
                                        </p>

                                        @if ($sudahSelesai)
                                            <span class="whitespace-nowrap rounded bg-mint px-1.5 py-0.5 text-[9px] font-bold text-primary">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="max-w-[60px] text-right text-[9px] font-bold leading-tight text-subtle">
                                                Tahap Berikutnya
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Keterangan apabila belum selesai --}}
                                    @if (! $sudahSelesai)
                                        <p class="mt-2 break-words text-[13px] leading-[18px] text-subtle">
                                            Menunggu pelaporan pengerjaan rampung dengan bukti foto hasil perbaikan.
                                        </p>
                                    @endif

                                    @if ($riwayatPenyelesaian)
                                        <div data-detail-card data-jenis-detail="penyelesaian" class="mt-3">

                                            {{-- Identitas pengelola, waktu, dan tombol komentar --}}
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="min-w-0 break-words text-[10px] font-semibold leading-tight text-muted">
                                                    {{ $riwayatPenyelesaian->pengelola?->username ?? 'Pengelola' }},
                                                    {{ $riwayatPenyelesaian->created_at?->timezone('Asia/Makassar')->format('d M Y, H:i') ?? '-' }} WITA
                                                </p>

                                                <button
                                                    type="button"
                                                    aria-label="Lihat komentar"
                                                    title="Lihat komentar dan berikan tanggapan"
                                                    data-buka-komentar-pengelola
                                                    data-riwayat-id="{{ $riwayatPenyelesaian->id_riwayat }}"
                                                    data-tahap="#{{ $laporan->id_laporan }} · Tahap: Penyelesaian"
                                                    class="inline-flex h-6 shrink-0 items-center justify-center gap-1 whitespace-nowrap rounded-md bg-mint/50 px-1.5 text-primary shadow-sm transition hover:opacity-80 cursor-pointer"
                                                >
                                                    <x-icon name="chat" size="13" />

                                                    <span
                                                        data-komentar-jumlah="{{ $riwayatPenyelesaian->id_riwayat }}"
                                                        class="{{ $riwayatPenyelesaian->komentar->count() > 0 ? '' : 'hidden' }} text-[10px] font-bold"
                                                    >
                                                        {{ $riwayatPenyelesaian->komentar->sum(fn ($komentar) => 1 + $komentar->balasan->count()) }}
                                                    </span>

                                                    <span
                                                        data-komentar-label="{{ $riwayatPenyelesaian->id_riwayat }}"
                                                        class="{{ $riwayatPenyelesaian->komentar->count() > 0 ? 'hidden' : '' }} text-[10px] font-semibold"
                                                    >
                                                        Beri Komentar
                                                    </span>
                                                </button>
                                            </div>

                                            {{-- Baris toggle --}}
                                            <button
                                                type="button"
                                                data-toggle-detail
                                                aria-expanded="false"
                                                aria-label="Tampilkan detail"
                                                title="Tampilkan detail"
                                                class="mt-3 flex w-full items-center justify-between gap-2 rounded-lg bg-white px-2 py-1 text-left transition hover:bg-soft-strong cursor-pointer"
                                            >
                                                <span class="flex min-w-0 items-center gap-2 text-[12px] font-semibold text-primary">
                                                    <x-icon name="task_alt" size="16" class="shrink-0" />
                                                    <span class="truncate">Hasil Penyelesaian</span>
                                                </span>

                                                <span class="shrink-0 text-muted center">
                                                    <span data-toggle-icon-open>
                                                        <x-icon name="expand_more" size="18" />
                                                    </span>
                                                    <span data-toggle-icon-close class="hidden">
                                                        <x-icon name="expand_less" size="18" />
                                                    </span>
                                                </span>
                                            </button>

                                            {{-- Detail yang dapat dibuka dan ditutup --}}
                                            <div data-detail-content class="hidden">

                                                {{-- Deskripsi penyelesaian --}}
                                                <p class="mt-3 whitespace-pre-line break-words text-sm leading-[18px] text-ink">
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

                                                {{-- Tombol edit dan hapus --}}
                                                <div class="mt-4 grid grid-cols-2 gap-2 border-t border-line/50 pt-3">

                                                    <button
                                                        type="button"
                                                        data-toggle-edit="{{ $riwayatPenyelesaian->id_riwayat }}"
                                                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-3 py-2 text-center text-[11px] font-bold text-white transition hover:bg-primary-hover cursor-pointer"
                                                    >
                                                        <x-icon name="edit" size="15" class="shrink-0 text-white" />
                                                        <span>Edit</span>
                                                    </button>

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

                                                {{-- Form edit penyelesaian --}}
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

                                                        <x-form.textarea
                                                            name="deskripsi"
                                                            label="Edit Deskripsi Penyelesaian"
                                                            rows="4"
                                                            required
                                                            maxlength="500"
                                                            :value="$riwayatPenyelesaian->deskripsi"
                                                            placeholder="Jelaskan hasil penyelesaian..."
                                                        />

                                                        <x-form.input
                                                            name="foto[]"
                                                            type="file"
                                                            label="Ganti Foto Bukti (Opsional)"
                                                            multiple
                                                            accept="image/jpeg,image/png"
                                                            hint="JPG atau PNG, maksimal 2 MB per foto. Foto lama akan diganti."
                                                        />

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

                                            </div>
                                        </div>
                                    @endif

                                </div>
                            </div>

                        </div>
                    </div>
                </x-card>

            </div>
        </div>


        {{-- =========================================================
             FORM RESPONS PENGELOLA
        ========================================================== --}}
        <div id="form-respons" class="scroll-mt-6">
            <x-card>
                <div class="space-y-4">

                    {{-- Header formulir dan navigasi pilihan formulir --}}
                    <div class="flex flex-col justify-between gap-3 lg:flex-row lg:items-center">

                        {{-- Judul dan deskripsi formulir --}}
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <x-icon name="edit_note" size="20" class="text-primary" />

                                <h2 class="font-heading text-base font-bold text-ink">
                                    Formulir Respons Pengelola
                                </h2>
                            </div>

                            <p class="mt-1 text-xs text-muted">
                                Sampaikan perkembangan penanganan laporan sesuai kondisi destinasi.
                            </p>
                        </div>

                        {{-- Tombol navigasi antara formulir tindak lanjut dan penyelesaian --}}
                        <div class="flex w-full min-w-0 rounded-xl bg-soft p-1 lg:w-auto lg:shrink-0">
                            <button
                                type="button"
                                data-tab-button="tindak_lanjut"
                                class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-primary px-3 py-2.5 text-xs font-semibold text-white transition lg:flex-none cursor-pointer"
                            >
                                <x-icon name="engineering" size="18" />
                                <span>Formulir 1: Tindak Lanjut</span>
                            </button>

                            <button
                                type="button"
                                data-tab-button="penyelesaian"
                                class="flex flex-1 items-center justify-center gap-2 rounded-lg px-3 py-2.5 text-xs font-semibold text-muted transition lg:flex-none cursor-pointer"
                            >
                                <x-icon name="verified" size="18" />
                                <span>Formulir 2: Penyelesaian</span>
                            </button>
                        </div>
                    </div>

                    {{-- Garis pemisah antara header dan isi formulir --}}
                    <div class="border-t border-line"></div>

                    {{-- Ringkasan informasi laporan yang sedang ditangani --}}
                    <div class="grid grid-cols-1 gap-3 rounded-xl bg-soft p-3 sm:grid-cols-3">

                        {{-- Identitas laporan --}}
                        <div>
                            <p class="text-xs font-medium text-muted">
                                Laporan Terkait
                            </p>

                            <p class="mt-0.5 text-xs font-bold text-ink">
                                #{{ $laporan->id_laporan }} - {{ $laporan->judul }}
                            </p>
                        </div>

                        {{-- Kategori kerusakan --}}
                        <div>
                            <p class="text-xs font-medium text-muted">
                                Kategori Kerusakan
                            </p>

                            <p class="mt-0.5 text-xs font-bold text-ink">
                                {{ $laporan->kategoriKerusakan?->nama ?? '-' }}
                            </p>
                        </div>

                        {{-- Lokasi pekerjaan --}}
                        <div>
                            <p class="text-xs font-medium text-muted">
                                Lokasi Target Pekerjaan
                            </p>

                            <p class="mt-0.5 text-xs font-bold text-ink">
                                {{ $laporan->lokasi_spesifik ?? $laporan->destinasi?->nama ?? '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- Header informasi jenis formulir yang sedang ditampilkan --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg bg-soft-strong px-3 py-2.5">
                        <div class="flex items-center gap-2">
                            <x-icon
                                name="construction"
                                size="18"
                                class="text-primary"
                            />

                            <h3
                                data-tab-heading
                                class="text-xs font-bold text-ink"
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
                        class="space-y-4"
                        data-tab-content="tindak_lanjut"
                    >
                        @csrf

                        {{-- Penanda jenis tindakan yang dikirim ke server --}}
                        <input type="hidden" name="jenis_tindakan" value="tindak_lanjut">

                        {{-- Pembagian formulir menjadi dua kolom --}}
                        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

                            {{-- Kolom kiri: jenis tindakan dan deskripsi --}}
                            <div class="space-y-3">

                                {{-- Informasi jenis tindakan yang terkunci otomatis --}}
                                <div>
                                    <div class="mb-1.5 flex items-center justify-between gap-2">
                                        <label class="text-xs font-semibold text-ink">
                                            Jenis Tindakan Respons
                                        </label>

                                        <span class="text-xs font-semibold text-primary">
                                            Terkunci Otomatis
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between rounded-xl bg-soft-strong px-3 py-2.5">
                                        <span class="text-xs font-medium text-ink">
                                            Tindak Lanjut Lapangan
                                        </span>

                                        <x-icon name="lock" size="18" class="text-primary" />
                                    </div>
                                </div>

                                {{-- Input deskripsi tindakan pengerjaan --}}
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

                            {{-- Kolom kanan: upload foto bukti tindak lanjut --}}
                            <div class="space-y-3">

                                {{-- Label dan ketentuan unggah foto --}}
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <label for="foto-tindak-lanjut" class="text-xs font-semibold text-ink">
                                        Unggah Foto Bukti Proses Penanganan
                                        <span class="text-danger">*</span>
                                    </label>

                                    <span class="text-[11px] font-semibold text-muted">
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
                                    class="flex min-h-[165px] w-full cursor-pointer flex-col items-center justify-center rounded-xl bg-soft px-4 py-3 text-center transition hover:bg-soft-strong"
                                >
                                    <span class="mb-2 flex h-14 w-14 items-center justify-center rounded-full bg-soft-strong">
                                        <x-icon name="add_a_photo" size="28" class="text-primary" />
                                    </span>

                                    <span class="font-heading text-sm font-bold text-ink">
                                        Pilih Berkas Foto atau Tarik ke Sini
                                    </span>

                                    <span class="mt-1 text-xs font-medium text-muted">
                                        Format didukung: JPG, PNG dengan metadata lokasi
                                    </span>
                                </label>

                                {{-- Tempat menampilkan daftar foto yang dipilih --}}
                                <div id="daftar-foto-tindak-lanjut" class="space-y-2"></div>

                                {{-- Pesan validasi unggahan foto tindak lanjut --}}
                                @if ($tabAktif === 'tindak_lanjut')
                                    @error('foto')
                                        <p class="text-sm text-danger">{{ $message }}</p>
                                    @enderror

                                    @error('foto.*')
                                        <p class="text-sm text-danger">{{ $message }}</p>
                                    @enderror
                                @endif

                            </div>
                            {{-- Akhir kolom kanan --}}

                        </div>
                        {{-- Akhir grid dua kolom formulir tindak lanjut --}}

                        {{-- Footer formulir tindak lanjut --}}
                        <div class="flex w-full flex-wrap items-center justify-between gap-2 border-t border-line pt-3">
                            <p class="flex items-center gap-2 text-xs font-medium text-muted">
                                <x-icon name="sync" size="17" class="text-primary" />
                                Status laporan otomatis berubah menjadi "Ditindaklanjuti" saat formulir dikirim.
                            </p>

                            {{-- Tombol aksi formulir --}}
                            <div class="flex gap-2">
                                <button
                                    type="reset"
                                    class="rounded-lg bg-soft px-2.5 py-1.5 text-xs font-semibold text-ink transition hover:bg-soft-strong cursor-pointer"
                                >
                                    Batal
                                </button>

                                <x-button
                                    type="submit"
                                    size="sm"
                                    icon-left="send"
                                    class="cursor-pointer text-xs"
                                >
                                    Kirim Tindak Lanjut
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
                        class="hidden space-y-4"
                        data-tab-content="penyelesaian"
                    >
                        @csrf

                        {{-- Penanda jenis tindakan yang dikirim ke server --}}
                        <input type="hidden" name="jenis_tindakan" value="penyelesaian">

                        {{-- Pembagian formulir menjadi dua kolom --}}
                        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">

                            {{-- Kolom kiri: jenis tindakan dan deskripsi --}}
                            <div class="space-y-3">

                                {{-- Informasi jenis tindakan yang terkunci otomatis --}}
                                <div>
                                    <div class="mb-1.5 flex items-center justify-between gap-2">
                                        <label class="text-xs font-semibold text-ink">
                                            Jenis Tindakan Respons
                                        </label>

                                        <span class="text-xs font-semibold text-primary">
                                            Terkunci Otomatis
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between rounded-xl bg-soft-strong px-3 py-2.5">
                                        <span class="text-xs font-medium text-ink">
                                            Penyelesaian Kerusakan
                                        </span>

                                        <x-icon name="lock" size="18" class="text-primary" />
                                    </div>
                                </div>

                                {{-- Input deskripsi hasil penyelesaian --}}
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

                            {{-- Kolom kanan: upload foto bukti penyelesaian --}}
                            <div class="space-y-3">

                                {{-- Label dan ketentuan unggah foto --}}
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <label for="foto-penyelesaian" class="text-xs font-semibold text-ink">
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
                                    class="relative flex min-h-[165px] w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-xl bg-soft px-4 py-3 text-center transition hover:bg-soft-strong"
                                >
                                    {{-- Tampilan awal sebelum foto dipilih --}}
                                    <div id="placeholder-foto-penyelesaian" class="flex flex-col items-center">
                                        <span class="mb-2 flex h-14 w-14 items-center justify-center rounded-full bg-soft-strong">
                                            <x-icon name="add_a_photo" size="28" class="text-primary" />
                                        </span>

                                        <span class="font-heading text-sm font-bold text-ink">
                                            Pilih Berkas Foto atau Tarik ke Sini
                                        </span>

                                        <span class="mt-1 text-xs font-medium text-muted">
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

                                {{-- Pesan validasi unggahan foto penyelesaian --}}
                                @if ($tabAktif === 'penyelesaian')
                                    @error('foto')
                                        <p class="text-sm text-danger">{{ $message }}</p>
                                    @enderror

                                    @error('foto.*')
                                        <p class="text-sm text-danger">{{ $message }}</p>
                                    @enderror
                                @endif

                            </div>
                            {{-- Akhir kolom kanan --}}

                        </div>
                        {{-- Akhir grid dua kolom formulir penyelesaian --}}

                        {{-- Footer formulir penyelesaian --}}
                        <div class="flex w-full flex-wrap items-center justify-between gap-2 border-t border-line pt-3">
                            <p class="flex items-center gap-2 text-xs font-medium text-muted">
                                <x-icon name="sync" size="17" class="text-primary" />
                                Status laporan otomatis berubah menjadi "Selesai" saat formulir dikirim.
                            </p>

                            {{-- Tombol aksi formulir --}}
                            <div class="flex gap-2">
                                <button
                                    type="reset"
                                    class="rounded-lg bg-soft px-2.5 py-1.5 text-xs font-semibold text-ink transition hover:bg-soft-strong cursor-pointer"
                                >
                                    Batal
                                </button>

                                <x-button
                                    type="submit"
                                    size="sm"
                                    icon-left="send"
                                    class="cursor-pointer text-xs"
                                >
                                    Kirim Penyelesaian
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

            // Pisahkan nilai deskripsi berdasarkan jenis formulir yang aktif.
            const deskripsiTindakLanjut = document.querySelector(
                '#tab-tindak_lanjut [name="deskripsi"]'
            );

            const deskripsiPenyelesaian = document.querySelector(
                '#tab-penyelesaian [name="deskripsi"]'
            );

            if (@json($tabAktif) === 'tindak_lanjut') {
                deskripsiPenyelesaian.value = '';
            } else {
                deskripsiTindakLanjut.value = '';
            }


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
            // TOGGLE DETAIL TINDAK LANJUT DAN PENYELESAIAN
            // =========================================

            document.querySelectorAll('[data-toggle-detail]').forEach(function (tombol) {
                tombol.addEventListener('click', function () {
                    const kartu = this.closest('[data-detail-card]');

                    if (!kartu) {
                        return;
                    }

                    const daftarDetail = kartu.querySelectorAll('[data-detail-content]');
                    const daftarRingkasan = kartu.querySelectorAll('[data-detail-summary]');
                    const ikonBuka = this.querySelector('[data-toggle-icon-open]');
                    const ikonTutup = this.querySelector('[data-toggle-icon-close]');

                    if (daftarDetail.length === 0 || !ikonBuka || !ikonTutup) {
                        return;
                    }

                    const sedangTerbuka = !daftarDetail[0].classList.contains('hidden');

                    daftarDetail.forEach(function (detail) {
                        detail.classList.toggle('hidden', sedangTerbuka);
                    });

                    daftarRingkasan.forEach(function (ringkasan) {
                        ringkasan.classList.toggle('hidden', sedangTerbuka);
                    });

                    ikonBuka.classList.toggle('hidden', !sedangTerbuka);
                    ikonTutup.classList.toggle('hidden', sedangTerbuka);

                    this.setAttribute('aria-expanded', String(!sedangTerbuka));
                    this.setAttribute(
                        'aria-label',
                        sedangTerbuka ? 'Tampilkan detail' : 'Sembunyikan detail'
                    );
                    this.setAttribute(
                        'title',
                        sedangTerbuka ? 'Tampilkan detail' : 'Sembunyikan detail'
                    );
                });
            });


            // =========================================
            // BUKA DETAIL OTOMATIS SETELAH FORMULIR DIKIRIM
            // =========================================

            // Simpan jenis formulir yang dikirim (tindak_lanjut atau penyelesaian).
            document.querySelectorAll('[data-tab-content]').forEach(function (form) {
                form.addEventListener('submit', function () {
                    try {
                        sessionStorage.setItem('buka-detail-jenis', this.dataset.tabContent);
                    } catch (error) {}
                });
            });

            // Setelah halaman dimuat ulang, buka kartu sesuai jenis formulir.
            (function () {
                let jenis = null;

                try {
                    jenis = sessionStorage.getItem('buka-detail-jenis');
                    sessionStorage.removeItem('buka-detail-jenis');
                } catch (error) {}

                // Jangan buka jika tidak ada penanda atau pengiriman gagal validasi.
                if (!jenis || @json($errors->any())) {
                    return;
                }

                // Untuk tindak lanjut, ambil entri terbaru (kartu paling akhir).
                const kartu = Array.from(
                    document.querySelectorAll('[data-detail-card][data-jenis-detail="' + jenis + '"]')
                ).pop();

                const tombol = kartu?.querySelector('[data-toggle-detail]');

                if (tombol && tombol.getAttribute('aria-expanded') !== 'true') {
                    tombol.click();
                }
            })();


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
        });
    </script>

    @include('pengelola.laporan.partials.modal-komentar-pengelola')
</x-layouts.pengelola>
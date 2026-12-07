<x-layouts.pengelola title="Dashboard">

 {{-- Header dashboard dan sapaan pengelola --}}
    <x-page-header
    :title="'Selamat datang kembali, ' . $pengelola->username . '!'"
    :description="'Berikut ringkasan pemantauan dan status laporan kerusakan fasilitas di Kawasan Wisata ' . ($pengelola->destinasi?->nama ?? 'destinasi Anda') . '.'"
    class="mb-4 rounded-xl bg-gradient-to-r from-[#dee8ff] via-[#e7eeff] to-white p-3 shadow-sm sm:mb-4 sm:p-4 lg:mb-5 lg:p-5"
/>

    <div class="space-y-4">

        {{-- Empat kartu ringkasan laporan --}}
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Kartu Total Laporan Masuk --}}
            <div class="rounded-xl bg-white p-4 shadow-md">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-muted">
                            Total Laporan Masuk
                        </p>
                        <p class="mt-2 text-2xl font-bold text-ink">
                            {{ $totalLaporan }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-soft-strong">
                        <img
                            src="{{ asset('images/Icon-file.svg') }}"
                            alt=""
                            class="h-5 w-5"
                        >
                    </div>
                </div>
            </div>

            {{-- Kartu Belum Dilihat --}}
            <div class="rounded-xl bg-white p-4 shadow-md border-2 border-danger-soft">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-danger">
                            Belum Dilihat
                        </p>
                        <p class="mt-2 text-2xl font-bold text-danger">
                            {{ $belumDilihat }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-danger-soft">
                        <img
                            src="{{ asset('images/Icon-blm-diliat.svg') }}"
                            alt=""
                            class="h-5 w-5 "
                        >
                    </div>
                </div>
            </div>

            {{-- Kartu Ditindaklanjuti --}}
            <div class="rounded-xl bg-white p-4 shadow-md">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-secondary-ink">
                            Sedang Ditindaklanjuti
                        </p>
                        <p class="mt-2 text-2xl font-bold text-secondary-ink">
                            {{ $ditindaklanjuti }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-peach">
                        <img
                            src="{{ asset('images/icon-tools.svg') }}"
                            alt=""
                            class="h-5 w-5"
                        >
                    </div>
                </div>
            </div>

            {{-- Kartu Selesai Ditangani --}}
            <div class="rounded-xl bg-white p-4 shadow-md border-2 border-mint/50">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-semibold text-primary">
                            Selesai Ditangani
                        </p>
                        <p class="mt-2 text-2xl font-bold text-primary">
                            {{ $selesai }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-mint/50">
                        <img
                            src="{{ asset('images/icon-selesai-ditangani.svg') }}"
                            alt=""
                            class="h-5 w-5"
                        >
                    </div>
                </div>
            </div>

        </div>

        {{-- Visualisasi status dan distribusi kategori --}}
        <div class="grid grid-cols-1 gap-3 xl:grid-cols-12 xl:gap-4">

            {{-- Visualisasi respon dan status laporan --}}
            <div class="xl:col-span-7">
                <x-card padding="md">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="font-heading text-base font-bold text-ink">
                                Visualisasi Respon & Status Laporan
                            </h3>
                        </div>
                        <span class="rounded-lg bg-soft px-3 py-1 text-xs font-semibold text-muted">
                            {{ $totalLaporan }} Total Insiden
                        </span>
                    </div>

                    <div class="mt-3 flex w-full items-center justify-between gap-3">
                    {{-- Teks sebelah kiri --}}
                    <p class="text-[11px] leading-[14px] font-bold text-muted">
                        Tingkat Penyelesaian Keseluruhan
                    </p>

                    {{-- Teks sebelah kanan --}}
                    <p class="text-right text-[11px] leading-[14px] font-bold text-primary">
                        {{ number_format($persentaseSelesai) }}% Selesai Ditangani
                    </p>
                    </div>

                    {{-- Bar komposisi status laporan --}}
                    <div class="mt-2 flex h-3 w-full overflow-hidden rounded-full bg-soft">
                        @if ($totalLaporan > 0)
                             <div
                                class="h-full bg-danger/90"
                                style="width: {{ $persentaseBelumDilihat }}%"
                                title="Belum dilihat"
                            ></div>
                            <div
                                class="h-full bg-admin/50"
                                style="width: {{ $persentaseDilihat }}%"
                                title="Dilihat"
                            ></div>
                            <div
                                class="h-full bg-secondary/90"
                                style="width: {{ $persentaseDitindaklanjuti }}%"
                                title="Ditindaklanjuti"
                            ></div>
                            <div
                                class="h-full bg-primary/90"
                                style="width: {{ $persentaseSelesai }}%"
                                title="Selesai"
                            ></div>
                        @endif
                    </div>

                    {{-- Keterangan warna grafik --}}
                    <div class="mt-2 flex w-full items-start justify-center gap-1 pt-1">

                        {{-- Belum Dilihat --}}
                        <div class="flex min-w-0 flex-1 items-center justify-center gap-2">
                            <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-danger/90"></span>
                            <p class="text-center text-[11px] leading-[14px] font-semibold text-ink whitespace-nowrap">
                                {{ $belumDilihat }} Belum Dilihat 
                            </p>
                        </div>

                        {{-- Dilihat --}}
                        <div class="flex min-w-0 flex-1 items-center justify-center gap-2">
                            <span class="h-2.5 w-2.5 shrink-0 rounded-full 	bg-admin/50"></span>
                            <p class="text-center text-[10px] leading-3 font-semibold text-ink whitespace-nowrap">
                                {{ $dilihat }} Dilihat 
                            </p>
                        </div>

                        {{-- Ditindaklanjuti --}}
                        <div class="flex min-w-0 flex-1 items-center justify-center gap-2">
                            <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-secondary/90"></span>
                            <p class="text-center text-[10px] leading-3 font-semibold text-ink whitespace-nowrap">
                                {{ $ditindaklanjuti }} Ditindaklanjuti 
                            </p>
                        </div>

                        {{-- Selesai --}}
                        <div class="flex min-w-0 flex-1 items-center justify-center gap-2">
                            <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-primary/90"></span>
                            <p class="text-center text-[10px] leading-3 font-semibold text-ink whitespace-nowrap">
                                {{ $selesai }} Selesai 
                            </p>
                        </div>

                    </div>
                </x-card>
            </div>

            {{-- Distribusi kategori kerusakan --}}
            <div class="xl:col-span-5">
                <x-card padding="md">
                    {{-- Judul panel --}}
                    <div class="flex items-center justify-between pb-2">
                        <div class="flex flex-col gap-1">
                            <h3 class="font-heading text-[11px] leading-[14px] font-bold tracking-[0.55px] text-primary uppercase">
                                Distribusi Infrastruktur
                            </h3>

                            <p class="font-heading text-sm leading-5 font-bold text-ink">
                                Kategori Kerusakan Teratas
                            </p>
                        </div>

                        <img src="{{ asset('images/Icon-sttistik.svg') }}" alt=""
                            class="h-3.5 w-3.5"/>
                    </div>

                {{-- Daftar kategori --}}
                @php
                    $paletWarna = [
                        // 1. Hijau
                        [
                            'bar' => 'bg-primary/80',
                            'badge' => 'bg-mint',
                            'text' => 'text-primary',
                        ],

                        // 2. Oranye
                        [
                            'bar' => 'bg-secondary/90',
                            'badge' => 'bg-peach',
                            'text' => 'text-secondary-ink',
                        ],

                        // 3. Merah
                        [
                            'bar' => 'bg-danger/80',
                            'badge' => 'bg-danger-soft',
                            'text' => 'text-danger',
                        ],

                        // 4. Biru gelap
                        [
                            'bar' => 'bg-admin/80',
                            'badge' => 'bg-soft-blue',
                            'text' => 'text-admin',
                        ],

                        // 5. Hijau tua
                        [
                            'bar' => 'bg-primary-soft/80',
                            'badge' => 'bg-primary-soft/10',
                            'text' => 'text-primary-soft',
                        ],

                        // 6. Abu-abu kehijauan
                        [
                            'bar' => 'bg-muted/80',
                            'badge' => 'bg-line/30',
                            'text' => 'text-muted',
                        ],

                        // 7. Abu-abu
                        [
                            'bar' => 'bg-subtle/80',
                            'badge' => 'bg-subtle/10',
                            'text' => 'text-subtle',
                        ],

                        // 8. Biru keabu-abuan
                        [
                            'bar' => 'bg-ink/80',
                            'badge' => 'bg-soft-strong',
                            'text' => 'text-ink',
                        ],
                    ];
                @endphp
                <div class="flex flex-col gap-2">
                @forelse ($kategoriTeratas as $kategori)
                   @php
                    $warna = $paletWarna[($kategori->getKey() - 1) % count($paletWarna)];

                    $warnaKategori = $warna['bar'];
                    $warnaTeks = $warna['text'];

                    @endphp
                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <x-icon
                                    :name="$kategori->icon()"
                                    class="h-4 w-4 {{ $warnaTeks }}"
                                />

                                <p class="text-xs font-medium text-ink">
                                    {{ $kategori->nama }}
                                </p>
                            </div>

                            <span class="text-xs font-semibold {{ $warnaTeks }}">
                                {{ $kategori->laporan_count }}
                            </span>
                        </div>

                        <div class="h-2 overflow-hidden rounded-full bg-soft">
                            <div
                                class="h-full rounded-full {{ $warnaKategori }}"
                                style="width: {{ $jumlahKategoriTerbesar > 0 ? ($kategori->laporan_count / $jumlahKategoriTerbesar) * 100 : 0 }}%"
                            ></div>
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-muted">
                        Belum ada data kategori kerusakan.
                    </p>
                @endforelse
            </div>
            @if (method_exists($kategoriTeratas, 'links') && $kategoriTeratas->lastPage() > 1)
                <div class="mt-3 flex items-center justify-end gap-0.5">

                    {{-- Halaman sebelumnya --}}
                    @if ($kategoriTeratas->onFirstPage())
                        <span class="flex h-7 w-7 items-center justify-center text-xs text-subtle/50">
                            ←
                        </span>
                    @else
                        <a
                            href="{{ $kategoriTeratas->previousPageUrl() }}"
                            class="flex h-7 w-7 items-center justify-center text-xs text-subtle transition hover:text-primary"
                            aria-label="Halaman sebelumnya"
                        >
                            ←
                        </a>
                    @endif

                    {{-- Nomor halaman --}}
                    @for ($halaman = 1; $halaman <= $kategoriTeratas->lastPage(); $halaman++)
                        @if ($halaman === $kategoriTeratas->currentPage())
                            <span
                                class="flex h-7 w-7 items-center justify-center rounded-lg bg-primary text-[11px] font-semibold text-white"
                                aria-current="page"
                            >
                                {{ $halaman }}
                            </span>
                        @else
                            <a
                                href="{{ $kategoriTeratas->url($halaman) }}"
                                class="flex h-7 w-7 items-center justify-center rounded-lg text-[11px] font-semibold text-ink transition hover:bg-soft"
                            >
                                {{ $halaman }}
                            </a>
                        @endif
                    @endfor

                    {{-- Halaman berikutnya --}}
                    @if ($kategoriTeratas->hasMorePages())
                        <a
                            href="{{ $kategoriTeratas->nextPageUrl() }}"
                            class="flex h-7 w-7 items-center justify-center text-xs text-ink transition hover:text-primary"
                            aria-label="Halaman berikutnya"
                        >
                            →
                        </a>
                    @else
                        <span class="flex h-7 w-7 items-center justify-center text-xs text-subtle/50">
                            →
                        </span>
                    @endif

                </div>
            @endif
            </x-card>
        </div>
    </div>

        
{{-- Daftar laporan terbaru yang perlu ditangani --}}
    <x-card padding="md">
        {{-- Header panel --}}
        <div id="laporan-terbaru" class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
            <div>
                <h3 class="font-heading text-base font-bold text-ink">
                    Laporan Terbaru yang Perlu Ditangani
                </h3>
                <p class="mt-1 text-xs text-muted">
                    Menampilkan 5 laporan terbaru yang masuk ke destinasi {{ $pengelola->destinasi?->nama ?? 'Anda' }}.
                </p>
            </div>

            {{-- Tombol lihat semua --}}
            <a
            href="{{ route('pengelola.laporan.index', ['filter' => 'semua']) }}"
            class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-primary px-3 py-1.5 text-xs font-semibold text-white hover:bg-primary-hover"
            >
            Lihat Semua
            <x-icon name="arrow_forward" />
            </a>
        </div>

        
        {{-- Filter pencarian, status, dan pengurutan --}}
        <form
            id="filter-laporan"
            action="{{ route('pengelola.dashboard') }}#laporan-terbaru"
            method="GET"
            class="mt-3 flex flex-col gap-2 xl:flex-row xl:items-center xl:justify-between"
        >
            {{-- Pencarian judul atau ID laporan --}}
            <div class="relative w-full sm:max-w-[360px]">
                <x-icon
                    name="search"
                    class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted"
                />

                <input
                    id="search-laporan"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul atau ID laporan (#16)..."
                    class="w-full rounded-xl border border-transparent bg-[#F0F3FF] py-1.5 pl-9 pr-3 text-xs text-ink placeholder:text-muted focus:border-primary/90 focus:outline-none focus:ring-1 focus:ring-primary/90"
                />
            </div>

            {{-- Dropdown filter --}}
            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">

                {{-- Filter status --}}
                <div class="relative min-w-[155px]">
                    <select
                        name="status"
                        onchange="this.form.submit()"
                        class="w-full appearance-none rounded-xl border border-transparent bg-[#F0F3FF] px-2.5 py-1.5 pr-8 text-xs font-medium text-ink focus:border-primary/90 focus:outline-none focus:ring-1 focus:ring-primary/90"
                    >
                        <option value="">Semua Status</option>
                        <option value="belum_dilihat" @selected(request('status') === 'belum_dilihat')>
                            Belum Dilihat
                        </option>
                        <option value="dilihat" @selected(request('status') === 'dilihat')>
                            Dilihat
                        </option>
                        <option value="ditindaklanjuti" @selected(request('status') === 'ditindaklanjuti')>
                            Ditindaklanjuti
                        </option>
                        <option value="selesai" @selected(request('status') === 'selesai')>
                            Selesai
                        </option>
                    </select>

                    <x-icon
                        name="keyboard_arrow_down"
                        class="pointer-events-none absolute right-2 top-1/2 h-4 w-4 -translate-y-1/2 text-muted"
                    />
                </div>

                {{-- Pengurutan laporan --}}
                <div class="relative min-w-[115px]">
                    <select
                        name="sort"
                        onchange="this.form.submit()"
                        class="w-full appearance-none rounded-xl border border-transparent bg-[#F0F3FF] px-3 py-1.5 pr-9 text-xs font-medium text-ink focus:border-primary/90 focus:outline-none focus:ring-1 focus:ring-primary/90"
                    >
                        <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>
                            Terbaru
                        </option>
                        <option value="terlama" @selected(request('sort') === 'terlama')>
                            Terlama
                        </option>
                    </select>

                    <x-icon
                        name="sort"
                        class="pointer-events-none absolute right-2 top-1/2 h-4 w-4 -translate-y-1/2 text-muted"
                    />
                </div>

            </div>
        </form>

        {{-- Tabel laporan --}}
        <div class="mt-3 w-full overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left xl:min-w-[1100px]">
                <thead>
                    <tr class="border-b border-line bg-soft/50 text-[11px] uppercase tracking-wide text-ink">
                        <th class="px-2 py-1.5  font-bold">Bukti / ID</th>
                        <th class="px-2 py-1.5  font-bold">Judul Laporan & Lokasi</th>
                        <th class="px-2 py-1.5  font-bold">Kategori Kerusakan</th>
                        <th class="px-2 py-1.5  font-bold">Waktu Masuk</th>
                        <th class="px-2 py-1.5  font-bold">Status Lapor</th>
                        <th class="px-2 py-1.5  font-bold">Pelapor</th>
                        <th class="px-2 py-1.5  text-right font-bold">Aksi Tindak Lanjut</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-line">
                    @forelse ($laporanTerbaru as $item)
                        @php
                             $warnaKategoriTabel = $item->kategoriKerusakan
                            ? $paletWarna[($item->kategoriKerusakan->getKey() - 1) % count($paletWarna)]
                            : ['badge' => 'bg-soft', 'text' => 'text-muted'];
                            $statusTampilan = match ($item->status) {
                                'belum_dilihat' => [
                                    'label' => 'Belum Dilihat',
                                    'class' => 'bg-danger-soft text-danger',
                                    'dot' => 'bg-danger',
                                ],
                                'dilihat' => [
                                    'label' => 'Dilihat',
                                    'class' => 'bg-admin/20 
                                    text-muted',
                                    'dot' => 'bg-muted',
                                ],
                                'ditindaklanjuti' => [
                                    'label' => 'Ditindaklanjuti',
                                    'class' => 'bg-secondary/20 text-secondary-ink',
                                    'dot' => 'bg-secondary-ink',
                                ],
                                'selesai' => [
                                    'label' => 'Selesai',
                                    'class' => 'bg-mint text-primary',
                                    'dot' => 'bg-primary',
                                ],
                                default => [
                                    'label' => 'Tidak diketahui',
                                    'class' => 'bg-soft text-muted',
                                    'dot' => 'bg-muted',
                                ],
                            };

                            $waktuMasuk = $item->created_at
                                ? $item->created_at->copy()->timezone('Asia/Makassar')
                                : null;
                        @endphp

                        <tr class="text-xs transition-colors hover:bg-soft/30">
                            
                            {{-- ID laporan dan bukti foto --}}
                            <td class="whitespace-nowrap px-2 py-2">
                                @php
                                    $fotoUtama = $item->foto->first();
                                @endphp

                                <div class="flex items-center gap-3">
                                    {{-- ID laporan di sebelah kiri --}}
                                    <span class="font-semibold text-subtle">
                                        #{{ $item->id_laporan }}
                                    </span>

                                        {{-- Bukti foto di sebelah kanan --}}
                                        @if ($fotoUtama)
                                            <img
                                                src="{{ $fotoUtama->url }}"
                                                alt="Bukti foto laporan {{ $item->id_laporan }}"
                                                class="h-10 w-10 shrink-0 rounded-lg border border-line object-cover"
                                                loading="lazy"
                                            />
                                        @else
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-soft">
                                                <x-icon name="image" class="h-4 w-4 text-muted" />
                                            </div>
                                        @endif
                                </div>
                            </td>


                            {{-- Judul dan lokasi --}}
                            <td class="min-w-[220px] px-2 py-2">
                                <p class="font-semibold text-ink">
                                    {{ $item->judul }}
                                </p>
                                <p class="mt-1 text-xs text-muted">
                                    {{ $item->lokasi_spesifik ?: 'Lokasi tidak dicantumkan' }}
                                </p>
                            </td>

                            {{-- Kategori kerusakan --}}
                            <td class="w-[180px] max-w-[155px] px-2 py-2">
                                <span class="inline-flex max-w-full items-center gap-1 rounded-lg px-2 py-1 text-xs font-semibold {{ $warnaKategoriTabel['badge'] }} {{ $warnaKategoriTabel['text'] }}">
                                    <x-icon
                                        :name="$item->kategoriKerusakan?->icon() ?? 'construction'"
                                        class="h-4 w-4"
                                    />
                                    {{ $item->kategoriKerusakan?->nama ?? 'Tidak diketahui' }}
                                </span>
                            </td>

                            {{-- Waktu masuk --}}
                            <td class="whitespace-nowrap px-2 py-2">
                                @if ($waktuMasuk)
                                    <p class="text-xs font-semibold text-ink">
                                        {{ $waktuMasuk->format('d M Y') }}
                                    </p>
                                    <p class="mt-1 text-xs text-muted">
                                        {{ $waktuMasuk->format('H:i') }} WITA
                                    </p>
                                    <p class="mt-1 text-[11px] font-medium text-primary">
                                        {{ $waktuMasuk->locale('id')->diffForHumans() }}
                                    </p>
                                @else
                                    <span class="text-xs text-muted">-</span>
                                @endif
                            </td>

                            {{-- Status laporan --}}
                            <td class="whitespace-nowrap px-2 py-2">
                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2 py-1 text-xs font-semibold {{ $statusTampilan['class'] }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $statusTampilan['dot'] }}"></span>
                                {{ $statusTampilan['label'] }}
                            </span>
                            </td>

                            {{-- Pelapor --}}
                            <td class="whitespace-nowrap px-2 py-2">
                                <div class="flex items-center gap-2">
                                    {{-- Foto profil sementara menggunakan inisial --}}
                                    <div class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-soft-strong text-[11px] font-bold text-muted">
                                        {{ strtoupper(substr($item->pelapor?->username ?? 'P', 0, 1)) }}
                                    </div>

                                    <span class="text-xs font-semibold text-ink">
                                        @if ($item ->pelapor?->username)
                                            {{ '@' . $item->pelapor->username }}
                                        @else
                                            Pengguna tidak diketahui
                                        @endif
                                    </span>
                                </div>
                            </td>

                            {{-- Aksi tindak lanjut --}}
                            <td class="w-[155px] max-w-[155px] px-2 py-2">
                                <div class="flex justify-end">
                                   <a
                                        href="{{ route('pengelola.laporan.show', $item->id_laporan) }}"
                                        class="inline-flex items-center justify-start gap-1 rounded-lg bg-soft px-2 py-1.5 text-[11px] font-semibold leading-tight text-muted transition hover:bg-muted/10">
                                        <span class="w-[88px] text-left">
                                            Lihat Detail &amp;<br>
                                            Tangani
                                        </span>

                                        <x-icon name="arrow_forward" class="h-4 w-4 shrink-0" />
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-10 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <x-icon name="inbox" class="h-8 w-8 text-subtle" />
                                    <p class="text-sm font-semibold text-ink">
                                        Belum ada laporan yang perlu ditangani.
                                    </p>
                                    <p class="text-xs text-muted">
                                        Laporan terbaru akan muncul di bagian ini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>


    </div>
</x-layouts.pengelola>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('filter-laporan');
        const search = document.getElementById('search-laporan');

        if (!form || !search) return;

        let timeout = null;

        search.addEventListener('input', function () {
            clearTimeout(timeout);

            const keyword = search.value.trim();

            // Jangan reload jika baru mengetik 1 karakter
            if (keyword.length === 1) return;

            // Reload setelah pengguna berhenti mengetik 1,5 detik
            timeout = setTimeout(function () {
                form.requestSubmit();
            }, 1500);
        });
    });
</script>
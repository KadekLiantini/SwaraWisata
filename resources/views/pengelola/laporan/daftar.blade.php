<x-layouts.pengelola title="Daftar Pelaporan">
    <div class="space-y-6">

        {{-- Header halaman --}}
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-bold text-ink">
                    Daftar Laporan Kerusakan Destinasi
                </h1>
                <p class="mt-1.5 text-sm text-muted">
                    Kelola dan tindak lanjuti seluruh aduan fasilitas wisatawan yang masuk ke Kawasan Destinasi.
                </p>
            </div>

            <a href="{{ route('pengelola.info') }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-none bg-soft-strong px-3.5 py-2 text-sm font-semibold text-ink transition-colors duration-200 hover:bg-soft-blue sm:w-auto">
                <img src="{{ asset('images/icon-buku.svg') }}" alt="" aria-hidden="true" class="h-4 w-4">
                Panduan Penanganan
            </a>
        </div>
        
        {{-- Kartu ringkasan laporan --}}
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 2xl:grid-cols-4">

            {{-- Belum Dilihat --}}
            <div class="rounded-xl bg-white p-4 shadow-md border-2 border-danger-soft/70">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-danger font-semibold">Belum Dilihat</p>
                        <p class="mt-2 text-2xl font-bold text-danger">
                            {{ $perluDitinjau }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-danger-soft">
                        <img src="{{ asset('images/icon-lonceng.svg') }}"
                            alt=""
                            class="h-5 w-5">
                    </div>
                </div>
            </div>

            {{-- Dilihat --}}
            <div class="rounded-xl bg-white p-4 shadow-md">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-muted font-semibold">Dilihat</p>
                        <p class="mt-2 text-2xl font-bold text-ink">
                            {{ $dalamPeninjauan }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-soft-strong">
                        <img src="{{ asset('images/icon-mata.svg') }}"
                            alt=""
                            class="h-5 w-5">
                    </div>
                </div>
            </div>

            {{-- Ditindaklanjuti --}}
            <div class="rounded-xl bg-white p-4 shadow-md">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-secondary-ink font-semibold">Ditindaklanjuti</p>
                        <p class="mt-2 text-2xl font-bold text-secondary-ink">
                            {{ $sedangDiperbaiki }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-peach">
                        <img src="{{ asset('images/icon-tools.svg') }}"
                            alt=""
                            class="h-5 w-5">
                    </div>
                </div>
            </div>

            {{-- Selesai --}}
            <div class="rounded-xl bg-white p-4 shadow-md border-2 border-mint/60">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm text-primary font-semibold">Selesai</p>
                        <p class="mt-2 text-2xl font-bold text-primary">
                            {{ $selesaiDiverifikasi }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-mint/50">
                        <img src="{{ asset('images/icon-selesai-ditangani.svg') }}"
                            alt=""
                            class="h-5 w-5">
                    </div>
                </div>
            </div>

        </div>

        
{{-- Daftar laporan --}}
<x-card padding="md">

    {{-- Header tabel --}}
    <div class="flex flex-col justify-between gap-2 lg:flex-row lg:items-start">
        <div>
            <h2 class="font-heading text-base font-bold text-ink">
                Seluruh Laporan
            </h2>
            <p class="mt-1 text-xs text-muted">
                Cari dan kelola laporan kerusakan fasilitas destinasi.
            </p>
        </div>
    </div>

    {{-- Form pencarian dan filter --}}
    <form
        id="filter-laporan"
        action="{{ route('pengelola.laporan.index') }}"
        method="GET"
        class="mt-3 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">

        {{-- Pencarian judul, ID, atau pelapor --}}
        <div class="relative w-full sm:max-w-[360px]">
            <x-icon
                name="search"
                class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted"
            />

            <input
                id="search-laporan"
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari judul, ID, atau pelapor..."
                class="w-full rounded-xl border border-transparent bg-soft py-1.5 pl-9 pr-3 text-xs text-ink placeholder:text-muted focus:border-primary/90 focus:outline-none focus:ring-1 focus:ring-primary/90"
            />
        </div>

        {{-- Dropdown filter --}}
        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">

            {{-- Filter status --}}
            <div class="relative min-w-0 w-full sm:w-auto sm:min-w-[155px]">
                <select
                   name="status"
                    onchange="this.form.requestSubmit()"
                    class="w-full appearance-none rounded-xl border border-transparent bg-[#F0F3FF] px-2.5 py-1.5 pr-8 text-xs font-medium text-ink focus:border-primary/90 focus:outline-none focus:ring-1 focus:ring-primary/90"
                >
                    <option value="">Semua Status</option>
                    <option value="belum_dilihat" @selected($status === 'belum_dilihat')>
                        Belum Dilihat
                    </option>
                    <option value="dilihat" @selected($status === 'dilihat')>
                        Dilihat
                    </option>
                    <option value="ditindaklanjuti" @selected($status === 'ditindaklanjuti')>
                        Ditindaklanjuti
                    </option>
                    <option value="selesai" @selected($status === 'selesai')>
                        Selesai
                    </option>
                </select>

                <x-icon
                    name="keyboard_arrow_down"
                    class="pointer-events-none absolute right-2 top-1/2 h-4 w-4 -translate-y-1/2 text-muted"
                />
            </div>

            {{-- Filter kategori --}}
            <div class="relative min-w-0 w-full sm:w-auto sm:min-w-[155px]">
                <select
                    name="kategori"
                    onchange="this.form.requestSubmit()"
                    class="w-full appearance-none rounded-xl border border-transparent bg-soft px-3 py-1.5 pr-9 text-xs font-medium text-ink focus:border-primary/90 focus:outline-none focus:ring-1 focus:ring-primary/90"
                >
                    <option value="">Semua Kategori</option>

                    @foreach ($daftarKategori as $itemKategori)
                        <option
                            value="{{ $itemKategori->id_kategori_kerusakan }}"
                            @selected((string) $kategori === (string) $itemKategori->id_kategori_kerusakan)
                        >
                            {{ $itemKategori->nama }}
                        </option>
                    @endforeach
                </select>

                <x-icon
                    name="keyboard_arrow_down"
                    class="pointer-events-none absolute right-2 top-1/2 h-4 w-4 -translate-y-1/2 text-muted"
                />
            </div>

            {{-- Pengurutan --}}
            <div class="relative min-w-0 w-full sm:w-auto sm:min-w-[115px]">
                <select
                    name="sort"
                    onchange="this.form.requestSubmit()"
                    class="w-full appearance-none rounded-xl border border-transparent bg-soft px-3 py-1.5 pr-9 text-xs font-medium text-ink focus:border-primary/90 focus:outline-none focus:ring-1 focus:ring-primary/90"
                >
                    <option value="terbaru" @selected($sort === 'terbaru')>
                        Terbaru
                    </option>
                    <option value="terlama" @selected($sort === 'terlama')>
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
    {{-- Palet warna kategori kerusakan --}}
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

    {{-- Tabel laporan --}}
    <div class="mt-3 w-full overflow-x-auto">
        <table class="w-full min-w-[1000px] text-left xl:min-w-[1100px]">

            {{-- Header kolom --}}
            <thead>
                <tr class="border-b border-line bg-soft/50 text-[11px] uppercase tracking-wide text-muted">
                    <th class="px-2 py-1.5 font-bold">Bukti / ID</th>
                    <th class="px-2 py-1.5 font-bold">Judul Laporan</th>
                    <th class="px-3.5 py-1.5 font-bold">Kategori Kerusakan</th>
                    <th class="px-2 py-1.5 font-bold">Waktu Masuk</th>
                    <th class="px-2 py-1.5 font-bold">Status Penanganan</th>
                    <th class="px-5 py-1.5 font-bold">Pelapor</th>
                    <th class="px-5 py-1.5 font-bold">Tindakan</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-line">

                @forelse ($laporan as $item)
                    @php
                        $fotoUtama = $item->foto->first();

                        $statusLabel = match ($item->status) {
                            'belum_dilihat' => 'Belum Dilihat',
                            'dilihat' => 'Dilihat',
                            'ditindaklanjuti' => 'Ditindaklanjuti',
                            'selesai' => 'Selesai',
                            default => 'Tidak diketahui',
                        };

                        $statusDot = match ($item->status) {
                            'belum_dilihat' => 'bg-danger',
                            'dilihat' => 'bg-muted',
                            'ditindaklanjuti' => 'bg-secondary-ink',
                            'selesai' => 'bg-primary',
                            default => 'bg-subtle',
                        };

                        $statusBadge = match ($item->status) {
                            'belum_dilihat' => 'bg-danger-soft text-danger',
                            'dilihat' => 'bg-admin/20 text-muted',
                            'ditindaklanjuti' => 'bg-secondary/20 text-secondary-ink',
                            'selesai' => 'bg-mint text-primary',
                            default => 'bg-soft text-muted',
                        };


                        $waktuMasuk = $item->created_at
                            ? $item->created_at->copy()->timezone('Asia/Makassar')
                            : null;

                        $fotoProfil = data_get($item->pelapor, 'foto_profil');

                        $username = $item->pelapor?->username ?? 'Tidak diketahui';

                        $warnaPelapor = $paletWarna[
                            abs(crc32((string) data_get($item->pelapor, 'id_akun', 'tanpa-akun'))) % count($paletWarna)
                        ];

                        $inisial = strtoupper(substr($username, 0, 1));

                        $lokasiDetail = data_get($item, 'lokasi_spesifik');
                    @endphp

                    <tr class="text-xs transition-colors hover:bg-soft/30">

                        {{-- Bukti dan ID --}}
                        <td class="whitespace-nowrap px-2 py-2">
                            <div class="flex items-center gap-3">
                                <span class="font-semibold text-subtle">
                                    #{{ $item->id_laporan }}
                                </span>

                                @if ($fotoUtama)
                                    <img
                                        src="{{ $fotoUtama->url }}"
                                        alt="Bukti foto laporan {{ $item->id_laporan }}"
                                        class="h-10 w-10 shrink-0 rounded-lg border border-line object-cover"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-soft">
                                        <x-icon name="image" class="h-4 w-4 text-muted" />
                                    </div>
                                @endif
                            </div>
                        </td>

                        {{-- Judul laporan dan lokasi detail --}}
                        <td class="min-w-[220px] max-w-[220px] px-2 py-2">
                            <p class="truncate font-semibold text-ink" title="{{ $item->judul }}">
                                {{ $item->judul }}
                            </p>
                            <p class="mt-1 truncate text-xs text-subtle" title="{{ $lokasiDetail ?: 'Lokasi tidak dicantumkan' }}">
                                {{ $lokasiDetail ?: 'Lokasi tidak dicantumkan' }}
                            </p>
                        </td>

                       {{-- Kategori --}}
                        <td class="whitespace-normal px-3 py-2">
                            <span class="w-[150px] max-w-[150px] inline-flex items-center gap-2 rounded-lg bg-soft px-3 py-2 text-[12px] font-semibold text-muted">
                                {{ $item->kategoriKerusakan?->nama ?? 'Tidak diketahui' }}
                            </span>
                        </td>

                        {{-- Waktu masuk --}}
                        <td class="whitespace-nowrap px-2 py-2">
                            @if ($waktuMasuk)
                                <p class="text-[11px] font-semibold text-ink">
                                    {{ $waktuMasuk->locale('id')->format('d M Y') }}
                                </p>

                                <p class="mt-1 text-[11px] text-muted">
                                    {{ $waktuMasuk->format('H:i') }} WITA
                                </p>

                                <p class="mt-1 text-[10px] font-medium text-primary">
                                    {{ $waktuMasuk->locale('id')->diffForHumans() }}
                                </p>
                            @else
                                <span class="text-xs text-muted">-</span>
                            @endif
                        </td>

                        {{-- Status penanganan --}}
                        <td class="whitespace-nowrap px-2 py-2">
                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2 py-1 text-[11px] font-semibold {{ $statusBadge }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $statusDot }}"></span>
                                {{ $statusLabel }}
                            </span>
                        </td>

                        {{-- Pelapor --}}
                        <td class="whitespace-nowrap px-2 py-2">
                            <div class="inline-flex items-center gap-2">
                                @if ($fotoProfil)
                                    <img
                                        src="{{ asset('storage/' . $fotoProfil) }}"
                                        alt="Foto profil {{ $username }}"
                                        class="h-6 w-6 shrink-0 rounded-full object-cover"
                                    >
                                @else
                                    <div class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-soft-strong text-[11px] font-bold text-muted">
                                        {{ $inisial }}
                                    </div>
                                @endif

                                <span class="truncate text-xs font-semibold text-ink">
                                    {{ '@' . $username }}
                                </span>
                            </div>
                        </td>

                        {{-- Tindakan --}}
                        <td class="w-[155px] max-w-[155px] px-2 py-2">
                            <div class="flex justify-center">
                                <a
                                    href="{{ route('pengelola.laporan.show', $item->id_laporan) }}"
                                    class="inline-flex items-center justify-center gap-1 rounded-lg bg-soft px-2 py-1.5 text-[11px] font-semibold leading-tight text-muted transition-colors duration-200 hover:bg-muted/10"
                                >
                                    <span class="text-left">
                                        Lihat Detail
                                    </span>

                                    <x-icon name="arrow_forward" size="14" class="shrink-0" />
                                </a>
                            </div>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="px-2 py-8 text-center">
                            <div class="flex flex-col items-center gap-2">
                                <x-icon name="inbox" class="h-7 w-7 text-subtle" />

                                <p class="text-xs font-semibold text-ink">
                                    Belum ada laporan ditemukan
                                </p>

                                <p class="text-[11px] text-muted">
                                    Coba ubah kata kunci atau filter pencarian.
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    {{-- Footer jumlah laporan dan pagination --}}
    <div class="flex flex-row items-center justify-between gap-2 px-2 py-3">
        <p class="text-xs text-muted">
            Menampilkan
            {{ $laporan->firstItem() ?? 0 }}
            -
            {{ $laporan->lastItem() ?? 0 }}
            dari
            {{ $laporan->total() }}
            laporan kerusakan
        </p>

        {{-- Pagination --}}
            @php
                $currentPage = $laporan->currentPage();
                $lastPage = $laporan->lastPage();

                $startPage = max(1, $currentPage - 1);
                $endPage = min($lastPage, $currentPage + 2);
            @endphp

            <nav class="flex items-center gap-1.5" aria-label="Pagination" data-simpan-scroll>

                {{-- Halaman sebelumnya --}}
                <a
                    href="{{ $laporan->previousPageUrl() ?? '#' }}"
                    @if ($laporan->onFirstPage()) aria-disabled="true" @endif
                    class="flex h-9 w-9 items-center justify-center rounded-lg text-muted transition
                    {{ $laporan->onFirstPage() ? 'pointer-events-none opacity-40' : 'hover:bg-soft' }}">
                    <x-icon name="arrow_back" class="h-4 w-4" />
                </a>

                {{-- Halaman pertama --}}
                @if ($startPage > 1)
                    <a
                        href="{{ $laporan->url(1) }}"
                        class="flex h-9 min-w-9 items-center justify-center rounded-lg text-xs font-medium text-muted transition hover:bg-soft"
                    >
                        1
                    </a>

                    @if ($startPage > 2)
                        <span class="px-1 text-subtle">...</span>
                    @endif
                @endif

                {{-- Nomor halaman --}}
                @foreach (range($startPage, $endPage) as $page)
                    <a
                        href="{{ $laporan->url($page) }}"
                        @if ($page === $currentPage) aria-current="page" @endif
                        class="flex h-9 min-w-9 items-center justify-center rounded-lg px-2 text-xs font-semibold transition
                        {{ $page === $currentPage
                            ? 'bg-primary text-white shadow-sm'
                            : 'text-ink hover:bg-soft' }}"
                    >
                        {{ $page }}
                    </a>
                @endforeach

                {{-- Halaman terakhir --}}
                @if ($endPage < $lastPage)
                    @if ($endPage < $lastPage - 1)
                        <span class="px-1 text-subtle">...</span>
                    @endif

                    <a
                        href="{{ $laporan->url($lastPage) }}"
                        class="flex h-9 min-w-9 items-center justify-center rounded-lg text-xs font-medium text-muted transition hover:bg-soft"
                    >
                        {{ $lastPage }}
                    </a>
                @endif

                {{-- Halaman selanjutnya --}}
                <a
                    href="{{ $laporan->nextPageUrl() ?? '#' }}"
                    @if (!$laporan->hasMorePages()) aria-disabled="true" @endif
                    class="flex h-9 w-9 items-center justify-center rounded-lg text-muted transition
                    {{ !$laporan->hasMorePages() ? 'pointer-events-none opacity-40' : 'hover:bg-soft' }}"
                >
                    <x-icon name="arrow_forward" class="h-4 w-4" />
                </a>

            </nav>

    </div>

</x-card>
    </div>
</x-layouts.pengelola>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('filter-laporan');
        const search = document.getElementById('search-laporan');

        const scrollKey = 'filterLaporanScrollY';

        // Simpan tujuan scroll setelah filter melakukan reload
        if (form) {
            form.addEventListener('submit', function () {
                const filterDropdown = document.activeElement;

                if (
                    filterDropdown &&
                    ['status', 'kategori', 'sort'].includes(filterDropdown.name)
                ) {
                    sessionStorage.setItem(scrollKey, 'pagination');
                    return;
                }

                sessionStorage.setItem(scrollKey, window.scrollY);
            });
        }

        // Simpan posisi scroll sebelum link detail atau pagination diklik
        document.addEventListener('click', function (event) {
            const link = event.target.closest(
                'a[data-simpan-scroll], [data-simpan-scroll] a'
            );

            if (!link || link.getAttribute('aria-disabled') === 'true') {
                return;
            }

            // Pagination diarahkan ke footer setelah halaman dimuat
            if (link.closest('nav[aria-label="Pagination"]')) {
                sessionStorage.setItem(scrollKey, 'pagination');
                return;
            }

            // Link detail tetap menggunakan posisi scroll sebelumnya
            sessionStorage.setItem(scrollKey, window.scrollY);
        });

        // Pulihkan posisi scroll setelah halaman dimuat
        window.addEventListener('pageshow', function () {
            const savedScrollY = sessionStorage.getItem(scrollKey);

            if (savedScrollY === null) return;

            sessionStorage.removeItem(scrollKey);

            requestAnimationFrame(function () {
               if (savedScrollY === 'pagination') {
                    requestAnimationFrame(function () {
                        window.scrollTo({
                            top: document.documentElement.scrollHeight,
                            behavior: 'smooth'
                        });
                    });

                    return;
                }

                window.scrollTo(0, Number(savedScrollY));
            });
        });

        if (!form || !search) return;

        let timeout = null;

        search.addEventListener('input', function () {
            clearTimeout(timeout);

            const keyword = search.value.trim();

            // Jika pencarian dikosongkan, langsung tampilkan semua laporan
            if (keyword.length === 0) {
                form.requestSubmit();
                return;
            }

            // Jangan mencari jika baru 1 karakter
            if (keyword.length < 2) return;

            timeout = setTimeout(function () {
                form.requestSubmit();
            }, 400);
        });
    });
</script>
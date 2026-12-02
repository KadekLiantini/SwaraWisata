{{--
    Landing page publik (Figma: Landing Page Publik). Hanya untuk pengunjung yang belum login.
    Data dari HomeController: $statistik, $top3, $maksLaporan, $laporanTerbaru, $pembaruanTerakhir
--}}
@php
    $format = fn ($angka) => number_format($angka, 0, ',', '.');
    $urlLapor = route('login');
    $urlDetail = fn ($laporan) => Route::has('laporan.show') ? route('laporan.show', $laporan) : route('login');
    $urlSemua = Route::has('laporan.index') ? route('laporan.index') : route('login');
    $whatsapp = 'https://wa.me/6281234567890';
@endphp

<x-layouts.public cta="landing" footer="landing" navbar-transparan>
    @push('head')
        <style>html { scroll-behavior: smooth; }</style>
    @endpush

    <x-slot:nav>
        <a href="#tentang">Tentang</a>
        <a href="#cara-lapor">Cara Lapor</a>
        <a href="#destinasi">Peringkat Destinasi</a>
        <a href="#laporan">Laporan Terbaru</a>
        <a href="#kontak">Kontak Kami</a>
    </x-slot:nav>

    {{-- ============ HERO (DIUBAH: teks rata kiri, kartu kaca kanan, strip alur di bawah) ============ --}}
    <section class="text-white relative isolate flex min-h-svh flex-col overflow-hidden bg-primary">
        {{-- Foto latar: public/images/hero.jpg. Bila belum ada, tampil gradien hijau --}}
        @if (file_exists(public_path('images/hero-5.jpeg')))
            <img src="{{ asset('images/hero-5.jpeg') }}" alt=""
                 class="absolute inset-0 -z-20 size-full origin-center object-cover will-change-transform motion-safe:animate-kenburns">
        @else
            <div aria-hidden="true" class="absolute inset-0 -z-20 bg-gradient-to-br from-primary via-primary-soft to-admin"></div>
        @endif
        {{-- Gelap di kiri (tempat teks) dan di bawah (strip alur), terang di kanan agar foto tetap terlihat --}}
        <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-r from-ink/75 via-ink/35 to-ink/5"></div>
        <div aria-hidden="true" class="absolute inset-x-0 bottom-0 -z-10 h-[30rem] bg-[linear-gradient(to_bottom,transparent_0%,rgb(17_28_45/0.6)_38%,rgb(17_28_45/0.55)_58%,var(--color-page)_100%)] sm:h-[34rem]"></div>

        <div class="mx-auto flex w-full max-w-[1280px] flex-1 items-center gap-10 px-4 pt-28 pb-10 sm:px-8">
            {{-- Teks utama --}}
            <div class="flex max-w-3xl flex-col items-start gap-6">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-1.5 font-heading text-xs leading-4 font-semibold text-white ring-1 ring-white/25 backdrop-blur-md">
                    <x-icon name="location_on" size="14" class="text-secondary" />
                    {{ $format($statistik['destinasi']) }} Destinasi Wisata Terpantau Aktif
                </span>

                {{-- DIUBAH: baris kedua diketik bergantian (resources/js/teks-ketik.js) --}}
                @php
                    $kalimatKetik = ['Wisata Aman & Nyaman', 'Fasilitas Terawat', 'Pantau Hingga Tuntas'];
                    $kalimatTerpanjang = array_reduce($kalimatKetik, fn ($a, $b) => mb_strlen($b) > mb_strlen($a) ? $b : $a, '');
                @endphp
                
                <h1 class="font-heading text-[40px] leading-[1.05] font-bold tracking-[-1.5px] text-white sm:text-5xl lg:text-[62px]">
                    Suarakan Kerusakan,<br>
                    <span class="sr-only">{{ $kalimatKetik[0] }}</span>
                    <span aria-hidden="true" data-ketik='@json($kalimatKetik)' class="inline-grid text-white">
                        <span class="invisible col-start-1 row-start-1 sm:whitespace-nowrap">{{ $kalimatTerpanjang }}</span>
                        <span class="col-start-1 row-start-1 sm:whitespace-nowrap"><span data-ketik-teks>{{ $kalimatKetik[0] }}</span><span class="ml-1 inline-block h-[0.85em] w-[4px] translate-y-[0.08em] rounded-full bg-white motion-safe:animate-kedip"></span></span>
                    </span>
                </h1>

                <p class="max-w-lg text-base leading-7 text-white/85 sm:text-lg sm:leading-8">
                    Laporkan kerusakan infrastruktur wisata di Bali secara langsung dan pantau penanganannya
                    oleh pengelola destinasi secara terbuka dan transparan.
                </p>

                <div class="flex flex-wrap items-center gap-6 pt-2">
                    <a href="{{ $urlLapor }}"
                       class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 font-heading text-sm leading-5 font-bold text-ink shadow-lg transition hover:bg-mint">
                        Laporkan Kerusakan <x-icon name="arrow_forward" size="18" />
                    </a>
                    <a href="#tentang" class="group inline-flex items-center gap-3 font-heading text-sm leading-5 font-semibold text-white/90 transition hover:text-white">
                        <span class="motion-safe:animate-bounce flex size-11 items-center justify-center rounded-full bg-white/15 ring-1 ring-white/25 backdrop-blur-md transition-color group-hover:bg-white/25">
                            <x-icon name="arrow_downward" size="20" />
                        </span>
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>

        {{-- Strip bawah: statistik (DIUBAH: menggantikan alur status & section statistik) --}}
        <div class="mx-auto w-full max-w-[1280px] px-4 pb-32 sm:px-8 sm:pb-40">
            <div class="grid grid-cols-3 gap-3 border-t border-white/20 pt-6 sm:gap-6">
                @foreach ([
                    ['ikon' => 'assignment',   'angka' => $statistik['total'],     'label' => 'Total Laporan Masuk',       'teks' => 'Aspirasi wisatawan di destinasi wisata Bali'],
                    ['ikon' => 'check_circle', 'angka' => $statistik['selesai'],   'label' => 'Laporan Selesai Ditangani', 'teks' => 'Kembali aman dengan foto bukti perbaikan'],
                    ['ikon' => 'forest',       'angka' => $statistik['destinasi'], 'label' => 'Destinasi Terdaftar',       'teks' => 'Pantai, pura, air terjun, hingga desa wisata'],
                ] as $stat)
                    <div class="flex items-start gap-3 text-white sm:items-center">
                        <span class="hidden size-12 shrink-0 items-center justify-center rounded-full bg-white/15 ring-1 ring-white/20 backdrop-blur-md sm:flex">
                            <x-icon :name="$stat['ikon']" size="22" />
                        </span>
                        <div class="flex min-w-0 flex-col">
                            <p data-hitung="{{ $stat['angka'] }}" class="font-heading text-2xl leading-8 font-bold sm:text-[28px] sm:leading-9">{{ $format($stat['angka']) }}</p>
                            <p class="font-heading text-xs leading-4 font-semibold text-white/85 sm:text-sm sm:leading-5">{{ $stat['label'] }}</p>
                            <p class="hidden truncate text-xs leading-4 text-white/65 lg:block">{{ $stat['teks'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <div class="landing-palet">
    {{-- ============ TENTANG ============ --}}
    <section id="tentang" class="relative scroll-mt-10 bg-page py-16 lg:py-24">
        <div aria-hidden="true"
             class="pointer-events-none absolute inset-x-0 -top-48 h-48 bg-gradient-to-b from-page/0 via-page/60 to-page backdrop-blur-md [mask-image:linear-gradient(to_bottom,transparent,black_70%)]"></div>
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-10 px-4 sm:px-8">
            <x-section-header
                eyebrow="Tentang Platform"
                title="Menjembatani Wisatawan & Pengelola Destinasi"
                description="SwaraWisata hadir sebagai wadah komunikasi dua arah: wisatawan melaporkan fasilitas atau infrastruktur yang rusak, pengelola menerima dan menindaklanjuti secara langsung di lapangan, sementara pelapor dapat mengawal perkembangan perbaikan secara transparan tanpa birokrasi berbelit."
            />

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['ikon' => 'add_a_photo',      'kotak' => 'bg-mint text-primary',        'judul' => 'Pelaporan Mudah dengan Bukti Foto',  'teks' => 'Cukup unggah foto temuan kerusakan, tentukan lokasi fasilitas di area wisata, dan kirimkan laporan dalam hitungan menit.', 'catatan' => 'Lokasi spesifik di destinasi', 'warna' => 'text-primary'],
                    ['ikon' => 'visibility',       'kotak' => 'bg-peach text-secondary-ink', 'judul' => 'Transparansi Penanganan Nyata',      'teks' => 'Lihat riwayat tindak lanjut, deskripsi penanganan, hingga dokumentasi foto hasil perbaikan resmi dari tim pengelola.',   'catatan' => 'Audit publik terbuka',          'warna' => 'text-secondary-ink'],
                    ['ikon' => 'trending_up',      'kotak' => 'bg-mint text-primary',        'judul' => 'Status Laporan Otomatis & Terpantau', 'teks' => 'Pantau tahapan status: Dilihat, Ditindaklanjuti, hingga Selesai, langsung dari akun Anda.',                                'catatan' => '3 tahap status otomatis',       'warna' => 'text-primary'],
                    ['ikon' => 'add_location_alt', 'kotak' => 'bg-soft-blue text-primary',   'judul' => 'Inklusif: Ajukan Destinasi Baru',     'teks' => 'Jika destinasi favoritmu belum terdaftar di sistem, ajukan lokasi baru agar fasilitasnya dapat segera dipantau bersama publik.', 'catatan' => 'Seluruh wilayah Bali', 'warna' => 'text-primary'],
                ] as $manfaat)
                    <div class="flex flex-col justify-between gap-6 rounded-xl bg-soft p-6 drop-shadow-[0_1px_1px_rgba(0,0,0,0.05)]">
                        <div class="flex flex-col gap-[3.2px]">
                            <span class="flex size-12 items-center justify-center rounded-lg {{ $manfaat['kotak'] }}">
                                <x-icon :name="$manfaat['ikon']" size="22" />
                            </span>
                            <h3 class="pt-[12.8px] font-heading text-base leading-6 font-semibold text-ink">{{ $manfaat['judul'] }}</h3>
                            <p class="text-[13px] leading-[21.13px] text-muted">{{ $manfaat['teks'] }}</p>
                        </div>
                        <p class="flex items-center gap-1 pt-2 font-heading text-[15px] leading-[22px] font-semibold {{ $manfaat['warna'] }}">
                            {{ $manfaat['catatan'] }} <x-icon name="check" size="16" />
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ CARA LAPOR ============ --}}
    <section id="cara-lapor" class="scroll-mt-10 bg-page py-16 lg:py-24">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-10 px-4 sm:px-8">
            <x-section-header
                eyebrow="Panduan & Prosedur"
                tone="plain-gold"
                title="5 Langkah Mudah Menyampaikan Aspirasi"
                description="Prosedur pelaporan terstandarisasi untuk memastikan setiap masalah cepat direspons oleh pihak pengelola."
            />

            <ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ([
                    ['Daftar / Masuk Akun',          'Akses sistem dengan akun terverifikasi untuk memastikan integritas dan akuntabilitas data laporan.'],
                    ['Pilih Destinasi Wisata',       'Cari tempat wisata yang bermasalah atau ajukan penambahan destinasi baru jika lokasi belum terdaftar.'],
                    ['Isi Formulir Laporan',         'Lengkapi judul, kategori (toilet, jalan, rambu), deskripsi, lokasi spesifik, serta unggah bukti foto lapangan.'],
                    ['Pengelola Menindaklanjuti',    'Pengelola destinasi menerima laporan di dasbor dan melakukan aksi perbaikan fisik di lokasi.'],
                    ['Pantau Status Hingga Tuntas',  'Pantau pembaruan status pengerjaan hingga laporan ditandai resmi \'Selesai\' dengan dokumentasi.'],
                ] as [$judul, $teks])
                    <li class="flex min-h-[238px] flex-col gap-1 rounded-xl bg-soft p-6 drop-shadow-[0_1px_1px_rgba(0,0,0,0.05)]">
                        <span class="flex size-8 items-center justify-center rounded-full bg-primary font-heading text-[15px] leading-[22px] font-bold text-white">{{ $loop->iteration }}</span>
                        <h3 class="pt-3 font-heading text-base leading-6 font-semibold text-ink">{{ $judul }}</h3>
                        <p class="text-[13px] leading-[18px] text-muted">{{ $teks }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ============ TOP 3 DESTINASI (DIUBAH: grafik batang bentuk podium) ============ --}}
    @php
        // Podium: juara 2 di kiri, juara 1 di tengah, juara 3 di kanan
        $urutanPodium = collect([1, 0, 2])->filter(fn ($i) => isset($top3[$i]))->values();
        $gayaPeringkat = [
            0 => ['cincin' => 'ring-secondary',  'lencana' => 'bg-secondary text-[#684000]', 'alas' => 'h-24 bg-gradient-to-b from-secondary/35 to-secondary/10', 'foto' => 'size-24'],
            1 => ['cincin' => 'ring-[#b9c3c9]',  'lencana' => 'bg-[#dfe4e7] text-ink',        'alas' => 'h-16 bg-gradient-to-b from-[#cfd6da]/70 to-[#cfd6da]/20', 'foto' => 'size-20'],
            2 => ['cincin' => 'ring-[#d39a6a]',  'lencana' => 'bg-[#f1d2b6] text-[#6b3d16]',  'alas' => 'h-10 bg-gradient-to-b from-[#e3b48c]/60 to-[#e3b48c]/15', 'foto' => 'size-20'],
        ];
        $fotoDestinasi = fn ($d) => ! $d->foto ? null
            : (str_starts_with($d->foto, 'http') || str_starts_with($d->foto, '/') ? $d->foto : asset('storage/'.$d->foto));
    @endphp
    <section id="destinasi" class="scroll-mt-14 bg-page-alt py-16 lg:py-24">
        {{-- DIUBAH: id grafik-top3 = bagian yang diganti saat filter periode diklik (resources/js/ganti-isi.js) --}}
        <div id="grafik-top3" class="mx-auto flex w-full max-w-[1280px] flex-col gap-10 px-4 sm:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <x-section-header
                    eyebrow="Data Infrastruktur"
                    tone="mint"
                    align="left"
                    title="Top 3 Destinasi dengan Laporan Terbanyak"
                    :description="($periode === '30-hari' ? 'Berdasarkan laporan 30 hari terakhir.' : 'Berdasarkan seluruh laporan akumulatif.').' Arahkan kursor atau ketuk podium untuk melihat rinciannya.'"
                />
                <div class="flex flex-col items-start gap-3 sm:items-end">
                    {{-- BARU: filter periode --}}
                    <nav aria-label="Periode data" class="inline-flex rounded-full bg-soft p-1 font-heading text-xs leading-4 font-semibold">
                        @foreach (['semua' => 'Semua Periode', '30-hari' => '30 Hari Terakhir'] as $nilai => $teks)
                            <a href="{{ route('home', $nilai === 'semua' ? [] : ['periode' => $nilai]) }}#destinasi"
                               data-ganti-isi="#grafik-top3"
                               @if ($periode === $nilai) aria-current="true" @endif
                               @class([
                                   'rounded-full px-4 py-2 transition',
                                   'bg-primary text-white shadow-sm' => $periode === $nilai,
                                   'text-muted hover:text-primary' => $periode !== $nilai,
                               ])>{{ $teks }}</a>
                        @endforeach
                    </nav>
                    {{-- Legenda --}}
                    <div class="flex items-center gap-4 font-heading text-xs leading-4 font-semibold text-muted">
                        <span class="flex items-center gap-1.5"><span class="size-3 rounded-sm bg-secondary"></span> Laporan Masuk</span>
                        <span class="flex items-center gap-1.5"><span class="size-3 rounded-sm bg-primary"></span> Selesai Ditangani</span>
                    </div>
                </div>
            </div>

            @if ($top3->isEmpty())
                <x-alert variant="info">
                    {{ $periode === '30-hari'
                        ? 'Belum ada laporan dalam 30 hari terakhir. Pilih "Semua Periode" untuk melihat seluruh data.'
                        : 'Belum ada laporan yang masuk. Jadilah yang pertama melaporkan kerusakan fasilitas wisata.' }}
                </x-alert>
            @else
                <div class="group/podium mx-auto grid w-full max-w-4xl grid-cols-3 items-end gap-2 pt-10 sm:gap-6 sm:pt-20">
                    @foreach ($urutanPodium as $indeks)
                        @php
                            $destinasi = $top3[$indeks];
                            $gaya = $gayaPeringkat[$indeks];
                            $kabupaten = $destinasi->kecamatan?->kabupaten?->nama;
                            $tinggiMasuk = $maksLaporan > 0 ? max(4, round($destinasi->laporan_count / $maksLaporan * 100)) : 0;
                            $tinggiSelesai = $maksLaporan > 0 ? round($destinasi->selesai_count / $maksLaporan * 100) : 0;
                            $persenSelesai = $destinasi->laporan_count > 0 ? round($destinasi->selesai_count / $destinasi->laporan_count * 100) : 0;
                            $urlFoto = $fotoDestinasi($destinasi);
                            // Tooltip kolom kiri/kanan tidak keluar layar di HP
                            $posisiTooltip = [
                                0 => 'left-0 sm:left-1/2 sm:-translate-x-1/2',
                                1 => 'left-1/2 -translate-x-1/2',
                                2 => 'right-0 sm:right-auto sm:left-1/2 sm:-translate-x-1/2',
                            ][$loop->index];
                        @endphp

                        {{-- Satu kolom podium; tabindex agar tooltip juga bisa dibuka dengan keyboard / ketuk di HP --}}
                        <article tabindex="0"
                                 aria-label="Peringkat {{ $indeks + 1 }}: {{ $destinasi->nama }}, {{ $destinasi->laporan_count }} laporan masuk, {{ $destinasi->selesai_count }} selesai"
                                 class="group/kolom relative flex cursor-default flex-col items-center rounded-xl outline-none transition duration-300 focus-visible:ring-2 focus-visible:ring-primary/40 group-hover/podium:opacity-60 hover:!opacity-100 focus-visible:!opacity-100">
                            {{-- Foto destinasi bulat + lencana peringkat --}}
                            <div class="relative mb-3">
                                <div class="{{ $gaya['foto'] }} overflow-hidden rounded-full bg-soft-strong shadow-lg ring-4 {{ $gaya['cincin'] }} ring-offset-2 ring-offset-page-alt transition duration-300 group-hover/kolom:scale-105">
                                    @if ($urlFoto)
                                        <img src="{{ $urlFoto }}" alt="Foto {{ $destinasi->nama }}" class="size-full object-cover" loading="lazy">
                                    @else
                                        <span class="flex size-full items-center justify-center text-muted"><x-icon name="landscape" size="28" /></span>
                                    @endif
                                </div>
                                <span class="absolute -bottom-2 left-1/2 flex size-8 -translate-x-1/2 items-center justify-center rounded-full font-heading text-sm font-bold shadow ring-2 ring-page-alt {{ $gaya['lencana'] }}">
                                    {{ $indeks + 1 }}
                                </span>
                            </div>

                            <h3 class="mt-2 line-clamp-2 text-center font-heading text-sm leading-5 font-semibold text-ink sm:text-base sm:leading-6">{{ $destinasi->nama }}</h3>
                            <p class="mb-3 hidden items-center gap-1 text-center text-xs leading-4 text-muted sm:flex">
                                <x-icon name="location_on" size="12" /> {{ $kabupaten }}
                            </p>

                            {{-- Grafik batang: laporan masuk & selesai --}}
                            <div class="relative flex h-48 w-full items-end justify-center gap-1.5 sm:h-56 sm:gap-3">
                                @foreach ([
                                    ['tinggi' => $tinggiMasuk,   'angka' => $destinasi->laporan_count, 'warna' => 'bg-secondary', 'label' => 'Laporan masuk'],
                                    ['tinggi' => $tinggiSelesai, 'angka' => $destinasi->selesai_count, 'warna' => 'bg-primary',   'label' => 'Selesai ditangani'],
                                ] as $batang)
                                    <div class="flex h-full w-8 flex-col items-center justify-end sm:w-12">
                                        <span class="pb-1 font-heading text-xs leading-4 font-bold text-ink tabular-nums sm:text-sm">{{ $format($batang['angka']) }}</span>
                                        <div title="{{ $batang['label'] }}: {{ $format($batang['angka']) }}"
                                             class="w-full rounded-t-lg {{ $batang['warna'] }} shadow-sm transition-[height,filter] duration-500 group-hover/kolom:brightness-110"
                                             style="height: {{ $batang['tinggi'] }}%"></div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Tooltip rincian (muncul saat hover / fokus) --}}
                            <div role="tooltip"
                                 class="pointer-events-none invisible absolute bottom-full z-20 mb-3 w-64 translate-y-2 rounded-xl bg-ink/95 p-3 text-left text-white opacity-0 shadow-xl transition duration-200 group-hover/kolom:visible group-hover/kolom:translate-y-0 group-hover/kolom:opacity-100 group-focus/kolom:visible group-focus/kolom:translate-y-0 group-focus/kolom:opacity-100 {{ $posisiTooltip }}">
                                <p class="font-heading text-sm leading-5 font-bold">{{ $destinasi->nama }}</p>
                                <p class="pb-2 text-[11px] leading-4 text-white/70">{{ $destinasi->kecamatan?->nama }}{{ $kabupaten ? ', '.$kabupaten : '' }}</p>
                                <dl class="grid grid-cols-[1fr_auto] gap-x-3 gap-y-1 text-xs leading-4">
                                    <dt class="flex items-center gap-1.5 whitespace-nowrap text-white/80"><span class="size-2 rounded-sm bg-secondary"></span> Laporan masuk</dt>
                                    <dd class="text-right font-semibold tabular-nums">{{ $format($destinasi->laporan_count) }}</dd>
                                    <dt class="flex items-center gap-1.5 whitespace-nowrap text-white/80"><span class="size-2 rounded-sm bg-primary ring-1 ring-white/40"></span> Selesai</dt>
                                    <dd class="text-right font-semibold tabular-nums">{{ $format($destinasi->selesai_count) }}</dd>
                                    <dt class="whitespace-nowrap text-white/80">Sedang diproses</dt>
                                    <dd class="text-right font-semibold tabular-nums">{{ $format($destinasi->proses_count) }}</dd>
                                    <dt class="whitespace-nowrap text-white/80">Kategori kerusakan</dt>
                                    <dd class="text-right font-semibold">{{ $destinasi->fasilitas_terbanyak ?? '-' }}</dd>
                                </dl>
                                <div class="mt-3 border-t border-white/15 pt-2">
                                    <div class="flex items-center justify-between pb-1 text-[11px] leading-4 text-white/80">
                                        <span>Progres penyelesaian</span>
                                        <span class="font-semibold text-mint tabular-nums">{{ $persenSelesai }}%</span>
                                    </div>
                                    <div class="h-1.5 overflow-hidden rounded-full bg-white/15">
                                        <div class="h-full rounded-full bg-mint" style="width: {{ $persenSelesai }}%"></div>
                                    </div>
                                </div>
                                <span class="absolute top-full left-1/2 hidden -translate-x-1/2 border-x-8 border-t-8 border-x-transparent border-t-ink/95 sm:block"></span>
                            </div>

                            {{-- Alas podium --}}
                            <div class="flex w-full items-start justify-center rounded-t-xl pt-2 {{ $gaya['alas'] }}">
                                <span class="font-heading text-2xl leading-8 font-extrabold text-ink/25 sm:text-3xl">#{{ $indeks + 1 }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
                {{-- Garis lantai podium --}}
                <div class="mx-auto -mt-10 h-px w-full max-w-4xl bg-line/60"></div>
            @endif
        </div>
    </section>

    {{-- ============ LAPORAN TERBARU ============ --}}
    <section id="laporan" class="scroll-mt-10 bg-page py-16 lg:py-24">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col items-center gap-10 px-4 sm:px-8">
            <x-section-header
                eyebrow="Pratinjau Aspirasi"
                tone="mint"
                title="Laporan Terbaru dari Wisatawan"
                description="Pengunjung umum dapat melihat pratinjau ringkasan laporan terbaru. Untuk melihat deskripsi rinci, titik lokasi detail, foto resolusi penuh, dan riwayat penanganan, silakan masuk ke sistem."
            />

            @if ($laporanTerbaru->isEmpty())
                <x-alert variant="info" class="max-w-xl">Belum ada laporan yang bisa ditampilkan.</x-alert>
            @else
                <div class="grid w-full gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($laporanTerbaru as $laporan)
                        <x-laporan.preview-card :laporan="$laporan" :href="$urlDetail($laporan)" />
                    @endforeach
                </div>
            @endif

            <a href="{{ $urlSemua }}" class="inline-flex items-center gap-1 rounded-lg bg-primary px-10 py-3.5 font-heading text-[15px] leading-[22px] font-semibold text-white shadow-md transition hover:bg-primary-hover">
                <x-icon name="vpn_key" size="18" /> Lihat Semua Laporan di Portal Utama
            </a>
        </div>
    </section>

    {{-- ============ KONTAK ============ --}}
    <section id="kontak" class="scroll-mt-10 bg-page-alt py-16 lg:py-24">
        <div class="mx-auto flex w-full max-w-[1280px] flex-col gap-10 px-4 sm:px-8">
            <x-section-header
                eyebrow="Pusat Bantuan"
                tone="peach"
                title="Hubungi Layanan Pengaduan & Kemitraan"
                description="Butuh bantuan teknis atau ingin mendaftarkan tempat wisata Anda sebagai pengelola resmi SwaraWisata? Hubungi tim kami melalui kanal langsung di bawah ini."
            />

            <div class="grid gap-6 md:grid-cols-2">
                <div class="flex flex-col justify-between gap-4 rounded-xl bg-soft p-6 drop-shadow-[0_1px_1px_rgba(0,0,0,0.05)]">
                    <div class="flex flex-col gap-[3.1px]">
                        <span class="flex size-12 items-center justify-center rounded-lg bg-mint text-primary"><x-icon name="chat" size="22" /></span>
                        <h3 class="pt-[12.9px] font-heading text-base leading-6 font-semibold text-ink">Layanan WhatsApp Resmi</h3>
                        <p class="max-w-sm text-[13px] leading-[21.13px] text-muted">Khusus verifikasi akun pengelola destinasi, penyerahan kredensial manual oleh admin, dan bantuan pelaporan darurat.</p>
                    </div>
                    <div class="flex flex-col gap-1 rounded-lg bg-soft-strong px-4 pt-2 pb-4">
                        <span class="font-heading text-[15px] leading-[22px] font-semibold text-muted">WhatsApp Fast Response:</span>
                        <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 font-heading text-base leading-6 font-semibold text-primary hover:underline">
                            +62 812-3456-7890 <x-icon name="open_in_new" size="14" />
                        </a>
                    </div>
                </div>

                <div class="flex flex-col justify-between gap-4 rounded-xl bg-soft p-6 drop-shadow-[0_1px_1px_rgba(0,0,0,0.05)]">
                    <div class="flex flex-col gap-[3.1px]">
                        <span class="flex size-12 items-center justify-center rounded-lg bg-peach text-secondary-ink"><x-icon name="mail" size="22" /></span>
                        <h3 class="pt-[12.9px] font-heading text-base leading-6 font-semibold text-ink">Email Dukungan Teknis</h3>
                        <p class="max-w-sm text-[13px] leading-[21.13px] text-muted">Pertanyaan integrasi data sistem, audiensi Dinas Pariwisata Daerah, pengajuan kerja sama kawasan, dan pers.</p>
                    </div>
                    <div class="flex flex-col gap-1 rounded-lg bg-soft-strong px-4 pt-2 pb-4">
                        <span class="font-heading text-[15px] leading-[22px] font-semibold text-muted">Email Resmi:</span>
                        <a href="mailto:bantuan@swarawisata.id" class="inline-flex items-center gap-1 font-heading text-base leading-6 font-semibold text-secondary-ink hover:underline">
                            bantuan@swarawisata.id <x-icon name="send" size="14" />
                        </a>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-6 rounded-2xl bg-gradient-to-r from-primary to-primary-soft p-6 shadow-lg sm:p-10 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-start gap-4">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-white/10 text-peach backdrop-blur-md">
                        <x-icon name="account_balance" size="25" />
                    </span>
                    <div class="flex flex-col gap-[3.2px]">
                        <h3 class="font-heading text-2xl leading-8 font-bold text-white">Anda Pengelola Destinasi Wisata?</h3>
                        <p class="max-w-[672px] text-[15px] leading-[24.38px] text-[#a8ffdf]">
                            Daftarkan obyek wisata Anda untuk mendapatkan akun resmi, akses dasbor pemantauan fasilitas,
                            dan laporan keluhan langsung dari wisatawan secara gratis.
                        </p>
                    </div>
                </div>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="inline-flex shrink-0 items-center gap-2 self-start rounded-lg bg-secondary px-6 py-3 font-heading text-[15px] leading-[22px] font-semibold text-ink shadow-sm transition hover:brightness-95 lg:self-auto">
                    <x-icon name="verified" size="18" /> Daftar Pengelola Resmi
                </a>
            </div>
        </div>
    </section>
    </div>
</x-layouts.public>
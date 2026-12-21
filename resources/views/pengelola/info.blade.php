{{--
    Panduan pengelola (Figma: MOCKUP > Halaman Informasi, node 30:1019).
    Data dari Pengelola\InfoController: $destinasi, $contohPembaruan (boleh null), $fotoContoh (boleh null)
    Isi panduan ditulis langsung di view. Nama destinasi otomatis mengikuti akun yang login.
--}}
@php
    $link = fn (string $route, $param = null) => Route::has($route) ? route($route, $param) : '#';
    $nama = $destinasi?->nama ?? 'destinasi Anda';
    $maksFotoMb = 2; // samakan dengan aturan validasi foto pada formulir penanganan

    $inisialDestinasi = collect(explode(' ', (string) $destinasi?->nama))->filter()->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))->implode('') ?: 'SW';

    $langkah = [
        ['judul' => 'Cek Laporan Masuk', 'ikon' => 'fact_check', 'label' => 'Otomatis',
         'isi' => "Di daftar laporan, Anda hanya melihat laporan dari {$nama}. Laporan dari destinasi lain tidak tampil di akun Anda.",
         'garis' => 'bg-primary', 'nomor' => 'bg-soft-strong text-primary', 'warna' => 'text-primary'],
        ['judul' => 'Buka Detail Laporan', 'ikon' => 'visibility', 'label' => 'Otomatis',
         'isi' => 'Status laporan berubah menjadi Dilihat saat Anda pertama kali membuka halamannya.',
         'garis' => 'bg-secondary-ink', 'nomor' => 'bg-peach text-[#2a1700]', 'warna' => 'text-secondary-ink'],
        ['judul' => 'Periksa di Lapangan', 'ikon' => 'handyman', 'label' => 'Di lokasi',
         'isi' => "Koordinasikan tim untuk memeriksa kerusakan di {$nama}, misalnya pagar pembatas, anak tangga, atau jembatan kayu.",
         'garis' => 'bg-primary-soft', 'nomor' => 'bg-soft-strong text-primary', 'warna' => 'text-primary'],
        ['judul' => 'Kirim Tindak Lanjut', 'ikon' => 'pending_actions', 'label' => 'Formulir',
         'isi' => 'Jika perbaikan butuh proses, kirim formulir tindak lanjut berisi deskripsi dan foto proses. Status berubah menjadi Ditindaklanjuti.',
         'garis' => 'bg-secondary', 'nomor' => 'bg-peach text-[#2a1700]', 'warna' => 'text-secondary-ink'],
        ['judul' => 'Kirim Penyelesaian', 'ikon' => 'task_alt', 'label' => 'Formulir',
         'isi' => 'Setelah perbaikan tuntas, kirim formulir penyelesaian berisi foto hasil akhir. Perbaikan sederhana bisa langsung dikirim tanpa tindak lanjut. Status berubah menjadi Selesai.',
         'garis' => 'bg-primary', 'nomor' => 'bg-primary text-white', 'warna' => 'text-primary'],
        ['judul' => 'Wisatawan Bisa Memantau', 'ikon' => 'public', 'label' => 'Otomatis',
         'isi' => 'Setiap pembaruan Anda langsung tampil di riwayat penanganan laporan, sehingga wisatawan bisa mengikuti perkembangannya.',
         'garis' => 'bg-[#005e54]', 'nomor' => 'bg-[#62fae3] text-[#00201c]', 'warna' => 'text-[#005e54]'],
    ];

    $jalurPenanganan = [
        ['judul' => 'Formulir Tindak Lanjut', 'ikon' => 'pending_actions',
         'untuk' => 'Dipakai saat perbaikan membutuhkan proses dan waktu sebelum hasil akhirnya bisa dilihat.',
         'contoh' => ['Membuat ulang pagar pembatas', 'Mengganti anak tangga yang rusak', 'Memperbaiki jembatan kayu'],
         'cara' => 'Kirim tindak lanjut setiap ada tahap pekerjaan, lengkap dengan foto proses. Boleh dikirim berkali-kali sampai pekerjaan selesai.',
         'status' => 'ditindaklanjuti'],
        ['judul' => 'Formulir Penyelesaian', 'ikon' => 'task_alt',
         'untuk' => 'Dipakai saat perbaikan sederhana bisa langsung dituntaskan tanpa tahap panjang.',
         'contoh' => ['Mengganti tong sampah yang rusak', 'Mengganti lampu yang mati', 'Memperbaiki papan informasi'],
         'cara' => 'Langsung kirim penyelesaian dengan foto hasil akhir. Tidak perlu mengirim tindak lanjut terlebih dahulu.',
         'status' => 'selesai'],
    ];

    $statusOtomatis = [
        ['status' => 'dilihat',
         'kapan' => 'Saat Anda pertama kali membuka detail laporan.',
         'arti' => 'Wisatawan tahu laporannya sudah dibaca pengelola.'],
        ['status' => 'ditindaklanjuti',
         'kapan' => 'Saat Anda mengirim formulir tindak lanjut.',
         'arti' => 'Wisatawan tahu perbaikan sedang dikerjakan.'],
        ['status' => 'selesai',
         'kapan' => 'Saat Anda mengirim formulir penyelesaian.',
         'arti' => 'Wisatawan tahu perbaikan sudah tuntas.'],
    ];

    $ketentuan = [
        ['ikon' => 'add_a_photo', 'judul' => 'Deskripsi dan foto wajib diisi',
         'isi' => "Formulir tidak bisa dikirim jika kosong. Foto harus berformat JPG, JPEG, atau PNG dengan ukuran maksimal {$maksFotoMb} MB."],
        ['ikon' => 'filter_center_focus', 'judul' => 'Sesuaikan foto dengan tahapnya',
         'isi' => 'Tindak lanjut berisi foto proses perbaikan. Penyelesaian berisi foto hasil akhir yang sudah bersih dan kokoh.'],
        ['ikon' => 'feed', 'judul' => 'Tulis dengan jelas',
         'isi' => 'Sebutkan perkiraan waktu pengerjaan, material yang diganti, dan nama penanggung jawab teknis.'],
    ];

    $yangPerluDiingat = [
        ['boleh' => true,  'isi' => 'Tindak lanjut boleh dikirim lebih dari sekali selama pekerjaan belum selesai.'],
        ['boleh' => true,  'isi' => 'Anda bisa mengedit atau menghapus pembaruan yang Anda buat sendiri, misalnya jika ada catatan yang salah tulis.'],
        ['boleh' => false, 'isi' => 'Anda tidak bisa mengubah laporan asli dari wisatawan.'],
        ['boleh' => false, 'isi' => 'Anda tidak bisa mengubah pembaruan yang dibuat pengelola lain.'],
    ];

    $faq = [
        ['tanya' => 'Apa yang terjadi jika saya menghapus formulir penyelesaian?',
         'jawab' => 'Status laporan dihitung ulang dari pembaruan yang tersisa. Jika masih ada tindak lanjut, statusnya kembali Ditindaklanjuti. Jika tidak ada, statusnya kembali Dilihat. Komentar pada pembaruan yang dihapus ikut terhapus.'],
        ['tanya' => 'Bisakah saya mengirim tindak lanjut lebih dari sekali?',
         'jawab' => 'Bisa, selama pekerjaan belum selesai. Setiap pengiriman harus berisi deskripsi dan foto, dan akan tampil berurutan di riwayat laporan.'],
        ['tanya' => 'Bagaimana jika lupa kata sandi atau akun bermasalah?',
         'jawab' => 'Hubungi Administrator Pusat SwaraWisata, karena akun pengelola dibuat oleh administrator. Jika Anda masih bisa masuk, kata sandi bisa diganti di halaman Profil.'],
    ];

    $kelasKartu = 'rounded-2xl bg-white p-6 shadow-[0_1px_2px_rgba(0,0,0,0.05)] sm:p-10';
    $kelasJudulBagian = 'font-heading text-2xl leading-8 font-bold tracking-[-0.6px] text-ink';
@endphp

<x-layouts.pengelola title="Panduan Pengelola">
    <div class="flex flex-col gap-10 py-5">
        {{-- ============ HERO ============ --}}
        <section class="relative overflow-hidden rounded-2xl bg-[linear-gradient(162deg,#e7eeff_0%,#f0f3ff_50%,#dee8ff_100%)] p-6 shadow-[0_1px_2px_rgba(0,0,0,0.05)] sm:p-10">
            <div aria-hidden="true" class="absolute -top-24 -right-20 size-80 rounded-full bg-primary/10 blur-[64px]"></div>
            <div aria-hidden="true" class="absolute right-32 -bottom-20 size-64 rounded-full bg-secondary/15 blur-[40px]"></div>

            <div class="relative flex max-w-3xl flex-col gap-2">
                <h1 class="max-w-[480px] font-heading text-4xl leading-[1.1] font-extrabold tracking-[-1.2px] text-ink sm:text-5xl">Panduan Menangani Laporan</h1>
                <p class="max-w-[500px] text-[17px] leading-7 text-muted">
                    Cara menangani laporan kerusakan dari wisatawan di {{ $destinasi ? $nama : 'destinasi Anda' }}, dari laporan masuk sampai selesai.
                </p>
            </div>
        </section>

        {{-- ============ LANGKAH ============ --}}
        <section class="flex flex-col gap-4">
            <h2 class="{{ $kelasJudulBagian }}">Langkah Menangani Laporan</h2>

            <ol class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($langkah as $item)
                    <li class="relative flex flex-col justify-between gap-5 overflow-hidden rounded-xl bg-white p-6 shadow-[0_1px_2px_rgba(0,0,0,0.05)]">
                        <span aria-hidden="true" class="absolute inset-y-0 left-0 w-1.5 {{ $item['garis'] }}"></span>

                        <div class="flex flex-col gap-1">
                            <span class="flex size-10 items-center justify-center rounded-full font-heading text-base leading-6 font-bold {{ $item['nomor'] }}">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <h3 class="pt-3 font-heading text-base leading-6 font-semibold text-ink">{{ $item['judul'] }}</h3>
                            <p class="text-[13px] leading-[21px] text-muted">{{ $item['isi'] }}</p>
                        </div>

                        <p class="flex items-center gap-1.5 font-heading text-xs leading-4 font-semibold {{ $item['warna'] }}">
                            <x-icon :name="$item['ikon']" size="16" /> {{ $item['label'] }}
                        </p>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- ============ PERBEDAAN TINDAK LANJUT & PENYELESAIAN ============ --}}
        <section class="flex flex-col gap-6 {{ $kelasKartu }}">
            <div>
                <p class="font-heading text-[11px] leading-[14px] font-bold tracking-[1.1px] text-primary uppercase">Pilih Jenis Formulir</p>
                <h2 class="{{ $kelasJudulBagian }}">Kapan Memakai Tindak Lanjut atau Penyelesaian?</h2>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($jalurPenanganan as $jalur)
                    <div class="flex flex-col gap-4 rounded-xl bg-soft p-6">
                        <div class="flex items-center gap-2">
                            <x-icon :name="$jalur['ikon']" size="22" class="text-primary" />
                            <h3 class="font-heading text-lg leading-7 font-semibold text-ink">{{ $jalur['judul'] }}</h3>
                        </div>

                        <p class="text-[15px] leading-6 text-ink">{{ $jalur['untuk'] }}</p>

                        <div class="flex flex-col gap-2">
                            <p class="font-heading text-xs leading-4 font-semibold tracking-[0.6px] text-muted uppercase">Contoh</p>
                            <ul class="flex list-disc flex-col gap-1 pl-5 text-[13px] leading-[18px] text-muted">
                                @foreach ($jalur['contoh'] as $contoh)
                                    <li>{{ $contoh }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <p class="text-[13px] leading-[18px] text-muted">
                            <span class="font-semibold text-ink">Yang dilakukan:</span> {{ $jalur['cara'] }}
                        </p>

                        <div class="mt-auto flex items-center gap-2 pt-2">
                            <span class="text-xs font-semibold text-muted">Status setelah dikirim:</span>
                            <x-status-badge :status="$jalur['status']" size="sm" />
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="rounded-xl bg-soft-blue/60 p-4 text-[13px] leading-[18px] text-ink">
                <span class="font-semibold">Pilih sesuai kebutuhan perbaikan:</span> jika pekerjaan perlu beberapa tahap, kirim tindak lanjut dulu. Jika bisa langsung dituntaskan, kirim penyelesaian.
            </p>
        </section>

        {{-- ============ STATUS OTOMATIS ============ --}}
        <section class="flex flex-col gap-6 {{ $kelasKartu }}">
            <h2 class="{{ $kelasJudulBagian }}">Status yang Berubah Sendiri</h2>
            <p class="-mt-4 text-[15px] leading-6 text-muted">Anda tidak perlu mengubah status secara manual. Sistem mengubahnya sesuai aksi berikut.</p>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-[13px] leading-[18px]">
                    <thead class="bg-soft font-heading text-xs leading-4 font-bold text-ink">
                        <tr>
                            <th scope="col" class="w-40 rounded-l-lg px-4 py-3.5">Status</th>
                            <th scope="col" class="px-4 py-3.5">Kapan berubah</th>
                            <th scope="col" class="rounded-r-lg px-4 py-3.5">Artinya bagi wisatawan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-soft-strong">
                        @foreach ($statusOtomatis as $baris)
                            <tr class="align-top">
                                <td class="px-4 py-4"><x-status-badge :status="$baris['status']" size="sm" /></td>
                                <td class="px-4 py-4 text-muted">{{ $baris['kapan'] }}</td>
                                <td class="px-4 py-4 text-ink">{{ $baris['arti'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- ============ ATURAN FORMULIR + YANG PERLU DIINGAT ============ --}}
        <section class="grid items-start gap-6 lg:grid-cols-2">
            <div class="flex flex-col gap-4 {{ $kelasKartu }}">
                <h3 class="font-heading text-xl leading-7 font-semibold text-ink">Aturan Mengisi Formulir</h3>

                <ul class="flex flex-col gap-4">
                    @foreach ($ketentuan as $item)
                        <li class="flex gap-2 rounded-xl bg-soft p-2">
                            <x-icon :name="$item['ikon']" size="22" class="text-primary" />
                            <div class="flex flex-col gap-0.5">
                                <p class="font-heading text-sm leading-5 font-semibold text-ink">{{ $item['judul'] }}</p>
                                <p class="text-[13px] leading-[18px] text-muted">{{ $item['isi'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-soft-strong p-2 pt-3">
                    <p class="text-[13px] leading-[18px] text-muted">Format foto yang diterima:</p>
                    <span class="rounded-md bg-white px-2.5 py-1 font-heading text-[13px] leading-[18px] font-semibold text-primary">JPG, JPEG, PNG</span>
                </div>
            </div>

            <div class="flex flex-col gap-4 {{ $kelasKartu }}">
                <h3 class="font-heading text-xl leading-7 font-semibold text-ink">Yang Perlu Diingat</h3>

                <ul class="flex flex-col gap-2">
                    @foreach ($yangPerluDiingat as $item)
                        <li @class(['flex gap-2 rounded-xl p-2 text-[13px] leading-[18px] text-ink', 'bg-soft' => $item['boleh'], 'bg-soft-blue/60' => ! $item['boleh']])>
                            <x-icon :name="$item['boleh'] ? 'check_circle' : 'info'" size="20" @class(['text-primary' => $item['boleh'], 'text-muted' => ! $item['boleh']]) />
                            <p>{{ $item['isi'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ============ CONTOH TAMPILAN UNTUK WISATAWAN ============ --}}
        <section class="grid items-center gap-6 lg:grid-cols-2 {{ $kelasKartu }}">
            <div class="flex flex-col gap-2">
                <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-soft-strong px-3 py-1 font-heading text-[11px] leading-[14px] font-bold text-primary uppercase">
                    <x-icon name="visibility" size="16" /> Contoh Tampilan
                </span>
                <h3 class="pt-0.5 {{ $kelasJudulBagian }}">Yang Dilihat Wisatawan</h3>
                <p class="text-[15px] leading-6 text-muted">
                    Setiap formulir yang Anda kirim langsung muncul di riwayat penanganan laporan. Wisatawan bisa melihat foto, deskripsi, dan tanggalnya.
                </p>
                <ul class="flex flex-col gap-1 pt-2 text-[13px] leading-[18px] text-ink">
                    <li class="flex items-center gap-2"><x-icon name="done_all" size="18" class="text-primary" /> Foto tampil bersama tanggal dan jam pengiriman</li>
                    <li class="flex items-center gap-2"><x-icon name="done_all" size="18" class="text-primary" /> Nama akun pengelola tercantum di setiap pembaruan</li>
                </ul>
            </div>

            {{-- Kartu contoh: memakai pembaruan penyelesaian terbaru di destinasi ini bila sudah ada --}}
            <div class="flex flex-col gap-2 rounded-xl bg-soft p-4 drop-shadow-[0_1px_1px_rgba(0,0,0,0.05)] sm:p-6">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex min-w-0 items-center gap-2">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-primary text-xs leading-4 font-semibold text-white">{{ $inisialDestinasi }}</span>
                        <div class="min-w-0">
                            <p class="truncate font-heading text-xs leading-4 font-semibold text-ink">{{ $destinasi ? $nama : 'Pengelola Destinasi' }}</p>
                            <p class="font-heading text-[11px] leading-[14px] font-bold text-muted">
                                Pembaruan • {{ $contohPembaruan?->created_at?->locale('id')->diffForHumans() ?? 'Contoh tampilan' }}
                            </p>
                        </div>
                    </div>
                    <span class="shrink-0 rounded-full bg-mint px-2.5 py-0.5 font-heading text-[11px] leading-[14px] font-bold text-[#002117]">Selesai</span>
                </div>

                <p class="text-[13px] leading-[18px] text-muted italic">
                    "{{ $contohPembaruan ? \Illuminate\Support\Str::limit($contohPembaruan->deskripsi, 140) : 'Pagar pengaman kayu sudah diganti dengan balok baru dan diperkuat dengan pengikat baja.' }}"
                </p>

                <div class="relative h-44 overflow-hidden rounded-lg bg-soft-blue shadow-[0_1px_2px_rgba(0,0,0,0.05)]">
                    <x-icon name="landscape" size="40" class="absolute inset-0 m-auto text-line" />
                    @if ($fotoContoh)
                        <img src="{{ $fotoContoh }}" alt="Contoh foto hasil perbaikan" class="absolute inset-0 size-full object-cover" onerror="this.remove()">
                    @endif
                    <span class="absolute bottom-2 left-2 flex items-center gap-1 rounded bg-admin/85 px-2 py-1 font-heading text-[11px] leading-[14px] font-semibold text-white backdrop-blur-md">
                        <x-icon name="photo_camera" size="14" /> Foto hasil perbaikan
                    </span>
                </div>

                <div class="flex items-center justify-between gap-2 pt-2 font-heading text-[11px] leading-[14px] font-bold text-primary">
                    <span class="flex items-center gap-1"><x-icon name="check_circle" size="14" /> Dilihat</span>
                    <span aria-hidden="true" class="h-0.5 max-w-10 flex-1 bg-primary"></span>
                    <span class="flex items-center gap-1"><x-icon name="check_circle" size="14" /> Ditindaklanjuti</span>
                    <span aria-hidden="true" class="h-0.5 max-w-10 flex-1 bg-primary"></span>
                    <span class="flex items-center gap-1"><x-icon name="check_circle" size="14" /> Selesai</span>
                </div>
            </div>
        </section>

        {{-- ============ FAQ ============ --}}
        <section class="flex flex-col gap-6">
            <div class="flex flex-wrap items-end justify-between gap-2">
                <div>
                    <p class="font-heading text-[11px] leading-[14px] font-bold tracking-[1.1px] text-primary uppercase">Tanya Jawab</p>
                    <h2 class="{{ $kelasJudulBagian }}">Pertanyaan yang Sering Ditanyakan</h2>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                @foreach ($faq as $item)
                    <details class="group rounded-xl bg-white shadow-[0_1px_2px_rgba(0,0,0,0.05)]">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-6 font-heading text-base leading-6 font-semibold text-ink [&::-webkit-details-marker]:hidden">
                            {{ $item['tanya'] }}
                            <x-icon name="expand_more" size="22" class="text-primary transition group-open:rotate-180" />
                        </summary>
                        <p class="-mt-2 px-6 pb-6 text-sm leading-6 text-muted">{{ $item['jawab'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>

        {{-- ============ AJAKAN BERTINDAK ============ --}}
        <section class="flex flex-col justify-between gap-6 rounded-2xl bg-primary p-6 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-2px_rgba(0,0,0,0.1)] sm:p-10 lg:flex-row lg:items-center">
            <div class="flex flex-col gap-1">
                <h3 class="pt-0.5 font-heading text-2xl leading-8 font-bold tracking-[-0.6px] text-white">Siap Menangani Laporan?</h3>
                <p class="max-w-xl text-[15px] leading-[22px] text-[#a8ffdf]">
                    Periksa laporan dari wisatawan di {{ $nama }} secara berkala agar setiap kerusakan segera ditangani.
                </p>
            </div>

            <div class="flex shrink-0 flex-wrap gap-3">
                <a href="{{ $link('pengelola.laporan.index') }}"
                   class="flex items-center gap-2 rounded-lg bg-white px-6 py-3 font-heading text-sm leading-5 font-semibold text-primary shadow-[0_4px_6px_-1px_rgba(0,0,0,0.1),0_2px_4px_-2px_rgba(0,0,0,0.1)] transition hover:bg-soft">
                    <x-icon name="assignment" size="18" /> Buka Daftar Laporan
                </a>
                <a href="{{ $link('pengelola.dashboard') }}"
                   class="flex items-center gap-2 rounded-lg bg-primary-soft px-4 py-3 font-heading text-sm leading-5 font-semibold text-white transition hover:brightness-110">
                    <x-icon name="grid_view" size="18" /> Kembali ke Dashboard
                </a>
            </div>
        </section>
    </div>
</x-layouts.pengelola>
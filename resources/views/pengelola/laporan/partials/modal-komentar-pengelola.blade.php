
{{-- =========================================================
     MODAL KOMENTAR PENGELOLA (VERSI DINAMIS)
     Isi daftar komentar diambil JavaScript dari <template>
     di bagian bawah file ini, sesuai data-riwayat-id tombol.
========================================================== --}}

<div
    id="modal-komentar-pengelola"
    class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/50 p-4"
>
    <div class="flex h-[684px] max-h-[90vh] w-full max-w-[672px] flex-col overflow-hidden rounded-2xl bg-white shadow-xl">

        {{-- Header --}}
        <div class="flex shrink-0 items-start justify-between gap-4 border-b border-line px-5 py-4">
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
        <div class="shrink-0 border-t border-line px-5 py-4">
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
                            class="text-sm font-semibold text-ink"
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
                        class="w-full resize-none rounded-xl border border-line bg-white px-4 py-2 text-sm leading-5 text-ink placeholder:text-sm placeholder:text-placeholder focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                        required
                        disabled
                    ></textarea>
                </div>

                {{-- Tombol --}}
                <div class="mt-3 flex flex-col-reverse justify-end gap-3 sm:flex-row">
                    <button
                        type="button"
                        data-tutup-komentar-pengelola
                        class="rounded-xl bg-soft-blue px-4 py-2 text-sm font-semibold text-ink transition hover:opacity-80 cursor-pointer"
                    >
                        Batal
                    </button>

                    <x-button type="submit" size="md" icon-left="send">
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
                class="rounded-xl border border-line bg-white p-4"
            >

                {{-- Informasi penulis komentar --}}
                <div class="flex items-start justify-between gap-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-soft-blue font-semibold text-ink">
                            {{ strtoupper(substr($komentar->penulis->username ?? 'P', 0, 1)) }}
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-semibold text-ink">
                                    {{ $komentar->penulis->username ?? 'Pengguna' }}
                                </span>

                                @if ((int) $komentar->id_akun === (int) $laporan->id_akun)
                                    <span class="rounded-full bg-mint/50 px-2 py-0.5 text-xs font-medium text-primary">
                                        Pelapor
                                    </span>
                                @endif
                            </div>

                            <p class="mt-0.5 text-xs text-subtle">
                                {{ $komentar->created_at->timezone('Asia/Makassar')->locale('id')->translatedFormat('j F Y, H:i') }} WITA
                            </p>
                        </div>
                    </div>

                    <span class="shrink-0 text-xs text-subtle">
                        #{{ $komentar->id_komentar }}
                    </span>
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
                            class="mt-3 rounded-lg bg-soft p-3"
                        >

                            {{-- Identitas pengelola --}}
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex min-w-0 items-center gap-2">
                                    <x-icon name="reply" class="text-primary" />
                                    <p class="text-sm font-semibold text-primary">
                                        {{ $balasan->penulis->username ?? 'Pengelola' }}
                                    </p>

                                    <span class="inline-flex items-center rounded-full bg-mint/50 px-2 py-0.5 text-xs font-semibold text-primary">
                                        Tanggapan Resmi
                                    </span>
                                </div>

                                <p class="shrink-0 text-right text-xs text-subtle">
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

                                <div class="mt-1 flex justify-end gap-0">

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
                                        class="flex h-6 w-6 items-center justify-center p-0 text-primary/80 transition hover:text-primary cursor-pointer"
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
                                        class="flex h-6 w-6 items-center justify-center p-0 text-danger/80 transition hover:text-danger cursor-pointer"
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

                        <span class="rounded-lg bg-soft px-3 py-2 text-xs font-semibold text-muted">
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

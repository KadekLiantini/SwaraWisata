{{--
    Modal konfirmasi keluar (logout) untuk semua peran. Sudah dipasang di layout public, pengelola, dan admin.
    Semua form yang mengarah ke route('logout') otomatis meminta konfirmasi lewat resources/js/konfirmasi-logout.js,
    jadi tombol logout yang sudah ada tidak perlu diubah.
--}}
@auth
    @php
        $akun = auth()->user();
        $pesan = match ($akun->role) {
            'pengelola' => 'Anda perlu masuk kembali untuk melihat dan menindaklanjuti laporan di destinasi Anda.',
            'admin'     => 'Anda perlu masuk kembali untuk mengelola data destinasi, kategori, dan akun pengelola.',
            default     => 'Anda perlu masuk kembali untuk mengirim laporan dan memantau perkembangannya.',
        };
    @endphp

    <dialog id="dialog-logout" data-url-logout="{{ route('logout') }}"
            aria-labelledby="judul-dialog-logout" aria-describedby="isi-dialog-logout"
            class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-white p-0 shadow-2xl backdrop:bg-ink/50 backdrop:backdrop-blur-sm open:animate-[muncul-dialog_200ms_ease-out]">
        <div class="flex flex-col items-center gap-4 p-6 text-center">
            <span class="flex size-14 items-center justify-center rounded-full bg-danger-soft text-danger">
                <x-icon name="logout" size="28" />
            </span>

            <div class="flex flex-col gap-1">
                <h2 id="judul-dialog-logout" class="font-heading text-xl leading-7 font-bold text-ink">Keluar dari SwaraWisata?</h2>
                <p id="isi-dialog-logout" class="text-[13px] leading-5 text-muted">
                    Anda sedang masuk sebagai <span class="font-semibold text-ink">{{ '@'.$akun->username }}</span>. {{ $pesan }}
                </p>
            </div>

            <div class="grid w-full grid-cols-2 gap-2 pt-2">
                <button type="button" data-logout-batal autofocus
                        class="rounded-lg bg-soft px-4 py-2.5 font-heading text-sm leading-5 font-semibold text-ink transition hover:bg-soft-strong">
                    Batal
                </button>
                <button type="button" data-logout-ya
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-danger px-4 py-2.5 font-heading text-sm leading-5 font-semibold text-white transition hover:brightness-110">
                    <x-icon name="logout" size="16" /> Ya, Keluar
                </button>
            </div>
        </div>
    </dialog>
@endauth
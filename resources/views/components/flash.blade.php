{{--
    Notifikasi pesan session (toast). Sudah dipasang di semua layout.
    Dari controller: return back()->with('success', 'Laporan berhasil dikirim');
    Kunci yang didukung: success, error, info
    Muncul di pojok kanan atas, hilang otomatis (resources/js/toast.js), bisa ditutup manual.
--}}
@php
    $gaya = [
        'success' => ['ikon' => 'check_circle', 'warna' => 'text-primary', 'garis' => 'bg-primary', 'judul' => 'Berhasil', 'durasi' => 4000],
        'info'    => ['ikon' => 'info',         'warna' => 'text-primary', 'garis' => 'bg-primary', 'judul' => 'Informasi', 'durasi' => 5000],
        'error'   => ['ikon' => 'error',        'warna' => 'text-danger',  'garis' => 'bg-danger',  'judul' => 'Gagal',     'durasi' => 7000],
    ];
@endphp

@if (session()->hasAny(array_keys($gaya)))
    <div class="pointer-events-none fixed inset-x-4 top-2 z-[60] flex flex-col items-center gap-3">
        @foreach ($gaya as $jenis => $g)
            @if (session($jenis))
                <div data-toast data-durasi="{{ $g['durasi'] }}"
                     role="{{ $jenis === 'error' ? 'alert' : 'status' }}" aria-live="{{ $jenis === 'error' ? 'assertive' : 'polite' }}"
                     class="pointer-events-auto relative w-full max-w-md translate-y-6 overflow-hidden rounded-xl bg-white opacity-0 shadow-xl ring-1 ring-black/5 transition duration-300 ease-out data-[tampil]:translate-y-0 data-[tampil]:opacity-100">
                    <div class="flex items-start gap-3 p-4 pr-10">
                        <x-icon :name="$g['ikon']" size="22" filled class="mt-px shrink-0 {{ $g['warna'] }}" />
                        <div class="min-w-0">
                            <p class="font-heading text-sm leading-5 font-semibold text-ink">{{ $g['judul'] }}</p>
                            <p class="text-[13px] leading-[18px] text-muted">{{ session($jenis) }}</p>
                        </div>
                    </div>
                    <button type="button" data-toast-tutup aria-label="Tutup notifikasi"
                            class="absolute top-3 right-3 rounded-md p-1 text-subtle transition hover:bg-soft hover:text-ink">
                        <x-icon name="close" size="18" />
                    </button>
                    {{-- Garis sisa waktu --}}
                    <span data-toast-sisa class="absolute bottom-0 left-0 h-1 w-full origin-left {{ $g['garis'] }}"></span>
                </div>
            @endif
        @endforeach
    </div>
@endif
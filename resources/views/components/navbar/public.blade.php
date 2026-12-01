{{--
    Header halaman publik & wisatawan (Figma: Header di Registrasi / DESIGN SYSTEM).
    - Tamu: tombol "Masuk" (atau "Daftar" bila cta="register", tanpa tombol bila cta="none").
    - Sudah login: avatar + username + menu dropdown.
    Slot opsional untuk tautan menu di tengah (dipakai landing page):
      <x-navbar.public><a href="#cara-kerja">Cara Kerja</a></x-navbar.public>
--}}
@props([
    'cta' => 'login',
    'transparan' => false, // BARU
])

@php
    $akun = auth()->user();
    $link = fn (string $route) => Route::has($route) ? route($route) : '#';
@endphp

<header
    @if ($transparan) data-navbar-transparan @else data-solid @endif
    {{ $attributes->class([
        'group/nav fixed inset-x-0 top-0 z-40 transition-[background-color,box-shadow] duration-300',
        'data-[solid]:bg-page/90 data-[solid]:shadow-[0_1px_8px_rgba(0,0,0,0.04)] data-[solid]:backdrop-blur-xl',
    ]) }}>
    <div class="mx-auto flex h-20 w-full max-w-[1280px] items-center justify-between gap-6 px-4 sm:px-8">
        @if ($transparan)
            {{-- BARU: logo putih saat transparan, logo hijau saat solid --}}
            <span class="block group-data-[solid]/nav:hidden"><x-logo variant="white" /></span>
            <span class="hidden group-data-[solid]/nav:block"><x-logo /></span>
        @else
            <x-logo />
        @endif

        @if ($slot->isEmpty() && $akun?->isWisatawan())
            <nav class="hidden md:flex">
            </nav>
        @elseif ($slot->isNotEmpty())
            <nav class="hidden items-center gap-6 font-heading text-sm leading-5 font-semibold text-white/90 group-data-[solid]/nav:text-muted md:flex [&_a]:transition [&_a:hover]:text-secondary group-data-[solid]/nav:[&_a:hover]:text-primary">
                {{ $slot }}
            </nav>
        @endif

        @auth
            <details class="group relative">
                <summary class="flex cursor-pointer list-none items-center gap-2 rounded-xl p-1 pr-2 transition hover:bg-soft [&::-webkit-details-marker]:hidden">
                    <span class="flex size-10 items-center justify-center rounded-full bg-primary text-white shadow-sm">
                        <x-icon name="person" size="16" />
                    </span>
                    <span class="hidden max-w-36 truncate font-heading text-sm leading-[17.5px] font-semibold text-white group-data-[solid]/nav:text-ink sm:block">{{ $akun->username }}</span>
                    <x-icon name="expand_more" size="20" class="text-subtle transition group-open:rotate-180" />
                </summary>

                <div class="absolute right-0 mt-2 w-56 rounded-xl bg-white p-2 shadow-lg ring-1 ring-black/5">
                    @if ($akun->isWisatawan())
                        <a href="{{ $link('wisatawan.profil') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 font-heading text-sm font-semibold text-muted hover:bg-soft hover:text-primary">
                            <x-icon name="account_circle" size="18" /> Profil Saya
                        </a>
                    @else
                        <a href="{{ $akun->dashboardRoute() }}" class="flex items-center gap-2 rounded-lg px-3 py-2 font-heading text-sm font-semibold text-muted hover:bg-soft hover:text-primary">
                            <x-icon name="grid_view" size="18" /> Dashboard
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-line/30 pt-1">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 font-heading text-sm font-semibold text-danger hover:bg-danger-soft/50">
                            <x-icon name="logout" size="18" /> Keluar
                        </button>
                    </form>
                </div>
            </details>
        @else
            @if ($cta === 'landing')
                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}" class="rounded-lg bg-primary px-4 py-2 font-heading text-sm leading-5 font-semibold text-white transition hover:bg-primary-hover">Masuk</a>
                    <a href="{{ route('register') }}" aria-label="Daftar akun wisatawan" title="Daftar akun"
                    class="flex items-center justify-center gap-2 rounded-lg border border-white bg-transparent px-4 py-2 font-heading text-sm leading-5 font-semibold text-white transition
                            hover:border-primary-hover hover:bg-primary-hover
                            group-data-[solid]/nav:border-primary group-data-[solid]/nav:text-primary
                            group-data-[solid]/nav:hover:bg-primary group-data-[solid]/nav:hover:text-white">
                        <x-icon name="person" size="14" />
                        Daftar
                    </a>
                </div>
            @elseif ($cta === 'login')
                <x-button :href="route('login')" size="sm" icon-left="login">Masuk</x-button>
            @endif
        @endauth
    </div>
</header>

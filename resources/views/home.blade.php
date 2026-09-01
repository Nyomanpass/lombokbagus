<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Pengalaman tour Gili Trawangan bersama local host Lombok. Snorkeling, island hopping, dan sunset trip yang dirancang personal.">
    <title>Lombok Bagus — Gili, at your own rhythm.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-[#f4f8fa] text-[#062d4b] antialiased">
    <header
        x-data="{ scrolled: false, mobile: false, packages: false, account: false }"
        x-init="scrolled = window.scrollY > 40"
        @scroll.window="scrolled = window.scrollY > 40"
        :class="(scrolled || mobile) ? 'bg-[#031f39]/90 shadow-lg shadow-[#021a30]/20 backdrop-blur-md' : 'bg-transparent'"
        class="fixed inset-x-0 top-0 z-50 transition duration-300"
    >
        <nav class="site-wrap flex items-center justify-between gap-3 text-white transition-all duration-300" :class="(scrolled || mobile) ? 'h-16 sm:h-20' : 'h-20 sm:h-24'" aria-label="Navigasi utama">
            <a href="#home" class="flex items-center gap-2.5 font-display text-base font-semibold tracking-tight sm:gap-3 sm:text-xl">
                <span class="grid size-8 place-items-center rounded-full border border-white/40 bg-white/10 text-xs backdrop-blur sm:size-9 sm:text-base">LB</span>
                Lombok Bagus
            </a>

            <div class="hidden items-center gap-8 text-sm font-medium lg:flex">
                <div class="relative" @mouseenter="packages = true" @mouseleave="packages = false" @click.outside="packages = false">
                    <button type="button" @click="packages = !packages" :aria-expanded="packages ? 'true' : 'false'" class="nav-link flex items-center gap-2">
                        Paket wisata <i class="fa-solid fa-chevron-down text-[10px] transition" :class="packages && 'rotate-180'" aria-hidden="true"></i>
                    </button>
                    <div x-show="packages" x-transition.opacity x-cloak class="menu-panel left-1/2 w-80 -translate-x-1/2">
                        <p class="px-4 pb-2 pt-3 text-[10px] font-bold uppercase tracking-[.18em] text-[#8aa2b3]">Pilih paket, langsung pesan</p>
                        @foreach($tours as $tour)
                            <a href="{{ route('home', ['tour' => $tour->id]) }}#booking" class="menu-item justify-between">
                                <span class="min-w-0">
                                    <span class="block truncate">{{ $tour->name }}</span>
                                    <span class="block text-[11px] font-medium text-[#6c8495]">{{ $tour->duration }}</span>
                                </span>
                                <span class="shrink-0 text-xs font-bold text-[#f06f13]">Rp {{ number_format($tour->price, 0, ',', '.') }}</span>
                            </a>
                        @endforeach
                        <a href="#experiences" class="menu-item mt-1 border-t border-[#006aa6]/10 pt-3 text-[#006aa6]">
                            <i class="fa-solid fa-layer-group" aria-hidden="true"></i> Lihat semua paket
                        </a>
                    </div>
                </div>
                <a class="nav-link" href="#story">Cerita kami</a>
                <a class="nav-link" href="#reviews">Testimoni</a>
                <a class="nav-link" href="#faq">FAQ</a>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    <div class="relative hidden lg:block" @click.outside="account = false">
                        <button type="button" @click="account = !account" :aria-expanded="account ? 'true' : 'false'" class="flex items-center gap-2.5 rounded-full border border-white/25 bg-white/10 py-1.5 pl-1.5 pr-4 text-sm font-semibold backdrop-blur transition hover:border-white/50">
                            <span class="grid size-8 place-items-center rounded-full bg-[#ff841f] text-xs font-bold">{{ Str::of(auth()->user()->name)->substr(0, 1)->upper() }}</span>
                            <span class="max-w-28 truncate">{{ Str::of(auth()->user()->name)->before(' ') }}</span>
                            <i class="fa-solid fa-chevron-down text-[10px] transition" :class="account && 'rotate-180'" aria-hidden="true"></i>
                        </button>
                        <div x-show="account" x-transition.opacity x-cloak class="menu-panel right-0 w-60">
                            <p class="truncate px-4 pb-2 pt-3 text-[11px] text-[#6c8495]">Masuk sebagai <b class="text-[#062d4b]">{{ auth()->user()->email }}</b></p>
                            <a href="{{ route('customer.bookings.index') }}" class="menu-item"><i class="fa-regular fa-rectangle-list w-4" aria-hidden="true"></i> Booking saya</a>
                            @if(auth()->user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" class="menu-item"><i class="fa-solid fa-gauge-high w-4" aria-hidden="true"></i> Dashboard admin</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-[#006aa6]/10 pt-1">
                                @csrf
                                <button type="submit" class="menu-item w-full text-[#c2410c] hover:bg-orange-50 hover:text-[#9a3412]"><i class="fa-solid fa-arrow-right-from-bracket w-4" aria-hidden="true"></i> Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost hidden lg:inline-flex"><i class="fa-regular fa-circle-user" aria-hidden="true"></i> Masuk</a>
                @endauth

                <a href="#booking" class="shrink-0 rounded-full bg-[#ff841f] px-3.5 py-2 text-[11px] font-bold shadow-lg shadow-orange-950/20 transition hover:-translate-y-0.5 hover:bg-white hover:text-[#032b4f] sm:px-5 sm:py-2.5 sm:text-sm"><span class="hidden sm:inline">Pesan sekarang</span><span class="sm:hidden">Pesan</span> <i class="fa-solid fa-arrow-right ml-1.5 -rotate-45 sm:ml-2" aria-hidden="true"></i></a>

                <button type="button" @click="mobile = !mobile" :aria-expanded="mobile ? 'true' : 'false'" aria-label="Buka menu navigasi" class="grid size-10 shrink-0 place-items-center rounded-full border border-white/40 bg-white/10 backdrop-blur transition hover:bg-white/20 lg:hidden">
                    <i class="fa-solid text-sm" :class="mobile ? 'fa-xmark' : 'fa-bars'" aria-hidden="true"></i>
                </button>
            </div>
        </nav>

        <div x-show="mobile" x-transition.opacity x-cloak class="lg:hidden">
            <div class="site-wrap max-h-[calc(100svh-4rem)] overflow-y-auto border-t border-white/10 pb-6 pt-4">
                <p class="px-4 pb-1 text-[10px] font-bold uppercase tracking-[.18em] text-[#ffad58]">Paket wisata</p>
                @foreach($tours as $tour)
                    <a href="{{ route('home', ['tour' => $tour->id]) }}#booking" class="menu-item-dark">
                        <span class="min-w-0 truncate">{{ $tour->name }}</span>
                        <span class="shrink-0 text-xs text-[#ffad58]">Rp {{ number_format($tour->price, 0, ',', '.') }}</span>
                    </a>
                @endforeach

                <p class="mt-4 border-t border-white/10 px-4 pb-1 pt-4 text-[10px] font-bold uppercase tracking-[.18em] text-[#ffad58]">Jelajahi</p>
                @foreach([['#experiences', 'Semua paket'], ['#story', 'Cerita kami'], ['#reviews', 'Testimoni'], ['#faq', 'FAQ'], ['#contact', 'Kontak']] as $link)
                    <a href="{{ $link[0] }}" @click="mobile = false" class="menu-item-dark">{{ $link[1] }} <i class="fa-solid fa-arrow-right -rotate-45 text-xs text-white/40" aria-hidden="true"></i></a>
                @endforeach

                <div class="mt-4 grid gap-2 border-t border-white/10 pt-4">
                    @auth
                        <a href="{{ route('customer.bookings.index') }}" class="menu-item-dark"><span><i class="fa-regular fa-rectangle-list mr-3" aria-hidden="true"></i>Booking saya</span></a>
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="menu-item-dark"><span><i class="fa-solid fa-gauge-high mr-3" aria-hidden="true"></i>Dashboard admin</span></a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="menu-item-dark w-full text-[#ffad58]"><span><i class="fa-solid fa-arrow-right-from-bracket mr-3" aria-hidden="true"></i>Keluar</span></button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="menu-item-dark"><span><i class="fa-regular fa-circle-user mr-3" aria-hidden="true"></i>Masuk</span></a>
                        <a href="{{ route('register') }}" class="menu-item-dark"><span><i class="fa-solid fa-user-plus mr-3" aria-hidden="true"></i>Daftar akun</span></a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main>
        <section id="home" class="hero relative flex items-end overflow-hidden text-white">
            <img src="{{ asset('images/gambar5.jpeg') }}" alt="Menjelajah patung bawah laut Gili Meno" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(1,25,55,.88)_0%,rgba(1,46,87,.42)_48%,rgba(255,111,22,.08)_100%)]"></div>
            <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-[#031f39]/80 to-transparent"></div>
            <div class="site-wrap relative z-10 pb-12 pt-32 sm:pb-16 sm:pt-40 lg:pb-20">
                <div class="max-w-4xl">
                    <p class="mb-4 flex items-center gap-2.5 text-[10px] font-semibold uppercase tracking-[.2em] text-[#ffad58] sm:mb-6 sm:gap-3 sm:text-xs sm:tracking-[.24em]"><span class="h-px w-7 bg-current sm:w-10"></span> Curated by local island people</p>
                    <h1 class="font-display text-[2.25rem] font-medium leading-[1] tracking-[-.05em] sm:text-5xl md:text-6xl lg:text-[76px] lg:leading-[.95]">Dive into blue.<br><em class="font-normal text-[#ff9b3d]">Chase the sunset.</em></h1>
                    <p class="mt-5 max-w-xl text-sm leading-6 text-white/80 sm:mt-7 sm:text-base sm:leading-7">Bukan sekadar datang dan pulang. Rasakan pulau lewat laut yang jernih, cerita lokal, dan perjalanan kecil yang terasa personal.</p>
                    <div class="mt-7 flex flex-wrap items-center gap-3 sm:mt-9 sm:gap-4">
                        <a href="#experiences" class="btn-primary">Temukan pengalaman <i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i></a>
                        <a href="#story" class="group flex items-center gap-2.5 text-xs font-semibold sm:gap-3 sm:text-sm"><span class="grid size-9 place-items-center rounded-full border border-white/40 transition group-hover:border-[#ff8a24] group-hover:bg-[#ff8a24] sm:size-11"><i class="fa-solid fa-play text-[10px] sm:text-xs" aria-hidden="true"></i></span> Lihat cerita kami</a>
                    </div>
                </div>
                <div class="mt-10 grid max-w-2xl grid-cols-3 divide-x divide-white/25 border-t border-white/25 pt-5 sm:mt-14 sm:pt-6">
                    <div class="pr-2"><strong class="block font-display text-lg sm:text-2xl">4.9/5</strong><span class="text-[10px] leading-tight text-white/65 sm:text-xs">dari 300+ tamu</span></div>
                    <div class="pl-3 pr-2 sm:pl-6"><strong class="block font-display text-lg sm:text-2xl">100%</strong><span class="text-[10px] leading-tight text-white/65 sm:text-xs">local host</span></div>
                    <div class="pl-3 sm:pl-6"><strong class="block font-display text-lg sm:text-2xl">Small</strong><span class="text-[10px] leading-tight text-white/65 sm:text-xs">group, big moments</span></div>
                </div>
            </div>
            <a href="#experiences" class="absolute bottom-12 right-8 hidden size-16 animate-bounce place-items-center rounded-full border border-white/40 text-xl lg:grid" aria-label="Gulir ke bawah"><i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
        </section>

        <section id="experiences" class="py-16 sm:py-20 lg:py-32">
            <div class="site-wrap">
                <div class="mb-10 flex flex-col justify-between gap-5 sm:mb-14 sm:gap-6 md:flex-row md:items-end">
                    <div><p class="eyebrow">Pilihan perjalanan</p><h2 class="section-title">One island.<br><em>Many stories.</em></h2></div>
                    <p class="max-w-md text-sm leading-7 text-[#527086]">Dari biru terdalam sampai senja paling hangat. Pilih perjalananmu, kami urus sisanya.</p>
                </div>
                <div class="grid gap-6 lg:grid-cols-3">
                    @foreach($tours as $index => $tour)
                        <article class="tour-card group {{ $index === 0 ? 'lg:col-span-2' : '' }}">
                            <div class="relative h-[22rem] overflow-hidden rounded-[1.75rem] sm:h-80 {{ $index === 0 ? 'lg:h-[470px]' : 'lg:h-[470px]' }}">
                                <img src="{{ asset(['images/gambar5.jpeg', 'images/gambar2.jpeg', 'images/gambar8.jpeg'][$index] ?? 'images/gambar.jpeg') }}" alt="{{ $tour->name }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#031f39]/95 via-[#004d78]/5 to-black/10"></div>
                                <span class="absolute left-5 top-5 rounded-full bg-[#ff841f] px-4 py-2 text-[10px] font-bold uppercase tracking-[.16em] text-white shadow-lg shadow-orange-950/20">{{ $tour->eyebrow }}</span>
                                <div class="absolute inset-x-0 bottom-0 p-5 text-white sm:p-7 lg:p-9">
                                    <p class="mb-2 text-xs uppercase tracking-[.16em] text-white/65">{{ $tour->duration }}</p>
                                    <h3 class="font-display text-2xl font-medium tracking-tight sm:text-3xl lg:text-4xl">{{ $tour->name }}</h3>
                                    <p class="mt-3 max-w-xl text-sm leading-6 text-white/70">{{ $tour->description }}</p>
                                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-white/20 pt-5">
                                        <p><span class="text-xs text-white/60">mulai dari</span><br><strong>Rp {{ number_format($tour->price, 0, ',', '.') }}</strong></p>
                                        {{-- Memilih paket di form booking tanpa memuat ulang halaman; anchor tetap bekerja bila JS mati. --}}
                                        <a x-data href="#booking" @click="Livewire.dispatch('select-tour', { tourId: {{ $tour->id }} })" class="inline-flex items-center gap-2.5 rounded-full bg-white/10 px-5 py-3 text-xs font-bold text-white ring-1 ring-white/40 backdrop-blur transition hover:bg-[#ff8a24] hover:ring-[#ff8a24] sm:text-sm">
                                            Pesan paket ini <i class="fa-solid fa-arrow-right -rotate-45 text-xs" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach

                    @php
                        /** Kartu pertama memakai 2 kolom, jadi total unit kolom = jumlah tour + 1. */
                        $emptySlots = (3 - (($tours->count() + 1) % 3)) % 3;
                        $fillers = [
                            ['images/gambar3.jpeg', 'Punya rencana sendiri?', 'Susun rute, jam berangkat, dan isi tripmu bersama island planner kami.', 'Custom private trip', '#booking'],
                            ['images/gambar4.jpeg', 'Patung bawah laut', 'Tambahkan sesi snorkeling ke Gili Meno statues di trip pilihanmu.', 'Snorkeling add-on', '#snorkeling'],
                        ];
                    @endphp

                    @foreach(array_slice($fillers, 0, $emptySlots) as $filler)
                        <a href="{{ $filler[4] }}" class="group block">
                            <div class="relative h-[22rem] overflow-hidden rounded-[1.75rem] sm:h-80 lg:h-[470px]">
                                <img src="{{ asset($filler[0]) }}" alt="{{ $filler[1] }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#031f39]/95 via-[#004d78]/5 to-black/10"></div>
                                <span class="absolute left-5 top-5 rounded-full border border-white/40 bg-white/10 px-4 py-2 text-[10px] font-bold uppercase tracking-[.16em] text-white backdrop-blur">{{ $filler[3] }}</span>
                                <div class="absolute inset-x-0 bottom-0 p-5 text-white sm:p-7 lg:p-9">
                                    <h3 class="font-display text-2xl font-medium tracking-tight sm:text-3xl">{{ $filler[1] }}</h3>
                                    <p class="mt-3 text-sm leading-6 text-white/70">{{ $filler[2] }}</p>
                                    <div class="mt-6 flex items-center justify-between border-t border-white/20 pt-5">
                                        <span class="text-sm font-bold">Atur bersama kami</span>
                                        <span class="grid size-12 place-items-center rounded-full border border-white/40 transition group-hover:border-[#ff8a24] group-hover:bg-[#ff8a24]"><i class="fa-solid fa-arrow-right -rotate-45 text-base" aria-hidden="true"></i></span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="overflow-hidden bg-[#006aa6] py-5 text-white">
            <div class="animate-marquee flex min-w-max items-center gap-10 text-xs font-bold uppercase tracking-[.3em]"><span>Snorkel the blue</span><i class="fa-solid fa-star-of-life text-[#ff9138]" aria-hidden="true"></i><span>Meet the island</span><i class="fa-solid fa-star-of-life text-[#ff9138]" aria-hidden="true"></i><span>Chase golden hour</span><i class="fa-solid fa-star-of-life text-[#ff9138]" aria-hidden="true"></i><span>Travel with locals</span><i class="fa-solid fa-star-of-life text-[#ff9138]" aria-hidden="true"></i><span>Snorkel the blue</span><i class="fa-solid fa-star-of-life text-[#ff9138]" aria-hidden="true"></i><span>Meet the island</span></div>
        </section>

        <section id="story" class="relative overflow-hidden bg-[#f4f8fa] py-16 text-[#062d4b] sm:py-20 lg:py-28">
            <div class="absolute -right-40 top-10 size-[520px] rounded-full bg-[#21c4e8]/10 blur-3xl"></div>
            <div class="site-wrap grid items-center gap-10 sm:gap-16 lg:grid-cols-[.9fr_1.1fr]">
                <div class="relative mx-auto w-full max-w-lg">
                    <div class="overflow-hidden rounded-[12rem_12rem_2rem_2rem] border border-[#006aa6]/10 shadow-2xl shadow-[#032b4f]/10"><img src="{{ asset('images/gambar2.jpeg') }}" alt="Snorkeling bersama penyu di perairan Gili" class="aspect-[4/5] w-full object-cover"></div>
                    <div class="absolute -bottom-7 -right-3 grid size-32 place-items-center rounded-full bg-[#ff841f] text-center text-white shadow-xl shadow-orange-950/30"><span class="text-xs font-semibold leading-5">DARI LOMBOK<br>UNTUK DUNIA<br><i class="fa-solid fa-earth-asia text-xl" aria-hidden="true"></i></span></div>
                </div>
                <div><p class="eyebrow">Lebih dekat, lebih bermakna</p><h2 class="section-title">Travel like a guest.<br><em>Leave like a friend.</em></h2><p class="mt-8 max-w-xl text-base leading-8 text-[#58768b]">Kami lahir dan tumbuh di Lombok. Bagi kami, pulau ini bukan latar foto—ini rumah. Karena itu setiap perjalanan dipandu oleh orang lokal, mendukung usaha kecil, dan menjaga laut yang memberi kami kehidupan.</p>
                    <div class="mt-10 grid grid-cols-3 gap-4 border-t border-[#062d4b]/10 pt-8"><div><b class="font-display text-2xl sm:text-3xl text-[#007db5]">8+</b><p class="mt-1 text-xs text-[#6c8495]">tahun bercerita</p></div><div><b class="font-display text-2xl sm:text-3xl text-[#ff841f]">2.4k</b><p class="mt-1 text-xs text-[#6c8495]">happy travelers</p></div><div><b class="font-display text-2xl sm:text-3xl text-[#007db5]">12</b><p class="mt-1 text-xs text-[#6c8495]">local partners</p></div></div>
                </div>
            </div>
        </section>

        <section class="bg-white pb-16 text-[#062d4b] sm:pb-20 lg:pb-28">
            <div class="site-wrap">
                <div class="mb-8 flex items-end justify-between gap-6 border-t border-[#062d4b]/10 pt-12 sm:mb-10 sm:pt-16"><div><p class="eyebrow text-[#007db5]">Island frames</p><h2 class="font-display text-[1.75rem] font-medium leading-[1.05] tracking-[-.045em] sm:text-4xl lg:text-5xl">Blue days. <em class="font-normal text-[#ff8a24]">Orange skies.</em></h2></div><span class="hidden text-sm text-[#6c8495] md:block">A glimpse of your next story <i class="fa-solid fa-arrow-down-long ml-1 -rotate-45" aria-hidden="true"></i></span></div>
                <div class="grid auto-rows-[150px] grid-cols-2 gap-2.5 sm:auto-rows-[250px] sm:gap-3 md:grid-cols-4">
                    <figure class="relative row-span-2 overflow-hidden rounded-2xl"><img src="{{ asset('images/gambar4.jpeg') }}" alt="Patung bawah laut Gili Meno" class="h-full w-full object-cover transition duration-700 hover:scale-105"><figcaption class="absolute bottom-4 left-4 rounded-full bg-[#031f39]/65 px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-white backdrop-blur">Gili Meno statues</figcaption></figure>
                    <figure class="relative overflow-hidden rounded-2xl md:col-span-2"><img src="{{ asset('images/gambar.jpeg') }}" alt="Snorkeling di laut Gili" class="h-full w-full object-cover transition duration-700 hover:scale-105"><figcaption class="absolute bottom-4 left-4 rounded-full bg-[#ff841f] px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-white">Into the blue</figcaption></figure>
                    <figure class="relative overflow-hidden rounded-2xl bg-[#ff841f]"><img src="{{ asset('images/gambar6.jpeg') }}" alt="Terumbu karang Gili" class="h-full w-full object-cover transition duration-700 hover:scale-105"><div class="absolute inset-0 bg-gradient-to-t from-[#032b4f]/75 to-transparent"></div><figcaption class="absolute bottom-4 left-4 text-xs font-bold uppercase tracking-widest text-white">Coral garden</figcaption></figure>
                    <figure class="relative col-span-2 overflow-hidden rounded-2xl md:col-span-1"><img src="{{ asset('images/gambar3.jpeg') }}" alt="Persiapan snorkeling dengan private boat" class="h-full w-full object-cover transition duration-700 hover:scale-105"></figure>
                    <figure class="relative col-span-2 overflow-hidden rounded-2xl"><img src="{{ asset('images/gambar9.jpeg') }}" alt="Snorkeling bersama penyu" class="h-full w-full object-cover transition duration-700 hover:scale-105"><div class="absolute inset-0 bg-gradient-to-r from-[#032b4f]/85 via-[#032b4f]/30 to-transparent"></div><blockquote class="absolute bottom-6 left-6 max-w-sm font-display text-lg leading-snug text-white sm:text-2xl">“Salt on your skin, sun in your eyes, and nowhere else to be.”</blockquote></figure>
                </div>
            </div>
        </section>

        <section id="snorkeling" class="relative overflow-hidden bg-[#031f39] py-16 text-white sm:py-20 lg:py-32">
            <div class="absolute -left-40 top-20 size-[520px] rounded-full bg-[#007fc4]/20 blur-3xl"></div>
            <div class="site-wrap relative">
                <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_.95fr] lg:gap-20">
                    <div class="relative">
                        <div class="overflow-hidden rounded-[2rem]"><img src="{{ asset('images/gambar5.jpeg') }}" alt="Menjelajah patung bawah laut Gili Meno" class="aspect-[4/3] w-full object-cover"></div>
                        <div class="absolute -bottom-5 right-5 flex items-center gap-3 rounded-2xl bg-[#ff841f] px-5 py-4 shadow-xl shadow-orange-950/30"><i class="fa-solid fa-water text-2xl" aria-hidden="true"></i><p class="text-xs font-bold uppercase leading-5 tracking-[.14em]">3 iconic<br>snorkel spots</p></div>
                    </div>
                    <div><p class="eyebrow text-[#21c4e8]">About this activity</p><h2 class="section-title text-white">Explore Gili<br><em class="text-[#ff9b3d]">by the sea.</em></h2><p class="mt-7 max-w-xl text-base leading-8 text-white/65">Temukan ikon bawah laut Gili Meno, berenang bersama penyu, dan melihat taman karang bersama tim lokal berpengalaman.</p><a href="#booking" class="mt-8 inline-flex items-center gap-4 text-sm font-bold">Jelajahi trip ini <span class="grid size-10 place-items-center rounded-full bg-[#ff841f] text-lg"><i class="fa-solid fa-arrow-right -rotate-45 text-sm" aria-hidden="true"></i></span></a></div>
                </div>

                <div class="mt-20 grid gap-px overflow-hidden rounded-[2rem] border border-white/10 bg-white/10 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach([['fa-solid fa-anchor','Private boat','Kapal eksklusif hanya untuk grupmu.'],['fa-solid fa-camera-retro','GoPro moments','Foto dan video bawah laut disertakan.'],['fa-solid fa-fish-fins','Turtle point','Berenang dengan jarak aman dari penyu.'],['fa-solid fa-user-tie','Local expert','Guide lokal berlisensi dan ramah.']] as $feature)
                        <article class="group bg-[#052f54] p-6 transition sm:p-7 hover:bg-[#08436e]"><span class="grid size-12 place-items-center rounded-full border border-[#21c4e8]/30 bg-[#21c4e8]/10 text-lg text-[#55ddf6] transition group-hover:border-[#ff841f] group-hover:bg-[#ff841f] group-hover:text-white"><i class="{{ $feature[0] }}" aria-hidden="true"></i></span><p class="mt-6 text-[10px] font-bold uppercase tracking-[.2em] text-[#21c4e8] sm:mt-8">Island essential</p><h3 class="mt-2 font-display text-lg font-semibold sm:text-xl">{{ $feature[1] }}</h3><p class="mt-3 text-sm leading-6 text-white/50">{{ $feature[2] }}</p></article>
                    @endforeach
                </div>

                <div class="mt-6 grid overflow-hidden rounded-[2rem] border border-white/10 bg-white/[.04] lg:grid-cols-2">
                    <div class="p-6 sm:p-8 lg:p-10"><h3 class="flex items-center gap-3 font-display text-lg font-semibold sm:text-xl"><span class="grid size-9 place-items-center rounded-xl bg-[#21c4e8]/15 text-[#55ddf6]"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span> Yang sudah termasuk</h3><ul class="mt-7 grid gap-4 text-sm text-white/65 sm:grid-cols-2">@foreach(['Tiket masuk tiga pulau','Masker, snorkel, dan fins','Guide snorkeling berlisensi','Dokumentasi GoPro underwater','Air mineral dan buah segar','Private boat untuk grupmu'] as $included)<li class="flex items-center gap-3"><span class="grid size-6 shrink-0 place-items-center rounded-full bg-[#21c4e8]/15 text-[10px] text-[#55ddf6]"><i class="fa-solid fa-check" aria-hidden="true"></i></span>{{ $included }}</li>@endforeach</ul></div>
                    <div class="border-t border-white/10 bg-[#052f54] p-6 sm:p-8 lg:border-l lg:border-t-0 lg:p-10"><h3 class="flex items-center gap-3 font-display text-lg font-semibold sm:text-xl"><span class="grid size-9 place-items-center rounded-xl bg-[#ff841f]/15 text-[#ff9b3d]"><i class="fa-regular fa-clock" aria-hidden="true"></i></span> Detail perjalanan</h3><dl class="mt-7 grid gap-3 text-sm sm:grid-cols-2">@foreach([['Durasi','4 jam'],['Peserta','Min. 2 orang'],['Snorkel spots','3 lokasi'],['Level','Beginner friendly']] as $detail)<div class="rounded-xl border border-white/10 px-4 py-4"><dt class="text-xs text-white/40">{{ $detail[0] }}</dt><dd class="mt-1 font-bold {{ $detail[0] === 'Level' ? 'text-[#55ddf6]' : 'text-white' }}">{{ $detail[1] }}</dd></div>@endforeach</dl></div>
                </div>
            </div>
        </section>

        <section class="bg-[#f4f8fa] py-16 sm:py-20 lg:py-32">
            <div class="site-wrap">
                <div class="grid items-end gap-8 border-b border-[#062d4b]/10 pb-12 lg:grid-cols-[1.15fr_.85fr]"><div><p class="eyebrow">Choose your time</p><h2 class="section-title">Your day.<br><em>Your ocean.</em></h2></div><p class="max-w-md text-sm leading-7 text-[#58768b] lg:justify-self-end">Pagi yang tenang atau siang yang hangat—pilih ritme terbaik untuk petualangan bawah lautmu.</p></div>
                <div class="mt-12 grid overflow-hidden rounded-[2rem] bg-[#032b4f] text-white lg:grid-cols-[.9fr_1.1fr]">
                    <div class="flex flex-col justify-between p-6 sm:p-8 lg:p-12"><div><p class="text-[10px] font-bold uppercase tracking-[.22em] text-[#21c4e8]">Private snorkeling trip</p><p class="mt-5 font-display text-3xl font-medium tracking-tight sm:mt-6 sm:text-4xl lg:text-5xl">Rp 1.500.000</p><p class="mt-3 text-sm text-white/50">untuk 2 orang · private boat</p></div><div class="mt-14 border-t border-white/15 pt-7"><p class="text-sm text-white/55">Ingin ajak lebih banyak teman?</p><p class="mt-2 font-display text-2xl text-[#ff9b3d]">+ Rp 200.000 <span class="text-sm text-white/45">/ orang</span></p><a href="#booking" class="btn-primary mt-8">Pilih perjalanan <i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i></a></div></div>
                    <div class="relative min-h-[420px] sm:min-h-[540px]"><img src="{{ asset('images/gambar3.jpeg') }}" alt="Private snorkeling boat di Gili" class="absolute inset-0 h-full w-full object-cover"><div class="absolute inset-0 bg-gradient-to-t from-[#031f39]/90 via-[#031f39]/10 to-transparent"></div><div class="absolute inset-x-0 bottom-0 grid gap-px bg-white/15 sm:grid-cols-2">@foreach([['Morning swim','07:00 – 11:00','Laut tenang · turtle time'],['Afternoon glow','12:00 – 16:00','Air hangat · menuju sunset']] as $session)<div class="bg-[#032b4f]/80 p-6 backdrop-blur-md"><p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#21c4e8]">{{ $session[2] }}</p><h3 class="mt-3 font-display text-xl sm:text-2xl">{{ $session[0] }}</h3><p class="mt-2 flex items-center gap-2 text-sm text-white/55"><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $session[1] }}</p></div>@endforeach</div></div>
                </div>
            </div>
        </section>

        <section id="journal" class="py-16 sm:py-20 lg:py-32">
            <div class="site-wrap">
                <div class="grid items-start gap-12 lg:grid-cols-[.85fr_1.15fr]">
                    <div>
                        <p class="eyebrow">Why travel with us</p>
                        <h2 class="section-title">Slow down.<br><em>Look closer.</em></h2>
                        <div class="group relative mt-8 overflow-hidden rounded-3xl">
                            <img src="{{ asset('images/gambar6.jpeg') }}" alt="Taman karang di perairan Gili" class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#031f39]/80 via-transparent to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 p-6 text-white">
                                <p class="font-display text-lg leading-snug sm:text-xl">Ritme pulau,<br>bukan kejar setoran.</p>
                                <span class="rounded-full border border-white/40 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[.16em] backdrop-blur">Gili, NTB</span>
                            </div>
                        </div>

                        <div class="mt-8 flex flex-wrap items-center gap-4 border-t border-[#062d4b]/10 pt-6">
                            <a href="#booking" class="inline-flex items-center gap-3 font-bold text-[#007db5] transition hover:text-[#ff841f]">Rencanakan trip kamu <i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i></a>
                            <span class="flex items-center gap-2 text-xs text-[#6c8495]"><i class="fa-solid fa-star text-[#ff841f]" aria-hidden="true"></i> 4.9 dari 300+ tamu</span>
                        </div>
                    </div>
                    <div class="grid gap-px overflow-hidden rounded-3xl border border-[#006aa6]/10 bg-[#006aa6]/10 shadow-xl shadow-[#032b4f]/5 sm:grid-cols-2">
                        @foreach([['01','Local, not scripted','Cerita dan rekomendasi jujur dari host yang benar-benar tinggal di sini.','fa-solid fa-map-location-dot'],['02','Small by design','Grup kecil membuat perjalanan lebih fleksibel, hangat, dan tidak terburu-buru.','fa-solid fa-user-group'],['03','Ocean conscious','Tanpa plastik sekali pakai dan selalu menghormati jarak aman satwa laut.','fa-solid fa-leaf'],['04','Easy from hello','Transport, alat, tiket, dan detail kecil kami siapkan agar kamu tinggal menikmati.','fa-solid fa-suitcase-rolling']] as $item)
                        <div class="group flex flex-col bg-white p-6 transition sm:p-8 hover:bg-[#f7fbfd]">
                            <div class="flex items-center justify-between">
                                <span class="grid size-12 place-items-center rounded-2xl bg-[#006aa6]/10 text-lg text-[#007db5] transition group-hover:bg-[#ff841f] group-hover:text-white"><i class="{{ $item[3] }}" aria-hidden="true"></i></span>
                                <span class="font-display text-2xl font-bold text-[#062d4b]/10 transition group-hover:text-[#ff7a17]/40">{{ $item[0] }}</span>
                            </div>
                            <h3 class="mt-6 font-display text-lg font-semibold sm:mt-7 sm:text-xl">{{ $item[1] }}</h3>
                            <p class="mt-3 text-sm leading-6 text-[#58768b]">{{ $item[2] }}</p>
                            <span class="mt-auto flex items-center gap-2 pt-6 text-[10px] font-bold uppercase tracking-[.18em] text-[#ff7a17] opacity-0 transition group-hover:opacity-100">Lombok Bagus <i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i></span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section id="reviews" class="relative overflow-hidden bg-[#032b4f] py-16 text-white sm:py-20 lg:py-32">
            <div class="absolute -right-48 top-0 size-[500px] rounded-full bg-[#007fc4]/20 blur-3xl"></div>
            <div class="site-wrap">
                <div class="relative flex flex-col justify-between gap-6 md:flex-row md:items-end"><div><p class="eyebrow text-[#21c4e8]">Loved by travelers</p><h2 class="section-title text-white">Stories from <em class="text-[#ff9b3d]">the sea.</em></h2></div><div class="rounded-full border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold"><span class="text-[#ff841f]"><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i></span> <span class="text-white/70">4.9 dari 300+ tamu</span></div></div>
                <div class="mt-12 grid gap-5 lg:grid-cols-3">
                    @foreach([['Ayu & Raka','Jakarta','“Guide-nya sabar banget dan tahu spot yang sepi. Pertama kali lihat penyu sedekat itu—tetap aman dan tidak mengganggu.”','AR'],['Sophie Martin','France','“The private boat made everything feel personal. The underwater statues were magical and the GoPro photos were a lovely surprise.”','SM'],['Dimas Pratama','Surabaya','“Dari penjemputan sampai snorkeling semuanya rapi. Anak-anak nyaman, alat bersih, dan sunset-nya benar-benar luar biasa.”','DP']] as $review)
                        <article class="flex flex-col rounded-3xl border border-white/10 bg-white/[.04] p-6 transition hover:-translate-y-1 sm:p-8 hover:border-[#21c4e8]/40 hover:bg-white/[.07]"><div class="text-sm tracking-widest text-[#ff841f]"><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i></div><blockquote class="mt-5 grow font-display text-base leading-7 text-white/80 sm:mt-6 sm:text-lg sm:leading-8">{{ $review[2] }}</blockquote><div class="mt-8 flex items-center gap-4 border-t border-white/10 pt-6"><span class="grid size-11 place-items-center rounded-full bg-[#006aa6] text-xs font-bold text-white">{{ $review[3] }}</span><div><p class="text-sm font-bold">{{ $review[0] }}</p><p class="text-xs text-white/40">{{ $review[1] }} · Verified guest</p></div></div></article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="contact" class="relative overflow-hidden bg-white py-16 sm:py-20 lg:py-32">
            <div class="absolute -left-40 top-24 size-[460px] rounded-full bg-[#21c4e8]/10 blur-3xl"></div>
            <div class="site-wrap relative grid items-center gap-10 sm:gap-14 lg:grid-cols-[.9fr_1.1fr] lg:gap-20">
                <div>
                    <p class="eyebrow">Let's connect</p>
                    <h2 class="section-title">Plan your next<br><em>adventure.</em></h2>
                    <p class="mt-6 max-w-lg text-sm leading-7 text-[#58768b]">Punya pertanyaan atau ingin perjalanan yang lebih personal? Ceritakan rencanamu—tim lokal kami siap membantu dari awal sampai kembali ke daratan.</p>

                    <div class="mt-10 grid gap-6 sm:grid-cols-3 lg:grid-cols-1 xl:grid-cols-3">
                        <div class="border-l-2 border-[#21c4e8] pl-5"><span class="text-[10px] font-bold uppercase tracking-[.2em] text-[#007db5]">Address</span><p class="mt-3 text-sm font-semibold leading-6">Pelabuhan Bangsal</p><p class="mt-1 text-xs leading-5 text-[#6c8495]">Pemenang, Lombok Utara<br>NTB, Indonesia</p></div>
                        <div class="border-l-2 border-[#ff841f] pl-5"><span class="text-[10px] font-bold uppercase tracking-[.2em] text-[#f06f13]">Office hours</span><p class="mt-3 text-sm font-semibold leading-6">7 days a week</p><p class="mt-1 text-xs leading-5 text-[#6c8495]">24 hours<br>Always available</p></div>
                        <div class="border-l-2 border-[#21c4e8] pl-5"><span class="text-[10px] font-bold uppercase tracking-[.2em] text-[#007db5]">Contact</span><a href="tel:+6282339440009" class="mt-3 block text-sm font-semibold transition hover:text-[#f06f13]">+62 8233 9440 009</a><a href="mailto:basguslombok96@gmail.com" class="mt-1 block break-all text-xs text-[#6c8495] transition hover:text-[#007db5]">basguslombok96@gmail.com</a></div>
                    </div>

                    <div class="mt-10 flex flex-wrap gap-3"><a href="https://wa.me/6282339440009" target="_blank" rel="noopener noreferrer" class="btn-primary"><i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i> Chat WhatsApp</a><a href="#booking" class="inline-flex items-center gap-3 rounded-full border border-[#062d4b]/15 px-6 py-3.5 text-sm font-bold transition hover:border-[#007db5] hover:text-[#007db5]">Rencanakan trip <i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i></a></div>
                </div>

                <div class="relative mx-auto w-full max-w-2xl pb-6 pr-3 sm:pr-8">
                    <div class="overflow-hidden rounded-[2rem]"><img src="{{ asset('images/gambar7.jpeg') }}" alt="Private boat Lombok Bagus di perairan Gili" class="aspect-[4/3] w-full object-cover"></div>
                    <div class="absolute -right-1 -top-5 rounded-2xl bg-white px-5 py-4 shadow-xl shadow-[#032b4f]/10"><p class="flex items-center gap-2 font-display text-xl font-bold"><i class="fa-solid fa-star text-[#ff841f]" aria-hidden="true"></i> 4.9</p><p class="mt-1 text-[10px] uppercase tracking-wider text-[#6c8495]">Guest rating</p></div>
                    <div class="absolute bottom-0 left-5 rounded-2xl bg-[#007db5] px-6 py-5 text-white shadow-xl shadow-[#006aa6]/25"><p class="font-display text-2xl font-bold sm:text-3xl">100%</p><p class="mt-1 text-xs text-white/70">Local support</p></div>
                </div>
            </div>
        </section>

        <section id="faq" class="bg-[#f4f8fa] py-16 sm:py-20 lg:py-32">
            <div class="site-wrap grid gap-10 sm:gap-14 lg:grid-cols-[.75fr_1.25fr]">
                <div><p class="eyebrow">Good to know</p><h2 class="section-title">Questions,<br><em>answered.</em></h2><p class="mt-6 max-w-sm text-sm leading-7 text-[#627c90]">Masih ada pertanyaan? Tim lokal kami siap membantu lewat WhatsApp sebelum kamu memesan.</p><a href="#booking" class="mt-8 inline-flex items-center gap-3 font-bold text-[#007db5]">Hubungi island planner <i class="fa-solid fa-arrow-right -rotate-45 text-[#ff841f]" aria-hidden="true"></i></a></div>
                <div class="grid gap-3">
                    @foreach([['Apakah harus bisa berenang?','Tidak harus. Kami menyediakan life jacket dan guide akan mendampingi sepanjang sesi. Beri tahu kami tingkat kenyamananmu sebelum berangkat.'],['Apa saja yang perlu dibawa?','Gunakan pakaian renang, sunblock reef-safe, handuk, dan pakaian ganti. Semua perlengkapan snorkeling serta air minum sudah kami siapkan.'],['Apakah trip tetap jalan saat hujan?','Keamanan adalah prioritas. Jika cuaca atau kondisi laut tidak aman, jadwal dapat dipindahkan atau dibatalkan dengan pengembalian dana sesuai ketentuan.'],['Bisakah membawa anak-anak?','Bisa. Trip privat membuat ritme perjalanan mudah disesuaikan. Sampaikan usia anak saat mengisi form agar kami menyiapkan perlengkapan yang sesuai.'],['Dari mana titik keberangkatannya?','Titik keberangkatan utama dari Gili Trawangan. Penjemputan dari area tertentu di Lombok dapat diatur sebagai tambahan.']] as $faq)
                        <details class="group border-b border-[#062d4b]/15 py-5 first:border-t sm:py-6 open:border-[#ff841f]"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-base font-semibold sm:gap-5 sm:text-lg"><span>{{ $faq[0] }}</span><span class="grid size-9 shrink-0 place-items-center rounded-full border border-[#006aa6]/20 text-[#007db5] transition group-open:rotate-45 group-open:border-[#ff841f] group-open:bg-[#ff841f] group-open:text-white"><i class="fa-solid fa-plus text-sm" aria-hidden="true"></i></span></summary><p class="mt-4 max-w-2xl pr-2 text-sm leading-7 sm:pr-10 text-[#627c90]">{{ $faq[1] }}</p></details>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="booking" class="pb-16 sm:pb-20 lg:pb-32"><div class="site-wrap"><div class="overflow-hidden rounded-[2rem] bg-[#032b4f] text-white shadow-2xl shadow-[#032b4f]/15 lg:grid lg:grid-cols-[.8fr_1.2fr]"><div class="relative overflow-hidden p-6 sm:p-8 lg:p-14"><div class="absolute -bottom-32 -left-24 size-80 rounded-full bg-[#007fc4]/30 blur-2xl"></div><div class="relative"><p class="eyebrow text-[#ff9b3d]">Your island story</p><h2 class="section-title text-white">Ready to find<br><em class="text-[#ff9b3d]">your rhythm?</em></h2><p class="mt-6 max-w-sm text-sm leading-7 text-white/65">Kirim rencana singkatmu. Island planner kami akan menghubungi via WhatsApp untuk menyusun pengalaman terbaik.</p><div class="mt-10 rounded-2xl border border-white/15 bg-white/5 p-5 text-sm"><p class="font-semibold">Respon cepat, tanpa komitmen</p><p class="mt-1 text-white/55">Biasanya kami membalas dalam 1–2 jam.</p></div></div></div><livewire:booking-form /></div></div></section>

        <section id="follow" class="relative overflow-hidden bg-white pb-16 pt-8 sm:pb-20 lg:pb-28">
            <div class="absolute -right-40 top-0 size-[440px] rounded-full bg-[#21c4e8]/10 blur-3xl"></div>
            <div class="site-wrap relative">
                <div class="mx-auto max-w-2xl text-center">
                    <div class="mx-auto grid size-14 place-items-center rounded-2xl bg-[linear-gradient(135deg,#8d2bff,#ed238d,#ff841f)] text-white shadow-lg shadow-fuchsia-500/20"><x-ig-glyph class="size-7" /></div>
                    <p class="eyebrow mt-6">Follow our journey</p>
                    <h2 class="section-title">More island.<br><em>More stories.</em></h2>
                    <a href="https://www.instagram.com/gilinesia/" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-[#007db5] transition hover:text-[#ff841f]">@gilinesia <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i></a>
                    <p class="mx-auto mt-5 max-w-lg text-sm leading-7 text-[#627c90]">Ikuti petualangan bawah laut, cerita tamu, dan momen-momen kecil dari Gili yang kami bagikan setiap hari.</p>
                </div>

                <div class="mt-12 grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach([['gambar2.jpeg','Turtle encounter'],['gambar6.jpeg','Coral garden'],['gambar8.jpeg','Underwater moments'],['gambar4.jpeg','Gili Meno statues'],['gambar7.jpeg','Private boat'],['gambar9.jpeg','Snorkeling together']] as $post)
                        <a href="https://www.instagram.com/gilinesia/" target="_blank" rel="noopener noreferrer" aria-label="Lihat {{ $post[1] }} di Instagram" class="group relative aspect-[4/5] overflow-hidden rounded-2xl bg-[#032b4f]">
                            <img src="{{ asset('images/'.$post[0]) }}" alt="{{ $post[1] }} bersama Lombok Bagus" class="h-full w-full object-cover transition duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#021a30]/80 via-transparent to-transparent opacity-0 transition duration-300 group-hover:opacity-100"></div>
                            <span class="absolute right-3 top-3 grid size-8 place-items-center rounded-full bg-white/90 text-[#032b4f] opacity-0 shadow-lg transition group-hover:opacity-100"><x-ig-glyph class="size-4" /></span>
                            <p class="absolute inset-x-0 bottom-0 translate-y-full p-4 text-xs font-bold uppercase tracking-wider text-white transition duration-300 group-hover:translate-y-0">{{ $post[1] }}</p>
                        </a>
                    @endforeach
                </div>

                <div class="mt-10 text-center"><a href="https://www.instagram.com/gilinesia/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-3 rounded-full bg-[linear-gradient(90deg,#8d2bff,#ed238d,#ff841f)] px-7 py-4 text-sm font-bold text-white shadow-xl shadow-fuchsia-500/15 transition hover:-translate-y-1 hover:shadow-fuchsia-500/25"><x-ig-glyph class="size-5" /> Follow @gilinesia on Instagram <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i></a></div>
            </div>
        </section>
    </main>

    <footer class="relative overflow-hidden bg-[#021a30] text-white">
        <div class="absolute -left-32 -top-32 size-80 rounded-full border border-[#21c4e8]/10"></div>
        <div class="absolute -left-16 -top-16 size-48 rounded-full border border-[#21c4e8]/10"></div>
        <div class="absolute -bottom-40 right-8 size-96 rounded-full bg-[#006aa6]/10 blur-3xl"></div>

        <div class="site-wrap relative py-12 sm:py-16 lg:py-20">
            <div class="grid gap-12 border-b border-white/10 pb-14 md:grid-cols-2 lg:grid-cols-[1.35fr_.65fr_.7fr_1fr] lg:gap-10">
                <div>
                    <a href="#home" class="inline-flex items-center gap-3 font-display text-xl font-semibold tracking-tight sm:text-2xl"><span class="grid size-11 place-items-center rounded-full border border-[#21c4e8]/35 bg-[#21c4e8]/10 text-sm text-[#55ddf6]">LB</span><span>Lombok <b class="font-semibold text-[#ff8a24]">Bagus</b></span></a>
                    <p class="mt-5 max-w-sm text-sm leading-7 text-white/55">Perjalanan kecil dengan cerita besar. Jelajahi laut Gili bersama local host, private boat, dan ritme yang terasa lebih personal.</p>
                    <div class="mt-7 flex items-center gap-3">
                        @foreach([['Instagram','https://www.instagram.com/gilinesia/',null],['TikTok','#home','fa-brands fa-tiktok'],['WhatsApp','https://wa.me/6282339440009','fa-brands fa-whatsapp']] as $social)
                            <a href="{{ $social[1] }}" @if(str_starts_with($social[1], 'http')) target="_blank" rel="noopener noreferrer" @endif aria-label="{{ $social[0] }} Lombok Bagus" class="grid size-11 place-items-center rounded-full border border-white/10 bg-white/5 text-lg text-white/70 transition hover:-translate-y-1 hover:border-[#ff841f] hover:bg-[#ff841f] hover:text-white">@if($social[2])<i class="{{ $social[2] }}" aria-hidden="true"></i>@else<x-ig-glyph class="size-5" />@endif</a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="font-display text-base font-semibold">Navigasi</h3><span class="mt-3 block h-0.5 w-9 bg-[#ff841f]"></span>
                    <ul class="mt-6 grid gap-3 text-sm text-white/55">
                        @foreach([['Home','#home'],['Pengalaman','#experiences'],['Cerita kami','#story'],['Testimoni','#reviews'],['FAQ','#faq']] as $link)
                            <li><a href="{{ $link[1] }}" class="group inline-flex items-center gap-2 transition hover:text-white"><i class="fa-solid fa-chevron-right text-[10px] text-[#21c4e8] transition group-hover:translate-x-1" aria-hidden="true"></i>{{ $link[0] }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="font-display text-base font-semibold">Pengalaman</h3><span class="mt-3 block h-0.5 w-9 bg-[#ff841f]"></span>
                    <ul class="mt-6 grid gap-3 text-sm text-white/55">
                        <li><a href="#experiences" class="transition hover:text-white">Island hopping</a></li>
                        <li><a href="#snorkeling" class="transition hover:text-white">Private snorkeling</a></li>
                        <li><a href="#experiences" class="transition hover:text-white">Sunset island life</a></li>
                        <li><a href="#snorkeling" class="transition hover:text-white">Gili Meno statues</a></li>
                        <li><a href="#booking" class="transition hover:text-white">Custom private trip</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-display text-base font-semibold">Hubungi kami</h3><span class="mt-3 block h-0.5 w-9 bg-[#ff841f]"></span>
                    <div class="mt-6 grid gap-4 text-sm text-white/60">
                        <p class="flex items-start gap-3"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-[#21c4e8]/10 text-[#55ddf6]"><i class="fa-solid fa-location-dot text-xs" aria-hidden="true"></i></span><span>Pelabuhan Bangsal<br>Pemenang, Lombok Utara</span></p>
                        <p class="flex items-center gap-3"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-[#21c4e8]/10 text-[#55ddf6]"><i class="fa-regular fa-clock text-xs" aria-hidden="true"></i></span><span>Setiap hari · 24 jam</span></p>
                    </div>
                    <a href="https://wa.me/6282339440009" target="_blank" rel="noopener noreferrer" class="mt-6 inline-flex items-center gap-3 rounded-full bg-[#ff841f] px-5 py-3 text-sm font-bold transition hover:-translate-y-0.5 hover:bg-white hover:text-[#032b4f]"><i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i> Chat island planner</a>
                </div>
            </div>

            <div class="flex flex-col gap-5 pt-7 text-xs text-white/35 md:flex-row md:items-center md:justify-between">
                <div><p>© {{ date('Y') }} <span class="font-semibold text-white/60">Lombok Bagus</span>. All rights reserved.</p><p class="mt-1.5">Made with care by local island people.</p></div>
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2"><a href="#faq" class="transition hover:text-white">Privacy policy</a><a href="#faq" class="transition hover:text-white">Terms of service</a><a href="#booking" class="transition hover:text-white">Contact</a></div>
            </div>
        </div>

        <a href="#home" aria-label="Kembali ke atas" class="absolute bottom-8 right-5 grid size-12 place-items-center rounded-full bg-[#ff841f] text-xl font-bold text-white shadow-lg shadow-black/20 transition hover:-translate-y-1 hover:bg-white hover:text-[#032b4f] sm:right-8"><i class="fa-solid fa-arrow-up" aria-hidden="true"></i></a>
    </footer>
    @livewireScripts
</body>
</html>

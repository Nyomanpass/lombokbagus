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
        x-data="{ scrolled: false }"
        x-init="scrolled = window.scrollY > 40"
        @scroll.window="scrolled = window.scrollY > 40"
        :class="scrolled ? 'bg-[#031f39]/85 shadow-lg shadow-[#021a30]/20 backdrop-blur-md' : 'bg-transparent'"
        class="fixed inset-x-0 top-0 z-50 transition duration-300"
    >
        <nav class="site-wrap flex items-center justify-between gap-3 text-white transition-all duration-300" :class="scrolled ? 'h-16 sm:h-20' : 'h-20 sm:h-24'" aria-label="Navigasi utama">
            <a href="#home" class="flex items-center justify-center" aria-label="Lombok Bagus">
                <img src="{{ asset('images/logo.png') }}" alt="Lombok Bagus" class="h-16 w-auto object-contain sm:h-16 lg:h-20" width="120" height="120">
            </a>
            <div class="hidden items-center gap-8 text-sm font-medium md:flex">
                <a class="nav-link font-bold" href="#snorkeling">About</a>
                <a class="nav-link font-bold" href="#experiences">Paket wisata</a>
                <a class="nav-link font-bold" href="#story">Story</a>
                <a class="nav-link font-bold" href="#reviews">Testimony</a>
                <a class="nav-link font-bold" href="#faq">FAQ</a>
            </div>
            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                @auth
                    <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('customer.bookings.index') }}" class="inline-flex items-center gap-1.5 rounded-full border border-white/30 px-3 py-2 text-[11px] font-semibold text-white/90 backdrop-blur transition hover:border-white hover:bg-white/10 sm:gap-2 sm:px-4 sm:py-2.5 sm:text-sm">
                        <i class="fa-regular fa-circle-user" aria-hidden="true"></i>
                        <span class="hidden sm:inline">{{ auth()->user()->is_admin ? 'Dashboard' : 'Booking saya' }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" aria-label="Keluar" class="grid size-9 place-items-center rounded-full border border-white/30 text-[11px] text-white/90 backdrop-blur transition hover:border-[#ff8a24] hover:bg-[#ff8a24] hover:text-white sm:size-10 sm:text-sm">
                            <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 rounded-full border border-white/30 px-3 py-2 text-[11px] font-semibold text-white/90 backdrop-blur transition hover:border-white hover:bg-white/10 sm:gap-2 sm:px-4 sm:py-2.5 sm:text-sm">
                        <i class="fa-regular fa-circle-user" aria-hidden="true"></i> Masuk
                    </a>
                @endauth
                <a href="#booking" class="shrink-0 rounded-full border border-white/50 bg-white/10 px-3.5 py-2 text-[11px] font-semibold backdrop-blur transition hover:border-[#ff8a24] hover:bg-[#ff8a24] sm:px-5 sm:py-2.5 sm:text-sm"><span class="hidden sm:inline">Plan your trip</span><span class="sm:hidden">Booking</span> <i class="fa-solid fa-arrow-right ml-1.5 -rotate-45 sm:ml-2" aria-hidden="true"></i></a>
            </div>
        </nav>
    </header>

    <main>
        <section id="home" class="hero relative flex items-end overflow-hidden text-white">
            <img src="{{ asset('images/gambar7.jpeg') }}" alt="Menjelajah patung bawah laut Gili Meno" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(1,25,55,.88)_0%,rgba(1,46,87,.42)_48%,rgba(255,111,22,.08)_100%)]"></div>
            <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-[#031f39]/80 to-transparent"></div>
            <div class="site-wrap relative z-10 pb-12 pt-32 sm:pb-16 sm:pt-40 lg:pb-20">
                <div class="max-w-4xl">
                    <p class="mb-4 flex items-center gap-2.5 text-[10px] font-semibold uppercase tracking-[.2em] text-[#ffad58] sm:mb-6 sm:gap-3 sm:text-xs sm:tracking-[.24em]"><span class="h-px w-7 bg-current sm:w-10"></span> Time for you</p>
                    <h1 class="font-display text-[2.25rem] font-medium leading-[1] tracking-[-.05em] sm:text-5xl md:text-6xl lg:text-[76px] lg:leading-[.95]">Gili Snorkling<br><em class="font-normal text-[#ff9b3d]">Advanture</em></h1>
                    <p class="mt-5 max-w-xl text-sm leading-6 text-white/80 sm:mt-7 sm:text-base sm:leading-7">Discover the magic of Gili Islands. Swim with sea turtles, explore vibrant coral reefs, and create memories that last forever.</p>
                    <div class="mt-7 flex flex-wrap items-center gap-3 sm:mt-9 sm:gap-4">
                        <a href="#experiences" class="btn-primary">Discover the experience <i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i></a>
                        <a href="#story" class="group flex items-center gap-2.5 text-xs font-semibold sm:gap-3 sm:text-sm"><span class="grid size-9 place-items-center rounded-full border border-white/40 transition group-hover:border-[#ff8a24] group-hover:bg-[#ff8a24] sm:size-11"><i class="fa-solid fa-play text-[10px] sm:text-xs" aria-hidden="true"></i></span> View our story</a>
                    </div>
                </div>
                <div class="mt-10 grid max-w-2xl grid-cols-3 divide-x divide-white/25 border-t border-white/25 pt-5 sm:mt-14 sm:pt-6">
                    <div class="pr-2"><strong class="block font-display text-lg sm:text-2xl">4.9/5</strong><span class="text-[10px] leading-tight text-white/65 sm:text-xs">from 300+ guests</span></div>
                    <div class="pl-3 pr-2 sm:pl-6"><strong class="block font-display text-lg sm:text-2xl">100%</strong><span class="text-[10px] leading-tight text-white/65 sm:text-xs">local host</span></div>
                    <div class="pl-3 sm:pl-6"><strong class="block font-display text-lg sm:text-2xl">Small</strong><span class="text-[10px] leading-tight text-white/65 sm:text-xs">group, big moments</span></div>
                </div>
            </div>
            <a href="#experiences" class="absolute bottom-12 right-8 hidden size-16 animate-bounce place-items-center rounded-full border border-white/40 text-xl lg:grid" aria-label="Gulir ke bawah"><i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
        </section>

        <section id="snorkeling" class="relative overflow-hidden bg-[#031f39] py-16 text-white sm:py-20 lg:py-32">
            <div class="absolute -left-40 top-20 size-[520px] rounded-full bg-[#007fc4]/20 blur-3xl"></div>
            <div class="site-wrap relative">
                <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_.95fr] lg:gap-20">
                    <div class="relative">
                        <div class="overflow-hidden rounded-[2rem]"><img src="{{ asset('images/gambar5.jpeg') }}" alt="Menjelajah patung bawah laut Gili Meno" class="aspect-[4/3] w-full object-cover"></div>
                        <div class="absolute -bottom-5 right-5 flex items-center gap-3 rounded-2xl bg-[#ff841f] px-5 py-4 shadow-xl shadow-orange-950/30"><i class="fa-solid fa-water text-2xl" aria-hidden="true"></i><p class="text-xs font-bold uppercase leading-5 tracking-[.14em]">3 iconic<br>snorkel spots</p></div>
                    </div>
                    <div><p class="eyebrow text-[#21c4e8]">About this activity</p><h2 class="section-title text-white">Explore Gili<br><em class="text-[#ff9b3d]">by the sea.</em></h2><p class="mt-7 max-w-xl text-base leading-8 text-white/65">Discover the magic of the Gili Island, Dive into crystal-clear waters to encounter vibrant coral reefs, colorful fish, and majestic turtles. Let us guide you to hidden gems and serene beaches, creating unforgettable memories. Experience Gili's true essence, where adventure and relaxation meet.</p><a href="#booking" class="mt-8 inline-flex items-center gap-4 text-sm font-bold">Explore this trip <span class="grid size-10 place-items-center rounded-full bg-[#ff841f] text-lg"><i class="fa-solid fa-arrow-right -rotate-45 text-sm" aria-hidden="true"></i></span></a></div>
                </div>

                <div class="mt-20 grid gap-px overflow-hidden rounded-[2rem] border border-white/10 bg-white/10 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach([['fa-solid fa-anchor','Private boat','Exclusive boat for your group only.'],['fa-solid fa-camera-retro','GoPro moments','Underwater photos & videos included.'],['fa-solid fa-fish-fins','Turtle point','Swim alongside majestic turtles.'],['fa-solid fa-user-tie','Local expert','Licensed local snorkeling guide.']] as $feature)
                        <article class="group bg-[#052f54] p-6 transition sm:p-7 hover:bg-[#08436e]"><span class="grid size-12 place-items-center rounded-full border border-[#21c4e8]/30 bg-[#21c4e8]/10 text-lg text-[#55ddf6] transition group-hover:border-[#ff841f] group-hover:bg-[#ff841f] group-hover:text-white"><i class="{{ $feature[0] }}" aria-hidden="true"></i></span><p class="mt-6 text-[10px] font-bold uppercase tracking-[.2em] text-[#21c4e8] sm:mt-8">Island essential</p><h3 class="mt-2 font-display text-lg font-semibold sm:text-xl">{{ $feature[1] }}</h3><p class="mt-3 text-sm leading-6 text-white/50">{{ $feature[2] }}</p></article>
                    @endforeach
                </div>

                <div class="mt-6 grid overflow-hidden rounded-[2rem] border border-white/10 bg-white/[.04] lg:grid-cols-2">
                    <div class="p-6 sm:p-8 lg:p-10"><h3 class="flex items-center gap-3 font-display text-lg font-semibold sm:text-xl"><span class="grid size-9 place-items-center rounded-xl bg-[#21c4e8]/15 text-[#55ddf6]"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span> What's Included</h3><ul class="mt-7 grid gap-4 text-sm text-white/65 sm:grid-cols-2">@foreach(['Entrance fee to all island','Snorkeling gear (masks,snorkel,fins)','Licensed snorkeling guide','Underwater GoPro photo/video','Mineral water','Private boat for your group'] as $included)<li class="flex items-center gap-3"><span class="grid size-6 shrink-0 place-items-center rounded-full bg-[#21c4e8]/15 text-[10px] text-[#55ddf6]"><i class="fa-solid fa-check" aria-hidden="true"></i></span>{{ $included }}</li>@endforeach</ul></div>
                    <div class="border-t border-white/10 bg-[#052f54] p-6 sm:p-8 lg:border-l lg:border-t-0 lg:p-10"><h3 class="flex items-center gap-3 font-display text-lg font-semibold sm:text-xl"><span class="grid size-9 place-items-center rounded-xl bg-[#ff841f]/15 text-[#ff9b3d]"><i class="fa-regular fa-clock" aria-hidden="true"></i></span> Tour Details</h3><dl class="mt-7 grid gap-3 text-sm sm:grid-cols-2">@foreach([['Duration','4 Hours'],['Participants','Min. 2 persons'],['Snorkel spots','3 locations'],['Difficulty','Beginner friendly']] as $detail)<div class="rounded-xl border border-white/10 px-4 py-4"><dt class="text-xs text-white/40">{{ $detail[0] }}</dt><dd class="mt-1 font-bold {{ $detail[0] === 'Level' ? 'text-[#55ddf6]' : 'text-white' }}">{{ $detail[1] }}</dd></div>@endforeach</dl></div>
                </div>
            </div>
        </section>

        <section id="experiences" class="py-16 sm:py-20 lg:py-32">
            <div class="site-wrap">
                <div class="mb-10 flex flex-col justify-between gap-5 sm:mb-14 sm:gap-6 md:flex-row md:items-end">
                    <div><p class="eyebrow">Travel Options</p><h2 class="section-title">One island.<br><em>Many stories.</em></h2></div>
                    <p class="max-w-md text-sm leading-7 text-[#527086]">From the deepest blue to the warmest sunset. Choose your journey—we’ll take care of the rest.</p>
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
                                    <div class="mt-6 flex items-center justify-between border-t border-white/20 pt-5">
                                        <p><span class="text-xs text-white/60">Start from</span><br><strong>Rp {{ number_format($tour->price, 0, ',', '.') }}</strong></p>
                                        <a href="#booking" class="grid size-12 place-items-center rounded-full border border-white/40 text-xl transition group-hover:border-[#ff8a24] group-hover:bg-[#ff8a24]"><i class="fa-solid fa-arrow-right -rotate-45 text-base" aria-hidden="true"></i></a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach

                    @php
                        $fillers = [
                            ['images/gambar11.jpeg', 'Do you have your own plans?', 'Plan your route, departure time, and trip details with our island planner.', 'Custom private trip', '#booking'],
                            ['images/gambar4.jpeg', 'Underwater statues', 'Add a snorkeling session to the Gili Meno statues on your chosen trip.', 'Snorkeling add-on', '#snorkeling'],
                            ['images/gambar14.jpeg', 'Sunset cruise', 'Enjoy a relaxing journey as the sun sets with warm ocean views.', 'Sunset trip', '#booking'],
                        ];
                    @endphp

                    @foreach($fillers as $filler)
                        <a href="{{ $filler[4] }}" class="group block">
                            <div class="relative h-[22rem] overflow-hidden rounded-[1.75rem] sm:h-80 lg:h-[470px]">
                                <img src="{{ asset($filler[0]) }}" alt="{{ $filler[1] }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#031f39]/95 via-[#004d78]/5 to-black/10"></div>
                                <span class="absolute left-5 top-5 rounded-full border border-white/40 bg-white/10 px-4 py-2 text-[10px] font-bold uppercase tracking-[.16em] text-white backdrop-blur">{{ $filler[3] }}</span>
                                <div class="absolute inset-x-0 bottom-0 p-5 text-white sm:p-7 lg:p-9">
                                    <h3 class="font-display text-2xl font-medium tracking-tight sm:text-3xl">{{ $filler[1] }}</h3>
                                    <p class="mt-3 text-sm leading-6 text-white/70">{{ $filler[2] }}</p>
                                    <div class="mt-6 flex items-center justify-between border-t border-white/20 pt-5">
                                        <span class="text-sm font-bold">Arrange with us</span>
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
            <div class="animate-marquee flex min-w-max whitespace-nowrap items-center gap-10 text-xs font-bold uppercase tracking-[.3em]">
                <div class="flex items-center gap-10">
                    <span>Snorkel the blue</span><i class="fa-solid fa-star-of-life text-[#ff9138]" aria-hidden="true"></i><span>Meet the island</span><i class="fa-solid fa-star-of-life text-[#ff9138]" aria-hidden="true"></i><span>Chase golden hour</span><i class="fa-solid fa-star-of-life text-[#ff9138]" aria-hidden="true"></i><span>Travel with locals</span><i class="fa-solid fa-star-of-life text-[#ff9138]" aria-hidden="true"></i>
                </div>
                <div class="flex items-center gap-10" aria-hidden="true">
                    <span>Snorkel the blue</span><i class="fa-solid fa-star-of-life text-[#ff9138]" aria-hidden="true"></i><span>Meet the island</span><i class="fa-solid fa-star-of-life text-[#ff9138]" aria-hidden="true"></i><span>Chase golden hour</span><i class="fa-solid fa-star-of-life text-[#ff9138]" aria-hidden="true"></i><span>Travel with locals</span><i class="fa-solid fa-star-of-life text-[#ff9138]" aria-hidden="true"></i>
                </div>
            </div>
        </section>

        <section id="story" class="relative overflow-hidden bg-[#f4f8fa] py-16 text-[#062d4b] sm:py-20 lg:py-28">
            <div class="absolute -right-40 top-10 size-[520px] rounded-full bg-[#21c4e8]/10 blur-3xl"></div>
            <div class="site-wrap grid items-center gap-10 sm:gap-16 lg:grid-cols-[.9fr_1.1fr]">
                <div class="relative mx-auto w-full max-w-lg">
                    <div class="overflow-hidden rounded-[12rem_12rem_2rem_2rem] border border-[#006aa6]/10 shadow-2xl shadow-[#032b4f]/10"><img src="{{ asset('images/gambar2.jpeg') }}" alt="A local snorkeling guide swims beside a sea turtle in clear Gili waters, with calm blue sea around them and a peaceful, adventurous mood" class="aspect-[4/5] w-full object-cover"></div>
                    <div class="absolute -bottom-7 -right-3 grid size-32 place-items-center rounded-full bg-[#ff841f] text-center text-white shadow-xl shadow-orange-950/30"><span class="text-xs font-semibold leading-5">FROM LOMBOK<br>FOR THE WORLD<br><i class="fa-solid fa-earth-asia text-xl" aria-hidden="true"></i></span></div>
                </div>
                <div><p class="eyebrow">Closer, more meaningful</p><h2 class="section-title">Travel like a guest.<br><em>Leave like a friend.</em></h2><p class="mt-8 max-w-xl text-base leading-8 text-[#58768b]">We were born and raised in Lombok. For us, this island is not just a backdrop—it's home. That's why every journey is guided by locals, supports small businesses, and protects the ocean that gives us life.</p>
                    <div class="mt-10 grid grid-cols-3 gap-4 border-t border-[#062d4b]/10 pt-8"><div><b class="font-display text-2xl sm:text-3xl text-[#007db5]">8+</b><p class="mt-1 text-xs text-[#6c8495]">years of storytelling</p></div><div><b class="font-display text-2xl sm:text-3xl text-[#ff841f]">2.4k</b><p class="mt-1 text-xs text-[#6c8495]">happy travelers</p></div><div><b class="font-display text-2xl sm:text-3xl text-[#007db5]">12</b><p class="mt-1 text-xs text-[#6c8495]">local partners</p></div></div>
                </div>
            </div>
        </section>

        <section class="bg-white pb-16 text-[#062d4b] sm:pb-20 lg:pb-28">
            <div class="site-wrap">
                <div class="mb-8 flex items-end justify-between gap-6 border-t border-[#062d4b]/10 pt-12 sm:mb-10 sm:pt-16"><div><p class="eyebrow text-[#007db5]">Island frames</p><h2 class="font-display text-[1.75rem] font-medium leading-[1.05] tracking-[-.045em] sm:text-4xl lg:text-5xl">Blue days. <em class="font-normal text-[#ff8a24]">Orange skies.</em></h2></div><span class="hidden text-sm text-[#6c8495] md:block">A glimpse of your next story <i class="fa-solid fa-arrow-down-long ml-1 -rotate-45" aria-hidden="true"></i></span></div>
                <div class="grid auto-rows-[150px] grid-cols-2 gap-2.5 sm:auto-rows-[250px] sm:gap-3 md:grid-cols-4">
                    <figure class="relative row-span-2 overflow-hidden rounded-2xl"><img src="{{ asset('images/gambar4.jpeg') }}" alt="Underwater statues at Gili Meno standing in clear shallow water, with the label Gili Meno statues and a calm, mysterious atmosphere" class="h-full w-full object-cover transition duration-700 hover:scale-105"><figcaption class="absolute bottom-4 left-4 rounded-full bg-[#031f39]/65 px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-white backdrop-blur">Gili Meno statues</figcaption></figure>
                    <figure class="relative overflow-hidden rounded-2xl md:col-span-2"><img src="{{ asset('images/gambar.jpeg') }}" alt="Snorkeling di laut Gili" class="h-full w-full object-cover transition duration-700 hover:scale-105"><figcaption class="absolute bottom-4 left-4 rounded-full bg-[#ff841f] px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-white">Into the blue</figcaption></figure>
                    <figure class="relative overflow-hidden rounded-2xl bg-[#ff841f]"><img src="{{ asset('images/gambar6.jpeg') }}" alt="Terumbu karang Gili" class="h-full w-full object-cover transition duration-700 hover:scale-105"><div class="absolute inset-0 bg-gradient-to-t from-[#032b4f]/75 to-transparent"></div><figcaption class="absolute bottom-4 left-4 text-xs font-bold uppercase tracking-widest text-white">Coral garden</figcaption></figure>
                    <figure class="relative col-span-2 overflow-hidden rounded-2xl md:col-span-1"><img src="{{ asset('images/gambar3.jpeg') }}" alt="Persiapan snorkeling dengan private boat" class="h-full w-full object-cover transition duration-700 hover:scale-105"></figure>
                    <figure class="relative col-span-2 overflow-hidden rounded-2xl"><img src="{{ asset('images/gambar9.jpeg') }}" alt="Snorkeling bersama penyu" class="h-full w-full object-cover transition duration-700 hover:scale-105"><div class="absolute inset-0 bg-gradient-to-r from-[#032b4f]/85 via-[#032b4f]/30 to-transparent"></div><blockquote class="absolute bottom-6 left-6 max-w-sm font-display text-lg leading-snug text-white sm:text-2xl">“Salt on your skin, sun in your eyes, and nowhere else to be.”</blockquote></figure>
                </div>
            </div>
        </section>

        

        <section class="bg-[#f4f8fa] py-16 sm:py-20 lg:py-32">
            <div class="site-wrap">
                <div class="grid items-end gap-8 border-b border-[#062d4b]/10 pb-12 lg:grid-cols-[1.15fr_.85fr]"><div><p class="eyebrow">Choose your time</p><h2 class="section-title">Your day.<br><em>Your ocean.</em></h2></div><p class="max-w-md text-sm leading-7 text-[#58768b] lg:justify-self-end">A peaceful morning or a warm afternoon—choose the perfect pace for your underwater adventure.</p></div>
                <div class="mt-12 grid overflow-hidden rounded-[2rem] bg-[#032b4f] text-white lg:grid-cols-[.9fr_1.1fr]">
                    <div class="flex flex-col justify-between p-6 sm:p-8 lg:p-12"><div><p class="text-[10px] font-bold uppercase tracking-[.22em] text-[#21c4e8]">Private snorkeling trip</p><p class="mt-5 font-display text-3xl font-medium tracking-tight sm:mt-6 sm:text-4xl lg:text-5xl">Rp 1.700.000</p><p class="mt-3 text-sm text-white/50"> 2 person · private boat</p></div><div class="mt-14 border-t border-white/15 pt-7"><p class="text-sm text-white/55">Want to bring more friends?</p><p class="mt-2 font-display text-2xl text-[#ff9b3d]">+ Rp 200.000 <span class="text-sm text-white/45">/ person</span></p><a href="#booking" class="btn-primary mt-8">Choose Your Journey <i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i></a></div></div>
                    <div class="relative min-h-[420px] sm:min-h-[540px]"><img src="{{ asset('images/gambar16.jpeg') }}" alt="A private snorkeling boat in Gili at sunset, with the sea in the background and a calm vacation mood" class="absolute inset-0 h-full w-full object-cover"><div class="absolute inset-0 bg-gradient-to-t from-[#031f39]/90 via-[#031f39]/10 to-transparent"></div><div class="absolute inset-x-0 bottom-0 grid gap-px bg-white/15 sm:grid-cols-2">@foreach([['Morning Session','07:00 – 11:00','08:00 – 12:00','Calm seas and turtle watching.'],['Afternoon Sessions','12:00 – 16:00','13:00 – 17:00','Great visibility and warmer waters']] as $session)<div class="bg-[#032b4f]/80 p-6 backdrop-blur-md"><p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#21c4e8]">{{ $session[3] }}</p><h3 class="mt-3 font-display text-xl sm:text-2xl">{{ $session[0] }}</h3><p class="mt-2 flex items-center gap-2 text-sm text-white/55"><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $session[1] }}</p><p class="mt-1 flex items-center gap-2 text-sm text-white/45"><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $session[2] }}</p></div>@endforeach</div></div>
                </div>
            </div>
        </section>

        <section id="meeting" class="relative overflow-hidden bg-[#f4f8fa] py-16 sm:py-20 lg:py-28 text-[#062d4b]">
            <div class="absolute -left-40 top-6 size-[520px] rounded-full bg-[#21c4e8]/12 blur-3xl pointer-events-none"></div>
            <div class="site-wrap relative">
                <div class="grid gap-8 items-center lg:grid-cols-2">
                    <div class="overflow-hidden rounded-2xl">
                        <img src="{{ asset('images/maps.png') }}" alt="Meeting point map" class="w-full object-cover">
                    </div>

                    <div>
                        <h2 class="section-title text-[#062d4b]">Meeting Point<br><em class="text-[#ff8a24]">Pickup & Info</em></h2>
                        <p class="mt-4 text-sm leading-7 text-[#445d6f]">If your hotel is located on the Gili Islands (Gili Trawangan, Gili Air, or Gili Meno), please note that hotel pickup is not available. We will set a meeting point, which may vary depending on the option you booked.</p>

                        <div class="mt-6 space-y-4">
                            <div>
                                <h3 class="font-semibold">Staying on the Gili Islands:</h3>
                                <p class="text-sm text-[#445d6f]">We will arrange a convenient meeting location, usually near the main harbor of your island.</p>
                            </div>

                            <div>
                                <h3 class="font-semibold">Staying in Lombok:</h3>
                                <p class="text-sm text-[#445d6f]">We will meet you at Bangsal Harbour. Hotel pickup in Lombok is available on request, with an additional charge depending on your location.</p>
                            </div>

                            <div>
                                <h3 class="font-semibold">Staying in Bali:</h3>
                                <p class="text-sm text-[#445d6f]">We recommend that you take a fast boat to Gili Trawangan one day before your tour. We'll meet you directly on Gili Trawangan on the day of the trip.</p>
                            </div>

                            <p class="mt-2 text-sm text-[#445d6f]">Still unsure? Just let us know where you're staying, and we'll guide you to the nearest meeting point.</p>
                        </div>
                    </div>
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
                            <img src="{{ asset('images/gambar12.jpeg') }}" alt="Taman karang di perairan Gili" class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#031f39]/80 via-transparent to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 p-6 text-white">
                                <p class="font-display text-lg leading-snug sm:text-xl">Island rhythm,<br>not just a rush.</p>
                                <span class="rounded-full border border-white/40 bg-white/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[.16em] backdrop-blur">Gili, NTB</span>
                            </div>
                        </div>

                        <div class="mt-8 flex flex-wrap items-center gap-4 border-t border-[#062d4b]/10 pt-6">
                            <a href="#booking" class="inline-flex items-center gap-3 font-bold text-[#007db5] transition hover:text-[#ff841f]">Plan your trip <i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i></a>
                            <span class="flex items-center gap-2 text-xs text-[#6c8495]"><i class="fa-solid fa-star text-[#ff841f]" aria-hidden="true"></i> 4.9 from 300+ guests</span>
                        </div>
                    </div>
                    <div class="grid gap-px overflow-hidden rounded-3xl border border-[#006aa6]/10 bg-[#006aa6]/10 shadow-xl shadow-[#032b4f]/5 sm:grid-cols-2">
                        @foreach([['01','Local, not scripted','Stories and honest recommendations from hosts who actually live here.','fa-solid fa-map-location-dot'],['02','Small by design','Small groups make the trip more flexible, cozy, and unhurried.','fa-solid fa-user-group'],['03','Ocean conscious','No single-use plastic and always respecting safe distances from marine life.','fa-solid fa-leaf'],['04','Easy from hello','Transport, equipment, tickets, and small details are prepared so you can just enjoy.','fa-solid fa-suitcase-rolling']] as $item)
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
                <div class="relative flex flex-col justify-between gap-6 md:flex-row md:items-end"><div><p class="eyebrow text-[#21c4e8]">Loved by travelers</p><h2 class="section-title text-white">Stories from <em class="text-[#ff9b3d]">the sea.</em></h2></div><div class="rounded-full border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold"><span class="text-[#ff841f]"><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i><i class="fa-solid fa-star" aria-hidden="true"></i></span> <span class="text-white/70">4.9 from 300+ guests</span></div></div>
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
                    <p class="mt-6 max-w-lg text-sm leading-7 text-[#58768b]">Have a question or want a more personalized trip? Tell us about your plans—our local team is here to help from start to finish.</p>

                    <div class="mt-10 grid gap-6 sm:grid-cols-3 lg:grid-cols-1 xl:grid-cols-3">
                        <div class="border-l-2 border-[#21c4e8] pl-5"><span class="text-[10px] font-bold uppercase tracking-[.2em] text-[#007db5]">Address</span><p class="mt-3 text-sm font-semibold leading-6">Bangsal Port</p><p class="mt-1 text-xs leading-5 text-[#6c8495]">Pemenang, Lombok Utara<br>NTB, Indonesia</p></div>
                        <div class="border-l-2 border-[#ff841f] pl-5"><span class="text-[10px] font-bold uppercase tracking-[.2em] text-[#f06f13]">Office hours</span><p class="mt-3 text-sm font-semibold leading-6">7 days a week</p><p class="mt-1 text-xs leading-5 text-[#6c8495]">24 hours<br>Always available</p></div>
                        <div class="border-l-2 border-[#21c4e8] pl-5"><span class="text-[10px] font-bold uppercase tracking-[.2em] text-[#007db5]">Contact</span><a href="tel:+6282339440009" class="mt-3 block text-sm font-semibold transition hover:text-[#f06f13]">+62 8233 9440 009</a><a href="mailto:basguslombok96@gmail.com" class="mt-1 block break-all text-xs text-[#6c8495] transition hover:text-[#007db5]">basguslombok96@gmail.com</a></div>
                    </div>

                    <div class="mt-10 flex flex-wrap gap-3"><a href="https://wa.me/6282339440009" target="_blank" rel="noopener noreferrer" class="btn-primary"><i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i> Chat WhatsApp</a><a href="#booking" class="inline-flex items-center gap-3 rounded-full border border-[#062d4b]/15 px-6 py-3.5 text-sm font-bold transition hover:border-[#007db5] hover:text-[#007db5]">plan a trip<i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i></a></div>
                </div>

                <div class="relative mx-auto w-full max-w-2xl pb-6 pr-3 sm:pr-8">
                    <div class="overflow-hidden rounded-[2rem]"><img src="{{ asset('images/gambar15.jpeg') }}" alt="Private boat Lombok Bagus di perairan Gili" class="aspect-[4/3] w-full object-cover"></div>
                    <div class="absolute -right-1 -top-5 rounded-2xl bg-white px-5 py-4 shadow-xl shadow-[#032b4f]/10"><p class="flex items-center gap-2 font-display text-xl font-bold"><i class="fa-solid fa-star text-[#ff841f]" aria-hidden="true"></i> 4.9</p><p class="mt-1 text-[10px] uppercase tracking-wider text-[#6c8495]">Guest rating</p></div>
                    <div class="absolute bottom-0 left-5 rounded-2xl bg-[#007db5] px-6 py-5 text-white shadow-xl shadow-[#006aa6]/25"><p class="font-display text-2xl font-bold sm:text-3xl">100%</p><p class="mt-1 text-xs text-white/70">Local support</p></div>
                </div>
            </div>
        </section>

        <section id="faq" class="bg-[#f4f8fa] py-16 sm:py-20 lg:py-32">
            <div class="site-wrap grid gap-10 sm:gap-14 lg:grid-cols-[.75fr_1.25fr]">
                <div><p class="eyebrow">Good to know</p><h2 class="section-title">Questions,<br><em>answered.</em></h2><p class="mt-6 max-w-sm text-sm leading-7 text-[#627c90]">Still have questions? Our local team is ready to help via WhatsApp before you book.</p><a href="#booking" class="mt-8 inline-flex items-center gap-3 font-bold text-[#007db5]">Contact island planner <i class="fa-solid fa-arrow-right -rotate-45 text-[#ff841f]" aria-hidden="true"></i></a></div>
                <div class="grid gap-3">
                    @foreach([['Do I need to know how to swim?','No, you don\'t have to. We provide life jackets and guides will accompany you throughout the session. Let us know your comfort level before departure.'],['What should I bring?','Use swimwear, reef-safe sunblock, a towel, and spare clothes. All snorkeling gear and water are provided.'],['Will the trip still happen if it rains?','Safety is our priority. If weather or sea conditions are unsafe, the schedule may be rescheduled or canceled with a refund according to terms.'],['Can I bring children?','Yes. Private trips allow for easy adjustment of the travel pace. Please indicate your child\'s age when filling out the form so we can prepare appropriate gear.'],['Where is the departure point?','The main departure point is from Gili Trawangan. Pick-up from specific areas in Lombok can be arranged as an additional option.']] as $faq)
                        <details class="group border-b border-[#062d4b]/15 py-5 first:border-t sm:py-6 open:border-[#ff841f]"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-base font-semibold sm:gap-5 sm:text-lg"><span>{{ $faq[0] }}</span><span class="grid size-9 shrink-0 place-items-center rounded-full border border-[#006aa6]/20 text-[#007db5] transition group-open:rotate-45 group-open:border-[#ff841f] group-open:bg-[#ff841f] group-open:text-white"><i class="fa-solid fa-plus text-sm" aria-hidden="true"></i></span></summary><p class="mt-4 max-w-2xl pr-2 text-sm leading-7 sm:pr-10 text-[#627c90]">{{ $faq[1] }}</p></details>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="booking" class="pb-16 sm:pb-20 lg:pb-32"><div class="site-wrap"><div class="overflow-hidden rounded-[2rem] bg-[#032b4f] text-white shadow-2xl shadow-[#032b4f]/15 lg:grid lg:grid-cols-[.8fr_1.2fr]"><div class="relative overflow-hidden p-6 sm:p-8 lg:p-14"><div class="absolute -bottom-32 -left-24 size-80 rounded-full bg-[#007fc4]/30 blur-2xl"></div><div class="relative"><p class="eyebrow text-[#ff9b3d]">Your island story</p><h2 class="section-title text-white">Ready to find<br><em class="text-[#ff9b3d]">your rhythm?</em></h2><p class="mt-6 max-w-sm text-sm leading-7 text-white/65">Send us a brief outline of your plans. Our island planner will contact you via WhatsApp to help you plan the best possible experience.</p><div class="mt-10 rounded-2xl border border-white/15 bg-white/5 p-5 text-sm"><p class="font-semibold">Quick response, no commitment</p><p class="mt-1 text-white/55">We usually respond within 1–2 hours.</p></div></div></div><livewire:booking-form /></div></div></section>

        <section id="follow" class="relative overflow-hidden bg-white pb-16 pt-8 sm:pb-20 lg:pb-28">
            <div class="absolute -right-40 top-0 size-[440px] rounded-full bg-[#21c4e8]/10 blur-3xl"></div>
            <div class="site-wrap relative">
                <div class="mx-auto max-w-2xl text-center">
                    <div class="mx-auto grid size-14 place-items-center rounded-2xl bg-[linear-gradient(135deg,#8d2bff,#ed238d,#ff841f)] text-white shadow-lg shadow-fuchsia-500/20"><x-ig-glyph class="size-7" /></div>
                    <p class="eyebrow mt-6">Follow our journey</p>
                    <h2 class="section-title">More island.<br><em>More stories.</em></h2>
                    <a href="https://www.instagram.com/gilinesia/" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-[#007db5] transition hover:text-[#ff841f]">@gilinesia <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i></a>
                    <p class="mx-auto mt-5 max-w-lg text-sm leading-7 text-[#627c90]">Follow our underwater adventures, guest stories, and small moments from Gili that we share every day.</p>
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
                    <a href="#home" class="flex items-center justify-start" aria-label="Lombok Bagus">
                                    <img src="{{ asset('images/logo.png') }}" alt="Lombok Bagus" class="h-16 w-auto -ml-2 object-contain sm:h-16 lg:h-20" width="120" height="120">
                                </a>
                    <p class="mt-5 max-w-sm text-sm leading-7 text-white/55">A short trip with a big story. Explore the waters around the Gili Islands with a local host, a private boat, and a more personal pace.</p>
                    <div class="mt-7 flex items-center gap-3">
                        @foreach([['Instagram','https://www.instagram.com/gilinesia/',null],['TikTok','#home','fa-brands fa-tiktok'],['WhatsApp','https://wa.me/6282339440009','fa-brands fa-whatsapp']] as $social)
                            <a href="{{ $social[1] }}" @if(str_starts_with($social[1], 'http')) target="_blank" rel="noopener noreferrer" @endif aria-label="{{ $social[0] }} Lombok Bagus" class="grid size-11 place-items-center rounded-full border border-white/10 bg-white/5 text-lg text-white/70 transition hover:-translate-y-1 hover:border-[#ff841f] hover:bg-[#ff841f] hover:text-white">@if($social[2])<i class="{{ $social[2] }}" aria-hidden="true"></i>@else<x-ig-glyph class="size-5" />@endif</a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="font-display text-base font-semibold">Navigations</h3><span class="mt-3 block h-0.5 w-9 bg-[#ff841f]"></span>
                    <ul class="mt-6 grid gap-3 text-sm text-white/55">
                        @foreach([['Home','#home'],['About','#snorkeling'],['Story','#story'],['Testimony','#reviews'],['FAQ','#faq']] as $link)
                            <li><a href="{{ $link[1] }}" class="group inline-flex items-center gap-2 transition hover:text-white"><i class="fa-solid fa-chevron-right text-[10px] text-[#21c4e8] transition group-hover:translate-x-1" aria-hidden="true"></i>{{ $link[0] }}</a></li>
                        @endforeach
                        @auth
                            <li><a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('customer.bookings.index') }}" class="group inline-flex items-center gap-2 transition hover:text-white"><i class="fa-solid fa-chevron-right text-[10px] text-[#21c4e8] transition group-hover:translate-x-1" aria-hidden="true"></i>{{ auth()->user()->is_admin ? 'Dashboard admin' : 'Booking saya' }}</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="group inline-flex items-center gap-2 transition hover:text-white"><i class="fa-solid fa-chevron-right text-[10px] text-[#21c4e8] transition group-hover:translate-x-1" aria-hidden="true"></i>Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="group inline-flex items-center gap-2 transition hover:text-white"><i class="fa-solid fa-chevron-right text-[10px] text-[#21c4e8] transition group-hover:translate-x-1" aria-hidden="true"></i>Daftar akun</a></li>
                        @endauth
                    </ul>
                </div>

                <div>
                    <h3 class="font-display text-base font-semibold">Experience</h3><span class="mt-3 block h-0.5 w-9 bg-[#ff841f]"></span>
                    <ul class="mt-6 grid gap-3 text-sm text-white/55">
                        <li><a href="#experiences" class="transition hover:text-white">Island hopping</a></li>
                        <li><a href="#snorkeling" class="transition hover:text-white">Private snorkeling</a></li>
                        <li><a href="#experiences" class="transition hover:text-white">Sunset island life</a></li>
                        <li><a href="#snorkeling" class="transition hover:text-white">Gili Meno statues</a></li>
                        <li><a href="#booking" class="transition hover:text-white">Custom private trip</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-display text-base font-semibold">Contact Us</h3><span class="mt-3 block h-0.5 w-9 bg-[#ff841f]"></span>
                    <div class="mt-6 grid gap-4 text-sm text-white/60">
                        <p class="flex items-start gap-3"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-[#21c4e8]/10 text-[#55ddf6]"><i class="fa-solid fa-location-dot text-xs" aria-hidden="true"></i></span><span>Bangsal Port<br>Pemenang, Lombok Utara</span></p>
                        <p class="flex items-center gap-3"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-[#21c4e8]/10 text-[#55ddf6]"><i class="fa-regular fa-clock text-xs" aria-hidden="true"></i></span><span>Every day · 24 Hours</span></p>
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

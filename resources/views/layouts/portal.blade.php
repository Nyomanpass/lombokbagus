<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Booking' }} — Lombok Bagus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#f4f8fa] text-[#062d4b] antialiased">
<header x-data="{ mobile: false }" class="relative overflow-hidden bg-[#031f39] text-white">
    <div class="absolute -right-32 -top-40 size-96 rounded-full bg-[#007fc4]/25 blur-3xl"></div>
    <div class="absolute -bottom-40 left-10 size-80 rounded-full bg-[#ff841f]/10 blur-3xl"></div>

    <nav class="relative mx-auto flex h-20 max-w-6xl items-center justify-between gap-4 px-5" aria-label="Navigasi portal">
        <a href="{{ route('home') }}" class="flex items-center gap-3 font-display text-lg font-semibold tracking-tight sm:text-xl">
            <span class="grid size-9 place-items-center rounded-full border border-white/35 bg-white/10 text-xs backdrop-blur">LB</span>
            Lombok Bagus
        </a>

        <div class="hidden items-center gap-1 md:flex">
            <a href="{{ route('home') }}" class="portal-link"><i class="fa-solid fa-house text-xs" aria-hidden="true"></i> Beranda</a>
            <a href="{{ route('home') }}#experiences" class="portal-link"><i class="fa-solid fa-layer-group text-xs" aria-hidden="true"></i> Paket wisata</a>
            @auth
                <a href="{{ route('customer.bookings.index') }}" class="portal-link {{ request()->routeIs('customer.bookings.*') ? 'portal-link-active' : '' }}"><i class="fa-regular fa-rectangle-list text-xs" aria-hidden="true"></i> Booking saya</a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="portal-link"><i class="fa-solid fa-gauge-high text-xs" aria-hidden="true"></i> Admin</a>
                @endif
            @endauth
        </div>

        <div class="flex items-center gap-2">
            @auth
                <div class="hidden items-center gap-3 md:flex">
                    <span class="grid size-9 place-items-center rounded-full bg-[#ff841f] text-xs font-bold">{{ Str::of(auth()->user()->name)->substr(0, 1)->upper() }}</span>
                    <div class="hidden lg:block">
                        <p class="max-w-32 truncate text-sm font-bold leading-tight">{{ auth()->user()->name }}</p>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="text-[11px] font-bold text-[#ffad58] transition hover:text-white">Keluar</button></form>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="lg:hidden">@csrf<button type="submit" class="btn-ghost"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i> Keluar</button></form>
            @else
                <a href="{{ route('login') }}" class="btn-ghost"><i class="fa-regular fa-circle-user" aria-hidden="true"></i> Masuk</a>
            @endauth

            <button type="button" @click="mobile = !mobile" :aria-expanded="mobile ? 'true' : 'false'" aria-label="Buka menu navigasi" class="grid size-10 shrink-0 place-items-center rounded-full border border-white/35 bg-white/10 backdrop-blur transition hover:bg-white/20 md:hidden">
                <i class="fa-solid text-sm" :class="mobile ? 'fa-xmark' : 'fa-bars'" aria-hidden="true"></i>
            </button>
        </div>
    </nav>

    <div x-show="mobile" x-transition.opacity x-cloak class="relative border-t border-white/10 md:hidden">
        <div class="mx-auto max-w-6xl px-5 py-3">
            <a href="{{ route('home') }}" class="menu-item-dark"><span><i class="fa-solid fa-house mr-3 text-xs" aria-hidden="true"></i>Beranda</span></a>
            <a href="{{ route('home') }}#experiences" class="menu-item-dark"><span><i class="fa-solid fa-layer-group mr-3 text-xs" aria-hidden="true"></i>Paket wisata</span></a>
            @auth
                <a href="{{ route('customer.bookings.index') }}" class="menu-item-dark"><span><i class="fa-regular fa-rectangle-list mr-3 text-xs" aria-hidden="true"></i>Booking saya</span></a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="menu-item-dark"><span><i class="fa-solid fa-gauge-high mr-3 text-xs" aria-hidden="true"></i>Dashboard admin</span></a>
                @endif
            @else
                <a href="{{ route('register') }}" class="menu-item-dark"><span><i class="fa-solid fa-user-plus mr-3 text-xs" aria-hidden="true"></i>Daftar akun</span></a>
            @endauth
        </div>
    </div>
</header>

<main class="mx-auto w-full max-w-6xl grow px-5 py-8 sm:py-10">
    @if(session('success'))
        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">
            <i class="fa-solid fa-circle-check mt-0.5" aria-hidden="true"></i> <span>{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            <b class="flex items-center gap-2"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> Periksa kembali data:</b>
            <ul class="mt-2 list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    {{ $slot }}
</main>

<footer class="border-t border-[#006aa6]/10 bg-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-5 py-6 text-xs text-[#8aa2b3] sm:flex-row sm:items-center sm:justify-between">
        <p>© {{ date('Y') }} <span class="font-semibold text-[#062d4b]">Lombok Bagus</span>. Made with care by local island people.</p>
        <a href="https://wa.me/6282339440009" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 font-bold text-[#006aa6] transition hover:text-[#f06f13]">
            <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i> Butuh bantuan? Chat island planner
        </a>
    </div>
</footer>
@livewireScripts
</body>
</html>

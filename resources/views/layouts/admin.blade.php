<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin' }} — Lombok Bagus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f8fa] text-[#062d4b] antialiased">
<div x-data="{ menu: false }" class="min-h-screen lg:grid lg:grid-cols-[264px_1fr]">
    <div x-show="menu" x-transition.opacity x-cloak @click="menu = false" class="fixed inset-0 z-30 bg-[#021a30]/60 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

    <aside :class="menu ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 flex w-[264px] flex-col overflow-y-auto bg-[#031f39] p-5 text-white transition duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
        <div class="pointer-events-none absolute -right-20 -top-24 size-64 rounded-full bg-[#007fc4]/25 blur-3xl"></div>

        <a href="{{ route('admin.dashboard') }}" class="relative flex items-center gap-3 border-b border-white/10 pb-6 font-display text-lg font-semibold tracking-tight">
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-[#ff841f] text-sm shadow-lg shadow-orange-950/30">LB</span>
            <span>Lombok Bagus<span class="mt-0.5 block text-[10px] font-bold uppercase tracking-[.18em] text-[#55ddf6]">Operations</span></span>
        </a>

        <nav class="relative mt-7 grid gap-1.5" aria-label="Navigasi admin">
            {{-- [nama route, label, ikon, pola route yang menandai menu aktif] --}}
            @foreach([
                ['admin.dashboard', 'Dashboard', 'fa-solid fa-gauge-high', 'admin.dashboard'],
                ['admin.bookings.index', 'Booking', 'fa-regular fa-rectangle-list', 'admin.bookings.*'],
                ['admin.calendar', 'Kalender', 'fa-regular fa-calendar-days', 'admin.calendar'],
                ['admin.tours.index', 'Paket Wisata', 'fa-solid fa-layer-group', 'admin.tours.*'],
                ['admin.reports', 'Transaksi & Laporan', 'fa-solid fa-chart-line', 'admin.reports*'],
            ] as $item)
                @php($active = request()->routeIs($item[3]))
                <a href="{{ route($item[0]) }}" @click="menu = false" @if($active) aria-current="page" @endif class="admin-nav-link {{ $active ? 'admin-nav-link-active' : 'admin-nav-link-idle' }}">
                    <i class="{{ $item[2] }} w-5 text-center text-sm" aria-hidden="true"></i>{{ $item[1] }}
                </a>
            @endforeach
        </nav>

        <div class="relative mt-auto border-t border-white/10 pt-5">
            <div class="flex items-center gap-3">
                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-[#006aa6] text-xs font-bold">{{ Str::of(auth()->user()->name)->substr(0, 1)->upper() }}</span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold leading-tight">{{ auth()->user()->name }}</p>
                    <p class="truncate text-[11px] text-white/45">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 text-xs font-bold text-[#ffad58] transition hover:text-white">
                    <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="min-w-0">
        <header class="sticky top-0 z-30 flex h-16 items-center gap-4 border-b border-[#006aa6]/10 bg-white/90 px-5 backdrop-blur lg:px-8">
            <button type="button" @click="menu = !menu" :aria-expanded="menu ? 'true' : 'false'" aria-label="Buka menu navigasi" class="grid size-10 shrink-0 place-items-center rounded-xl border border-[#006aa6]/15 text-[#006aa6] transition hover:bg-[#f4f8fa] lg:hidden">
                <i class="fa-solid fa-bars text-sm" aria-hidden="true"></i>
            </button>
            <div class="min-w-0 grow">
                <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#8aa2b3]">Operations center</p>
                <h1 class="truncate font-display text-lg font-semibold tracking-tight">{{ $title ?? 'Admin' }}</h1>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="inline-flex shrink-0 items-center gap-2 rounded-full border border-[#006aa6]/15 px-4 py-2 text-xs font-bold text-[#006aa6] transition hover:border-[#006aa6] hover:bg-[#006aa6] hover:text-white sm:text-sm">
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i> <span class="hidden sm:inline">Lihat website</span>
            </a>
        </header>

        <main class="p-5 lg:p-8">
            @if(session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-700">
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
    </div>
</div>
@livewireScripts
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Akun' }} — Lombok Bagus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f4f8fa] text-[#062d4b] antialiased">
<div class="grid min-h-screen lg:grid-cols-2">
    <aside class="relative hidden overflow-hidden bg-[#031f39] text-white lg:flex lg:flex-col lg:justify-between">
        <img src="{{ asset('images/gambar5.jpeg') }}" alt="Perairan Gili bersama Lombok Bagus" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-[linear-gradient(160deg,rgba(1,25,55,.92)_0%,rgba(1,46,87,.62)_55%,rgba(255,111,22,.28)_100%)]"></div>
        <div class="absolute -bottom-32 -left-24 size-96 rounded-full bg-[#007fc4]/30 blur-3xl"></div>

        <div class="relative p-10 xl:p-14">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 font-display text-xl font-semibold tracking-tight">
                <span class="grid size-10 place-items-center rounded-full border border-white/40 bg-white/10 text-sm backdrop-blur">LB</span>
                Lombok Bagus
            </a>
        </div>

        <div class="relative p-10 xl:p-14">
            <p class="mb-5 flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[.24em] text-[#ffad58]"><span class="h-px w-10 bg-current"></span> Curated by local island people</p>
            <p class="font-display text-4xl font-medium leading-[1.05] tracking-[-.045em] xl:text-5xl">Dive into blue.<br><em class="font-normal text-[#ff9b3d]">Chase the sunset.</em></p>
            <p class="mt-6 max-w-md text-sm leading-7 text-white/70">Kelola booking, pantau jadwal trip, dan simpan cerita perjalananmu di satu tempat.</p>

            <div class="mt-10 grid max-w-md grid-cols-3 divide-x divide-white/25 border-t border-white/25 pt-6">
                <div class="pr-2"><strong class="block font-display text-2xl">4.9/5</strong><span class="text-xs text-white/60">dari 300+ tamu</span></div>
                <div class="px-4"><strong class="block font-display text-2xl">100%</strong><span class="text-xs text-white/60">local host</span></div>
                <div class="pl-4"><strong class="block font-display text-2xl">24/7</strong><span class="text-xs text-white/60">island planner</span></div>
            </div>
        </div>
    </aside>

    <main class="flex flex-col">
        <div class="flex items-center justify-between border-b border-[#006aa6]/10 bg-white px-5 py-4 sm:px-8 lg:border-none lg:bg-transparent">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 font-display text-lg font-semibold tracking-tight lg:hidden">
                <span class="grid size-9 place-items-center rounded-full bg-[#006aa6] text-xs text-white">LB</span>
                Lombok Bagus
            </a>
            <a href="{{ route('home') }}" class="ml-auto inline-flex items-center gap-2 text-xs font-bold text-[#6c8495] transition hover:text-[#f06f13] sm:text-sm">
                <i class="fa-solid fa-arrow-left text-[10px]" aria-hidden="true"></i> Kembali ke beranda
            </a>
        </div>

        <div class="flex grow items-center justify-center px-5 py-10 sm:px-8 sm:py-14">
            <div class="w-full max-w-md">
                @if(session('status'))
                    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">
                        <i class="fa-solid fa-circle-check mt-0.5" aria-hidden="true"></i> {{ session('status') }}
                    </div>
                @endif
                {{ $slot }}
            </div>
        </div>

        <p class="px-5 pb-8 text-center text-xs text-[#8aa2b3] sm:px-8">© {{ date('Y') }} Lombok Bagus · Made with care by local island people.</p>
    </main>
</div>
@livewireScripts
</body>
</html>

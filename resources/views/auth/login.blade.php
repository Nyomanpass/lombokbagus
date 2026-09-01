<x-layouts.auth title="Masuk">
    <p class="eyebrow mb-3">Selamat datang kembali</p>
    <h1 class="font-display text-3xl font-medium leading-[1.05] tracking-[-.04em] sm:text-4xl">Masuk ke <em class="font-normal not-italic text-[#f06f13]">akun kamu.</em></h1>
    <p class="mt-3 text-sm leading-6 text-[#58768b]">Pantau status booking, jadwal trip, dan riwayat pembayaranmu.</p>

    @if($errors->any())
        <div class="mt-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-semibold text-red-700">
            <i class="fa-solid fa-circle-exclamation mt-0.5" aria-hidden="true"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-7 grid gap-5">
        @csrf

        <div>
            <label for="email" class="form-label">Email</label>
            <div class="relative">
                <i class="fa-regular fa-envelope pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#86a1b3]" aria-hidden="true"></i>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus required placeholder="kamu@email.com" class="form-input pl-11">
            </div>
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="form-label">Password</label>
            <div class="relative">
                <i class="fa-solid fa-lock pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#86a1b3]" aria-hidden="true"></i>
                <input id="password" name="password" :type="show ? 'text' : 'password'" type="password" autocomplete="current-password" required placeholder="••••••••" class="form-input px-11">
                <button type="button" @click="show = !show" :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'" class="absolute right-3 top-1/2 grid size-8 -translate-y-1/2 place-items-center rounded-lg text-sm text-[#86a1b3] transition hover:bg-[#f4f8fa] hover:text-[#006aa6]">
                    <i class="fa-regular" :class="show ? 'fa-eye-slash' : 'fa-eye'" aria-hidden="true"></i>
                </button>
            </div>
            @error('password')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-[#58768b]">
            <input type="checkbox" name="remember" class="size-4 rounded border-[#006aa6]/30 text-[#ff841f] focus:ring-[#ff841f]/25">
            Ingat saya di perangkat ini
        </label>

        <button type="submit" class="btn-submit">Masuk <i class="fa-solid fa-arrow-right ml-1 -rotate-45" aria-hidden="true"></i></button>
    </form>

    <p class="mt-7 text-center text-sm text-[#58768b]">
        Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-[#006aa6] transition hover:text-[#f06f13]">Daftar sekarang</a>
    </p>

    <div class="mt-7 rounded-2xl border border-[#006aa6]/10 bg-white/70 px-5 py-4 text-center text-xs leading-6 text-[#6c8495]">
        Ingin memesan tanpa membuat akun? <a href="{{ route('home') }}#booking" class="font-bold text-[#f06f13] transition hover:underline">Pesan sebagai tamu</a>
    </div>
</x-layouts.auth>

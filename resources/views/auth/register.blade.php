<x-layouts.auth title="Daftar">
    <p class="eyebrow mb-3">Akun traveler</p>
    <h1 class="font-display text-3xl font-medium leading-[1.05] tracking-[-.04em] sm:text-4xl">Buat akun, <em class="font-normal not-italic text-[#f06f13]">mulai trip.</em></h1>
    <p class="mt-3 text-sm leading-6 text-[#58768b]">Satu akun untuk memesan paket, memantau status, dan menyimpan riwayat perjalananmu.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-7 grid gap-5">
        @csrf

        @foreach([['name', 'Nama lengkap', 'text', 'fa-regular fa-user', 'Nama sesuai identitas', 'name'], ['email', 'Email', 'email', 'fa-regular fa-envelope', 'kamu@email.com', 'email'], ['phone', 'WhatsApp', 'tel', 'fa-brands fa-whatsapp', '+62 812 ...', 'tel']] as $field)
            <div>
                <label for="{{ $field[0] }}" class="form-label">{{ $field[1] }} @if($field[0] === 'phone')<span class="font-normal text-[#8aa2b3]">(opsional)</span>@endif</label>
                <div class="relative">
                    <i class="{{ $field[3] }} pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#86a1b3]" aria-hidden="true"></i>
                    <input id="{{ $field[0] }}" name="{{ $field[0] }}" type="{{ $field[2] }}" value="{{ old($field[0]) }}" autocomplete="{{ $field[5] }}" placeholder="{{ $field[4] }}" @if($field[0] !== 'phone') required @endif class="form-input pl-11">
                </div>
                @error($field[0])<p class="form-error">{{ $message }}</p>@enderror
            </div>
        @endforeach

        <div x-data="{ show: false }" class="grid gap-5">
            <div>
                <label for="password" class="form-label">Password</label>
                <div class="relative">
                    <i class="fa-solid fa-lock pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#86a1b3]" aria-hidden="true"></i>
                    <input id="password" name="password" :type="show ? 'text' : 'password'" type="password" autocomplete="new-password" required placeholder="Minimal 8 karakter" class="form-input px-11">
                    <button type="button" @click="show = !show" :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'" class="absolute right-3 top-1/2 grid size-8 -translate-y-1/2 place-items-center rounded-lg text-sm text-[#86a1b3] transition hover:bg-[#f4f8fa] hover:text-[#006aa6]">
                        <i class="fa-regular" :class="show ? 'fa-eye-slash' : 'fa-eye'" aria-hidden="true"></i>
                    </button>
                </div>
                @error('password')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="password_confirmation" class="form-label">Ulangi password</label>
                <div class="relative">
                    <i class="fa-solid fa-lock pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#86a1b3]" aria-hidden="true"></i>
                    <input id="password_confirmation" name="password_confirmation" :type="show ? 'text' : 'password'" type="password" autocomplete="new-password" required placeholder="Ketik ulang password" class="form-input pl-11">
                </div>
            </div>
        </div>

        <button type="submit" class="btn-submit">Daftar sekarang <i class="fa-solid fa-arrow-right ml-1 -rotate-45" aria-hidden="true"></i></button>
    </form>

    <p class="mt-7 text-center text-sm text-[#58768b]">
        Sudah punya akun? <a href="{{ route('login') }}" class="font-bold text-[#006aa6] transition hover:text-[#f06f13]">Masuk di sini</a>
    </p>
</x-layouts.auth>

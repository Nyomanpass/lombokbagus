<x-layouts.portal :title="$booking->booking_code">
    <div class="mx-auto max-w-3xl">
        <div class="mb-8 text-center">
            <span class="badge {{ $booking->status->badgeClasses() }}"><i class="{{ $booking->status->icon() }}" aria-hidden="true"></i> {{ $booking->status->label() }}</span>
            <h1 class="mt-5 font-display text-3xl font-medium tracking-[-.04em] sm:text-4xl">{{ $booking->booking_code }}</h1>
            <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-[#6c8495]">Simpan tautan halaman ini untuk memantau booking kapan saja.</p>
        </div>

        <x-booking-detail :booking="$booking" />

        @guest
            <div class="mt-6 flex flex-col items-center gap-3 rounded-2xl border border-dashed border-[#006aa6]/25 bg-white px-6 py-7 text-center">
                <p class="text-sm leading-6 text-[#6c8495]">Punya akun? Semua booking kamu bisa dipantau dalam satu halaman.</p>
                <a href="{{ route('login') }}" class="btn-primary"><i class="fa-regular fa-circle-user" aria-hidden="true"></i> Masuk ke akun</a>
            </div>
        @endguest
    </div>
</x-layouts.portal>

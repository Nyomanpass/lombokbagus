<x-layouts.portal :title="$booking->booking_code">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('customer.bookings.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#006aa6] transition hover:text-[#f06f13]">
            <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i> Kembali ke booking saya
        </a>
        <p class="mt-6 text-[10px] font-bold uppercase tracking-[.2em] text-[#f06f13]">Detail booking</p>
        <h1 class="mt-2 font-display text-3xl font-medium tracking-[-.04em] sm:text-4xl">{{ $booking->booking_code }}</h1>
        <div class="mt-7"><x-booking-detail :booking="$booking" /></div>
    </div>
</x-layouts.portal>

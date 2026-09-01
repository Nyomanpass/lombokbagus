<x-layouts.portal title="Booking Saya">
    <section class="relative overflow-hidden rounded-3xl bg-[#032b4f] p-6 text-white shadow-xl shadow-[#032b4f]/10 sm:p-8">
        <div class="absolute -right-24 -top-24 size-72 rounded-full bg-[#007fc4]/30 blur-3xl"></div>
        <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#ffad58]">Traveler area</p>
                <h1 class="mt-3 font-display text-3xl font-medium tracking-[-.04em] sm:text-4xl">Halo, {{ Str::of(auth()->user()->name)->before(' ') }} 👋</h1>
                <p class="mt-3 max-w-md text-sm leading-6 text-white/65">Semua perjalananmu bersama Lombok Bagus tersimpan di sini.</p>
            </div>
            <a href="{{ route('home') }}#booking" class="btn-primary shrink-0"><i class="fa-solid fa-plus" aria-hidden="true"></i> Booking baru</a>
        </div>

        <div class="relative mt-8 grid max-w-lg grid-cols-3 divide-x divide-white/20 border-t border-white/20 pt-6">
            <div class="pr-3"><strong class="block font-display text-2xl">{{ $stats['total'] }}</strong><span class="text-[11px] leading-tight text-white/60">total booking</span></div>
            <div class="px-4"><strong class="block font-display text-2xl">{{ $stats['upcoming'] }}</strong><span class="text-[11px] leading-tight text-white/60">trip mendatang</span></div>
            <div class="pl-4"><strong class="block font-display text-2xl">{{ $stats['guests'] }}</strong><span class="text-[11px] leading-tight text-white/60">total tamu</span></div>
        </div>
    </section>

    <div class="mt-7 grid gap-4">
        @forelse($bookings as $booking)
            <a href="{{ route('customer.bookings.show', $booking) }}" class="group grid gap-4 rounded-2xl border border-[#006aa6]/10 bg-white p-5 transition hover:-translate-y-0.5 hover:border-[#006aa6]/25 hover:shadow-xl hover:shadow-[#032b4f]/5 sm:grid-cols-[1fr_auto] sm:items-center sm:p-6">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-[#006aa6]">{{ $booking->booking_code }}</p>
                    <h2 class="mt-1.5 truncate font-display text-xl font-semibold">{{ $booking->tour->name }}</h2>
                    <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-1.5 text-sm text-[#6c8495]">
                        <span class="flex items-center gap-2"><i class="fa-regular fa-calendar text-xs text-[#007db5]" aria-hidden="true"></i> {{ $booking->travel_date->translatedFormat('d F Y') }}</span>
                        <span class="flex items-center gap-2"><i class="fa-regular fa-clock text-xs text-[#007db5]" aria-hidden="true"></i> {{ $booking->start_time?->format('H:i') ?? 'Menunggu jadwal' }}</span>
                        <span class="flex items-center gap-2"><i class="fa-solid fa-user-group text-xs text-[#007db5]" aria-hidden="true"></i> {{ $booking->guests }} tamu</span>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-5 border-t border-[#006aa6]/10 pt-4 sm:flex-col sm:items-end sm:border-none sm:pt-0">
                    <span class="badge {{ $booking->status->badgeClasses() }}"><i class="{{ $booking->status->icon() }}" aria-hidden="true"></i> {{ $booking->status->label() }}</span>
                    <p class="font-display text-lg font-bold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                    <span class="hidden text-[11px] font-bold text-[#f06f13] opacity-0 transition group-hover:opacity-100 sm:block">Lihat detail <i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i></span>
                </div>
            </a>
        @empty
            <div class="rounded-3xl border border-dashed border-[#006aa6]/25 bg-white p-12 text-center">
                <div class="mx-auto grid size-14 place-items-center rounded-2xl bg-[#006aa6]/10 text-xl text-[#007db5]"><i class="fa-solid fa-umbrella-beach" aria-hidden="true"></i></div>
                <h2 class="mt-5 font-display text-xl font-semibold">Belum ada booking</h2>
                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-[#6c8495]">Pilih paket favoritmu dan mulai rencanakan perjalanan pertamamu bersama kami.</p>
                <a href="{{ route('home') }}#experiences" class="btn-primary mt-7">Lihat paket wisata <i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i></a>
            </div>
        @endforelse
    </div>

    @if($bookings->hasPages())
        <div class="mt-6">{{ $bookings->links() }}</div>
    @endif
</x-layouts.portal>

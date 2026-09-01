<x-layouts.admin title="Dashboard">
    <section class="relative overflow-hidden rounded-3xl bg-[#032b4f] p-6 text-white shadow-xl shadow-[#032b4f]/10 sm:p-8">
        <div class="absolute -right-24 -top-28 size-80 rounded-full bg-[#007fc4]/30 blur-3xl"></div>
        <div class="relative flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#ffad58]">{{ now()->translatedFormat('l, d F Y') }}</p>
                <h2 class="mt-3 font-display text-3xl font-medium tracking-[-.04em] sm:text-4xl">Halo, {{ Str::of(auth()->user()->name)->before(' ') }}.</h2>
                <p class="mt-3 max-w-lg text-sm leading-6 text-white/65">Ringkasan operasional hari ini — booking masuk, trip berjalan, dan pemasukan bulan berjalan.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.bookings.create') }}" class="btn-primary"><i class="fa-solid fa-plus" aria-hidden="true"></i> Booking manual</a>
                <a href="{{ route('admin.calendar') }}" class="btn-ghost"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i> Buka kalender</a>
            </div>
        </div>
    </section>

    <div class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach([
            ['Booking baru hari ini', $stats['newBookings'], 'fa-regular fa-envelope-open', 'bg-sky-50 text-sky-600'],
            ['Menunggu tindakan', $stats['pendingBookings'], 'fa-regular fa-clock', 'bg-amber-50 text-amber-600'],
            ['Trip hari ini', $stats['todayTrips'], 'fa-solid fa-person-swimming', 'bg-violet-50 text-violet-600'],
            ['Tamu hari ini', $stats['todayGuests'], 'fa-solid fa-user-group', 'bg-emerald-50 text-emerald-600'],
            ['Pemasukan bulan ini', 'Rp '.number_format($stats['monthRevenue'], 0, ',', '.'), 'fa-solid fa-wallet', 'bg-orange-50 text-[#f06f13]'],
            ['Paket aktif', $stats['activeTours'], 'fa-solid fa-layer-group', 'bg-[#006aa6]/10 text-[#006aa6]'],
        ] as $stat)
            <article class="admin-card flex items-center gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-[#032b4f]/5">
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl text-lg {{ $stat[3] }}"><i class="{{ $stat[2] }}" aria-hidden="true"></i></span>
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#8aa2b3]">{{ $stat[0] }}</p>
                    <p class="mt-1 truncate font-display text-2xl font-bold">{{ $stat[1] }}</p>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-7 grid gap-6 xl:grid-cols-[1.2fr_.8fr]">
        <section class="admin-card overflow-hidden">
            <div class="flex items-center justify-between gap-4 border-b border-[#006aa6]/10 p-5">
                <h2 class="font-display text-lg font-semibold">Jadwal hari ini</h2>
                <a href="{{ route('admin.calendar') }}" class="text-xs font-bold text-[#006aa6] transition hover:text-[#f06f13]">Buka kalender <i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i></a>
            </div>
            <div class="divide-y divide-[#006aa6]/10">
                @forelse($todayBookings as $booking)
                    <a href="{{ route('admin.bookings.show', $booking) }}" class="flex flex-wrap items-center gap-4 p-5 transition hover:bg-[#f7fbfd]">
                        <b class="w-14 shrink-0 font-display text-base text-[#006aa6]">{{ $booking->start_time?->format('H:i') ?? '—' }}</b>
                        <div class="min-w-0 grow">
                            <p class="truncate font-bold">{{ $booking->name }}</p>
                            <p class="truncate text-xs text-[#8aa2b3]">{{ $booking->tour->name }} · {{ $booking->guests }} tamu</p>
                        </div>
                        <span class="badge shrink-0 {{ $booking->status->badgeClasses() }}"><i class="{{ $booking->status->icon() }}" aria-hidden="true"></i> {{ $booking->status->label() }}</span>
                    </a>
                @empty
                    <div class="p-10 text-center">
                        <div class="mx-auto grid size-12 place-items-center rounded-2xl bg-[#006aa6]/10 text-[#007db5]"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i></div>
                        <p class="mt-4 text-sm text-[#8aa2b3]">Tidak ada jadwal trip hari ini.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="admin-card overflow-hidden">
            <div class="flex items-center justify-between gap-4 border-b border-[#006aa6]/10 p-5">
                <h2 class="font-display text-lg font-semibold">Booking terbaru</h2>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-[#006aa6] transition hover:text-[#f06f13]">Semua <i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i></a>
            </div>
            <div class="divide-y divide-[#006aa6]/10">
                @forelse($recentBookings as $booking)
                    <a href="{{ route('admin.bookings.show', $booking) }}" class="flex items-center justify-between gap-4 p-4 transition hover:bg-[#f7fbfd]">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold">{{ $booking->name }}</p>
                            <p class="text-xs text-[#8aa2b3]">{{ $booking->booking_code }} · {{ $booking->created_at->diffForHumans() }}</p>
                        </div>
                        <b class="shrink-0 text-sm">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</b>
                    </a>
                @empty
                    <p class="p-10 text-center text-sm text-[#8aa2b3]">Belum ada booking masuk.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.admin>

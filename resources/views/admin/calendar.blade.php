<x-layouts.admin title="Kalender">
    @php
        $days = $gridStart->daysUntil($gridEnd);
        /** Filter paket ikut dibawa saat berpindah bulan. */
        $navQuery = array_filter(['tour' => $selectedTourId]);
    @endphp

    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#8aa2b3]">Operasional</p>
            <h2 class="mt-1 font-display text-2xl font-semibold tracking-tight sm:text-3xl">{{ $month->translatedFormat('F Y') }}</h2>
            <p class="mt-2 text-sm text-[#6c8495]">Jadwal perjalanan yang sudah terkonfirmasi maupun masih menunggu proses.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.calendar', ['month' => $month->copy()->subMonth()->format('Y-m-d')] + $navQuery) }}" aria-label="Bulan sebelumnya" class="grid size-11 place-items-center rounded-xl border border-[#006aa6]/15 bg-white text-[#006aa6] transition hover:border-[#006aa6] hover:bg-[#006aa6] hover:text-white">
                <i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i>
            </a>
            <a href="{{ route('admin.calendar', $navQuery) }}" class="btn-admin-outline">Hari ini</a>
            <a href="{{ route('admin.calendar', ['month' => $month->copy()->addMonth()->format('Y-m-d')] + $navQuery) }}" aria-label="Bulan berikutnya" class="grid size-11 place-items-center rounded-xl border border-[#006aa6]/15 bg-white text-[#006aa6] transition hover:border-[#006aa6] hover:bg-[#006aa6] hover:text-white">
                <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
            </a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([
            ['Trip bulan ini', $stats['trips'], 'fa-solid fa-person-swimming', 'bg-violet-50 text-violet-600'],
            ['Total tamu', $stats['guests'], 'fa-solid fa-user-group', 'bg-emerald-50 text-emerald-600'],
            ['Menunggu tindakan', $stats['pending'], 'fa-regular fa-clock', 'bg-amber-50 text-amber-600'],
            ['Nilai booking', 'Rp '.number_format($stats['revenue'], 0, ',', '.'), 'fa-solid fa-wallet', 'bg-orange-50 text-[#f06f13]'],
        ] as $stat)
            <article class="admin-card flex items-center gap-4 p-5">
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl text-lg {{ $stat[3] }}"><i class="{{ $stat[2] }}" aria-hidden="true"></i></span>
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#8aa2b3]">{{ $stat[0] }}</p>
                    <p class="mt-1 truncate font-display text-2xl font-bold">{{ $stat[1] }}</p>
                </div>
            </article>
        @endforeach
    </div>

    <div class="admin-card mt-6 flex flex-wrap items-end justify-between gap-5 p-5">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <input type="hidden" name="month" value="{{ $month->format('Y-m-d') }}">
            <div class="w-full sm:w-64">
                <label for="tour" class="admin-label">Saring paket</label>
                <select id="tour" name="tour" class="admin-select">
                    <option value="">Semua paket</option>
                    @foreach($tours as $tour)
                        <option value="{{ $tour->id }}" @selected($selectedTourId === $tour->id)>{{ $tour->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-admin"><i class="fa-solid fa-filter text-xs" aria-hidden="true"></i> Terapkan</button>
            @if($selectedTourId)
                <a href="{{ route('admin.calendar', ['month' => $month->format('Y-m-d')]) }}" class="btn-admin-outline">Semua paket</a>
            @endif
        </form>

        @if($legend->isNotEmpty())
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#8aa2b3]">Keterangan</span>
                @foreach($legend as $status)
                    <span class="badge {{ $status->badgeClasses() }}"><i class="{{ $status->icon() }}" aria-hidden="true"></i> {{ $status->label() }}</span>
                @endforeach
            </div>
        @endif
    </div>

    <div class="admin-card mt-6 overflow-x-auto">
        <div class="grid min-w-[980px] grid-cols-7 border-b border-[#006aa6]/10 bg-[#f7fbfd]">
            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                <div class="p-3 text-center text-[11px] font-bold uppercase tracking-wider text-[#8aa2b3]">{{ $day }}</div>
            @endforeach
        </div>

        <div class="grid min-w-[980px] grid-cols-7">
            @foreach($days as $date)
                @php
                    $dayBookings = $bookings->get($date->toDateString(), collect());
                    $outsideMonth = ! $date->isSameMonth($month);
                @endphp
                <div class="relative min-h-40 border-b border-r border-[#006aa6]/10 p-2.5 {{ $outsideMonth ? 'bg-[#f7fbfd]/70' : '' }} {{ $date->isToday() ? 'bg-orange-50/50' : '' }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="grid size-7 place-items-center rounded-full text-xs font-bold {{ $date->isToday() ? 'bg-[#ff841f] text-white shadow-lg shadow-orange-950/20' : ($outsideMonth ? 'text-[#b8c8d3]' : '') }}">{{ $date->day }}</span>
                        @if($dayBookings->isNotEmpty())
                            <a href="{{ route('admin.bookings.index', ['travel_date' => $date->toDateString()]) }}" title="Lihat {{ $dayBookings->count() }} booking pada tanggal ini" class="rounded-full bg-[#006aa6]/10 px-2 py-0.5 text-[10px] font-bold text-[#006aa6] transition hover:bg-[#006aa6] hover:text-white">
                                {{ $dayBookings->sum('guests') }} tamu
                            </a>
                        @endif
                    </div>

                    <div class="mt-2 grid gap-1">
                        @foreach($dayBookings->take(3) as $booking)
                            <a href="{{ route('admin.bookings.show', $booking) }}" title="{{ $booking->name }} — {{ $booking->tour->name }} ({{ $booking->status->label() }})" class="rounded-lg p-2 text-[10px] leading-tight ring-1 ring-inset transition hover:-translate-y-px {{ $booking->status->badgeClasses() }}">
                                <b class="block truncate">{{ $booking->start_time?->format('H:i') ?? '—' }} {{ $booking->name }}</b>
                                <span class="mt-0.5 block truncate opacity-75">{{ $booking->tour->name }}</span>
                            </a>
                        @endforeach

                        @if($dayBookings->count() > 3)
                            <a href="{{ route('admin.bookings.index', ['travel_date' => $date->toDateString()]) }}" class="rounded-lg bg-[#f4f8fa] p-2 text-center text-[10px] font-bold text-[#006aa6] transition hover:bg-[#006aa6] hover:text-white">
                                +{{ $dayBookings->count() - 3 }} trip lainnya
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <section class="mt-7">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h3 class="font-display text-lg font-semibold">Trip berikutnya</h3>
                <p class="admin-hint">Jadwal terdekat yang tampil pada kalender ini.</p>
            </div>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-[#006aa6] transition hover:text-[#f06f13]">Semua booking <i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i></a>
        </div>

        <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse($upcoming as $booking)
                <a href="{{ route('admin.bookings.show', $booking) }}" class="admin-card group p-5 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-[#032b4f]/5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#006aa6]">{{ $booking->travel_date->translatedFormat('D, d M Y') }}</p>
                            <h4 class="mt-1.5 truncate font-display text-lg font-semibold">{{ $booking->tour->name }}</h4>
                        </div>
                        <span class="badge shrink-0 {{ $booking->status->badgeClasses() }}"><i class="{{ $booking->status->icon() }}" aria-hidden="true"></i></span>
                    </div>
                    <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1.5 border-t border-[#006aa6]/10 pt-4 text-xs text-[#6c8495]">
                        <span><i class="fa-regular fa-clock mr-1.5" aria-hidden="true"></i>{{ $booking->start_time?->format('H:i') ?? 'jam belum diatur' }}</span>
                        <span><i class="fa-solid fa-user-group mr-1.5" aria-hidden="true"></i>{{ $booking->guests }} tamu</span>
                        <span class="ml-auto font-bold text-[#062d4b]">{{ $booking->name }}</span>
                    </div>
                </a>
            @empty
                <div class="admin-card p-10 text-center md:col-span-2 xl:col-span-3">
                    <div class="mx-auto grid size-14 place-items-center rounded-2xl bg-[#006aa6]/10 text-xl text-[#007db5]"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i></div>
                    <p class="mt-4 font-display text-lg font-semibold">{{ $selectedTourId ? 'Tidak ada trip untuk paket ini' : 'Belum ada trip terjadwal' }}</p>
                    <p class="mt-1 text-sm text-[#8aa2b3]">{{ $selectedTourId ? 'Coba pilih paket lain atau lihat semua paket.' : 'Booking baru akan otomatis muncul pada kalender.' }}</p>
                    <a href="{{ route('admin.bookings.create') }}" class="btn-admin-accent mt-6"><i class="fa-solid fa-plus" aria-hidden="true"></i> Booking manual</a>
                </div>
            @endforelse
        </div>
    </section>
</x-layouts.admin>

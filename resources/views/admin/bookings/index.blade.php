<x-layouts.admin title="Booking">
    @php($hasFilter = request()->hasAny(['search', 'status', 'travel_date']))

    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#8aa2b3]">Operasional</p>
            <h2 class="mt-1 font-display text-2xl font-semibold tracking-tight sm:text-3xl">Daftar booking</h2>
            <p class="mt-2 text-sm text-[#6c8495]">Cari dan proses seluruh permintaan perjalanan.</p>
        </div>
        <a href="{{ route('admin.bookings.create') }}" class="btn-admin-accent"><i class="fa-solid fa-plus" aria-hidden="true"></i> Booking manual</a>
    </div>

    <form method="GET" class="admin-card mb-5 grid gap-4 p-5 lg:grid-cols-[1fr_220px_190px_auto] lg:items-end">
        <div>
            <label for="search" class="admin-label">Cari booking</label>
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#8aa2b3]" aria-hidden="true"></i>
                <input id="search" name="search" value="{{ request('search') }}" placeholder="Kode, nama, atau email..." class="admin-input pl-11">
            </div>
        </div>
        <div>
            <label for="status" class="admin-label">Status</label>
            <select id="status" name="status" class="admin-select">
                <option value="">Semua status</option>
                @foreach(\App\BookingStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="travel_date" class="admin-label">Tanggal trip</label>
            <input id="travel_date" type="date" name="travel_date" value="{{ request('travel_date') }}" class="admin-input">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-admin grow lg:grow-0"><i class="fa-solid fa-filter text-xs" aria-hidden="true"></i> Filter</button>
            @if($hasFilter)
                <a href="{{ route('admin.bookings.index') }}" aria-label="Hapus filter" class="grid size-[46px] shrink-0 place-items-center rounded-xl border border-[#006aa6]/15 text-[#8aa2b3] transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </a>
            @endif
        </div>
    </form>

    <p class="mb-4 text-sm text-[#6c8495]">
        Menampilkan <b class="text-[#062d4b]">{{ $bookings->count() }}</b> dari <b class="text-[#062d4b]">{{ $bookings->total() }}</b> booking{{ $hasFilter ? ' sesuai filter' : '' }}.
    </p>

    <div class="admin-card overflow-x-auto">
        <table class="w-full min-w-[900px] text-left text-sm">
            <thead class="border-b border-[#006aa6]/10 bg-[#f7fbfd]">
                <tr>
                    <th class="admin-th">Booking</th>
                    <th class="admin-th">Pelanggan</th>
                    <th class="admin-th">Paket &amp; jadwal</th>
                    <th class="admin-th">Total</th>
                    <th class="admin-th">Status</th>
                    <th class="admin-th"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#006aa6]/10">
                @forelse($bookings as $booking)
                    <tr class="transition hover:bg-[#f7fbfd]">
                        <td class="admin-td">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="font-bold text-[#006aa6] transition hover:text-[#f06f13]">{{ $booking->booking_code }}</a>
                            <p class="admin-hint">{{ $booking->created_at->diffForHumans() }}</p>
                        </td>
                        <td class="admin-td">
                            <b>{{ $booking->name }}</b>
                            <p class="admin-hint">{{ $booking->email }}</p>
                        </td>
                        <td class="admin-td">
                            <b>{{ $booking->tour->name }}</b>
                            <p class="admin-hint">
                                <i class="fa-regular fa-calendar" aria-hidden="true"></i> {{ $booking->travel_date->translatedFormat('d M Y') }}
                                · {{ $booking->start_time?->format('H:i') ?? 'jam belum diatur' }}
                                · {{ $booking->guests }} tamu
                            </p>
                        </td>
                        <td class="admin-td font-display text-base font-bold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                        <td class="admin-td">
                            <span class="badge {{ $booking->status->badgeClasses() }}"><i class="{{ $booking->status->icon() }}" aria-hidden="true"></i> {{ $booking->status->label() }}</span>
                            <p class="mt-2"><span class="badge {{ $booking->payment_status->badgeClasses() }}">{{ $booking->payment_status->label() }}</span></p>
                        </td>
                        <td class="admin-td text-right">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-bold text-[#f06f13] transition hover:bg-orange-50">
                                Detail <i class="fa-solid fa-arrow-right -rotate-45" aria-hidden="true"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-12 text-center">
                            <div class="mx-auto grid size-14 place-items-center rounded-2xl bg-[#006aa6]/10 text-xl text-[#007db5]"><i class="fa-regular fa-folder-open" aria-hidden="true"></i></div>
                            <p class="mt-4 font-display text-lg font-semibold">{{ $hasFilter ? 'Tidak ada booking yang cocok' : 'Belum ada booking' }}</p>
                            <p class="mt-1 text-sm text-[#8aa2b3]">{{ $hasFilter ? 'Coba ubah kata kunci atau hapus filter.' : 'Booking dari website akan otomatis muncul di sini.' }}</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
        <div class="mt-6">{{ $bookings->links() }}</div>
    @endif
</x-layouts.admin>

<x-layouts.admin title="Paket Wisata">
    @php($hasFilter = request()->hasAny(['search', 'status']))

    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#8aa2b3]">Katalog</p>
            <h2 class="mt-1 font-display text-2xl font-semibold tracking-tight sm:text-3xl">Paket wisata</h2>
            <p class="mt-2 text-sm text-[#6c8495]">Kelola harga, kapasitas, dan ketersediaan paket yang tampil di website.</p>
        </div>
        <a href="{{ route('admin.tours.create') }}" class="btn-admin-accent"><i class="fa-solid fa-plus" aria-hidden="true"></i> Paket baru</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([
            ['Total paket', $stats['total'], 'fa-solid fa-layer-group', 'bg-[#006aa6]/10 text-[#006aa6]'],
            ['Tayang di website', $stats['active'], 'fa-solid fa-globe', 'bg-emerald-50 text-emerald-600'],
            ['Paket unggulan', $stats['featured'], 'fa-solid fa-star', 'bg-orange-50 text-[#f06f13]'],
            ['Booking masuk', $stats['bookings'], 'fa-regular fa-rectangle-list', 'bg-violet-50 text-violet-600'],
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

    <form method="GET" class="admin-card mt-6 grid gap-4 p-5 lg:grid-cols-[1fr_220px_auto] lg:items-end">
        <div>
            <label for="search" class="admin-label">Cari paket</label>
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#8aa2b3]" aria-hidden="true"></i>
                <input id="search" name="search" value="{{ request('search') }}" placeholder="Nama atau kategori paket..." class="admin-input pl-11">
            </div>
        </div>
        <div>
            <label for="status" class="admin-label">Ketersediaan</label>
            <select id="status" name="status" class="admin-select">
                <option value="">Semua paket</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-admin grow lg:grow-0"><i class="fa-solid fa-filter text-xs" aria-hidden="true"></i> Filter</button>
            @if($hasFilter)
                <a href="{{ route('admin.tours.index') }}" aria-label="Hapus filter" class="grid size-[46px] shrink-0 place-items-center rounded-xl border border-[#006aa6]/15 text-[#8aa2b3] transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </a>
            @endif
        </div>
    </form>

    <div class="mt-6 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse($tours as $tour)
            <article class="admin-card flex flex-col p-5 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-[#032b4f]/5">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div class="flex flex-wrap gap-2">
                        <span class="badge {{ $tour->is_active ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-slate-100 text-slate-500 ring-slate-500/15' }}">
                            <i class="fa-solid {{ $tour->is_active ? 'fa-circle-check' : 'fa-circle-pause' }}" aria-hidden="true"></i> {{ $tour->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        @if($tour->is_featured)
                            <span class="badge bg-orange-50 text-[#f06f13] ring-orange-500/20"><i class="fa-solid fa-star" aria-hidden="true"></i> Unggulan</span>
                        @endif
                    </div>
                    <span class="admin-hint mt-0 shrink-0">{{ $tour->bookings_count }} booking</span>
                </div>

                <p class="mt-5 text-[10px] font-bold uppercase tracking-[.18em] text-[#f06f13]">{{ $tour->category }}</p>
                <h3 class="mt-1 font-display text-xl font-semibold tracking-tight">{{ $tour->name }}</h3>
                <p class="mt-3 line-clamp-2 text-sm leading-6 text-[#6c8495]">{{ $tour->description }}</p>

                <div class="mt-4 flex flex-wrap gap-x-4 gap-y-1.5 text-xs text-[#6c8495]">
                    <span><i class="fa-regular fa-clock mr-1.5" aria-hidden="true"></i>{{ $tour->duration }}</span>
                    <span><i class="fa-solid fa-user-group mr-1.5" aria-hidden="true"></i>{{ $tour->minimum_guests }}–{{ $tour->maximum_guests }} tamu</span>
                    <span><i class="fa-solid fa-gauge-high mr-1.5" aria-hidden="true"></i>kuota {{ $tour->daily_capacity }}/hari</span>
                </div>

                <div class="mt-5 flex items-end justify-between gap-3 border-t border-[#006aa6]/10 pt-4">
                    <div>
                        <p class="admin-hint mt-0">Mulai dari</p>
                        <b class="font-display text-lg">Rp {{ number_format($tour->price, 0, ',', '.') }}</b>
                        <span class="text-xs text-[#8aa2b3]">/ {{ $tour->pricing_type === 'per_group' ? 'grup' : 'orang' }}</span>
                    </div>
                    <div class="flex shrink-0 items-center gap-1">
                        <a href="{{ route('home', ['tour' => $tour->id]) }}#booking" target="_blank" aria-label="Lihat {{ $tour->name }} di website" class="grid size-10 place-items-center rounded-xl text-[#8aa2b3] transition hover:bg-[#f4f8fa] hover:text-[#006aa6]">
                            <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('admin.tours.edit', $tour) }}" class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-bold text-[#006aa6] transition hover:bg-[#f4f8fa]">
                            Kelola <i class="fa-solid fa-arrow-right -rotate-45 text-xs" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="admin-card p-12 text-center md:col-span-2 xl:col-span-3">
                <div class="mx-auto grid size-14 place-items-center rounded-2xl bg-[#006aa6]/10 text-xl text-[#007db5]"><i class="fa-solid fa-layer-group" aria-hidden="true"></i></div>
                <p class="mt-4 font-display text-lg font-semibold">{{ $hasFilter ? 'Tidak ada paket yang cocok' : 'Belum ada paket wisata' }}</p>
                <p class="mt-1 text-sm text-[#8aa2b3]">{{ $hasFilter ? 'Coba ubah kata kunci atau hapus filter.' : 'Buat paket pertama agar bisa dipesan dari website.' }}</p>
                @unless($hasFilter)
                    <a href="{{ route('admin.tours.create') }}" class="btn-admin-accent mt-6"><i class="fa-solid fa-plus" aria-hidden="true"></i> Paket baru</a>
                @endunless
            </div>
        @endforelse
    </div>

    @if($tours->hasPages())
        <div class="mt-6">{{ $tours->links() }}</div>
    @endif
</x-layouts.admin>

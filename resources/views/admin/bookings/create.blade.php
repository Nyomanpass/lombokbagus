<x-layouts.admin title="Booking Manual">
    <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#006aa6] transition hover:text-[#f06f13]">
        <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i> Kembali ke daftar booking
    </a>

    <div class="mt-5 grid gap-6 xl:grid-cols-[1.35fr_.65fr] xl:items-start">
        <form method="POST" action="{{ route('admin.bookings.store') }}" class="admin-card p-6 lg:p-8">
            @csrf

            <div>
                <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#8aa2b3]">Langkah 1</p>
                <h2 class="mt-1 font-display text-xl font-semibold">Paket &amp; jadwal</h2>
            </div>

            <div class="mt-5 grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="tour_id" class="admin-label">Paket wisata</label>
                    <select id="tour_id" name="tour_id" class="admin-select" required>
                        <option value="">Pilih paket</option>
                        @foreach($tours as $tour)
                            <option value="{{ $tour->id }}" @selected(old('tour_id') == $tour->id)>{{ $tour->name }} — Rp {{ number_format($tour->price, 0, ',', '.') }} ({{ $tour->pricing_type === 'per_group' ? 'per grup' : 'per orang' }})</option>
                        @endforeach
                    </select>
                    @error('tour_id')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="travel_date" class="admin-label">Tanggal perjalanan</label>
                    <input id="travel_date" name="travel_date" type="date" min="{{ today()->toDateString() }}" value="{{ old('travel_date') }}" class="admin-input" required>
                    @error('travel_date')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="start_time" class="admin-label">Jam mulai</label>
                    <input id="start_time" name="start_time" type="time" value="{{ old('start_time') }}" class="admin-input">
                    <p class="admin-hint">Kosongkan bila jam masih menyusul.</p>
                    @error('start_time')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="guests" class="admin-label">Jumlah tamu</label>
                    <input id="guests" name="guests" type="number" min="1" value="{{ old('guests', 2) }}" class="admin-input" required>
                    @error('guests')<p class="form-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="pickup_location" class="admin-label">Lokasi penjemputan</label>
                    <input id="pickup_location" name="pickup_location" type="text" value="{{ old('pickup_location') }}" placeholder="Misalnya: Pelabuhan Bangsal" class="admin-input">
                    @error('pickup_location')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-8 border-t border-[#006aa6]/10 pt-7">
                <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#8aa2b3]">Langkah 2</p>
                <h2 class="mt-1 font-display text-xl font-semibold">Data pelanggan</h2>
            </div>

            <div class="mt-5 grid gap-5 md:grid-cols-2">
                @foreach([['name', 'Nama pelanggan', 'text', 'fa-regular fa-user', 'Nama lengkap tamu'], ['phone', 'WhatsApp', 'tel', 'fa-brands fa-whatsapp', '+62 812 ...'], ['email', 'Email', 'email', 'fa-regular fa-envelope', 'tamu@email.com']] as $field)
                    <div class="{{ $field[0] === 'email' ? 'md:col-span-2' : '' }}">
                        <label for="{{ $field[0] }}" class="admin-label">{{ $field[1] }}</label>
                        <div class="relative">
                            <i class="{{ $field[3] }} pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[#8aa2b3]" aria-hidden="true"></i>
                            <input id="{{ $field[0] }}" name="{{ $field[0] }}" type="{{ $field[2] }}" value="{{ old($field[0]) }}" placeholder="{{ $field[4] }}" class="admin-input pl-11" required>
                        </div>
                        @error($field[0])<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                @endforeach

                <div class="md:col-span-2">
                    <label for="notes" class="admin-label">Catatan</label>
                    <textarea id="notes" name="notes" rows="4" placeholder="Permintaan khusus, jumlah anak, kebutuhan penjemputan..." class="admin-input resize-none">{{ old('notes') }}</textarea>
                    @error('notes')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="mt-8 flex flex-wrap justify-end gap-3 border-t border-[#006aa6]/10 pt-6">
                <a href="{{ route('admin.bookings.index') }}" class="btn-admin-outline">Batal</a>
                <button type="submit" class="btn-admin"><i class="fa-solid fa-check text-xs" aria-hidden="true"></i> Buat booking</button>
            </div>
        </form>

        <aside class="grid gap-5">
            <section class="relative overflow-hidden rounded-2xl bg-[#032b4f] p-6 text-white">
                <div class="absolute -right-16 -top-20 size-56 rounded-full bg-[#007fc4]/30 blur-3xl"></div>
                <div class="relative">
                    <span class="grid size-11 place-items-center rounded-2xl bg-[#ff841f] text-lg"><i class="fa-solid fa-circle-info" aria-hidden="true"></i></span>
                    <h2 class="mt-5 font-display text-lg font-semibold">Sebelum menyimpan</h2>
                    <ul class="mt-4 grid gap-3 text-sm leading-6 text-white/65">
                        @foreach(['Total harga dihitung otomatis dari harga paket dan jumlah tamu.', 'Jumlah tamu dicek terhadap batas minimum, maksimum, dan kuota harian paket.', 'Tamu menerima email berisi kode booking dan tautan untuk memantau statusnya.', 'Diskon dan biaya tambahan bisa diatur setelah booking dibuat.'] as $tip)
                            <li class="flex gap-3">
                                <span class="mt-1 grid size-5 shrink-0 place-items-center rounded-full bg-[#21c4e8]/15 text-[9px] text-[#55ddf6]"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                                {{ $tip }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <section class="admin-card p-6">
                <h2 class="font-display text-base font-semibold">Paket aktif</h2>
                <div class="mt-4 grid gap-3">
                    @forelse($tours as $tour)
                        <div class="flex items-center justify-between gap-3 rounded-xl bg-[#f7fbfd] px-4 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold">{{ $tour->name }}</p>
                                <p class="admin-hint">{{ $tour->minimum_guests }}–{{ $tour->maximum_guests }} tamu · kuota {{ $tour->daily_capacity }}/hari</p>
                            </div>
                            <b class="shrink-0 text-xs text-[#f06f13]">Rp {{ number_format($tour->price, 0, ',', '.') }}</b>
                        </div>
                    @empty
                        <p class="text-sm text-[#8aa2b3]">Belum ada paket aktif. <a href="{{ route('admin.tours.create') }}" class="font-bold text-[#006aa6]">Buat paket dulu</a>.</p>
                    @endforelse
                </div>
            </section>
        </aside>
    </div>
</x-layouts.admin>

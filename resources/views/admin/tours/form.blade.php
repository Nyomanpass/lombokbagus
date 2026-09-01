<x-layouts.admin :title="$tour->exists ? 'Edit Paket' : 'Paket Baru'">
    <a href="{{ route('admin.tours.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#006aa6] transition hover:text-[#f06f13]">
        <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i> Kembali ke daftar paket
    </a>

    <div
        x-data="{
            name: @js(old('name', $tour->name)),
            slug: @js(old('slug', $tour->slug)),
            category: @js(old('category', $tour->category ?? 'Tour')),
            duration: @js(old('duration', $tour->duration)),
            price: @js((int) old('price', $tour->price ?? 0)),
            pricingType: @js(old('pricing_type', $tour->pricing_type ?? 'per_person')),
            {{-- Slug hanya ikut nama selama admin belum mengetiknya sendiri. --}}
            slugFollowsName: @js(! $tour->exists),
            syncSlug() {
                if (this.slugFollowsName) {
                    this.slug = (this.name ?? '').toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
                }
            },
            get formattedPrice() {
                return new Intl.NumberFormat('id-ID').format(this.price || 0);
            },
        }"
        class="mt-5 grid gap-6 xl:grid-cols-[1.4fr_.6fr] xl:items-start"
    >
        <form method="POST" action="{{ $tour->exists ? route('admin.tours.update', $tour) : route('admin.tours.store') }}" class="grid gap-6">
            @csrf
            @if($tour->exists)
                @method('PUT')
            @endif

            <section class="admin-card p-6 lg:p-8">
                <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#8aa2b3]">Langkah 1</p>
                <h2 class="mt-1 font-display text-xl font-semibold">Informasi paket</h2>

                <div class="mt-5 grid gap-5 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="name" class="admin-label">Nama paket</label>
                        <input id="name" name="name" x-model="name" @input="syncSlug()" value="{{ old('name', $tour->name) }}" placeholder="Misalnya: Private Snorkeling Gili Meno" class="admin-input" required>
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="slug" class="admin-label">Slug</label>
                        <input id="slug" name="slug" x-model="slug" @input="slugFollowsName = false" value="{{ old('slug', $tour->slug) }}" class="admin-input" required>
                        <p class="admin-hint">Dipakai pada alamat halaman paket.</p>
                        @error('slug')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="category" class="admin-label">Kategori</label>
                        <input id="category" name="category" x-model="category" value="{{ old('category', $tour->category ?? 'Tour') }}" class="admin-input" required>
                        @error('category')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="eyebrow" class="admin-label">Label promosi <span class="font-normal text-[#8aa2b3]">(opsional)</span></label>
                        <input id="eyebrow" name="eyebrow" value="{{ old('eyebrow', $tour->eyebrow) }}" placeholder="Best seller" class="admin-input">
                        <p class="admin-hint">Muncul sebagai pita oranye pada kartu paket di website.</p>
                        @error('eyebrow')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="duration" class="admin-label">Durasi</label>
                        <input id="duration" name="duration" x-model="duration" value="{{ old('duration', $tour->duration) }}" placeholder="Full day · 8 jam" class="admin-input" required>
                        @error('duration')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="description" class="admin-label">Deskripsi</label>
                        <textarea id="description" name="description" rows="4" placeholder="Ceritakan pengalaman yang didapat tamu pada paket ini." class="admin-input resize-none" required>{{ old('description', $tour->description) }}</textarea>
                        @error('description')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <section class="admin-card p-6 lg:p-8">
                <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#8aa2b3]">Langkah 2</p>
                <h2 class="mt-1 font-display text-xl font-semibold">Harga &amp; kapasitas</h2>

                <div class="mt-5 grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="price" class="admin-label">Harga (Rp)</label>
                        <input id="price" name="price" type="number" min="0" x-model.number="price" value="{{ old('price', $tour->price) }}" class="admin-input" required>
                        @error('price')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="pricing_type" class="admin-label">Tipe harga</label>
                        <select id="pricing_type" name="pricing_type" x-model="pricingType" class="admin-select">
                            <option value="per_person" @selected(old('pricing_type', $tour->pricing_type) === 'per_person')>Per orang</option>
                            <option value="per_group" @selected(old('pricing_type', $tour->pricing_type) === 'per_group')>Per grup</option>
                        </select>
                        <p class="admin-hint">Menentukan cara total booking dihitung.</p>
                        @error('pricing_type')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    @foreach([['minimum_guests', 'Minimum tamu', 1, 'Booking di bawah angka ini ditolak.'], ['maximum_guests', 'Maksimum tamu', 20, 'Batas tamu untuk satu booking.'], ['daily_capacity', 'Kapasitas harian', 20, 'Total tamu yang bisa dilayani per hari.']] as $field)
                        <div>
                            <label for="{{ $field[0] }}" class="admin-label">{{ $field[1] }}</label>
                            <input id="{{ $field[0] }}" name="{{ $field[0] }}" type="number" min="1" value="{{ old($field[0], $tour->{$field[0]} ?? $field[2]) }}" class="admin-input" required>
                            <p class="admin-hint">{{ $field[3] }}</p>
                            @error($field[0])<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="admin-card p-6 lg:p-8">
                <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#8aa2b3]">Langkah 3</p>
                <h2 class="mt-1 font-display text-xl font-semibold">Detail perjalanan</h2>

                <div class="mt-5 grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="default_start_time" class="admin-label">Jam mulai default <span class="font-normal text-[#8aa2b3]">(opsional)</span></label>
                        <input id="default_start_time" name="default_start_time" type="time" value="{{ old('default_start_time', $tour->default_start_time?->format('H:i')) }}" class="admin-input">
                        @error('default_start_time')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="meeting_point" class="admin-label">Titik berkumpul <span class="font-normal text-[#8aa2b3]">(opsional)</span></label>
                        <input id="meeting_point" name="meeting_point" value="{{ old('meeting_point', $tour->meeting_point) }}" placeholder="Pelabuhan Bangsal" class="admin-input">
                        @error('meeting_point')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="features" class="admin-label">Termasuk</label>
                        <textarea id="features" name="features" rows="6" placeholder="Satu item per baris:&#10;Private boat&#10;Alat snorkeling&#10;Guide lokal" class="admin-input resize-none">{{ old('features', implode("\n", $tour->features ?? [])) }}</textarea>
                        <p class="admin-hint">Satu item per baris.</p>
                        @error('features')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="exclusions" class="admin-label">Tidak termasuk</label>
                        <textarea id="exclusions" name="exclusions" rows="6" placeholder="Satu item per baris:&#10;Makan siang&#10;Transport dari hotel" class="admin-input resize-none">{{ old('exclusions', implode("\n", $tour->exclusions ?? [])) }}</textarea>
                        <p class="admin-hint">Satu item per baris.</p>
                        @error('exclusions')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <section class="admin-card p-6 lg:p-8">
                <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#8aa2b3]">Langkah 4</p>
                <h2 class="mt-1 font-display text-xl font-semibold">Tampilan di website</h2>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    @foreach([
                        ['is_active', 'Paket aktif', 'Tampil di website dan bisa dipesan tamu.', 'fa-solid fa-globe', $tour->exists ? $tour->is_active : true],
                        ['is_featured', 'Paket unggulan', 'Diprioritaskan di urutan pertama dan dipilih otomatis pada form booking.', 'fa-solid fa-star', $tour->is_featured],
                    ] as $toggle)
                        <label class="flex cursor-pointer gap-4 rounded-xl border border-[#006aa6]/15 p-4 transition hover:border-[#006aa6]/40 hover:bg-[#f7fbfd] has-[:checked]:border-[#006aa6] has-[:checked]:bg-[#f7fbfd]">
                            <input type="checkbox" name="{{ $toggle[0] }}" value="1" @checked(old($toggle[0], $toggle[4])) class="mt-0.5 size-5 shrink-0 rounded border-[#006aa6]/30 text-[#006aa6] focus:ring-[#006aa6]/25">
                            <span>
                                <span class="block text-sm font-bold"><i class="{{ $toggle[3] }} mr-2 text-xs text-[#8aa2b3]" aria-hidden="true"></i>{{ $toggle[1] }}</span>
                                <span class="admin-hint block">{{ $toggle[2] }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>

                <div class="mt-7 flex flex-wrap justify-end gap-3 border-t border-[#006aa6]/10 pt-6">
                    <a href="{{ route('admin.tours.index') }}" class="btn-admin-outline">Batal</a>
                    <button type="submit" class="btn-admin"><i class="fa-solid fa-floppy-disk text-xs" aria-hidden="true"></i> {{ $tour->exists ? 'Simpan perubahan' : 'Buat paket' }}</button>
                </div>
            </section>
        </form>

        <aside class="grid gap-5 xl:sticky xl:top-24">
            <section class="relative overflow-hidden rounded-2xl bg-[#032b4f] p-6 text-white">
                <div class="absolute -right-16 -top-20 size-56 rounded-full bg-[#007fc4]/30 blur-3xl"></div>
                <div class="relative">
                    <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#55ddf6]">Pratinjau kartu</p>
                    <p class="mt-4 text-[10px] font-bold uppercase tracking-[.16em] text-[#ffad58]" x-text="category || 'Kategori'"></p>
                    <h2 class="mt-1.5 font-display text-2xl font-medium tracking-[-.03em]" x-text="name || 'Nama paket'"></h2>
                    <p class="mt-2 text-sm text-white/55" x-text="duration || 'Durasi belum diisi'"></p>
                    <div class="mt-6 flex items-end justify-between border-t border-white/15 pt-5">
                        <div>
                            <p class="text-xs text-white/50">mulai dari</p>
                            <p class="font-display text-xl font-bold">Rp <span x-text="formattedPrice"></span></p>
                        </div>
                        <span class="text-xs text-white/50" x-text="pricingType === 'per_group' ? '/ grup' : '/ orang'"></span>
                    </div>
                    <p class="mt-4 truncate text-[11px] text-white/35">/<span x-text="slug || 'slug-paket'"></span></p>
                </div>
            </section>

            @if($tour->exists)
                <section class="admin-card p-6">
                    <h2 class="font-display text-base font-semibold">Status paket</h2>
                    <dl class="mt-4 grid gap-3 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#8aa2b3]">Booking tercatat</dt>
                            <dd class="font-bold">{{ $tour->bookings_count }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#8aa2b3]">Dibuat</dt>
                            <dd class="font-bold">{{ $tour->created_at->translatedFormat('d M Y') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#8aa2b3]">Terakhir diubah</dt>
                            <dd class="font-bold">{{ $tour->updated_at->diffForHumans() }}</dd>
                        </div>
                    </dl>
                    <a href="{{ route('admin.bookings.index', ['search' => $tour->name]) }}" class="btn-admin-outline mt-5 w-full">Lihat booking paket ini</a>
                </section>

                <section class="rounded-2xl border border-red-200 bg-red-50/60 p-6">
                    <h2 class="font-display text-base font-semibold text-red-800">{{ $tour->bookings_count > 0 ? 'Nonaktifkan paket' : 'Hapus paket' }}</h2>
                    <p class="mt-1.5 text-sm leading-6 text-red-700/80">
                        {{ $tour->bookings_count > 0
                            ? 'Paket ini sudah punya riwayat booking, jadi tidak dihapus — hanya disembunyikan dari website.'
                            : 'Paket belum pernah dipesan, jadi akan dihapus permanen.' }}
                    </p>
                    <form x-data method="POST" action="{{ route('admin.tours.destroy', $tour) }}" @submit="if (! confirm(@js($tour->bookings_count > 0 ? 'Nonaktifkan paket '.$tour->name.'?' : 'Hapus permanen paket '.$tour->name.'?'))) $event.preventDefault()" class="mt-4">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-red-300 bg-white px-5 py-3 text-sm font-bold text-red-700 transition hover:bg-red-600 hover:text-white">
                            <i class="fa-solid {{ $tour->bookings_count > 0 ? 'fa-circle-pause' : 'fa-trash' }} text-xs" aria-hidden="true"></i>
                            {{ $tour->bookings_count > 0 ? 'Nonaktifkan' : 'Hapus paket' }}
                        </button>
                    </form>
                </section>
            @else
                <section class="admin-card p-6">
                    <span class="grid size-11 place-items-center rounded-2xl bg-[#006aa6]/10 text-lg text-[#006aa6]"><i class="fa-solid fa-circle-info" aria-hidden="true"></i></span>
                    <h2 class="mt-4 font-display text-base font-semibold">Tips mengisi</h2>
                    <ul class="mt-3 grid gap-3 text-sm leading-6 text-[#6c8495]">
                        @foreach(['Slug terisi otomatis dari nama paket, tapi masih bisa diubah manual.', 'Kapasitas harian harus lebih besar atau sama dengan maksimum tamu.', 'Tandai sebagai unggulan agar paket terpilih otomatis di form booking website.'] as $tip)
                            <li class="flex gap-3">
                                <i class="fa-solid fa-check mt-1.5 text-[10px] text-[#006aa6]" aria-hidden="true"></i>{{ $tip }}
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </aside>
    </div>
</x-layouts.admin>

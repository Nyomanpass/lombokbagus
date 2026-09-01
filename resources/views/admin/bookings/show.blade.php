<x-layouts.admin :title="$booking->booking_code">
    @php
        $methodLabels = ['bank_transfer' => 'Transfer bank', 'cash' => 'Tunai', 'qris' => 'QRIS', 'other' => 'Lainnya'];
        $transactions = $booking->transactions->sortByDesc('paid_at');
        $histories = $booking->statusHistories->sortByDesc('created_at');
        $paidRatio = $booking->total_amount > 0 ? min(100, (int) round($booking->paid_amount / $booking->total_amount * 100)) : 0;
    @endphp

    <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#006aa6] transition hover:text-[#f06f13]">
        <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i> Kembali ke daftar booking
    </a>

    <div class="mt-5 grid gap-6 xl:grid-cols-[1.15fr_.85fr] xl:items-start">
        <div class="grid gap-6">
            <section class="admin-card p-6 lg:p-8">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#f06f13]">{{ $booking->tour->category }}</p>
                        <h2 class="mt-1.5 font-display text-2xl font-semibold tracking-tight">{{ $booking->tour->name }}</h2>
                        <p class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-[#6c8495]">
                            <span><i class="fa-regular fa-calendar mr-1.5" aria-hidden="true"></i>{{ $booking->travel_date->translatedFormat('l, d F Y') }}</span>
                            <span><i class="fa-regular fa-clock mr-1.5" aria-hidden="true"></i>{{ $booking->start_time?->format('H:i') ?? 'Jam belum ditentukan' }}</span>
                        </p>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        <span class="badge {{ $booking->status->badgeClasses() }}"><i class="{{ $booking->status->icon() }}" aria-hidden="true"></i> {{ $booking->status->label() }}</span>
                        <span class="badge {{ $booking->payment_status->badgeClasses() }}">{{ $booking->payment_status->label() }}</span>
                    </div>
                </div>

                <dl class="mt-7 grid gap-5 border-t border-[#006aa6]/10 pt-6 sm:grid-cols-2">
                    <div>
                        <dt class="admin-hint mt-0">Pelanggan</dt>
                        <dd class="mt-1 font-bold">{{ $booking->name }} @if($booking->user)<span class="badge ml-1 bg-[#006aa6]/10 text-[#006aa6] ring-[#006aa6]/15">akun terdaftar</span>@endif</dd>
                        <dd class="mt-1 text-sm text-[#6c8495]">
                            <a href="mailto:{{ $booking->email }}" class="transition hover:text-[#006aa6]">{{ $booking->email }}</a> ·
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', $booking->phone) }}" target="_blank" rel="noopener noreferrer" class="transition hover:text-[#006aa6]">{{ $booking->phone }}</a>
                        </dd>
                    </div>
                    <div>
                        <dt class="admin-hint mt-0">Peserta</dt>
                        <dd class="mt-1 font-bold">{{ $booking->guests }} orang</dd>
                        <dd class="mt-1 text-sm text-[#6c8495]">Rp {{ number_format($booking->unit_price, 0, ',', '.') }} {{ $booking->tour->pricing_type === 'per_group' ? '/ grup' : '/ orang' }}</dd>
                    </div>
                    <div>
                        <dt class="admin-hint mt-0">Penjemputan</dt>
                        <dd class="mt-1">{{ $booking->pickup_location ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="admin-hint mt-0">Dibuat</dt>
                        <dd class="mt-1">{{ $booking->created_at->translatedFormat('d F Y, H:i') }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="admin-hint mt-0">Catatan tamu</dt>
                        <dd class="mt-1 rounded-xl bg-[#f7fbfd] px-4 py-3 text-sm leading-6">{{ $booking->notes ?: 'Tidak ada catatan.' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="admin-card p-6 lg:p-8">
                <h2 class="font-display text-lg font-semibold">Perbarui booking</h2>
                <p class="admin-hint">Mengubah status akan mengirim email pemberitahuan ke tamu.</p>

                <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="mt-5 grid gap-5 md:grid-cols-2">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="status" class="admin-label">Status</label>
                        <select id="status" name="status" class="admin-select">
                            @foreach($statuses as $status)
                                <option value="{{ $status->value }}" @selected(old('status', $booking->status->value) === $status->value)>{{ $status->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="travel_date" class="admin-label">Tanggal</label>
                        <input id="travel_date" type="date" name="travel_date" value="{{ old('travel_date', $booking->travel_date->toDateString()) }}" class="admin-input">
                    </div>
                    <div>
                        <label for="start_time" class="admin-label">Jam mulai</label>
                        <input id="start_time" type="time" name="start_time" value="{{ old('start_time', $booking->start_time?->format('H:i')) }}" class="admin-input">
                    </div>
                    <div>
                        <label for="pickup_location" class="admin-label">Lokasi penjemputan</label>
                        <input id="pickup_location" name="pickup_location" value="{{ old('pickup_location', $booking->pickup_location) }}" class="admin-input">
                    </div>
                    <div>
                        <label for="discount" class="admin-label">Diskon (Rp)</label>
                        <input id="discount" type="number" min="0" name="discount" value="{{ old('discount', $booking->discount) }}" class="admin-input">
                    </div>
                    <div>
                        <label for="additional_fee" class="admin-label">Biaya tambahan (Rp)</label>
                        <input id="additional_fee" type="number" min="0" name="additional_fee" value="{{ old('additional_fee', $booking->additional_fee) }}" class="admin-input">
                    </div>
                    <div class="md:col-span-2">
                        <label for="admin_notes" class="admin-label">Catatan internal</label>
                        <textarea id="admin_notes" name="admin_notes" rows="3" placeholder="Hanya terlihat oleh tim, ikut tercatat pada riwayat status." class="admin-input resize-none">{{ old('admin_notes', $booking->admin_notes) }}</textarea>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 md:col-span-2">
                        <button type="submit" class="btn-admin"><i class="fa-solid fa-floppy-disk text-xs" aria-hidden="true"></i> Simpan perubahan</button>
                        <p class="admin-hint mt-0">Total dihitung ulang otomatis setelah disimpan.</p>
                    </div>
                </form>
            </section>

            <section class="admin-card p-6 lg:p-8">
                <h2 class="font-display text-lg font-semibold">Riwayat status</h2>
                <ol class="mt-5 grid gap-5">
                    @forelse($histories as $history)
                        @php
                            $to = \App\BookingStatus::tryFrom($history->to_status);
                            /** `from_status` kosong pada entri pertama, misalnya booking yang dibuat langsung dengan status tertentu. */
                            $from = $history->from_status ? \App\BookingStatus::tryFrom($history->from_status) : null;
                        @endphp
                        <li class="relative grid grid-cols-[auto_1fr] gap-4 pb-5 last:pb-0">
                            <span class="grid size-9 place-items-center rounded-full bg-[#006aa6]/10 text-xs text-[#006aa6]"><i class="{{ $to?->icon() ?? 'fa-solid fa-circle' }}" aria-hidden="true"></i></span>
                            <div class="min-w-0 border-b border-[#006aa6]/10 pb-5 last:border-none last:pb-0">
                                <p class="text-sm font-bold">
                                    {{ $from?->label() ?? $history->from_status ?? 'Dibuat' }}
                                    <i class="fa-solid fa-arrow-right mx-1.5 text-[10px] text-[#8aa2b3]" aria-hidden="true"></i>
                                    {{ $to?->label() ?? $history->to_status }}
                                </p>
                                <p class="admin-hint">{{ $history->created_at->translatedFormat('d F Y, H:i') }} · oleh {{ $history->user?->name ?? 'Sistem' }}</p>
                                @if($history->notes)
                                    <p class="mt-2 rounded-xl bg-[#f7fbfd] px-4 py-2.5 text-sm leading-6">{{ $history->notes }}</p>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="rounded-xl bg-[#f7fbfd] px-4 py-6 text-center text-sm text-[#8aa2b3]">Belum ada perubahan status sejak booking dibuat.</li>
                    @endforelse
                </ol>
            </section>
        </div>

        <div class="grid content-start gap-6">
            <section class="relative overflow-hidden rounded-2xl bg-[#032b4f] p-6 text-white">
                <div class="absolute -right-16 -top-20 size-60 rounded-full bg-[#007fc4]/30 blur-3xl"></div>
                <div class="relative">
                    <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#55ddf6]">Nilai booking</p>
                    <p class="mt-2 font-display text-3xl font-bold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>

                    <div class="mt-5" role="img" aria-label="{{ $paidRatio }} persen terbayar">
                        <div class="h-2 overflow-hidden rounded-full bg-white/15">
                            <div class="h-full rounded-full bg-[#ff841f]" style="width: {{ $paidRatio }}%"></div>
                        </div>
                        <p class="mt-2 text-xs text-white/50">{{ $paidRatio }}% terbayar</p>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-3 border-t border-white/10 pt-5 text-sm">
                        <div><p class="text-white/50">Terbayar</p><b class="text-emerald-300">Rp {{ number_format($booking->paid_amount, 0, ',', '.') }}</b></div>
                        <div><p class="text-white/50">Sisa</p><b class="text-[#ffad58]">Rp {{ number_format($booking->balance, 0, ',', '.') }}</b></div>
                        <div><p class="text-white/50">Diskon</p><b>Rp {{ number_format($booking->discount, 0, ',', '.') }}</b></div>
                        <div><p class="text-white/50">Biaya tambahan</p><b>Rp {{ number_format($booking->additional_fee, 0, ',', '.') }}</b></div>
                    </div>
                </div>
            </section>

            <section class="admin-card p-6">
                <h2 class="font-display text-lg font-semibold">Catat transaksi</h2>

                <form method="POST" action="{{ route('admin.transactions.store', $booking) }}" class="mt-5 grid gap-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="type" class="admin-label">Jenis</label>
                            <select id="type" name="type" class="admin-select">
                                @foreach(\App\TransactionType::cases() as $type)
                                    <option value="{{ $type->value }}">{{ $type->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="method" class="admin-label">Metode</label>
                            <select id="method" name="method" class="admin-select">
                                @foreach($methodLabels as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="amount" class="admin-label">Nominal (Rp)</label>
                        <input id="amount" name="amount" type="number" min="1" value="{{ old('amount', $booking->balance ?: null) }}" placeholder="0" class="admin-input" required>
                        <p class="admin-hint">Sisa tagihan saat ini Rp {{ number_format($booking->balance, 0, ',', '.') }}.</p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="transaction_status" class="admin-label">Status</label>
                            <select id="transaction_status" name="status" class="admin-select">
                                @foreach(\App\TransactionStatus::cases() as $status)
                                    <option value="{{ $status->value }}">{{ $status->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="paid_at" class="admin-label">Waktu</label>
                            <input id="paid_at" name="paid_at" type="datetime-local" value="{{ old('paid_at', now()->format('Y-m-d\TH:i')) }}" class="admin-input" required>
                        </div>
                    </div>

                    <div>
                        <label for="reference" class="admin-label">Referensi <span class="font-normal text-[#8aa2b3]">(opsional)</span></label>
                        <input id="reference" name="reference" placeholder="Nomor bukti transfer" class="admin-input">
                    </div>

                    <div>
                        <label for="transaction_notes" class="admin-label">Catatan <span class="font-normal text-[#8aa2b3]">(opsional)</span></label>
                        <textarea id="transaction_notes" name="notes" rows="2" class="admin-input resize-none"></textarea>
                    </div>

                    <button type="submit" class="btn-admin-accent"><i class="fa-solid fa-plus text-xs" aria-hidden="true"></i> Simpan transaksi</button>
                </form>

                <div class="mt-7 border-t border-[#006aa6]/10 pt-5">
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-[#8aa2b3]">Riwayat transaksi</h3>
                    <div class="mt-3 divide-y divide-[#006aa6]/10">
                        @forelse($transactions as $transaction)
                            <div class="flex items-start justify-between gap-4 py-3.5">
                                <div class="min-w-0">
                                    <p class="flex flex-wrap items-center gap-2 text-sm font-bold">
                                        {{ $transaction->type->label() }}
                                        <span class="badge {{ $transaction->status->badgeClasses() }}">{{ $transaction->status->label() }}</span>
                                    </p>
                                    <p class="admin-hint">{{ $transaction->paid_at->format('d/m/Y H:i') }} · {{ $methodLabels[$transaction->method] ?? $transaction->method }}</p>
                                    @if($transaction->verifier)<p class="admin-hint">Dicatat oleh {{ $transaction->verifier->name }}</p>@endif
                                </div>
                                <b class="shrink-0 text-sm {{ $transaction->type->amountClasses() }}">{{ $transaction->type->sign() }} Rp {{ number_format($transaction->amount, 0, ',', '.') }}</b>
                            </div>
                        @empty
                            <p class="py-6 text-center text-sm text-[#8aa2b3]">Belum ada transaksi tercatat.</p>
                        @endforelse
                    </div>
                </div>
            </section>

            @if($booking->status !== \App\BookingStatus::Cancelled)
                <section class="rounded-2xl border border-red-200 bg-red-50/60 p-6">
                    <h2 class="font-display text-base font-semibold text-red-800">Batalkan booking</h2>
                    <p class="mt-1.5 text-sm leading-6 text-red-700/80">Status berubah menjadi dibatalkan. Data booking dan transaksinya tetap tersimpan.</p>
                    <form x-data method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" @submit="if (! confirm('Batalkan booking {{ $booking->booking_code }}?')) $event.preventDefault()" class="mt-4">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-red-300 bg-white px-5 py-3 text-sm font-bold text-red-700 transition hover:bg-red-600 hover:text-white">
                            <i class="fa-solid fa-ban text-xs" aria-hidden="true"></i> Batalkan booking
                        </button>
                    </form>
                </section>
            @endif
        </div>
    </div>
</x-layouts.admin>

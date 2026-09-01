<x-layouts.admin title="Transaksi & Laporan">
    @php
        $methodLabels = \App\Http\Controllers\Admin\ReportController::METHOD_LABELS;
        $net = $payments - $refunds;
        $filterQuery = array_filter(['from' => $from->toDateString(), 'to' => $to->toDateString(), 'method' => $method]);
        $presets = [
            'Bulan ini' => [now()->startOfMonth(), now()->endOfMonth()],
            'Bulan lalu' => [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()],
            '30 hari terakhir' => [now()->subDays(29)->startOfDay(), now()->endOfDay()],
            'Tahun ini' => [now()->startOfYear(), now()->endOfYear()],
        ];
        $grossFlow = $payments + $refunds;
    @endphp

    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[.18em] text-[#8aa2b3]">Keuangan</p>
            <h2 class="mt-1 font-display text-2xl font-semibold tracking-tight sm:text-3xl">Transaksi &amp; laporan</h2>
            <p class="mt-2 text-sm text-[#6c8495]">
                Periode {{ $from->translatedFormat('d F Y') }} – {{ $to->translatedFormat('d F Y') }}
                @if($method) · metode {{ $methodLabels[$method] }} @endif
            </p>
        </div>
        <a href="{{ route('admin.reports.export', $filterQuery) }}" class="btn-admin-accent">
            <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i> Unduh laporan (Excel)
        </a>
    </div>

    <form method="GET" class="admin-card grid gap-4 p-5 lg:grid-cols-[1fr_1fr_220px_auto] lg:items-end">
        <div>
            <label for="from" class="admin-label">Dari tanggal</label>
            <input id="from" name="from" type="date" value="{{ $from->toDateString() }}" class="admin-input">
            @error('from')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="to" class="admin-label">Sampai tanggal</label>
            <input id="to" name="to" type="date" value="{{ $to->toDateString() }}" class="admin-input">
            @error('to')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="method" class="admin-label">Metode</label>
            <select id="method" name="method" class="admin-select">
                <option value="">Semua metode</option>
                @foreach($methodLabels as $value => $label)
                    <option value="{{ $value }}" @selected($method === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-admin"><i class="fa-solid fa-filter text-xs" aria-hidden="true"></i> Terapkan</button>
    </form>

    <div class="mt-4 flex flex-wrap items-center gap-2">
        <span class="text-[11px] font-bold uppercase tracking-wider text-[#8aa2b3]">Periode cepat</span>
        @foreach($presets as $label => [$presetFrom, $presetTo])
            @php($isActive = $from->isSameDay($presetFrom) && $to->isSameDay($presetTo))
            <a href="{{ route('admin.reports', array_filter(['from' => $presetFrom->toDateString(), 'to' => $presetTo->toDateString(), 'method' => $method])) }}"
               class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ $isActive ? 'bg-[#006aa6] text-white' : 'bg-white text-[#6c8495] ring-1 ring-inset ring-[#006aa6]/15 hover:text-[#006aa6]' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([
            ['Pembayaran masuk', 'Rp '.number_format($payments, 0, ',', '.'), 'fa-solid fa-arrow-down', 'bg-emerald-50 text-emerald-600'],
            ['Refund keluar', 'Rp '.number_format($refunds, 0, ',', '.'), 'fa-solid fa-arrow-up', 'bg-red-50 text-red-600'],
            ['Transaksi tercatat', $transactions->total(), 'fa-solid fa-receipt', 'bg-violet-50 text-violet-600'],
        ] as $stat)
            <article class="admin-card flex items-center gap-4 p-5">
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl text-lg {{ $stat[3] }}"><i class="{{ $stat[2] }}" aria-hidden="true"></i></span>
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#8aa2b3]">{{ $stat[0] }}</p>
                    <p class="mt-1 truncate font-display text-2xl font-bold">{{ $stat[1] }}</p>
                </div>
            </article>
        @endforeach

        <article class="relative overflow-hidden rounded-2xl bg-[#032b4f] p-5 text-white">
            <div class="absolute -right-12 -top-16 size-44 rounded-full bg-[#007fc4]/30 blur-3xl"></div>
            <div class="relative flex items-center gap-4">
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-[#ff841f] text-lg"><i class="fa-solid fa-wallet" aria-hidden="true"></i></span>
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#55ddf6]">Pemasukan bersih</p>
                    <p class="mt-1 truncate font-display text-2xl font-bold {{ $net < 0 ? 'text-red-300' : 'text-[#ffad58]' }}">Rp {{ number_format($net, 0, ',', '.') }}</p>
                </div>
            </div>
        </article>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[.35fr_.65fr] xl:items-start">
        <section class="admin-card p-6">
            <h3 class="font-display text-lg font-semibold">Per metode pembayaran</h3>
            <p class="admin-hint">Nilai bersih setelah dikurangi refund.</p>

            <div class="mt-5 grid gap-4">
                @forelse($perMethod as $row)
                    @php($share = $grossFlow > 0 ? min(100, (int) round(abs($row->net_amount) / $grossFlow * 100)) : 0)
                    <div>
                        <div class="flex items-end justify-between gap-3">
                            <div>
                                <p class="text-sm font-bold">{{ $methodLabels[$row->method] ?? $row->method }}</p>
                                <p class="admin-hint mt-0.5">{{ $row->transactions_count }} transaksi</p>
                            </div>
                            <b class="shrink-0 text-sm {{ $row->net_amount < 0 ? 'text-red-600' : 'text-[#062d4b]' }}">Rp {{ number_format($row->net_amount, 0, ',', '.') }}</b>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-[#f4f8fa]">
                            <div class="h-full rounded-full {{ $row->net_amount < 0 ? 'bg-red-400' : 'bg-[#006aa6]' }}" style="width: {{ max($share, 2) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-[#8aa2b3]">Belum ada transaksi pada periode ini.</p>
                @endforelse
            </div>
        </section>

        <section class="admin-card overflow-x-auto">
            <div class="flex items-center justify-between gap-4 border-b border-[#006aa6]/10 p-5">
                <h3 class="font-display text-lg font-semibold">Rincian transaksi</h3>
                <span class="admin-hint mt-0">{{ $transactions->total() }} baris</span>
            </div>

            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="border-b border-[#006aa6]/10 bg-[#f7fbfd]">
                    <tr>
                        <th class="admin-th">Tanggal</th>
                        <th class="admin-th">Transaksi</th>
                        <th class="admin-th">Booking</th>
                        <th class="admin-th">Metode</th>
                        <th class="admin-th text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#006aa6]/10">
                    @forelse($transactions as $transaction)
                        <tr class="transition hover:bg-[#f7fbfd]">
                            <td class="admin-td whitespace-nowrap">{{ $transaction->paid_at->translatedFormat('d M Y') }}<p class="admin-hint">{{ $transaction->paid_at->format('H:i') }}</p></td>
                            <td class="admin-td">
                                <b>{{ $transaction->transaction_code }}</b>
                                <p class="mt-1.5"><span class="badge {{ $transaction->type === \App\TransactionType::Refund ? 'bg-red-50 text-red-700 ring-red-600/15' : 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' }}">{{ $transaction->type->label() }}</span></p>
                            </td>
                            <td class="admin-td">
                                <a href="{{ route('admin.bookings.show', $transaction->booking) }}" class="font-bold text-[#006aa6] transition hover:text-[#f06f13]">{{ $transaction->booking->booking_code }}</a>
                                <p class="admin-hint">{{ $transaction->booking->name }} · {{ $transaction->booking->tour->name }}</p>
                            </td>
                            <td class="admin-td whitespace-nowrap">{{ $methodLabels[$transaction->method] ?? $transaction->method }}</td>
                            <td class="admin-td whitespace-nowrap text-right font-display text-base font-bold {{ $transaction->type->amountClasses() }}">
                                {{ $transaction->type->sign() }} Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center">
                                <div class="mx-auto grid size-14 place-items-center rounded-2xl bg-[#006aa6]/10 text-xl text-[#007db5]"><i class="fa-solid fa-receipt" aria-hidden="true"></i></div>
                                <p class="mt-4 font-display text-lg font-semibold">Belum ada transaksi</p>
                                <p class="mt-1 text-sm text-[#8aa2b3]">Tidak ada transaksi berhasil pada periode dan metode yang dipilih.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>

    @if($transactions->hasPages())
        <div class="mt-6">{{ $transactions->links() }}</div>
    @endif
</x-layouts.admin>

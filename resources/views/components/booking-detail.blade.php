@props(['booking'])

<div class="grid gap-6">
    <section class="relative overflow-hidden rounded-3xl bg-[#032b4f] p-6 text-white shadow-xl shadow-[#032b4f]/10 sm:p-8">
        <div class="absolute -right-20 -top-24 size-64 rounded-full bg-[#007fc4]/30 blur-3xl"></div>
        <div class="relative">
            <p class="text-[10px] font-bold uppercase tracking-[.2em] text-[#55ddf6]">{{ $booking->tour->category }}</p>
            <h2 class="mt-2 font-display text-2xl font-medium tracking-[-.03em] sm:text-3xl">{{ $booking->tour->name }}</h2>
            <div class="mt-6 grid gap-4 border-t border-white/15 pt-6 sm:grid-cols-3">
                <div>
                    <p class="flex items-center gap-2 text-xs text-white/45"><i class="fa-regular fa-calendar" aria-hidden="true"></i> Tanggal</p>
                    <b class="mt-1 block">{{ $booking->travel_date->translatedFormat('d F Y') }}</b>
                </div>
                <div>
                    <p class="flex items-center gap-2 text-xs text-white/45"><i class="fa-regular fa-clock" aria-hidden="true"></i> Jam</p>
                    <b class="mt-1 block">{{ $booking->start_time?->format('H:i') ?? 'Dikonfirmasi nanti' }}</b>
                </div>
                <div>
                    <p class="flex items-center gap-2 text-xs text-white/45"><i class="fa-solid fa-user-group" aria-hidden="true"></i> Peserta</p>
                    <b class="mt-1 block">{{ $booking->guests }} orang</b>
                </div>
            </div>
        </div>
    </section>

    <section class="rounded-3xl border border-[#006aa6]/10 bg-white p-6 shadow-lg shadow-[#032b4f]/5 sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#006aa6]/10 pb-5">
            <div>
                <p class="text-xs text-[#8aa2b3]">Status booking</p>
                <span class="badge mt-2 {{ $booking->status->badgeClasses() }}"><i class="{{ $booking->status->icon() }}" aria-hidden="true"></i> {{ $booking->status->label() }}</span>
            </div>
            <div class="text-right">
                <p class="text-xs text-[#8aa2b3]">Pembayaran</p>
                <span class="badge mt-2 {{ $booking->payment_status->badgeClasses() }}">{{ $booking->payment_status->label() }}</span>
            </div>
        </div>

        <dl class="mt-6 grid gap-5 text-sm sm:grid-cols-2">
            <div><dt class="text-xs text-[#8aa2b3]">Nama</dt><dd class="mt-1 font-bold">{{ $booking->name }}</dd></div>
            <div><dt class="text-xs text-[#8aa2b3]">WhatsApp</dt><dd class="mt-1 font-bold">{{ $booking->phone }}</dd></div>
            <div><dt class="text-xs text-[#8aa2b3]">Total</dt><dd class="mt-1 font-display text-lg font-bold text-[#062d4b]">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</dd></div>
            <div><dt class="text-xs text-[#8aa2b3]">Sisa pembayaran</dt><dd class="mt-1 font-display text-lg font-bold text-[#f06f13]">Rp {{ number_format($booking->balance, 0, ',', '.') }}</dd></div>
        </dl>

        <a href="https://wa.me/6282339440009?text={{ urlencode('Halo Lombok Bagus, saya ingin menanyakan booking '.$booking->booking_code) }}" target="_blank" rel="noopener noreferrer" class="mt-7 inline-flex items-center gap-3 rounded-full border border-[#062d4b]/15 px-6 py-3.5 text-sm font-bold transition hover:border-[#007db5] hover:text-[#007db5]">
            <i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i> Tanya tentang booking ini
        </a>
    </section>
</div>

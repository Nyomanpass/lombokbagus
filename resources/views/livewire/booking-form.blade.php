<div class="bg-white p-6 sm:p-8 lg:p-14">
    @if($submitted)
        <div class="flex h-full min-h-96 flex-col items-center justify-center text-center" role="status">
            <div class="grid size-16 place-items-center rounded-full bg-[#006aa6] text-2xl text-white"><i class="fa-solid fa-check" aria-hidden="true"></i></div>
            <h3 class="mt-6 font-display text-2xl font-semibold sm:text-3xl">Sampai jumpa di pulau!</h3>
            <p class="mt-3 max-w-sm text-sm leading-6 text-[#607570]">Permintaanmu sudah kami terima. Tim Lombok Bagus akan segera menghubungi kamu.</p>
            <button wire:click="$set('submitted', false)" class="mt-7 text-sm font-bold text-[#f06f13] underline underline-offset-4">Buat permintaan lain</button>
        </div>
    @else
        <form wire:submit="submit" class="grid gap-5 sm:grid-cols-2" novalidate>
            <div class="sm:col-span-2"><label for="tour" class="form-label">Pilih pengalaman</label><select id="tour" wire:model="tour_id" class="form-input"><option value="">Pilih paket tour</option>@foreach($tours as $tour)<option value="{{ $tour->id }}">{{ $tour->name }} — Rp {{ number_format($tour->price, 0, ',', '.') }}</option>@endforeach</select>@error('tour_id')<p class="form-error">{{ $message }}</p>@enderror</div>
            <div><label for="name" class="form-label">Nama lengkap</label><input id="name" wire:model="name" type="text" class="form-input" placeholder="Nama kamu">@error('name')<p class="form-error">{{ $message }}</p>@enderror</div>
            <div><label for="phone" class="form-label">WhatsApp</label><input id="phone" wire:model="phone" type="tel" class="form-input" placeholder="+62 812 ...">@error('phone')<p class="form-error">{{ $message }}</p>@enderror</div>
            <div><label for="email" class="form-label">Email</label><input id="email" wire:model="email" type="email" class="form-input" placeholder="kamu@email.com">@error('email')<p class="form-error">{{ $message }}</p>@enderror</div>
            <div class="grid grid-cols-[1fr_90px] gap-3"><div><label for="date" class="form-label">Tanggal trip</label><input id="date" wire:model="travel_date" min="{{ now()->toDateString() }}" type="date" class="form-input"></div><div><label for="guests" class="form-label">Tamu</label><input id="guests" wire:model="guests" min="1" max="20" type="number" class="form-input"></div>@error('travel_date')<p class="form-error col-span-2">{{ $message }}</p>@enderror @error('guests')<p class="form-error col-span-2">{{ $message }}</p>@enderror</div>
            <div class="sm:col-span-2"><label for="notes" class="form-label">Ada yang ingin diceritakan? <span class="font-normal text-[#8a9a97]">(opsional)</span></label><textarea id="notes" wire:model="notes" rows="3" class="form-input resize-none" placeholder="Misalnya: ingin private trip, bawa anak, atau butuh penjemputan..."></textarea>@error('notes')<p class="form-error">{{ $message }}</p>@enderror</div>
            <div class="sm:col-span-2"><button type="submit" class="btn-submit" wire:loading.attr="disabled"><span wire:loading.remove>Mulai rencanakan trip <i class="fa-solid fa-arrow-right ml-1 -rotate-45" aria-hidden="true"></i></span><span wire:loading><i class="fa-solid fa-spinner fa-spin mr-2" aria-hidden="true"></i>Mengirim...</span></button><p class="mt-3 text-center text-[11px] text-[#8a9a97]">Dengan mengirim form ini, kamu setuju dihubungi melalui WhatsApp atau email.</p></div>
        </form>
    @endif
</div>

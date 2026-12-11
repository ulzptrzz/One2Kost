<div class="relative" x-data="{ open: false }" @click.outside="open = false" wire:poll.15s>
    <!-- Bell Button -->
    <button type="button" @click="open = !open"
        aria-label="Pusat Notifikasi Admin"
        class="relative p-2.5 rounded-xl text-[#8F6547] hover:text-[#5C402C] hover:bg-[#EFE4D4] transition focus:outline-none cursor-pointer">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>

        @if ($hasNotifications)
            <span class="absolute top-2 right-2 flex h-2.5 w-2.5">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#C2812E] opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-[#9E4735]"></span>
            </span>
        @endif
    </button>

    <!-- Notification Dropdown -->
    <div x-show="open" x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
        class="absolute right-0 mt-3 w-80 sm:w-96 bg-[#FAF6EE] rounded-2xl shadow-xl border border-[#E2D6C3] overflow-hidden z-50">

        <!-- Header -->
        <div class="px-5 py-3.5 bg-[#A67B5B] text-[#FAF6EE] flex items-center justify-between">
            <span class="font-bold text-sm">Pusat Notifikasi Admin</span>
            <span class="text-[11px] text-[#FAF6EE]/90 font-medium">Real-time</span>
        </div>

        <!-- Notification Items List -->
        <div class="max-h-80 overflow-y-auto divide-y divide-[#E8DEC9]">
            @if (!$hasNotifications)
                <div class="p-6 text-center text-[#9C785C] text-xs">
                    <svg class="w-8 h-8 mx-auto mb-2 text-[#C4A88B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Semua laporan dan aktivitas telah ditindaklanjuti.
                </div>
            @else
                @foreach ($recentPayments as $p)
                    <a href="{{ route('admin.payments') }}" class="block p-3.5 hover:bg-[#F3ECE0] transition">
                        <div class="flex items-start gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-[#C2812E] mt-1.5 shrink-0"></span>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-bold text-[#5C402C]">Pembayaran Masuk: {{ $p->formatted_amount }}</p>
                                <p class="text-[11px] text-[#8F6547]">{{ $p->user->name ?? 'Penyewa' }} • {{ $p->payment_type_label }}</p>
                                <span class="text-[10px] text-[#9C785C]">{{ $p->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach

                @foreach ($recentDamages as $d)
                    <a href="{{ route('admin.damages') }}" class="block p-3.5 hover:bg-[#F3ECE0] transition">
                        <div class="flex items-start gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-[#9E4735] mt-1.5 shrink-0"></span>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-bold text-[#5C402C]">Kerusakan: {{ $d->facility_name }}</p>
                                <p class="text-[11px] text-[#8F6547]">Kamar {{ $d->room->room_number ?? '-' }} • {{ $d->user->name ?? '' }}</p>
                                <span class="text-[10px] text-[#9C785C]">{{ $d->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach

                @foreach ($recentGuests as $g)
                    <a href="{{ route('admin.guests') }}" class="block p-3.5 hover:bg-[#F3ECE0] transition">
                        <div class="flex items-start gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-[#356368] mt-1.5 shrink-0"></span>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-bold text-[#5C402C]">Tamu Baru: {{ $g->guest_name }}</p>
                                <p class="text-[11px] text-[#8F6547]">Kamar {{ $g->room->room_number ?? '-' }} • {{ $g->duration }}</p>
                                <span class="text-[10px] text-[#9C785C]">{{ $g->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            @endif
        </div>
    </div>
</div>
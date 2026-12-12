<div class="relative" x-data="{ open: false }" @click.outside="open = false" wire:poll.15s>
    <!-- Bell Button -->
    <button type="button" @click="open = !open"
        aria-label="Pusat Notifikasi Admin"
        class="relative p-2 rounded-lg text-[#7A6A5C] hover:text-[#2D231C] hover:bg-[#EFE4D4] transition-colors focus:outline-none cursor-pointer">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>

        @if ($hasNotifications)
            <span class="absolute top-1.5 right-1.5 inline-flex rounded-full h-2 w-2 bg-[#9E4735]"></span>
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
        class="absolute right-0 mt-2 w-80 sm:w-96 bg-[#FAF6EE] rounded-2xl shadow-[0_8px_24px_rgba(45,35,28,0.12)] overflow-hidden z-50">

        <!-- Header -->
        <div class="px-5 py-3.5 bg-[#A67B5B] text-[#FAF6EE] flex items-center justify-between">
            <span class="font-semibold text-sm">Pusat Notifikasi Admin</span>
            <span class="text-xs text-[#FAF6EE]/85 font-medium">Terbaru</span>
        </div>

        <!-- Notification Items List -->
        <div class="max-h-80 overflow-y-auto divide-y divide-[#2D231C]/8">
            @if (!$hasNotifications)
                <div class="p-6 text-center text-[#7A6A5C] text-xs">
                    <svg class="w-8 h-8 mx-auto mb-2 text-[#C4A88B]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Semua laporan dan aktivitas telah ditindaklanjuti.
                </div>
            @else
                @foreach ($recentPayments as $p)
                    <a href="{{ route('admin.payments') }}" class="block p-3.5 hover:bg-[#F3ECE0] transition-colors">
                        <div class="flex items-start gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-[#C2812E] mt-1.5 shrink-0"></span>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold text-[#2D231C] tabular-nums">Pembayaran Masuk: {{ $p->formatted_amount }}</p>
                                <p class="text-xs text-[#7A6A5C]">{{ $p->user->name ?? 'Penyewa' }} • {{ $p->payment_type_label }}</p>
                                <span class="text-[11px] text-[#7A6A5C]">{{ $p->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach

                @foreach ($recentDamages as $d)
                    <a href="{{ route('admin.damages') }}" class="block p-3.5 hover:bg-[#F3ECE0] transition-colors">
                        <div class="flex items-start gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-[#9E4735] mt-1.5 shrink-0"></span>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold text-[#2D231C]">Kerusakan: {{ $d->facility_name }}</p>
                                <p class="text-xs text-[#7A6A5C] tabular-nums">Kamar {{ $d->room->room_number ?? '-' }} • {{ $d->user->name ?? '' }}</p>
                                <span class="text-[11px] text-[#7A6A5C]">{{ $d->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach

                @foreach ($recentGuests as $g)
                    <a href="{{ route('admin.guests') }}" class="block p-3.5 hover:bg-[#F3ECE0] transition-colors">
                        <div class="flex items-start gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-[#356368] mt-1.5 shrink-0"></span>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold text-[#2D231C]">Tamu Baru: {{ $g->guest_name }}</p>
                                <p class="text-xs text-[#7A6A5C] tabular-nums">Kamar {{ $g->room->room_number ?? '-' }} • {{ $g->duration }}</p>
                                <span class="text-[11px] text-[#7A6A5C]">{{ $g->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            @endif
        </div>
    </div>
</div>
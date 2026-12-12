<div class="space-y-6">
    <!-- Top Header & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-semibold text-[#2D231C] tracking-tight">Antrian Calon Penyewa</h2>
            <p class="text-xs text-[#7A6A5C] mt-0.5 tabular-nums">Total {{ $waitingBookings->total() }} antrian calon penghuni terdaftar</p>
        </div>

        <div class="relative w-full sm:w-72">
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari kode, nama, atau kamar"
                class="w-full pl-9 pr-4 py-2 rounded-lg bg-[#FAF6EE] border border-[#2D231C]/10 text-xs text-[#2D231C] placeholder-[#7A6A5C] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B]">
            <svg class="w-4 h-4 text-[#7A6A5C] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div>

    @if(session()->has('success'))
        <div class="px-4 py-3 rounded-xl bg-[#EBF2E6] text-[#3F5E30] text-xs font-medium flex items-center gap-2.5">
            <svg class="w-4 h-4 text-[#5B8552] shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Card Tabel -->
    <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#F3ECE0] text-[#7A6A5C] text-xs font-medium border-b border-[#2D231C]/8">
                        <th class="px-6 py-3.5">Calon Penyewa</th>
                        <th class="px-6 py-3.5">Kamar &amp; Kode</th>
                        <th class="px-6 py-3.5">Rencana Masuk</th>
                        <th class="px-6 py-3.5">Total Biaya</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2D231C]/8 text-[#2D231C]">
                    @forelse($waitingBookings as $wb)
                        @php
                            $initials = collect(explode(' ', $wb->user->name ?? 'C'))->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                        @endphp
                        <tr class="hover:bg-[#F3ECE0]/50 transition-colors">
                            <!-- Calon Penyewa -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs flex items-center justify-center shrink-0">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <span class="font-semibold text-[#2D231C] block text-xs sm:text-[13px]">{{ $wb->user->name }}</span>
                                        <span class="text-xs text-[#7A6A5C] block">{{ $wb->user->email }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Kamar & Kode -->
                            <td class="px-6 py-4 tabular-nums">
                                <span class="font-semibold text-[#2D231C] block">{{ $wb->room->room_number }} • {{ $wb->room->room_type }}</span>
                                <span class="text-xs font-mono text-[#7A6A5C] block">{{ $wb->booking_code }}</span>
                            </td>

                            <!-- Rencana Masuk -->
                            <td class="px-6 py-4 tabular-nums">
                                <span class="font-semibold text-[#2D231C] block">{{ $wb->start_date->format('d M Y') }}</span>
                                <span class="text-xs text-[#7A6A5C] block">Durasi: {{ $wb->duration_months }} Bulan</span>
                            </td>

                            <!-- Total Biaya -->
                            <td class="px-6 py-4 tabular-nums">
                                <span class="font-semibold text-[#2D231C] block">{{ $wb->formatted_total_price }}</span>
                                <span class="text-xs text-[#7A6A5C] block">{{ $wb->payment_scheme === 'dp' ? 'Skema DP 50%' : 'Bayar Lunas' }}</span>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F7ECD9] text-[#8A5A19]">
                                    Antrian
                                </span>
                            </td>

                            <!-- Aksi Ikon Minimalis -->
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <button type="button" wire:click="approveQueueBooking({{ $wb->id }})"
                                        class="p-1.5 rounded-lg text-[#5B8552] hover:bg-[#EBF2E6] transition-colors cursor-pointer"
                                        title="Setujui & Buka Pembayaran">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </button>
                                    <button type="button" wire:click="cancelBooking({{ $wb->id }})"
                                        wire:confirm="Batalkan pengajuan antrian ini?"
                                        class="p-1.5 rounded-lg text-[#9E4735] hover:bg-[#F9E6E2] transition-colors cursor-pointer"
                                        title="Batalkan Antrian">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#7A6A5C] text-xs">
                                Tidak ada antrian calon penyewa yang menunggu saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer Pagination -->
         <div class="px-5 py-3 border-t border-[#2D231C]/8 bg-[#F3ECE0]/40 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2 text-[#7A6A5C]">
                <span>Tampilkan</span>
                <select wire:model.live="perPage" class="px-2.5 py-1 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-[#2D231C] font-semibold text-xs tabular-nums outline-none focus:ring-2 focus:ring-[#A67B5B]/30 cursor-pointer">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span class="tabular-nums">data dari <strong class="font-semibold text-[#2D231C]">{{ $waitingBookings->total() }}</strong> unit</span>
            </div>

            <div class="flex items-center gap-1 tabular-nums">
                @if ($waitingBookings->onFirstPage())
                    <span class="w-7 h-7 rounded-lg bg-[#F3ECE0] text-[#B8A594] flex items-center justify-center cursor-not-allowed">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <button wire:click="previousPage" class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                @endif

                @for ($page = 1; $page <= max(1, $waitingBookings->lastPage()); $page++)
                    @if ($page == $waitingBookings->currentPage())
                        <span class="w-7 h-7 rounded-lg bg-[#A67B5B] text-[#FAF6EE] text-xs font-semibold flex items-center justify-center">{{ $page }}</span>
                    @else
                        <button wire:click="gotoPage({{ $page }})" class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] text-xs font-medium flex items-center justify-center transition-colors cursor-pointer">{{ $page }}</button>
                    @endif
                @endfor

                @if ($waitingBookings->hasMorePages())
                    <button wire:click="nextPage" class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                @else
                    <span class="w-7 h-7 rounded-lg bg-[#F3ECE0] text-[#B8A594] flex items-center justify-center cursor-not-allowed">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>
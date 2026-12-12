<div x-data="{
    renewalConfirm: {
        open: false,
        bookingId: null,
        status: null,
        roomNumber: '',
        tenantName: ''
    },
    openRenewalConfirm(bookingId, status, roomNumber = '', tenantName = '') {
        this.renewalConfirm = {
            open: true,
            bookingId,
            status,
            roomNumber,
            tenantName
        };
    },
    closeRenewalConfirm() {
        this.renewalConfirm.open = false;
        this.renewalConfirm.bookingId = null;
        this.renewalConfirm.status = null;
    },
    submitRenewalConfirm() {
        if (!this.renewalConfirm.bookingId || !this.renewalConfirm.status) return;
        $wire.updateRenewalStatus(this.renewalConfirm.bookingId, this.renewalConfirm.status);
        this.closeRenewalConfirm();
    }
}" class="space-y-6">
    <!-- Top Header & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-semibold text-[#2D231C] tracking-tight">Penghuni Aktif &amp; Masa Sewa</h2>
            <p class="text-xs text-[#7A6A5C] mt-0.5 tabular-nums">Total {{ $activeBookings->total() }} penghuni aktif terdaftar</p>
        </div>

        <div class="relative w-full sm:w-72">
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari penghuni atau no. kamar"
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
                        <th class="px-6 py-3.5">Penyewa</th>
                        <th class="px-6 py-3.5">Kamar</th>
                        <th class="px-6 py-3.5">Masa Sewa</th>
                        <th class="px-6 py-3.5">Pembayaran</th>
                        <th class="px-6 py-3.5">Status Perpanjangan</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2D231C]/8 text-[#2D231C]">
                    @forelse ($activeBookings as $b)
                        <tr wire:key="booking-{{ $b->id }}" class="hover:bg-[#F3ECE0]/50 transition-colors">
                            <!-- Penyewa -->
                            <td class="px-6 py-4">
                                <div>
                                    <span class="font-semibold text-[#2D231C] block text-xs sm:text-[13px]">{{ $b->user->name ?? '-' }}</span>
                                    <span class="text-xs text-[#7A6A5C] block">{{ $b->user->email ?? '-' }}</span>
                                </div>
                            </td>

                            <!-- Kamar -->
                            <td class="px-6 py-4">
                                <span class="font-semibold text-[#2D231C] block tabular-nums">{{ $b->room->room_number ?? '-' }}</span>
                                <span class="text-xs text-[#7A6A5C] block tabular-nums">{{ $b->room->room_type ?? '-' }} • Lt. {{ $b->room->floor ?? '-' }}</span>
                            </td>

                            <!-- Masa Sewa -->
                            <td class="px-6 py-4 tabular-nums">
                                <span class="font-semibold text-[#2D231C] block">{{ optional($b->start_date)->format('d M Y') }} – {{ optional($b->end_date)->format('d M Y') }}</span>
                                <span class="text-xs text-[#7A6A5C] block">Durasi: {{ $b->duration_months }} Bulan</span>
                            </td>

                            <!-- Pembayaran -->
                            <td class="px-6 py-4 tabular-nums">
                                @if (in_array($b->status, ['active', 'paid', 'confirmed', 'approved']) && $b->payment_scheme !== 'dp')
                                    <span class="font-semibold text-[#2D231C] block">Lunas</span>
                                    <span class="text-xs text-[#7A6A5C] block">{{ $b->formatted_total_price ?? '-' }}</span>
                                @else
                                    <span class="font-semibold text-[#2D231C] block">DP 50%</span>
                                    <span class="text-xs text-[#7A6A5C] block">Sisa: {{ $b->formatted_remaining_amount ?? '-' }}</span>
                                @endif
                            </td>

                            <!-- Status Perpanjangan -->
                            <td class="px-6 py-4">
                                @if ($b->renewal_status === 'renewing')
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EBF2E6] text-[#3F5E30]">
                                        Perpanjang
                                    </span>
                                @elseif ($b->renewal_status === 'moving_out')
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F9E6E2] text-[#9E4735]">
                                        Pindah
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F7ECD9] text-[#8A5A19]">
                                        Menunggu
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <button type="button"
                                        @click="openRenewalConfirm({{ $b->id }}, 'renewing', '{{ $b->room->room_number ?? '-' }}', '{{ addslashes($b->user->name ?? 'Penyewa') }}')"
                                        class="p-1.5 rounded-lg text-[#5B8552] hover:bg-[#EBF2E6] transition-colors cursor-pointer"
                                        title="Tandai Akan Perpanjang">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </button>
                                    <button type="button"
                                        @click="openRenewalConfirm({{ $b->id }}, 'moving_out', '{{ $b->room->room_number ?? '-' }}', '{{ addslashes($b->user->name ?? 'Penyewa') }}')"
                                        class="p-1.5 rounded-lg text-[#9E4735] hover:bg-[#F9E6E2] transition-colors cursor-pointer"
                                        title="Tandai Pindah / Checkout">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#7A6A5C] text-xs">
                                Belum ada penghuni aktif yang menempati kamar.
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
                <span class="tabular-nums">data dari <strong class="font-semibold text-[#2D231C]">{{ $activeBookings->total() }}</strong> unit</span>
            </div>

            <div class="flex items-center gap-1 tabular-nums">
                @if ($activeBookings->onFirstPage())
                    <span class="w-7 h-7 rounded-lg bg-[#F3ECE0] text-[#B8A594] flex items-center justify-center cursor-not-allowed">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <button wire:click="previousPage" class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                @endif

                @for ($page = 1; $page <= max(1, $activeBookings->lastPage()); $page++)
                    @if ($page == $activeBookings->currentPage())
                        <span class="w-7 h-7 rounded-lg bg-[#A67B5B] text-[#FAF6EE] text-xs font-semibold flex items-center justify-center">{{ $page }}</span>
                    @else
                        <button wire:click="gotoPage({{ $page }})" class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] text-xs font-medium flex items-center justify-center transition-colors cursor-pointer">{{ $page }}</button>
                    @endif
                @endfor

                @if ($activeBookings->hasMorePages())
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

    <!-- POP-UP KONFIRMASI PERPANJANG / PINDAH -->
    @teleport('body')
        <div x-show="renewalConfirm.open" x-cloak
            class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6"
            role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity"
                @click="closeRenewalConfirm()"></div>

            <div class="relative z-10 w-full max-w-sm rounded-2xl bg-[#FAF6EE] shadow-[0_12px_32px_rgba(45,35,28,0.16)] overflow-hidden text-center">
                <div :class="renewalConfirm.status === 'renewing' ? 'bg-[#5B8552]' : 'bg-[#9E4735]'"
                    class="px-5 py-3.5 text-[#FAF6EE] flex items-center justify-between gap-3">
                    <h3 class="text-sm font-semibold"
                        x-text="renewalConfirm.status === 'renewing' ? 'Konfirmasi Perpanjang Sewa' : 'Konfirmasi Tidak Perpanjang'"></h3>
                    <button type="button" @click="closeRenewalConfirm()"
                        class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] p-1 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-5 space-y-4 text-xs text-[#2D231C]">
                    <div :class="renewalConfirm.status === 'renewing' ? 'bg-[#EBF2E6] text-[#3F5E30]' : 'bg-[#F9E6E2] text-[#9E4735]'"
                        class="w-12 h-12 rounded-xl mx-auto flex items-center justify-center">
                        <svg x-show="renewalConfirm.status === 'renewing'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <svg x-show="renewalConfirm.status === 'moving_out'" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>

                    <div class="space-y-1">
                        <p class="text-sm font-semibold text-[#2D231C]"
                            x-text="renewalConfirm.status === 'renewing'
                                ? 'Apakah Anda yakin penghuni ' + renewalConfirm.tenantName + ' (Kamar ' + renewalConfirm.roomNumber + ') akan memperpanjang sewa?'
                                : 'Apakah Anda yakin penghuni ' + renewalConfirm.tenantName + ' (Kamar ' + renewalConfirm.roomNumber + ') tidak perpanjang / pindah?'"></p>
                        <p class="text-xs text-[#7A6A5C] leading-relaxed"
                            x-text="renewalConfirm.status === 'renewing'
                                ? 'Status kamar akan ditandai tetap terisi.'
                                : 'Status kamar akan diubah menjadi menunggu perpanjangan / checkout.'"></p>
                    </div>

                    <div class="pt-1 flex items-center justify-center gap-3">
                        <button type="button" @click="submitRenewalConfirm()"
                            :class="renewalConfirm.status === 'renewing' ? 'bg-[#5B8552] hover:bg-[#496D41]' : 'bg-[#9E4735] hover:bg-[#823828]'"
                            class="px-5 py-2 rounded-lg text-[#FAF6EE] font-semibold text-xs transition-colors cursor-pointer">
                            Ya
                        </button>
                        <button type="button" @click="closeRenewalConfirm()"
                            class="px-5 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                            Tidak
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endteleport
</div>
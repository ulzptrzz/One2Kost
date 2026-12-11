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
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#5C402C] tracking-tight">Penghuni Aktif & Masa Sewa</h2>
            <p class="text-xs text-[#8F6547] mt-0.5">Total {{ $activeBookings->total() }} penghuni aktif terdaftar</p>
        </div>

        <div class="relative w-full sm:w-72">
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari penghuni atau no. kamar..."
                class="w-full pl-9 pr-4 py-2 rounded-lg bg-[#FAF6EE] border border-[#E2D6C3] text-xs text-[#5C402C] placeholder-[#9C785C] focus:outline-none focus:border-[#A67B5B]">
            <svg class="w-4 h-4 text-[#9C785C] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div>

    @if(session()->has('success'))
        <div class="px-4 py-3 rounded-xl bg-[#EBF2E6] border border-[#C6D8BA] text-[#3F5E30] text-xs font-semibold flex items-center gap-2.5">
            <svg class="w-4 h-4 text-[#5B8552] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Card Tabel -->
    <div class="bg-[#FAF6EE] rounded-lg border border-[#E2D6C3] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#F3ECE0] text-[#8F6547] text-[11px] font-bold uppercase tracking-wider border-b border-[#E2D6C3]">
                        <th class="px-6 py-3.5">Penyewa</th>
                        <th class="px-6 py-3.5">Kamar</th>
                        <th class="px-6 py-3.5">Masa Sewa</th>
                        <th class="px-6 py-3.5">Pembayaran</th>
                        <th class="px-6 py-3.5">Status Perpanjangan</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8DEC9] text-[#5C402C]">
                    @forelse ($activeBookings as $b)
                        <tr wire:key="booking-{{ $b->id }}" class="hover:bg-[#F3ECE0]/50 transition">
                            <!-- Penyewa -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div>
                                        <span class="font-bold text-[#5C402C] block text-xs sm:text-[13px]">{{ $b->user->name ?? '-' }}</span>
                                        <span class="text-[11px] text-[#8F6547] block">{{ $b->user->email ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Kamar -->
                            <td class="px-6 py-4">
                                <span class="font-bold text-[#5C402C] block">{{ $b->room->room_number ?? '-' }}</span>
                                <span class="text-[11px] text-[#8F6547] block">{{ $b->room->room_type ?? '-' }} • Lt. {{ $b->room->floor ?? '-' }}</span>
                            </td>

                            <!-- Masa Sewa -->
                            <td class="px-6 py-4">
                                <span class="font-bold text-[#5C402C] block">{{ optional($b->start_date)->format('d M Y') }} – {{ optional($b->end_date)->format('d M Y') }}</span>
                                <span class="text-[11px] text-[#8F6547] block">Durasi: {{ $b->duration_months }} Bulan</span>
                            </td>

                            <!-- Pembayaran -->
                            <td class="px-6 py-4">
                                @if (in_array($b->status, ['active', 'paid', 'confirmed', 'approved']) && $b->payment_scheme !== 'dp')
                                    <span class="font-bold text-[#5C402C] block">Lunas</span>
                                    <span class="text-[11px] text-[#8F6547] block">{{ $b->formatted_total_price ?? '-' }}</span>
                                @else
                                    <span class="font-bold text-[#5C402C] block">DP 50%</span>
                                    <span class="text-[11px] text-[#8F6547] block">Sisa: {{ $b->formatted_remaining_amount ?? '-' }}</span>
                                @endif
                            </td>

                            <!-- Status Perpanjangan -->
                            <td class="px-6 py-4">
                                @if ($b->renewal_status === 'renewing')
                                    <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-bold bg-[#EBF2E6] text-[#3F5E30] border border-[#C6D8BA]">
                                        Perpanjang
                                    </span>
                                @elseif ($b->renewal_status === 'moving_out')
                                    <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-bold bg-[#F9E6E2] text-[#9E4735] border border-[#E0B5AC]">
                                        Pindah
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-bold bg-[#F7ECD9] text-[#8A5A19] border border-[#E3C898]">
                                        Menunggu
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <button type="button"
                                        @click="openRenewalConfirm({{ $b->id }}, 'renewing', '{{ $b->room->room_number ?? '-' }}', '{{ addslashes($b->user->name ?? 'Penyewa') }}')"
                                        class="p-1.5 rounded-lg text-[#5B8552] hover:bg-[#EBF2E6] transition cursor-pointer"
                                        title="Tandai Akan Perpanjang">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </button>
                                    <button type="button"
                                        @click="openRenewalConfirm({{ $b->id }}, 'moving_out', '{{ $b->room->room_number ?? '-' }}', '{{ addslashes($b->user->name ?? 'Penyewa') }}')"
                                        class="p-1.5 rounded-lg text-[#9E4735] hover:bg-[#F9E6E2] transition cursor-pointer"
                                        title="Tandai Pindah / Checkout">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#9C785C] text-xs">
                                Belum ada penghuni aktif yang menempati kamar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer Pagination -->
        <div class="px-5 py-3 border-t border-[#E8DEC9] bg-[#F3ECE0]/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2 text-[#7A563C]">
                <span>Tampilkan</span>
                <select wire:model.live="perPage" class="px-2.5 py-1 rounded-md border border-[#DDD0BC] bg-[#FAF6EE] text-[#5C402C] font-bold text-xs outline-none focus:ring-2 focus:ring-[#A67B5B] cursor-pointer">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span>data dari <strong class="text-[#5C402C]">{{ $activeBookings->total() }}</strong> unit</span>
            </div>

            <div class="flex items-center gap-1">
                @if ($activeBookings->onFirstPage())
                    <span class="w-6 h-6 rounded-full border border-[#E2D6C3] bg-[#F3ECE0] text-[#B89F86] flex items-center justify-center cursor-not-allowed">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <button wire:click="previousPage" class="w-6 h-6 rounded-full border border-[#DDD0BC] bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] flex items-center justify-center transition cursor-pointer">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                @endif

                @for ($page = 1; $page <= max(1, $activeBookings->lastPage()); $page++)
                    @if ($page == $activeBookings->currentPage())
                        <span class="w-6 h-6 rounded-full bg-[#A67B5B] text-[#FAF6EE] text-[11px] font-bold flex items-center justify-center">{{ $page }}</span>
                    @else
                        <button wire:click="gotoPage({{ $page }})" class="w-6 h-6 rounded-full border border-[#DDD0BC] bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] text-[11px] font-semibold flex items-center justify-center transition cursor-pointer">{{ $page }}</button>
                    @endif
                @endfor

                @if ($activeBookings->hasMorePages())
                    <button wire:click="nextPage" class="w-6 h-6 rounded-full border border-[#DDD0BC] bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] flex items-center justify-center transition cursor-pointer">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                @else
                    <span class="w-6 h-6 rounded-full border border-[#E2D6C3] bg-[#F3ECE0] text-[#B89F86] flex items-center justify-center cursor-not-allowed">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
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
            <div class="fixed inset-0 bg-[#5C402C]/45 backdrop-blur-xs transition-opacity"
                @click="closeRenewalConfirm()"></div>

            <div class="relative z-10 w-full max-w-sm rounded-xl bg-[#FAF6EE] shadow-2xl overflow-hidden text-center">
                <div :class="renewalConfirm.status === 'renewing' ? 'bg-[#5B8552]' : 'bg-[#9E4735]'"
                    class="px-5 py-3.5 text-[#FAF6EE] flex items-center justify-between gap-3">
                    <h3 class="text-sm font-bold"
                        x-text="renewalConfirm.status === 'renewing' ? 'Konfirmasi Perpanjang Sewa' : 'Konfirmasi Tidak Perpanjang'"></h3>
                    <button type="button" @click="closeRenewalConfirm()"
                        class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] p-1 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="p-5 space-y-4 text-xs text-[#5C402C]">
                    <div :class="renewalConfirm.status === 'renewing' ? 'bg-[#EBF2E6] text-[#3F5E30]' : 'bg-[#F9E6E2] text-[#9E4735]'"
                        class="w-11 h-11 rounded-full mx-auto flex items-center justify-center">
                        <svg x-show="renewalConfirm.status === 'renewing'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                        </svg>
                        <svg x-show="renewalConfirm.status === 'moving_out'" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>

                    <div class="space-y-1">
                        <p class="text-sm font-bold text-[#5C402C]"
                            x-text="renewalConfirm.status === 'renewing'
                                ? 'Apakah Anda yakin penghuni ' + renewalConfirm.tenantName + ' (Kamar ' + renewalConfirm.roomNumber + ') akan memperpanjang sewa?'
                                : 'Apakah Anda yakin penghuni ' + renewalConfirm.tenantName + ' (Kamar ' + renewalConfirm.roomNumber + ') tidak perpanjang / pindah?'"></p>
                        <p class="text-xs text-[#8F6547] leading-relaxed"
                            x-text="renewalConfirm.status === 'renewing'
                                ? 'Status kamar akan ditandai tetap terisi.'
                                : 'Status kamar akan diubah menjadi menunggu perpanjangan / checkout.'"></p>
                    </div>

                    <div class="pt-1 flex items-center justify-center gap-3">
                        <button type="button" @click="submitRenewalConfirm()"
                            :class="renewalConfirm.status === 'renewing' ? 'bg-[#5B8552] hover:bg-[#496D41]' : 'bg-[#9E4735] hover:bg-[#823828]'"
                            class="px-5 py-2 rounded-lg text-[#FAF6EE] font-bold text-xs transition cursor-pointer">
                            Ya
                        </button>
                        <button type="button" @click="closeRenewalConfirm()"
                            class="px-5 py-2 rounded-lg bg-[#F3ECE0] border border-[#DDD0BC] text-[#5C402C] font-bold text-xs hover:bg-[#EFE4D4] transition cursor-pointer">
                            Tidak
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endteleport
</div>
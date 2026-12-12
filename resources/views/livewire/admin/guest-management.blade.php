<div class="space-y-6">
    <!-- Top Header & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-semibold text-[#2D231C] tracking-tight">Laporan Kunjungan Tamu</h2>
            <p class="text-xs text-[#7A6A5C] mt-0.5 tabular-nums">Total {{ $guests->total() }} laporan kunjungan tamu tercatat</p>
        </div>

        <div class="relative w-full sm:w-72">
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari tamu, penyewa, atau kamar"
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

    <!-- Card Tabel Kunjungan Tamu -->
    <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#F3ECE0] text-[#7A6A5C] text-xs font-medium border-b border-[#2D231C]/8">
                        <th class="px-6 py-3.5">Tamu</th>
                        <th class="px-6 py-3.5">Kamar &amp; Penyewa</th>
                        <th class="px-6 py-3.5">Waktu Kunjungan</th>
                        <th class="px-6 py-3.5">Durasi &amp; Keperluan</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2D231C]/8 text-[#2D231C]">
                    @forelse ($guests as $g)
                        <tr class="hover:bg-[#F3ECE0]/50 transition-colors">
                            <!-- Tamu & Hubungan / Kontak -->
                            <td class="px-6 py-4">
                                <div>
                                    <span class="font-semibold text-[#2D231C] block text-xs sm:text-[13px]">{{ $g->guest_name }}</span>
                                    <span class="text-xs text-[#7A6A5C] block tabular-nums">
                                        {{ $g->relationship }}{{ $g->guest_phone ? ' • ' . $g->guest_phone : '' }}
                                    </span>
                                </div>
                            </td>

                            <!-- Kamar & Penyewa -->
                            <td class="px-6 py-4">
                                <span class="font-semibold text-[#2D231C] block tabular-nums">Kamar {{ $g->room->room_number ?? '-' }}</span>
                                <span class="text-xs text-[#7A6A5C] block">{{ $g->user->name ?? '-' }}</span>
                            </td>

                            <!-- Waktu Kunjungan -->
                            <td class="px-6 py-4 whitespace-nowrap tabular-nums">
                                <span class="font-semibold text-[#2D231C] block">{{ $g->visit_date ? $g->visit_date->format('d M Y') : '-' }}</span>
                                <span class="text-xs text-[#7A6A5C] block">{{ $g->visit_time ?: '-' }}</span>
                            </td>

                            <!-- Durasi & Keperluan -->
                            <td class="px-6 py-4 max-w-xs">
                                <span class="font-semibold text-[#2D231C] block tabular-nums">{{ $g->duration }}</span>
                                <p class="text-xs text-[#7A6A5C] line-clamp-1 mt-0.5">{{ $g->purpose }}</p>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                @if (in_array($g->status, ['acknowledged', 'approved']))
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EBF2E6] text-[#3F5E30] whitespace-nowrap">
                                        Diterima
                                    </span>
                                @elseif ($g->status === 'rejected')
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F9E6E2] text-[#9E4735] whitespace-nowrap">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F7ECD9] text-[#8A5A19] whitespace-nowrap">
                                        Tercatat
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                @if (!in_array($g->status, ['acknowledged', 'approved', 'rejected']))
                                    <button type="button" wire:click="openReviewModal({{ $g->id }})"
                                        class="px-3 py-1.5 rounded-lg bg-[#A67B5B] text-[#FAF6EE] hover:bg-[#8F6547] font-semibold text-xs transition-colors cursor-pointer whitespace-nowrap">
                                        Konfirmasi
                                    </button>
                                @elseif (in_array($g->status, ['acknowledged', 'approved']))
                                    <span class="inline-flex items-center justify-center p-1.5 text-[#5B8552]" title="Diterima">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center p-1.5 text-[#9E4735]" title="Ditolak">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#7A6A5C] text-xs">
                                Belum ada laporan kunjungan tamu yang tercatat.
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
                <span class="tabular-nums">data dari <strong class="font-semibold text-[#2D231C]">{{ $guests->total() }}</strong> unit</span>
            </div>

            <div class="flex items-center gap-1 tabular-nums">
                @if ($guests->onFirstPage())
                    <span class="w-7 h-7 rounded-lg bg-[#F3ECE0] text-[#B8A594] flex items-center justify-center cursor-not-allowed">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <button wire:click="previousPage" class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                @endif

                @for ($page = 1; $page <= max(1, $guests->lastPage()); $page++)
                    @if ($page == $guests->currentPage())
                        <span class="w-7 h-7 rounded-lg bg-[#A67B5B] text-[#FAF6EE] text-xs font-semibold flex items-center justify-center">{{ $page }}</span>
                    @else
                        <button wire:click="gotoPage({{ $page }})" class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] text-xs font-medium flex items-center justify-center transition-colors cursor-pointer">{{ $page }}</button>
                    @endif
                @endfor

                @if ($guests->hasMorePages())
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

    <!-- POP-UP DETAIL & KONFIRMASI KUNJUNGAN TAMU -->
    @if($showReviewModal && $selectedGuest)
        @teleport('body')
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true">
                <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity" wire:click="closeReviewModal"></div>

                <div class="relative z-10 w-full max-w-lg rounded-2xl bg-[#FAF6EE] shadow-[0_12px_32px_rgba(45,35,28,0.16)] overflow-hidden text-left">
                    <div class="px-5 py-3.5 bg-[#A67B5B] text-[#FAF6EE] flex items-center justify-between gap-3">
                        <div>
                            <span class="text-xs font-medium text-[#FAF6EE]/85 block">Konfirmasi Kunjungan Tamu</span>
                            <h3 class="text-sm font-semibold text-[#FAF6EE]">Detail Laporan Kunjungan</h3>
                        </div>
                        <button type="button" wire:click="closeReviewModal"
                            class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] p-1 cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="p-5 space-y-4 text-xs text-[#2D231C]">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-[#F3ECE0] rounded-xl p-3.5 tabular-nums">
                            <div>
                                <span class="text-xs font-medium text-[#7A6A5C] block">Nama Tamu</span>
                                <span class="font-semibold text-[#2D231C]">{{ $selectedGuest->guest_name }}</span>
                            </div>
                            <div>
                                <span class="text-xs font-medium text-[#7A6A5C] block">Hubungan &amp; Kontak</span>
                                <span class="font-semibold text-[#2D231C]">
                                    {{ $selectedGuest->relationship }}{{ $selectedGuest->guest_phone ? ' • ' . $selectedGuest->guest_phone : '' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-xs font-medium text-[#7A6A5C] block">Kamar</span>
                                <span class="font-semibold text-[#2D231C]">
                                    {{ $selectedGuest->room->name ?? 'Kamar' }} (No. {{ $selectedGuest->room->room_number ?? '-' }})
                                </span>
                            </div>
                            <div>
                                <span class="text-xs font-medium text-[#7A6A5C] block">Penyewa</span>
                                <span class="font-semibold text-[#2D231C]">{{ $selectedGuest->user->name ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-xs font-medium text-[#7A6A5C] block">Tanggal &amp; Jam Kunjungan</span>
                                <span class="font-semibold text-[#2D231C]">
                                    {{ $selectedGuest->visit_date ? $selectedGuest->visit_date->format('d M Y') : '-' }}
                                    {{ $selectedGuest->visit_time ? ' • ' . $selectedGuest->visit_time : '' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-xs font-medium text-[#7A6A5C] block">Durasi</span>
                                <span class="font-semibold text-[#2D231C]">{{ $selectedGuest->duration ?: '-' }}</span>
                            </div>
                            <div class="sm:col-span-2">
                                <span class="text-xs font-medium text-[#7A6A5C] block">Keperluan</span>
                                <p class="text-[#2D231C] leading-relaxed mt-0.5">{{ $selectedGuest->purpose ?: '-' }}</p>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-[#2D231C]/8 flex flex-wrap items-center justify-end gap-2">
                            <button type="button" wire:click="closeReviewModal"
                                class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                                Tutup
                            </button>
                            <button type="button" wire:click="rejectGuest({{ $selectedGuest->id }})" wire:loading.attr="disabled"
                                class="px-4 py-2 rounded-lg bg-[#9E4735] text-[#FAF6EE] font-semibold text-xs hover:bg-[#823828] transition-colors cursor-pointer">
                                Ditolak
                            </button>
                            <button type="button" wire:click="approveGuest({{ $selectedGuest->id }})" wire:loading.attr="disabled"
                                class="px-4 py-2 rounded-lg bg-[#5B8552] text-[#FAF6EE] font-semibold text-xs hover:bg-[#496D41] transition-colors cursor-pointer">
                                Diterima
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endteleport
    @endif
</div>
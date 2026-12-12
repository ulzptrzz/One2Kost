<div class="space-y-6">
    <!-- Top Header & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-semibold text-[#2D231C] tracking-tight">Tagihan &amp; Pembayaran</h2>
            <p class="text-xs text-[#7A6A5C] mt-0.5">Transaksi pembayaran tercatat</p>
        </div>

        <div class="relative w-full sm:w-72">
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari penyewa, kode, atau kamar"
                class="w-full pl-9 pr-4 py-2 rounded-lg bg-[#FAF6EE] border border-[#2D231C]/10 text-xs text-[#2D231C] placeholder-[#7A6A5C] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B]">
            <svg class="w-4 h-4 text-[#7A6A5C] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div>

    <x-toast-flash />

    <!-- Ringkasan Keuangan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-[#FAF6EE] rounded-xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] p-5">
            <span class="text-xs font-medium text-[#7A6A5C]">Total Uang Masuk</span>
            <h3 class="text-xl sm:text-2xl font-semibold text-[#3F5E30] tracking-tight mt-1.5 tabular-nums">
                Rp {{ number_format($totalApprovedRevenue, 0, ',', '.') }}
            </h3>
            <p class="text-xs text-[#7A6A5C] mt-1">Dari seluruh transaksi terverifikasi</p>
        </div>

        <div class="bg-[#FAF6EE] rounded-xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] p-5">
            <span class="text-xs font-medium text-[#7A6A5C]">Pendapatan Bulan Ini</span>
            <h3 class="text-xl sm:text-2xl font-semibold text-[#2D231C] tracking-tight mt-1.5 tabular-nums">
                Rp {{ number_format($thisMonthApprovedRevenue, 0, ',', '.') }}
            </h3>
            <p class="text-xs text-[#7A6A5C] mt-1 tabular-nums">Periode {{ date('F Y') }}</p>
        </div>

        <div class="bg-[#FAF6EE] rounded-xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] p-5">
            <span class="text-xs font-medium text-[#7A6A5C]">Menunggu Verifikasi</span>
            <h3 class="text-xl sm:text-2xl font-semibold text-[#8A5A19] tracking-tight mt-1.5 tabular-nums">
                {{ $totalPendingCount }} Bukti Transfer
            </h3>
            <p class="text-xs text-[#7A6A5C] mt-1">Perlu pengecekan mutasi bank</p>
        </div>
    </div>

    <!-- Card Tabel Pembayaran -->
    <div class="bg-[#FAF6EE] rounded-xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#F3ECE0] text-[#7A6A5C] text-xs font-medium border-b border-[#2D231C]/8">
                        <th class="px-6 py-3.5">Penyewa</th>
                        <th class="px-6 py-3.5">Kode &amp; Kamar</th>
                        <th class="px-6 py-3.5">Nominal &amp; Jenis</th>
                        <th class="px-6 py-3.5">Tgl Transfer</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2D231C]/8 text-[#2D231C]">
                    @forelse ($payments as $p)
                        @php
                            $initials = collect(explode(' ', $p->user->name ?? 'P'))->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                        @endphp
                        <tr wire:key="payment-row-{{ $p->id }}" class="hover:bg-[#F3ECE0]/50 transition-colors">
                            <!-- Penyewa & Pengirim -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs flex items-center justify-center shrink-0">
                                        {{ $initials }}
                                    </div>
                                    <div>
                                        <span class="font-semibold text-[#2D231C] block text-xs sm:text-[13px]">{{ $p->user->name ?? 'Penyewa' }}</span>
                                        <span class="text-xs text-[#7A6A5C] block">
                                            Rek: {{ $p->sender_name ?? '-' }}{{ $p->sender_bank ? ' (' . $p->sender_bank . ')' : '' }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <!-- Kode & Kamar -->
                            <td class="px-6 py-4 tabular-nums">
                                <span class="font-semibold text-[#2D231C] block">Kamar {{ $p->booking->room->room_number ?? '-' }}</span>
                                <span class="text-xs font-mono text-[#7A6A5C] block">{{ $p->booking->booking_code ?? '-' }}</span>
                            </td>

                            <!-- Nominal & Jenis -->
                            <td class="px-6 py-4 tabular-nums">
                                <span class="font-semibold text-[#2D231C] block">{{ $p->formatted_amount }}</span>
                                <span class="text-xs text-[#7A6A5C] block">{{ $p->payment_type_label }}</span>
                            </td>

                            <!-- Tgl Transfer -->
                            <td class="px-6 py-4 tabular-nums">
                                <span class="font-semibold text-[#2D231C] block">{{ $p->payment_date ? $p->payment_date->format('d M Y') : '-' }}</span>
                                <span class="text-xs text-[#7A6A5C] block">{{ $p->bankAccount->bank_name ?? 'Transfer Bank' }}</span>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                @if (empty($p->proof_image))
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EFE4D4] text-[#5C402C]">
                                        Belum Upload
                                    </span>
                                @elseif (in_array($p->status, ['approved', 'verified'], true))
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EBF2E6] text-[#3F5E30]">
                                        Disetujui
                                    </span>
                                @elseif (in_array($p->status, ['pending', 'menunggu_verifikasi'], true))
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F7ECD9] text-[#8A5A19]">
                                        Diproses
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F9E6E2] text-[#9E4735]">
                                        Ditolak
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                @if (in_array($p->status, ['pending', 'menunggu_verifikasi'], true))
                                    <button type="button" wire:click="openVerifyModal({{ $p->id }})"
                                        class="px-3 py-1.5 rounded-lg bg-[#A67B5B] text-[#FAF6EE] hover:bg-[#8F6547] font-semibold text-xs transition-colors cursor-pointer whitespace-nowrap">
                                        Verifikasi
                                    </button>
                                @elseif (in_array($p->status, ['approved', 'verified'], true))
                                    <span class="inline-flex items-center justify-center p-1.5 text-[#8F6547]" title="Disetujui">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </span>
                                @elseif ($p->status === 'rejected')
                                    <span class="inline-flex items-center justify-center p-1.5 text-[#9E4735]" title="Ditolak">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </span>
                                @else
                                    <span class="text-xs text-[#7A6A5C]">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#7A6A5C] text-xs">
                                Tidak ada data pembayaran yang ditemukan.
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
                <span class="tabular-nums">data dari <strong class="font-semibold text-[#2D231C]">{{ $payments->total() }}</strong> unit</span>
            </div>

            <div class="flex items-center gap-1 tabular-nums">
                @if ($payments->onFirstPage())
                    <span class="w-7 h-7 rounded-lg bg-[#F3ECE0] text-[#B8A594] flex items-center justify-center cursor-not-allowed">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <button wire:click="previousPage" class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                @endif

                @for ($page = 1; $page <= max(1, $payments->lastPage()); $page++)
                    @if ($page == $payments->currentPage())
                        <span class="w-7 h-7 rounded-lg bg-[#A67B5B] text-[#FAF6EE] text-xs font-semibold flex items-center justify-center">{{ $page }}</span>
                    @else
                        <button wire:click="gotoPage({{ $page }})" class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] text-xs font-medium flex items-center justify-center transition-colors cursor-pointer">{{ $page }}</button>
                    @endif
                @endfor

                @if ($payments->hasMorePages())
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

    <!-- MODAL DETAIL & VERIFIKASI PEMBAYARAN -->
    @if ($showVerifyModal && $selectedPayment)
        <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity" wire:click="$set('showVerifyModal', false)"></div>

            <div class="relative z-10 min-h-screen flex items-center justify-center p-4">
                <div class="w-full max-w-2xl rounded-xl bg-[#FAF6EE] shadow-[0_12px_32px_rgba(45,35,28,0.16)] overflow-hidden text-xs text-[#2D231C]">
                    <div class="px-6 py-4 bg-[#A67B5B] flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-[#FAF6EE] tabular-nums">Verifikasi Pembayaran {{ $selectedPayment->booking->booking_code ?? '' }}</h3>
                            <p class="text-xs text-[#FAF6EE]/85">Periksa kesesuaian bukti transfer dengan nominal tagihan</p>
                        </div>
                        <button type="button" wire:click="$set('showVerifyModal', false)" class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="p-6 space-y-5 max-h-[80vh] overflow-y-auto">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <!-- Foto Bukti -->
                            <div class="space-y-2">
                                <span class="text-xs font-medium text-[#7A6A5C] block">Foto Bukti Transfer</span>
                                @if (!empty($selectedPayment->proof_image))
                                    <div class="rounded-xl overflow-hidden bg-[#F3ECE0]">
                                        <img src="{{ $selectedPayment->proof_image_url }}" alt="Bukti Transfer" class="w-full max-h-64 object-contain mx-auto">
                                    </div>
                                    <div class="text-right">
                                        <a href="{{ $selectedPayment->proof_image_url }}" target="_blank" class="text-xs text-[#8F6547] font-semibold hover:text-[#2D231C] hover:underline">
                                            Buka Ukuran Penuh ↗
                                        </a>
                                    </div>
                                @else
                                    <div class="p-8 text-center bg-[#F3ECE0] rounded-xl text-[#7A6A5C]">Tidak ada bukti transfer diunggah</div>
                                @endif
                            </div>

                            <!-- Rincian Transaksi -->
                            <div class="space-y-3">
                                <div class="p-3.5 rounded-xl bg-[#F3ECE0] space-y-2 tabular-nums">
                                    <div class="flex justify-between gap-2">
                                        <span class="text-[#7A6A5C]">Penyewa</span>
                                        <strong class="font-semibold text-[#2D231C] text-right">{{ $selectedPayment->user->name ?? '-' }}</strong>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <span class="text-[#7A6A5C]">Kamar</span>
                                        <strong class="font-semibold text-[#2D231C] text-right">{{ $selectedPayment->booking->room->room_number ?? '-' }} ({{ $selectedPayment->booking->room->room_type ?? '-' }})</strong>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <span class="text-[#7A6A5C]">Jenis</span>
                                        <strong class="font-semibold text-[#8F6547] text-right">{{ $selectedPayment->payment_type_label }}</strong>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <span class="text-[#7A6A5C]">Nominal</span>
                                        <strong class="text-sm text-[#2D231C] font-semibold text-right">{{ $selectedPayment->formatted_amount }}</strong>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <span class="text-[#7A6A5C]">Tgl Transfer</span>
                                        <strong class="font-semibold text-[#2D231C] text-right">{{ $selectedPayment->payment_date ? $selectedPayment->payment_date->format('d M Y') : '-' }}</strong>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <span class="text-[#7A6A5C]">Pengirim</span>
                                        <strong class="font-semibold text-[#2D231C] text-right">{{ $selectedPayment->sender_name ?? '-' }}{{ $selectedPayment->sender_bank ? ' (' . $selectedPayment->sender_bank . ')' : '' }}</strong>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <span class="text-[#7A6A5C]">Rekening Tujuan</span>
                                        <strong class="font-semibold text-[#2D231C] text-right">{{ $selectedPayment->bankAccount->bank_name ?? 'Bank Pengelola' }}</strong>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-[#2D231C] mb-1">Catatan Pengelola / Alasan Penolakan</label>
                                    <textarea wire:model="adminNotes" rows="2" placeholder="Tuliskan catatan verifikasi atau alasan jika ditolak"
                                        class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30"></textarea>
                                    @error('adminNotes') <span class="text-xs text-[#9E4735]">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-[#2D231C]/8 flex flex-col sm:flex-row items-center justify-between gap-3">
                            <span class="text-xs text-[#7A6A5C]">
                                Status:
                                <strong class="font-semibold text-[#2D231C]">
                                    @if (empty($selectedPayment->proof_image))
                                        Belum Upload
                                    @elseif ($selectedPayment->status === 'pending')
                                        Diproses
                                    @else
                                        {{ $selectedPayment->status_label }}
                                    @endif
                                </strong>
                            </span>

                            <div class="flex items-center gap-2">
                                <button type="button" wire:click="rejectPayment"
                                    class="px-4 py-2 rounded-lg bg-[#F9E6E2] text-[#9E4735] hover:bg-[#F3D5CE] font-semibold text-xs transition-colors cursor-pointer">
                                    Tolak
                                </button>
                                <button type="button" wire:click="approvePayment"
                                    class="px-5 py-2 rounded-lg bg-[#5B8552] text-[#FAF6EE] hover:bg-[#4B7043] font-semibold text-xs transition-colors cursor-pointer">
                                    Setujui
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
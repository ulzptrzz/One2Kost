<div class="space-y-6">
    <!-- Top Header & Search + CTA -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-semibold text-[#2D231C] tracking-tight">Rekening Bank</h2>
            <p class="text-xs text-[#7A6A5C] mt-0.5 tabular-nums">Total {{ $banks->total() }} rekening bank resmi pengelola terdaftar</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="relative w-full sm:w-64">
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari bank, no. rek, atau pemilik"
                    class="w-full pl-9 pr-4 py-2 rounded-lg bg-[#FAF6EE] border border-[#2D231C]/10 text-xs text-[#2D231C] placeholder-[#7A6A5C] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B]">
                <svg class="w-4 h-4 text-[#7A6A5C] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

            <button type="button" wire:click="openCreateBankModal"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] hover:bg-[#8F6547] font-semibold text-xs transition-colors cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah Rekening
            </button>
        </div>
    </div>

    <x-toast-flash />

    <!-- Card Tabel Rekening Bank -->
    <div class="bg-[#FAF6EE] rounded-xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#F3ECE0] text-[#7A6A5C] text-xs font-medium border-b border-[#2D231C]/8">
                        <th class="px-6 py-3.5">Bank &amp; Nomor Rekening</th>
                        <th class="px-6 py-3.5">Atas Nama &amp; Cabang</th>
                        <th class="px-6 py-3.5">Petunjuk Transfer</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2D231C]/8 text-[#2D231C]">
                    @forelse ($banks as $b)
                        <tr wire:key="bank-row-{{ $b->id }}" class="hover:bg-[#F3ECE0]/50 transition-colors">
                            <!-- Bank & No Rekening -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 rounded-xl bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs flex items-center justify-center shrink-0">
                                        {{ $b->bank_name }}
                                    </div>
                                    <div>
                                        <span class="font-mono font-semibold text-[#2D231C] block text-xs sm:text-[13px] tabular-nums">{{ $b->account_number }}</span>
                                        <span class="text-xs text-[#7A6A5C] block">{{ $b->bank_name }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Pemilik & Cabang -->
                            <td class="px-6 py-4">
                                <span class="font-semibold text-[#2D231C] block">{{ $b->account_holder }}</span>
                                <span class="text-xs text-[#7A6A5C] block">{{ $b->branch ? 'Cabang ' . $b->branch : 'Kantor Pusat' }}</span>
                            </td>

                            <!-- Petunjuk -->
                            <td class="px-6 py-4 max-w-xs">
                                <p class="text-xs text-[#7A6A5C] line-clamp-2">{{ $b->instructions ?: '-' }}</p>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                @if ($b->is_active)
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EBF2E6] text-[#3F5E30]">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EFE4D4] text-[#7A6A5C]">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <button type="button" wire:click="openEditBankModal({{ $b->id }})"
                                        class="p-1.5 rounded-lg text-[#7A6A5C] hover:text-[#2D231C] hover:bg-[#EFE4D4] transition-colors cursor-pointer" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                    </button>
                                    <button type="button" wire:click="confirmDeleteBank({{ $b->id }})"
                                        class="p-1.5 rounded-lg text-[#9E4735] hover:bg-[#F9E6E2] transition-colors cursor-pointer" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-[#7A6A5C] text-xs">
                                Belum ada rekening bank yang dikonfigurasi.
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
                <span class="tabular-nums">data dari <strong class="font-semibold text-[#2D231C]">{{ $banks->total() }}</strong> unit</span>
            </div>

            <div class="flex items-center gap-1 tabular-nums">
                @if ($banks->onFirstPage())
                    <span class="w-7 h-7 rounded-lg bg-[#F3ECE0] text-[#B8A594] flex items-center justify-center cursor-not-allowed">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </span>
                @else
                    <button wire:click="previousPage" class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                @endif

                @for ($page = 1; $page <= max(1, $banks->lastPage()); $page++)
                    @if ($page == $banks->currentPage())
                        <span class="w-7 h-7 rounded-lg bg-[#A67B5B] text-[#FAF6EE] text-xs font-semibold flex items-center justify-center">{{ $page }}</span>
                    @else
                        <button wire:click="gotoPage({{ $page }})" class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] text-xs font-medium flex items-center justify-center transition-colors cursor-pointer">{{ $page }}</button>
                    @endif
                @endfor

                @if ($banks->hasMorePages())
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

    <!-- Modal Bank Account-->
    @if ($showBankModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity" wire:click="$set('showBankModal', false)"></div>

            <div class="relative z-10 min-h-screen flex items-center justify-center p-4">
                <div class="w-full max-w-md rounded-xl bg-[#FAF6EE] shadow-[0_12px_32px_rgba(45,35,28,0.16)] overflow-hidden text-xs text-[#2D231C]">
                    <div class="px-6 py-4 bg-[#A67B5B] flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-[#FAF6EE]">{{ $isBankEdit ? 'Edit Rekening Bank' : 'Tambah Rekening Bank' }}</h3>
                            <p class="text-xs text-[#FAF6EE]/85">Rekening tujuan pembayaran sewa bagi penyewa</p>
                        </div>
                        <button type="button" wire:click="$set('showBankModal', false)" class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form wire:key="bank-form-{{ $isBankEdit ? 'edit-'.$bankId : 'create' }}" wire:submit.prevent="saveBank" class="p-6 space-y-4">
                        @if ($errors->any())
                            <div class="rounded-xl bg-[#F9E6E2] px-3.5 py-2.5 text-xs text-[#9E4735] space-y-1">
                                <ul class="list-disc pl-4 space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div>
                            <label class="block font-medium text-[#2D231C] mb-1">Nama Bank <span class="text-[#9E4735]">*</span></label>
                            <input type="text" wire:model="bank_name" placeholder="BCA / Mandiri / BRI / BNI"
                                class="w-full px-3.5 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                            @error('bank_name') <span class="text-xs text-[#9E4735]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-medium text-[#2D231C] mb-1">Nomor Rekening <span class="text-[#9E4735]">*</span></label>
                            <input type="text" wire:model="account_number" placeholder="Contoh: 8830192831"
                                class="w-full px-3.5 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] font-mono tabular-nums focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                            @error('account_number') <span class="text-xs text-[#9E4735]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-medium text-[#2D231C] mb-1">Atas Nama Pemilik <span class="text-[#9E4735]">*</span></label>
                            <input type="text" wire:model="account_holder" placeholder="PT KOST MANAGEMENT INDONESIA"
                                class="w-full px-3.5 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                            @error('account_holder') <span class="text-xs text-[#9E4735]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-medium text-[#2D231C] mb-1">Kantor Cabang (Opsional)</label>
                            <input type="text" wire:model="branch" placeholder="KCU Thamrin Jakarta"
                                class="w-full px-3.5 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                        </div>

                        <div>
                            <label class="block font-medium text-[#2D231C] mb-1">Petunjuk Pembayaran</label>
                            <textarea wire:model="instructions" rows="2" placeholder="Mohon sertakan Kode Booking pada berita transfer"
                                class="w-full px-3.5 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30"></textarea>
                        </div>

                        <div class="flex items-center gap-2">
                            <input type="checkbox" wire:model="is_active" id="bank_active" class="w-3.5 h-3.5 rounded accent-[#A67B5B] border-[#2D231C]/20 text-[#A67B5B]">
                            <label for="bank_active" class="text-xs font-medium text-[#2D231C]">Aktifkan rekening ini di website</label>
                        </div>

                        <div class="pt-3 border-t border-[#2D231C]/8 flex items-center justify-end gap-2">
                            <button type="button" wire:click="$set('showBankModal', false)"
                                class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" wire:loading.attr="disabled"
                                class="px-5 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold hover:bg-[#8F6547] transition-colors cursor-pointer disabled:opacity-60">
                                <span wire:loading.remove wire:target="saveBank">Simpan Rekening</span>
                                <span wire:loading wire:target="saveBank">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Konfirmasi Hapus -->
     @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity"
                wire:click="$set('showDeleteModal', false)"></div>

            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div
                    class="relative overflow-hidden rounded-xl bg-[#FAF6EE] text-left shadow-[0_12px_32px_rgba(45,35,28,0.16)] sm:my-8 sm:w-full sm:max-w-md p-6">
                    <div class="flex items-start gap-3.5">
                        <div
                            class="w-10 h-10 rounded-xl bg-[#F9E6E2] text-[#9E4735] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-[#2D231C]">Hapus Rekening Bank?</h3>
                    <p class="text-xs text-[#7A6A5C] mt-1 tabular-nums">Rekening <strong class="font-semibold text-[#2D231C]">{{ $deleteBankLabel }}</strong> akan dihapus dari daftar rekening pengelola.</p>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-[#2D231C]/8 flex items-center justify-end gap-2.5">
                        <button type="button" wire:click="$set('showDeleteModal', false)" class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">Batal</button>
                        <button type="button" wire:click="deleteBank" class="px-4 py-2 rounded-lg bg-[#9E4735] text-[#FAF6EE] font-semibold text-xs hover:bg-[#823829] transition-colors cursor-pointer">Ya, Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
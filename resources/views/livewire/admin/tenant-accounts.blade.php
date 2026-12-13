<div class="space-y-6">
    <!-- Header & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-semibold text-[#2D231C] tracking-tight">Akun Penyewa Terdaftar</h2>
            <p class="text-xs text-[#7A6A5C] mt-0.5 tabular-nums">Total {{ $allTenants->total() }} akun penyewa terdaftar
            </p>
        </div>

        <div class="relative w-full sm:w-72">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama, email, atau no. HP"
                class="w-full pl-9 pr-4 py-2 rounded-lg bg-[#FAF6EE] border border-[#2D231C]/10 text-xs text-[#2D231C] placeholder-[#7A6A5C] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B]">
            <svg class="w-4 h-4 text-[#7A6A5C] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
    </div>

    <x-toast-flash />

    <!-- Card Tabel -->
    <div class="bg-[#FAF6EE] rounded-xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#F3ECE0] text-[#7A6A5C] text-xs font-medium border-b border-[#2D231C]/8">
                        <th class="px-6 py-3.5">Penyewa</th>
                        <th class="px-6 py-3.5">Kontak &amp; Identitas</th>
                        <th class="px-6 py-3.5">Kamar Saat Ini</th>
                        <th class="px-6 py-3.5">Terdaftar</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2D231C]/8 text-[#2D231C]">
                    @forelse($allTenants as $t)
                        @php
                            $currentBooking = $t->bookings->first();
                        @endphp
                        <tr wire:key="tenant-account-row-{{ $t->id }}"
                            class="hover:bg-[#F3ECE0]/50 transition-colors">
                            <!-- Penyewa -->
                            <td class="px-6 py-4">
                                <div>
                                    <span
                                        class="font-semibold text-[#2D231C] block text-xs sm:text-[13px]">{{ $t->name }}</span>
                                    <span class="text-xs text-[#7A6A5C] block">{{ $t->email }}</span>
                                </div>
                            </td>

                            <!-- Kontak & Identitas -->
                            <td class="px-6 py-4 tabular-nums">
                                <span class="font-semibold text-[#2D231C] block">{{ $t->phone ?: 'Belum diisi' }}</span>
                                <span class="text-xs text-[#7A6A5C] block">NIK: {{ $t->id_card_number ?: '-' }}</span>
                            </td>

                            <!-- Kamar Saat Ini -->
                            <td class="px-6 py-4">
                                @if ($currentBooking && $currentBooking->room)
                                    <span
                                        class="font-semibold text-[#2D231C] block tabular-nums">{{ $currentBooking->room->room_number }}</span>
                                    <span
                                        class="text-xs text-[#7A6A5C] block tabular-nums">{{ $currentBooking->room->room_type }}
                                        • Lt. {{ $currentBooking->room->floor }}</span>
                                @else
                                    <span class="font-medium text-[#7A6A5C] block">-</span>
                                    <span class="text-xs text-[#7A6A5C] block">Belum menempati kamar</span>
                                @endif
                            </td>

                            <!-- Terdaftar -->
                            <td class="px-6 py-4 tabular-nums">
                                <span
                                    class="font-semibold text-[#2D231C] block">{{ $t->created_at->format('d M Y') }}</span>
                                <span class="text-xs text-[#7A6A5C] block">{{ $t->created_at->diffForHumans() }}</span>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                @if ($currentBooking && $currentBooking->room)
                                    <span
                                        class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EBF2E6] text-[#3F5E30]">
                                        Menyewa
                                    </span>
                                @else
                                    <span
                                        class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EFE4D4] text-[#5C402C]">
                                        Terdaftar
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi Ikon -->
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <button type="button" wire:click="openDetailModal({{ $t->id }})"
                                        class="p-1.5 rounded-lg text-[#7A6A5C] hover:text-[#2D231C] hover:bg-[#EFE4D4] transition-colors cursor-pointer"
                                        title="Lihat Detail Akun">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>

                                    <button type="button" wire:click="openEditModal({{ $t->id }})"
                                        class="p-1.5 rounded-lg text-[#7A6A5C] hover:text-[#2D231C] hover:bg-[#EFE4D4] transition-colors cursor-pointer"
                                        title="Edit Akun">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>

                                    <button type="button" wire:click="confirmDeleteAccount({{ $t->id }})"
                                        class="p-1.5 rounded-lg text-[#9E4735] hover:bg-[#F9E6E2] transition-colors cursor-pointer"
                                        title="Hapus Akun">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-[#7A6A5C] text-xs">
                                Belum ada akun penyewa yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer Pagination -->
        <div
            class="px-5 py-3 border-t border-[#2D231C]/8 bg-[#F3ECE0]/40 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2 text-[#7A6A5C]">
                <span>Tampilkan</span>
                <select wire:model.live="perPage"
                    class="px-2.5 py-1 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-[#2D231C] font-semibold text-xs tabular-nums outline-none focus:ring-2 focus:ring-[#A67B5B]/30 cursor-pointer">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span class="tabular-nums">data dari <strong
                        class="font-semibold text-[#2D231C]">{{ $allTenants->total() }}</strong> unit</span>
            </div>

            <div class="flex items-center gap-1 tabular-nums">
                @if ($allTenants->onFirstPage())
                    <span
                        class="w-7 h-7 rounded-lg bg-[#F3ECE0] text-[#B8A594] flex items-center justify-center cursor-not-allowed">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </span>
                @else
                    <button wire:click="previousPage"
                        class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                @endif

                @for ($page = 1; $page <= max(1, $allTenants->lastPage()); $page++)
                    @if ($page == $allTenants->currentPage())
                        <span
                            class="w-7 h-7 rounded-lg bg-[#A67B5B] text-[#FAF6EE] text-xs font-semibold flex items-center justify-center">{{ $page }}</span>
                    @else
                        <button wire:click="gotoPage({{ $page }})"
                            class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] text-xs font-medium flex items-center justify-center transition-colors cursor-pointer">{{ $page }}</button>
                    @endif
                @endfor

                @if ($allTenants->hasMorePages())
                    <button wire:click="nextPage"
                        class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                @else
                    <span
                        class="w-7 h-7 rounded-lg bg-[#F3ECE0] text-[#B8A594] flex items-center justify-center cursor-not-allowed">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- MODAL DETAIL AKUN -->
    @if ($showDetailModal && $detailUser)
        <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity" wire:click="closeDetailModal"></div>
            <div class="relative z-10 min-h-screen flex items-center justify-center p-4">
                <div
                    class="w-full max-w-md rounded-xl bg-[#FAF6EE] shadow-[0_12px_32px_rgba(45,35,28,0.16)] overflow-hidden text-xs">
                    <div class="px-6 py-4 bg-[#A67B5B] flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-[#FAF6EE]">Detail Akun Penyewa</h3>
                        <button type="button" wire:click="closeDetailModal"
                            class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="p-6 space-y-3 tabular-nums">
                        <div class="flex justify-between py-1.5 border-b border-[#2D231C]/8"><span
                                class="text-[#7A6A5C]">Nama</span><strong
                                class="font-semibold text-[#2D231C]">{{ $detailUser->name }}</strong></div>
                        <div class="flex justify-between py-1.5 border-b border-[#2D231C]/8"><span
                                class="text-[#7A6A5C]">Email</span><strong
                                class="font-semibold text-[#2D231C]">{{ $detailUser->email }}</strong></div>
                        <div class="flex justify-between py-1.5 border-b border-[#2D231C]/8"><span
                                class="text-[#7A6A5C]">No. HP / WA</span><strong
                                class="font-semibold text-[#2D231C]">{{ $detailUser->phone ?: '-' }}</strong></div>
                        <div class="flex justify-between py-1.5 border-b border-[#2D231C]/8"><span
                                class="text-[#7A6A5C]">NIK / KTP</span><strong
                                class="font-semibold text-[#2D231C]">{{ $detailUser->id_card_number ?: '-' }}</strong>
                        </div>
                        <div class="flex justify-between py-1.5"><span class="text-[#7A6A5C]">Tanggal
                                Daftar</span><strong
                                class="font-semibold text-[#2D231C]">{{ $detailUser->created_at->format('d M Y, H:i') }}</strong>
                        </div>
                        @if ($detailUser->ktp_image)
                            <div class="pt-2 border-t border-[#2D231C]/8 space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-[#7A6A5C]">Foto KTP</span>
                                    <a href="{{ $detailUser->ktp_full_view_url }}" target="_blank"
                                        class="text-xs font-medium text-[#8F6547] hover:text-[#5C402C] underline underline-offset-2">Lihat
                                        penuh</a>
                                </div>
                                <div class="rounded-xl overflow-hidden bg-[#EFE4D4] border border-[#E2D6C3]">
                                    <img src="{{ $detailUser->ktp_image_url }}"
                                        alt="Foto KTP {{ $detailUser->name }}"
                                        class="aspect-[16/10] w-full object-cover block">
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="px-6 py-3 bg-[#F3ECE0]/60 border-t border-[#2D231C]/8 flex justify-end">
                        <button type="button" wire:click="closeDetailModal"
                            class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] hover:bg-[#E2D6C3] font-semibold transition-colors cursor-pointer">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL EDIT AKUN -->
    @if ($showEditModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity" wire:click="closeEditModal"></div>
            <div class="relative z-10 min-h-screen flex items-center justify-center p-4">
                <div
                    class="w-full max-w-md rounded-xl bg-[#FAF6EE] shadow-[0_12px_32px_rgba(45,35,28,0.16)] overflow-hidden text-xs text-[#2D231C]">
                    <div class="px-6 py-4 bg-[#A67B5B] flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-[#FAF6EE]">Edit Akun Penyewa</h3>
                        <button type="button" wire:click="closeEditModal"
                            class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form wire:key="tenant-edit-form-{{ $editingUserId }}" wire:submit.prevent="updateAccount"
                        class="p-6 space-y-3.5">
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
                            <label class="block font-medium text-[#2D231C] mb-1">Nama Lengkap</label>
                            <input type="text" wire:model="name"
                                class="w-full px-3.5 py-2 rounded-lg bg-[#F3ECE0]/70 border border-[#2D231C]/10 text-[#2D231C] focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                            @error('name')
                                <span class="text-[#9E4735] text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-medium text-[#2D231C] mb-1">Email</label>
                            <input type="email" wire:model="email"
                                class="w-full px-3.5 py-2 rounded-lg bg-[#F3ECE0]/70 border border-[#2D231C]/10 text-[#2D231C] focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                            @error('email')
                                <span class="text-[#9E4735] text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-medium text-[#2D231C] mb-1">No. Telepon</label>
                                <input type="text" wire:model="phone"
                                    class="w-full px-3.5 py-2 rounded-lg bg-[#F3ECE0]/70 border border-[#2D231C]/10 text-[#2D231C] tabular-nums focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                            </div>
                            <div>
                                <label class="block font-medium text-[#2D231C] mb-1">NIK / No. KTP</label>
                                <input type="text" wire:model="id_card_number"
                                    class="w-full px-3.5 py-2 rounded-lg bg-[#F3ECE0]/70 border border-[#2D231C]/10 text-[#2D231C] tabular-nums focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                            </div>
                        </div>

                        <div>
                            <label class="block font-medium text-[#2D231C] mb-1">Password Baru <span
                                    class="font-normal text-[#7A6A5C]">(opsional)</span></label>
                            <input type="password" wire:model="password" placeholder="Kosongkan jika tetap"
                                class="w-full px-3.5 py-2 rounded-lg bg-[#F3ECE0]/70 border border-[#2D231C]/10 text-[#2D231C] focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                            @error('password')
                                <span class="text-[#9E4735] text-xs">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="pt-3 flex items-center justify-end gap-2 border-t border-[#2D231C]/8">
                            <button type="button" wire:click="closeEditModal"
                                class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] hover:bg-[#E2D6C3] font-semibold transition-colors cursor-pointer">Batal</button>
                            <button type="submit" wire:loading.attr="disabled"
                                class="px-5 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold hover:bg-[#8F6547] transition-colors cursor-pointer disabled:opacity-60">
                                <span wire:loading.remove wire:target="updateAccount">Simpan</span>
                                <span wire:loading wire:target="updateAccount">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL KONFIRMASI HAPUS AKUN -->
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity" wire:click="$set('showDeleteModal', false)">
            </div>

            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div
                    class="relative overflow-hidden rounded-xl bg-[#FAF6EE] text-left shadow-[0_12px_32px_rgba(45,35,28,0.16)] sm:my-8 sm:w-full sm:max-w-md p-6">
                    <div class="flex items-start gap-3.5">
                        <div
                            class="w-10 h-10 rounded-xl bg-[#F9E6E2] text-[#9E4735] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-[#2D231C]">Hapus Akun Penyewa?</h3>
                            <p class="text-xs text-[#7A6A5C] mt-1">Akun <strong
                                    class="font-semibold text-[#2D231C]">{{ $deleteUserLabel }}</strong> akan dihapus
                                secara permanen dari sistem.</p>
                        </div>
                    </div>
                    <div class="mt-5 pt-4 border-t border-[#2D231C]/8 flex items-center justify-end gap-2.5">
                        <button type="button" wire:click="$set('showDeleteModal', false)"
                            class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">Batal</button>
                        <button type="button" wire:click="deleteAccount"
                            class="px-4 py-2 rounded-lg bg-[#9E4735] text-[#FAF6EE] font-semibold text-xs hover:bg-[#823829] transition-colors cursor-pointer">Ya,
                            Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
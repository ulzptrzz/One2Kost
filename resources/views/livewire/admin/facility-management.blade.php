<div class="space-y-5">

    <x-toast-flash />

    <!-- HEADER BAR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl sm:text-2xl font-semibold text-[#2D231C] tracking-tight">Kelola Fasilitas</h2>
            <p class="text-xs text-[#7A6A5C] mt-0.5">Master fasilitas yang terhubung ke form kamar</p>
        </div>

        <div class="flex items-center gap-2.5 w-full sm:w-auto">
            <div class="relative flex-1 sm:w-64">
                <svg class="w-4 h-4 text-[#7A6A5C] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                    fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari fasilitas atau kategori"
                    class="w-full pl-9 pr-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-[#2D231C] placeholder-[#7A6A5C] text-xs outline-none focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B]">
            </div>

            <button wire:click="openCreateModal"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Fasilitas
            </button>
        </div>
    </div>

    <!-- TABEL FASILITAS -->
    <div class="bg-[#FAF6EE] rounded-xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#F3ECE0] text-[#7A6A5C] text-xs font-medium border-b border-[#2D231C]/8">
                        <th class="px-5 py-3">Nama Fasilitas</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Digunakan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2D231C]/8 text-[#2D231C]">
                    @forelse($facilities as $fac)
                        <tr wire:key="facility-row-{{ $fac->id }}" class="hover:bg-[#F3ECE0]/50 transition-colors">
                            <td class="px-5 py-3.5 font-semibold text-[#2D231C]">{{ $fac->name }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EFE4D4] text-[#5C402C]">
                                    {{ $fac->category ?: 'Umum' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-[#7A6A5C] font-medium tabular-nums">
                                {{ $roomCounts[$fac->name] ?? 0 }} Kamar</td>
                            <td class="px-5 py-3.5">
                                @if ($fac->is_active)
                                    <span
                                        class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EBF2E6] text-[#3F5E30]">Aktif</span>
                                @else
                                    <span
                                        class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EFE4D4] text-[#7A6A5C]">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" wire:click="openEditModal({{ $fac->id }})"
                                        class="p-1.5 text-[#7A6A5C] hover:text-[#2D231C] hover:bg-[#EFE4D4] rounded-lg transition-colors cursor-pointer"
                                        title="Edit Fasilitas">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                    <button type="button" wire:click="confirmDelete({{ $fac->id }})"
                                        class="p-1.5 text-[#9E4735] hover:bg-[#F9E6E2] rounded-lg transition-colors cursor-pointer"
                                        title="Hapus Fasilitas">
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
                            <td colspan="5" class="px-5 py-10 text-center text-[#7A6A5C] text-xs">Belum ada data
                                fasilitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- FOOTER TABEL -->
        <div
            class="px-5 py-3 border-t border-[#2D231C]/8 bg-[#F3ECE0]/40 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-2 text-[#7A6A5C]">
                <span>Tampilkan</span>
                <select wire:model.live="perPage"
                    class="px-2.5 py-1 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-[#2D231C] font-semibold text-xs tabular-nums outline-none cursor-pointer">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
                <span class="tabular-nums">data dari <strong
                        class="font-semibold text-[#2D231C]">{{ $facilities->total() }}</strong> fasilitas</span>
            </div>

            <div class="flex items-center gap-1 tabular-nums">
                @if ($facilities->onFirstPage())
                    <span
                        class="w-7 h-7 rounded-lg bg-[#F3ECE0] text-[#B8A594] flex items-center justify-center cursor-not-allowed">‹</span>
                @else
                    <button wire:click="previousPage"
                        class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] flex items-center justify-center transition-colors cursor-pointer">‹</button>
                @endif

                <span
                    class="w-7 h-7 rounded-lg bg-[#A67B5B] text-[#FAF6EE] text-xs font-semibold flex items-center justify-center">{{ $facilities->currentPage() }}</span>

                @if ($facilities->hasMorePages())
                    <button wire:click="nextPage"
                        class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] flex items-center justify-center transition-colors cursor-pointer">›</button>
                @else
                    <span
                        class="w-7 h-7 rounded-lg bg-[#F3ECE0] text-[#B8A594] flex items-center justify-center cursor-not-allowed">›</span>
                @endif
            </div>
        </div>
    </div>

    <!-- MODAL CREATE / EDIT -->
    @if ($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity" wire:click="$set('showModal', false)"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    class="relative overflow-hidden rounded-xl bg-[#FAF6EE] text-left shadow-[0_12px_32px_rgba(45,35,28,0.16)] sm:w-full sm:max-w-md">
                    <div class="px-5 py-3.5 bg-[#A67B5B] text-[#FAF6EE] flex items-center justify-between">
                        <div>
                            <span class="text-xs font-medium text-[#FAF6EE]/85 block">Master Fasilitas</span>
                            <h3 class="text-sm font-semibold text-[#FAF6EE]">
                                {{ $isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas Baru' }}</h3>
                        </div>
                        <button type="button" wire:click="$set('showModal', false)"
                            class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form wire:key="facility-form-{{ $isEdit ? 'edit-' . $facilityId : 'create' }}"
                        wire:submit.prevent="saveFacility" class="p-5 space-y-4 text-xs text-[#2D231C]">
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
                            <label class="block text-xs font-medium text-[#2D231C] mb-1">Nama Fasilitas <span
                                    class="text-[#9E4735]">*</span></label>
                            <input type="text" wire:model="name" placeholder="Contoh: AC Inverter, Smart TV"
                                class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                            @error('name')
                                <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-[#2D231C] mb-1">Kategori</label>
                            <select wire:model="category"
                                class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                <option value="Furnitur">Furnitur</option>
                                <option value="Elektronik">Elektronik</option>
                                <option value="Kamar Mandi">Kamar Mandi</option>
                                <option value="Area Bersama">Area Bersama</option>
                                <option value="Umum">Umum</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-[#2D231C] mb-1">Deskripsi Singkat</label>
                            <textarea wire:model="description" rows="2"
                                placeholder="Contoh: Gerbang kartu & CCTV aktif sepanjang hari"
                                class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] placeholder-[#7A6A5C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30"></textarea>
                            @error('description')
                                <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="space-y-2.5">
                            <label class="flex items-center gap-2 text-xs text-[#2D231C] cursor-pointer select-none">
                                <input type="checkbox" wire:model="is_active"
                                    class="w-3.5 h-3.5 rounded accent-[#A67B5B] border-[#2D231C]/20 cursor-pointer">
                                <span>Aktifkan di checklist form kamar</span>
                            </label>

                            <label class="flex items-center gap-2 text-xs text-[#2D231C] cursor-pointer select-none">
                                <input type="checkbox" wire:model="show_on_landing"
                                    class="w-3.5 h-3.5 rounded accent-[#A67B5B] border-[#2D231C]/20 cursor-pointer">
                                <span>Tampilkan fasilitas di halaman depan</span>
                            </label>
                        </div>

                        <div class="pt-3.5 border-t border-[#2D231C]/8 flex items-center justify-end gap-2.5">
                            <button type="button" wire:click="$set('showModal', false)"
                                class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">Batal</button>
                            <button type="submit" wire:loading.attr="disabled"
                                class="px-4 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer disabled:opacity-60">
                                <span wire:loading.remove wire:target="saveFacility">Simpan</span>
                                <span wire:loading wire:target="saveFacility">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL HAPUS -->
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
                            <h3 class="text-sm font-semibold text-[#2D231C]">Hapus Fasilitas?</h3>
                            <p class="text-xs text-[#7A6A5C] mt-1">Fasilitas <strong
                                    class="font-semibold text-[#2D231C]">{{ $deleteLabel }}</strong> akan dihapus
                                dari pilihan master.</p>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-[#2D231C]/8 flex items-center justify-end gap-2.5">
                        <button type="button" wire:click="$set('showDeleteModal', false)"
                            class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">Batal</button>
                        <button type="button" wire:click="deleteFacility"
                            class="px-4 py-2 rounded-lg bg-[#9E4735] text-[#FAF6EE] font-semibold text-xs hover:bg-[#823829] transition-colors cursor-pointer">Ya,
                            Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
<div class="space-y-6">
    <!-- Top Header & Search + CTA -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-semibold text-[#2D231C] tracking-tight">Slider Banner</h2>
            <p class="text-xs text-[#7A6A5C] mt-0.5">Banner promosi halaman depan terdaftar</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="relative w-full sm:w-64">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari judul atau label banner"
                    class="w-full pl-9 pr-4 py-2 rounded-lg bg-[#FAF6EE] border border-[#2D231C]/10 text-xs text-[#2D231C] placeholder-[#7A6A5C] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B]">
                <svg class="w-4 h-4 text-[#7A6A5C] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                    fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <button type="button" wire:click="openCreateSliderModal"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] hover:bg-[#8F6547] font-semibold text-xs transition-colors cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Banner
            </button>
        </div>
    </div>

    <x-toast-flash />

    <!-- Card Tabel Banner -->
    <div class="bg-[#FAF6EE] rounded-xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#F3ECE0] text-[#7A6A5C] text-xs font-medium border-b border-[#2D231C]/8">
                        <th class="px-6 py-3.5">Banner &amp; Judul</th>
                        <th class="px-6 py-3.5">Label &amp; Tombol Aksi</th>
                        <th class="px-6 py-3.5">Urutan</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2D231C]/8 text-[#2D231C]">
                    @forelse ($sliders as $s)
                        <tr wire:key="slider-row-{{ $s->id }}" class="hover:bg-[#F3ECE0]/50 transition-colors">
                            <!-- Preview & Judul -->
                            <td class="px-6 py-4 max-w-md">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-20 h-12 rounded-xl overflow-hidden bg-[#F3ECE0] shrink-0">
                                        <img src="{{ $s->image_url }}" alt="Slider"
                                            class="w-full h-full object-cover">
                                    </div>
                                    <div class="min-w-0">
                                        <span
                                            class="font-semibold text-[#2D231C] block text-xs sm:text-[13px] truncate">{{ $s->title }}</span>
                                        <p class="text-xs text-[#7A6A5C] line-clamp-1 mt-0.5">{{ $s->subtitle ?: '-' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- Badge & CTA -->
                            <td class="px-6 py-4">
                                <span
                                    class="font-semibold text-[#2D231C] block">{{ $s->badge_text ?: 'Tanpa Label' }}</span>
                                <span class="text-xs text-[#7A6A5C] block">{{ $s->button_text ?: '-' }}
                                    ({{ $s->button_link ?: '#' }})
                                </span>
                            </td>

                            <!-- Urutan -->
                            <td class="px-6 py-4 tabular-nums">
                                <span
                                    class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EFE4D4] text-[#5C402C]">
                                    #{{ $s->order }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                @if ($s->is_active)
                                    <span
                                        class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EBF2E6] text-[#3F5E30]">
                                        Aktif
                                    </span>
                                @else
                                    <span
                                        class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EFE4D4] text-[#7A6A5C]">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <button type="button" wire:click="openEditSliderModal({{ $s->id }})"
                                        class="p-1.5 rounded-lg text-[#7A6A5C] hover:text-[#2D231C] hover:bg-[#EFE4D4] transition-colors cursor-pointer"
                                        title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>
                                    <button type="button" wire:click="confirmDeleteSlider({{ $s->id }})"
                                        class="p-1.5 rounded-lg text-[#9E4735] hover:bg-[#F9E6E2] transition-colors cursor-pointer"
                                        title="Hapus">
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
                            <td colspan="5" class="px-6 py-12 text-center text-[#7A6A5C] text-xs">
                                Belum ada banner slider yang ditambahkan.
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
                        class="font-semibold text-[#2D231C]">{{ $sliders->total() }}</strong> unit</span>
            </div>

            <div class="flex items-center gap-1 tabular-nums">
                @if ($sliders->onFirstPage())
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

                @for ($page = 1; $page <= max(1, $sliders->lastPage()); $page++)
                    @if ($page == $sliders->currentPage())
                        <span
                            class="w-7 h-7 rounded-lg bg-[#A67B5B] text-[#FAF6EE] text-xs font-semibold flex items-center justify-center">{{ $page }}</span>
                    @else
                        <button wire:click="gotoPage({{ $page }})"
                            class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] text-xs font-medium flex items-center justify-center transition-colors cursor-pointer">{{ $page }}</button>
                    @endif
                @endfor

                @if ($sliders->hasMorePages())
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

    <!-- MODAL SLIDER FORM -->
    @if ($showSliderModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity" wire:click="$set('showSliderModal', false)">
            </div>

            <div class="relative z-10 min-h-screen flex items-center justify-center p-4">
                <div
                    class="w-full max-w-lg rounded-xl bg-[#FAF6EE] shadow-[0_12px_32px_rgba(45,35,28,0.16)] overflow-hidden text-xs text-[#2D231C]">
                    <div class="px-6 py-4 bg-[#A67B5B] flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-[#FAF6EE]">
                                {{ $isSliderEdit ? 'Edit Slider Banner' : 'Tambah Slider Banner Baru' }}</h3>
                            <p class="text-xs text-[#FAF6EE]/85">Atur gambar promosi dan tombol aksi di halaman utama
                            </p>
                        </div>
                        <button type="button" wire:click="$set('showSliderModal', false)"
                            class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form wire:key="slider-form-{{ $isSliderEdit ? 'edit-' . $sliderId : 'create' }}"
                        wire:submit.prevent="saveSlider" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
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
                            <label class="block font-medium text-[#2D231C] mb-1">Judul Banner <span
                                    class="text-[#9E4735]">*</span></label>
                            <input type="text" wire:model="sliderTitle"
                                placeholder="Contoh: Hunian Kost Nyaman &amp; Strategis"
                                class="w-full px-3.5 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                            @error('sliderTitle')
                                <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-medium text-[#2D231C] mb-1">Subjudul / Deskripsi Banner</label>
                            <textarea wire:model="sliderSubtitle" rows="2"
                                class="w-full px-3.5 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30"></textarea>
                            @error('sliderSubtitle')
                                <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-medium text-[#2D231C] mb-1">Label Banner</label>
                                <input type="text" wire:model="sliderBadge" placeholder="Promo Spesial Bulan Ini"
                                    class="w-full px-3.5 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                            </div>

                            <div>
                                <label class="block font-medium text-[#2D231C] mb-1">Urutan Tampil <span
                                        class="text-[#9E4735]">*</span></label>
                                <input type="number" wire:model="sliderOrder" min="0"
                                    class="w-full px-3.5 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] tabular-nums focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                                @error('sliderOrder')
                                    <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-medium text-[#2D231C] mb-1">Teks Tombol</label>
                                <input type="text" wire:model="sliderButtonText" placeholder="Lihat Katalog Kamar"
                                    class="w-full px-3.5 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                            </div>

                            <div>
                                <label class="block font-medium text-[#2D231C] mb-1">Tautan Tombol</label>
                                <input type="text" wire:model="sliderButtonLink" placeholder="#katalog"
                                    class="w-full px-3.5 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                            </div>
                        </div>

                        <div>
                            <label class="block font-medium text-[#2D231C] mb-1">Upload Gambar Slider @if (!$isSliderEdit)
                                    <span class="text-[#9E4735]">*</span>
                                @endif
                            </label>
                            <input type="file" wire:model="sliderImageFile" accept="image/*"
                                class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-xs text-[#5C402C] file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-[#EFE4D4] file:text-[#5C402C] hover:file:bg-[#E2D6C3]">
                            <span wire:loading wire:target="sliderImageFile"
                                class="text-xs text-[#8F6547] mt-1 block">Mengunggah gambar...</span>
                            @error('sliderImageFile')
                                <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                            @enderror

                            @if ($sliderImageFile && method_exists($sliderImageFile, 'isPreviewable') && $sliderImageFile->isPreviewable())
                                <div class="mt-2">
                                    <img src="{{ $sliderImageFile->temporaryUrl() }}" alt="Preview"
                                        class="h-24 rounded-lg object-cover bg-[#EFE4D4]">
                                </div>
                            @elseif ($existingSliderImage)
                                <div class="mt-2">
                                    <img src="{{ \App\Services\FileUploadService::url($existingSliderImage) }}"
                                        alt="Gambar Saat Ini" class="h-24 rounded-lg object-cover bg-[#EFE4D4]">
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <input type="checkbox" wire:model="sliderIsActive" id="slider_active"
                                class="w-3.5 h-3.5 rounded accent-[#A67B5B] border-[#2D231C]/20 text-[#A67B5B]">
                            <label for="slider_active" class="text-xs font-medium text-[#2D231C]">Tampilkan slider ini
                                di halaman depan</label>
                        </div>

                        <div class="pt-3 border-t border-[#2D231C]/8 flex items-center justify-end gap-2">
                            <button type="button" wire:click="$set('showSliderModal', false)"
                                class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" wire:loading.attr="disabled"
                                class="px-5 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold hover:bg-[#8F6547] transition-colors cursor-pointer">
                                Simpan Banner
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL KONFIRMASI HAPUS -->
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
                            <h3 class="text-sm font-semibold text-[#2D231C]">Hapus Banner Slider?</h3>
                            <p class="text-xs text-[#7A6A5C] mt-1">Banner <strong
                                    class="font-semibold text-[#2D231C]">{{ $deleteSliderLabel }}</strong> akan
                                dihapus dari halaman depan.</p>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-[#2D231C]/8 flex items-center justify-end gap-2.5">
                        <button type="button" wire:click="$set('showDeleteModal', false)"
                            class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">Batal</button>
                        <button type="button" wire:click="deleteSlider"
                            class="px-4 py-2 rounded-lg bg-[#9E4735] text-[#FAF6EE] font-semibold text-xs hover:bg-[#823829] transition-colors cursor-pointer">Ya,
                            Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

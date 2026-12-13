<div class="space-y-5">

    <x-toast-flash />

    <!-- HEADER BAR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl sm:text-2xl font-semibold text-[#2D231C] tracking-tight">Kelola Kamar</h2>
            <p class="text-xs text-[#7A6A5C] mt-0.5">Unit kamar terdaftar</p>
        </div>

        <div class="flex items-center gap-2.5 w-full sm:w-auto">
            <div class="relative flex-1 sm:w-64">
                <svg class="w-4 h-4 text-[#7A6A5C] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                    fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari kamar atau tipe"
                    class="w-full pl-9 pr-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-[#2D231C] placeholder-[#7A6A5C] text-xs outline-none focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B]">
            </div>

            <button wire:click="openCreateModal"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Kamar
            </button>
        </div>
    </div>

    <!-- TABEL DAFTAR KAMAR -->
    <div class="bg-[#FAF6EE] rounded-xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr
                        class="bg-[#F3ECE0] text-[#7A6A5C] text-xs font-medium border-b border-[#2D231C]/8">
                        <th class="px-5 py-3">Kamar</th>
                        <th class="px-5 py-3">Tipe &amp; Lantai</th>
                        <th class="px-5 py-3">Harga Bulanan</th>
                        <th class="px-5 py-3">Fasilitas</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2D231C]/8 text-[#2D231C]">
                    @forelse($rooms as $room)
                        @php $photoCount = count($room->all_images_urls); @endphp
                        <tr wire:key="room-row-{{ $room->id }}" class="hover:bg-[#F3ECE0]/50 transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="relative shrink-0">
                                        <img src="{{ $room->main_image_url }}" alt="Kamar {{ $room->room_number }}"
                                            class="w-11 h-11 rounded-lg object-cover">
                                        @if ($photoCount > 1)
                                            <span
                                                class="absolute -bottom-1 -right-1 px-1.5 py-0.5 rounded-md bg-[#2D231C] text-[#FAF6EE] text-[10px] font-medium tabular-nums">
                                                +{{ $photoCount - 1 }}
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <span
                                            class="font-mono font-semibold text-xs text-[#2D231C] tabular-nums">{{ $room->room_number }}</span>
                                        <p class="text-xs text-[#7A6A5C] line-clamp-1 max-w-[200px]">
                                            {{ $room->name }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="font-semibold text-[#2D231C]">{{ $room->room_type }}</span>
                                <span class="block text-xs text-[#7A6A5C] tabular-nums">Lantai {{ $room->floor }} •
                                    {{ $room->size }}</span>
                            </td>

                            <td class="px-5 py-3.5 whitespace-nowrap tabular-nums">
                                <span class="font-semibold text-[#2D231C]">{{ $room->formatted_monthly_price }}</span>
                                @if ($room->annual_price)
                                    <span class="block text-xs text-[#7A6A5C]">Tahunan:
                                        {{ $room->formatted_annual_price }}</span>
                                @endif
                            </td>

                            <td class="px-5 py-3.5">
                                <span
                                    class="font-medium text-[#2D231C] tabular-nums">{{ is_array($room->facilities) ? count($room->facilities) : 0 }}
                                    Fasilitas</span>
                                <div class="text-xs text-[#7A6A5C] mt-0.5 line-clamp-1 max-w-[210px]">
                                    {{ is_array($room->facilities) && count($room->facilities) > 0 ? implode(', ', array_slice($room->facilities, 0, 3)) . (count($room->facilities) > 3 ? '...' : '') : '-' }}
                                </div>
                            </td>

                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if ($room->status === 'available')
                                    <span
                                        class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EBF2E6] text-[#3F5E30]">Tersedia</span>
                                @elseif($room->status === 'occupied')
                                    <span
                                        class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F9E6E2] text-[#9E4735]">Terisi</span>
                                @else
                                    <span
                                        class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F7ECD9] text-[#8A5A19]">Menunggu
                                        Konfirmasi</span>
                                @endif
                            </td>

                            <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1">
                                    <button type="button" wire:click="openDetailModal({{ $room->id }})"
                                        class="p-1.5 text-[#7A6A5C] hover:text-[#2D231C] hover:bg-[#EFE4D4] rounded-lg transition-colors cursor-pointer"
                                        title="Lihat Detail Kamar">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>

                                    <button type="button" wire:click="openEditModal({{ $room->id }})"
                                        class="p-1.5 text-[#7A6A5C] hover:text-[#2D231C] hover:bg-[#EFE4D4] rounded-lg transition-colors cursor-pointer"
                                        title="Edit Kamar">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </button>

                                    <button type="button" wire:click="confirmDelete({{ $room->id }})"
                                        class="p-1.5 text-[#9E4735] hover:bg-[#F9E6E2] rounded-lg transition-colors cursor-pointer"
                                        title="Hapus Kamar">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-[#7A6A5C] text-xs">
                                Tidak ada data kamar yang ditemukan.
                            </td>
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
                    class="px-2.5 py-1 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-[#2D231C] font-semibold text-xs tabular-nums outline-none focus:ring-2 focus:ring-[#A67B5B]/30 cursor-pointer">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span class="tabular-nums">data dari <strong class="font-semibold text-[#2D231C]">{{ $rooms->total() }}</strong> unit</span>
            </div>

            <div class="flex items-center gap-1 tabular-nums">
                @if ($rooms->onFirstPage())
                    <span
                        class="w-7 h-7 rounded-lg bg-[#F3ECE0] text-[#B8A594] flex items-center justify-center cursor-not-allowed">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 19l-7-7 7-7" />
                        </svg>
                    </span>
                @else
                    <button wire:click="previousPage"
                        class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                @endif

                @for ($page = 1; $page <= max(1, $rooms->lastPage()); $page++)
                    @if ($page == $rooms->currentPage())
                        <span
                            class="w-7 h-7 rounded-lg bg-[#A67B5B] text-[#FAF6EE] text-xs font-semibold flex items-center justify-center">{{ $page }}</span>
                    @else
                        <button wire:click="gotoPage({{ $page }})"
                            class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] text-xs font-medium flex items-center justify-center transition-colors cursor-pointer">{{ $page }}</button>
                    @endif
                @endfor

                @if ($rooms->hasMorePages())
                    <button wire:click="nextPage"
                        class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                @else
                    <span
                        class="w-7 h-7 rounded-lg bg-[#F3ECE0] text-[#B8A594] flex items-center justify-center cursor-not-allowed">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- MODAL 1: LIHAT DETAIL KAMAR -->
    @if ($showDetailModal && $detailRoom)
        @php $detailImages = $detailRoom->all_images_urls; @endphp
        <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity"
                wire:click="$set('showDetailModal', false)"></div>

            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div
                    class="relative overflow-hidden rounded-xl bg-[#FAF6EE] text-left shadow-[0_12px_32px_rgba(45,35,28,0.16)] sm:my-8 sm:w-full sm:max-w-lg">

                    <div
                        class="px-5 py-3.5 bg-[#A67B5B] text-[#FAF6EE] flex items-center justify-between">
                        <div>
                            <span class="text-xs font-medium text-[#FAF6EE]/85 block">Detail Unit Kamar</span>
                            <h3 class="text-sm font-semibold text-[#FAF6EE] tabular-nums">{{ $detailRoom->room_number }} —
                                {{ $detailRoom->name }}</h3>
                        </div>
                        <button wire:click="$set('showDetailModal', false)"
                            class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-5 space-y-4 text-xs max-h-[80vh] overflow-y-auto">

                        <div x-data="{
                            active: 0,
                            images: @js($detailImages),
                            touchStartX: 0,
                            next() { this.active = (this.active + 1) % this.images.length },
                            prev() { this.active = (this.active - 1 + this.images.length) % this.images.length }
                        }" x-on:touchstart="touchStartX = $event.changedTouches[0].screenX"
                            x-on:touchend="let diff = touchStartX - $event.changedTouches[0].screenX; if (Math.abs(diff) > 40) { diff > 0 ? next() : prev() }"
                            class="relative rounded-xl overflow-hidden h-52 bg-[#EFE4D4] select-none">

                            <template x-for="(img, idx) in images" :key="idx">
                                <img x-show="active === idx" :src="img" alt="Foto Kamar"
                                    class="w-full h-full object-cover transition-opacity duration-300">
                            </template>

                            <div class="absolute top-3 right-3 z-10">
                                @if ($detailRoom->status === 'available')
                                    <span
                                        class="px-2.5 py-1 rounded-md text-xs font-medium bg-[#EBF2E6] text-[#3F5E30]">Tersedia</span>
                                @elseif($detailRoom->status === 'occupied')
                                    <span
                                        class="px-2.5 py-1 rounded-md text-xs font-medium bg-[#F9E6E2] text-[#9E4735]">Terisi</span>
                                @else
                                    <span
                                        class="px-2.5 py-1 rounded-md text-xs font-medium bg-[#F7ECD9] text-[#8A5A19]">Menunggu
                                        Konfirmasi</span>
                                @endif
                            </div>

                            <div x-show="images.length > 1"
                                class="absolute top-3 left-3 z-10 px-2.5 py-0.5 rounded-md bg-[#2D231C]/70 text-[#FAF6EE] text-xs font-medium tabular-nums">
                                <span x-text="active + 1"></span> / <span x-text="images.length"></span>
                            </div>

                            <!-- Navigation Buttons -->
                            <button type="button" x-show="images.length > 1" x-on:click="prev()"
                                class="absolute left-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg bg-[#2D231C]/60 text-[#FAF6EE] hover:bg-[#2D231C]/80 flex items-center justify-center cursor-pointer transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button type="button" x-show="images.length > 1" x-on:click="next()"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-lg bg-[#2D231C]/60 text-[#FAF6EE] hover:bg-[#2D231C]/80 flex items-center justify-center cursor-pointer transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>

                            <div x-show="images.length > 1"
                                class="absolute bottom-2.5 inset-x-0 flex items-center justify-center gap-1.5 z-10">
                                <template x-for="(img, idx) in images" :key="idx">
                                    <button type="button" x-on:click="active = idx"
                                        :class="active === idx ? 'w-5 bg-[#FAF6EE]' : 'w-1.5 bg-[#FAF6EE]/60'"
                                        class="h-1.5 rounded-full transition-[width,background-color] duration-200 cursor-pointer"></button>
                                </template>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2.5 bg-[#F3ECE0] p-3.5 rounded-xl">
                            <div>
                                <span class="text-xs font-medium text-[#7A6A5C] block">Tipe Unit</span>
                                <span
                                    class="font-semibold text-[#2D231C] text-xs mt-0.5 block">{{ $detailRoom->room_type }}</span>
                            </div>
                            <div>
                                <span class="text-xs font-medium text-[#7A6A5C] block">Lokasi Lantai</span>
                                <span class="font-semibold text-[#2D231C] text-xs mt-0.5 block tabular-nums">Lantai
                                    {{ $detailRoom->floor }}</span>
                            </div>
                            <div>
                                <span class="text-xs font-medium text-[#7A6A5C] block">Luas Ukuran</span>
                                <span
                                    class="font-semibold text-[#2D231C] text-xs mt-0.5 block tabular-nums">{{ $detailRoom->size }}</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 bg-[#F3ECE0] p-3.5 rounded-xl">
                            <div>
                                <span class="text-xs font-medium text-[#7A6A5C] block">Tarif Sewa Bulanan</span>
                                <span
                                    class="font-semibold text-[#2D231C] text-sm mt-0.5 block tabular-nums">{{ $detailRoom->formatted_monthly_price }}</span>
                            </div>
                            <div>
                                <span class="text-xs font-medium text-[#7A6A5C] block">Tarif Sewa Tahunan</span>
                                <span
                                    class="font-semibold text-[#2D231C] text-sm mt-0.5 block tabular-nums">{{ $detailRoom->annual_price ? $detailRoom->formatted_annual_price : '-' }}</span>
                            </div>
                        </div>

                        @if ($detailRoom->description)
                            <div>
                                <span class="text-xs font-medium text-[#7A6A5C] block mb-1">Deskripsi Kamar</span>
                                <p class="text-[#2D231C] leading-relaxed bg-[#F3ECE0] p-3 rounded-xl">
                                    {{ $detailRoom->description }}</p>
                            </div>
                        @endif

                        <div>
                            <span class="text-xs font-medium text-[#7A6A5C] block mb-1.5 tabular-nums">Fasilitas
                                Tersedia
                                ({{ is_array($detailRoom->facilities) ? count($detailRoom->facilities) : 0 }})</span>
                            @if (is_array($detailRoom->facilities) && count($detailRoom->facilities) > 0)
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($detailRoom->facilities as $fac)
                                        <span
                                            class="px-2.5 py-1 rounded-md bg-[#EFE4D4] text-[#5C402C] font-medium text-xs">
                                            {{ $fac }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-[#7A6A5C]">Belum ada fasilitas yang dicentang.</p>
                            @endif
                        </div>

                        <div class="pt-3.5 border-t border-[#2D231C]/8 flex items-center justify-end gap-2.5">
                            <button type="button" wire:click="$set('showDetailModal', false)"
                                class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                                Tutup
                            </button>
                            <button type="button" wire:click="openEditModal({{ $detailRoom->id }})"
                                class="px-4 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer">
                                Edit Kamar Ini
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 2: CREATE / EDIT KAMAR -->
    @if ($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity"
                wire:click="$set('showModal', false)"></div>

            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div
                    class="relative overflow-hidden rounded-xl bg-[#FAF6EE] text-left shadow-[0_12px_32px_rgba(45,35,28,0.16)] sm:my-8 sm:w-full sm:max-w-2xl">

                    <div class="px-5 py-3.5 bg-[#A67B5B] text-[#FAF6EE] flex items-center justify-between">
                        <div>
                            <span class="text-xs font-medium text-[#FAF6EE]/85 block">Kamar &amp; Fasilitas</span>
                            <h3 class="text-sm font-semibold text-[#FAF6EE] tabular-nums">
                                {{ $isEdit ? 'Edit Kamar ' . $room_number : 'Tambah Unit Kamar Baru' }}</h3>
                        </div>
                        <button wire:click="$set('showModal', false)"
                            class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form wire:key="room-form-{{ $isEdit ? 'edit-'.$selectedRoomId : 'create' }}" wire:submit.prevent="saveRoom" class="p-5 space-y-4 text-xs max-h-[80vh] overflow-y-auto text-[#2D231C]">

                        @if ($errors->any())
                            <div class="rounded-xl bg-[#F9E6E2] px-3.5 py-3 text-xs text-[#9E4735] space-y-1">
                                <p class="font-semibold">Periksa kembali data kamar berikut</p>
                                <ul class="list-disc pl-4 space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-[#2D231C] mb-1">Nomor Kamar
                                    <span class="text-[#9E4735]">*</span></label>
                                <input type="text" wire:model="room_number" placeholder="Contoh: A101"
                                    class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                @error('room_number')
                                    <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-[#2D231C] mb-1">Nama Tampilan
                                    Kamar <span class="text-[#9E4735]">*</span></label>
                                <input type="text" wire:model="name" placeholder="Contoh: Kamar Deluxe Lantai 1"
                                    class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                @error('name')
                                    <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-[#2D231C] mb-1">Tipe Kamar <span class="text-[#9E4735]">*</span></label>
                                <select wire:model.live="room_type"
                                    class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                    @foreach ($availableRoomTypes as $typeOption)
                                        <option value="{{ $typeOption }}">{{ $typeOption }}</option>
                                    @endforeach
                                    @if ($room_type && !in_array($room_type, $availableRoomTypes))
                                        <option value="{{ $room_type }}">{{ $room_type }}</option>
                                    @endif
                                </select>
                                @error('room_type')
                                    <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-[#2D231C] mb-1">Lantai <span
                                        class="text-[#9E4735]">*</span></label>
                                <input type="number" wire:model="floor" min="1"
                                    class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] text-xs tabular-nums outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                @error('floor')
                                    <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-[#2D231C] mb-1">Ukuran Kamar
                                    <span class="text-[#9E4735]">*</span></label>
                                <input type="text" wire:model="size" placeholder="Contoh: 3 x 4 m"
                                    class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] text-xs tabular-nums outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                @error('size')
                                    <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-[#2D231C] mb-1">Harga Bulanan
                                    (Rp) <span class="text-[#9E4735]">*</span></label>
                                <div class="relative">
                                    <span
                                        class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-medium text-[#7A6A5C] pointer-events-none">Rp</span>
                                    <input type="text" inputmode="numeric" wire:model="monthly_price"
                                        x-on:input="let raw = $el.value.replace(/\D/g, ''); $el.value = raw ? Number(raw).toLocaleString('id-ID') : '';"
                                        placeholder="1.500.000"
                                        class="w-full pl-9 pr-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] font-semibold text-xs tabular-nums outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                </div>
                                @error('monthly_price')
                                    <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-[#2D231C] mb-1">Harga Tahunan
                                    (Rp, Opsional)</label>
                                <div class="relative">
                                    <span
                                        class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-medium text-[#7A6A5C] pointer-events-none">Rp</span>
                                    <input type="text" inputmode="numeric" wire:model="annual_price"
                                        x-on:input="let raw = $el.value.replace(/\D/g, ''); $el.value = raw ? Number(raw).toLocaleString('id-ID') : '';"
                                        placeholder="16.500.000"
                                        class="w-full pl-9 pr-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] font-semibold text-xs tabular-nums outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                </div>
                                @error('annual_price')
                                    <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-[#2D231C] mb-1">Status
                                Ketersediaan <span class="text-[#9E4735]">*</span></label>
                            <select wire:model="status"
                                class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                <option value="available">Tersedia</option>
                                <option value="occupied">Terisi</option>
                                <option value="pending_renewal">Menunggu Konfirmasi Perpanjangan</option>
                            </select>
                            @error('status')
                                <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-[#2D231C] mb-1">Deskripsi Lengkap
                                Kamar</label>
                            <textarea wire:model="description" rows="2"
                                class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30"></textarea>
                        </div>

                        <!-- CHECKLIST FASILITAS + INPUT KECIL TEPAT DI BAWAH FASILITAS TERAKHIR -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-xs font-medium text-[#2D231C]">Checklist Fasilitas
                                    Kamar</label>
                                <span class="text-xs text-[#7A6A5C] font-medium tabular-nums">{{ count($facilities) }}
                                    dipilih</span>
                            </div>

                            <div
                                class="grid grid-cols-2 sm:grid-cols-3 gap-2 p-3 bg-[#F3ECE0] rounded-xl items-center">
                                @foreach ($allFacilities as $fac)
                                    <label wire:key="facility-opt-{{ md5($fac) }}"
                                        class="flex items-center gap-2 text-xs text-[#2D231C] cursor-pointer select-none">
                                        <input type="checkbox" wire:model.live="facilities"
                                            value="{{ $fac }}"
                                            class="w-3.5 h-3.5 rounded accent-[#A67B5B] border-[#2D231C]/20 text-[#A67B5B] focus:ring-[#A67B5B] cursor-pointer">
                                        <span>{{ $fac }}</span>
                                    </label>
                                @endforeach

                                <!-- Input kecil langsung di urutan setelah fasilitas terakhir + tombol ikon (+) -->
                                <div class="flex items-center gap-1">
                                    <input type="text" wire:model="newFacility"
                                        wire:keydown.enter.prevent="addCustomFacility" placeholder="Lainnya"
                                        class="w-full min-w-0 px-2 py-1 rounded-md border border-[#2D231C]/10 bg-[#FAF6EE] text-[#2D231C] placeholder-[#7A6A5C] text-xs outline-none focus:ring-1 focus:ring-[#A67B5B]">
                                    <button type="button" wire:click="addCustomFacility"
                                        class="w-6 h-6 rounded-md bg-[#A67B5B] text-[#FAF6EE] hover:bg-[#8F6547] flex items-center justify-center transition-colors cursor-pointer shrink-0"
                                        title="Tambah fasilitas">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 4v16m8-8H4" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- UPLOAD MULTIPLE FOTO KAMAR -->
                        <div>
                            <label class="block text-xs font-medium text-[#2D231C] mb-1">Upload Foto Kamar
                                (Bisa Pilih Lebih dari 1 Foto)</label>
                            <input type="file" wire:model="imageFiles" accept="image/*" multiple
                                class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-xs text-[#5C402C] file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-[#EFE4D4] file:text-[#5C402C] hover:file:bg-[#E2D6C3]">
                            <span wire:loading wire:target="imageFiles"
                                class="text-xs text-[#8F6547] mt-1 block">Mengunggah foto...</span>
                            @error('imageFiles.*')
                                <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                            @enderror

                            @if (!empty($imageFiles))
                                <div class="mt-2.5">
                                    <span class="text-xs font-medium text-[#7A6A5C] block mb-1.5 tabular-nums">Foto baru yang
                                        akan ditambahkan ({{ count($imageFiles) }}):</span>
                                    <div class="grid grid-cols-4 gap-2">
                                        @foreach ($imageFiles as $file)
                                            @if (method_exists($file, 'isPreviewable') && $file->isPreviewable())
                                                <img src="{{ $file->temporaryUrl() }}" alt="Preview"
                                                    class="h-20 w-full rounded-lg object-cover bg-[#EFE4D4]">
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if (!empty($existingImages))
                                <div class="mt-2.5">
                                    <span class="text-xs font-medium text-[#7A6A5C] block mb-1.5 tabular-nums">Foto tersimpan
                                        saat ini ({{ count($existingImages) }}):</span>
                                    <div class="grid grid-cols-4 gap-2">
                                        @foreach ($existingImages as $idx => $img)
                                            <div wire:key="existing-room-img-{{ $idx }}-{{ md5($img) }}" class="relative rounded-lg overflow-hidden">
                                                <img src="{{ \App\Services\FileUploadService::url($img) }}"
                                                    alt="Foto Kamar" class="h-20 w-full object-cover">
                                                @if ($idx === 0)
                                                    <span
                                                        class="absolute bottom-1.5 left-1.5 px-1.5 py-0.5 rounded bg-[#2D231C]/75 text-[#FAF6EE] text-[10px] font-medium">Utama</span>
                                                @endif
                                                <!-- Tombol Silang -->
                                                <button type="button"
                                                    wire:click="removeExistingImage({{ $idx }})"
                                                    class="absolute top-1.5 right-1.5 w-6 h-6 rounded-lg bg-[#2D231C]/65 text-[#FAF6EE] hover:bg-[#9E4735] flex items-center justify-center transition-colors cursor-pointer"
                                                    title="Hapus foto ini">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- TAMPILKAN DI HALAMAN DEPAN -->
                        <div class="p-3 rounded-xl bg-[#F3ECE0]">
                            <label class="flex items-center gap-2.5 text-xs text-[#2D231C] cursor-pointer select-none">
                                <input type="checkbox" wire:model="show_on_landing"
                                    class="w-4 h-4 rounded accent-[#A67B5B] border-[#2D231C]/20 text-[#A67B5B] focus:ring-[#A67B5B] cursor-pointer">
                                <span class="font-medium">Tampilkan kamar di halaman depan</span>
                            </label>
                        </div>

                        <div class="pt-3.5 border-t border-[#2D231C]/8 flex items-center justify-end gap-2.5">
                            <button type="button" wire:click="$set('showModal', false)"
                                class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" wire:loading.attr="disabled" wire:target="saveRoom,imageFiles"
                                class="px-4 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer disabled:opacity-60">
                                <span wire:loading.remove wire:target="saveRoom">{{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Kamar' }}</span>
                                <span wire:loading wire:target="saveRoom">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL 3: KONFIRMASI HAPUS KAMAR -->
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
                            <h3 class="text-sm font-semibold text-[#2D231C]">Hapus Unit Kamar?</h3>
                            <p class="text-xs text-[#7A6A5C] mt-1 leading-relaxed">
                                Anda akan menghapus kamar <strong
                                    class="font-semibold text-[#2D231C]">{{ $deleteRoomLabel }}</strong>. Data yang sudah dihapus
                                tidak dapat dikembalikan.
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-[#2D231C]/8 flex items-center justify-end gap-2.5">
                        <button type="button" wire:click="$set('showDeleteModal', false)"
                            class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="button" wire:click="deleteRoom"
                            class="px-4 py-2 rounded-lg bg-[#9E4735] text-[#FAF6EE] font-semibold text-xs hover:bg-[#823829] transition-colors cursor-pointer">
                            Ya, Hapus Kamar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
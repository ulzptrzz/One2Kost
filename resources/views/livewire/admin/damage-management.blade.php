<div class="space-y-6">
    <!-- Top Header & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-semibold text-[#2D231C] tracking-tight">Laporan Kerusakan</h2>
            <p class="text-xs text-[#7A6A5C] mt-0.5">Laporan kerusakan fasilitas terdaftar</p>
        </div>

        <div class="relative w-full sm:w-72">
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari fasilitas, penyewa, atau kamar"
                class="w-full pl-9 pr-4 py-2 rounded-lg bg-[#FAF6EE] border border-[#2D231C]/10 text-xs text-[#2D231C] placeholder-[#7A6A5C] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B]">
            <svg class="w-4 h-4 text-[#7A6A5C] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none"
                stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
    </div>

    <x-toast-flash />

    <!-- Tabel Laporan Kerusakan -->
    <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr
                        class="bg-[#F3ECE0] text-[#7A6A5C] text-xs font-medium border-b border-[#2D231C]/8">
                        <th class="px-6 py-3.5">Fasilitas &amp; Kendala</th>
                        <th class="px-6 py-3.5">Kamar &amp; Penyewa</th>
                        <th class="px-6 py-3.5">Waktu Lapor</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2D231C]/8 text-[#2D231C]">
                    @forelse ($reports as $r)
                        <tr wire:key="damage-row-{{ $r->id }}" class="hover:bg-[#F3ECE0]/50 transition-colors">
                            <!-- Fasilitas & Foto Bukti -->
                            <td class="px-6 py-4 max-w-md">
                                <div class="flex items-center gap-3">
                                    @if ($r->photo)
                                        <a href="{{ $r->photo_url }}" target="_blank"
                                            class="w-11 h-11 rounded-xl overflow-hidden shrink-0 hover:opacity-90 transition-opacity"
                                            title="Lihat Foto Bukti">
                                            <img src="{{ $r->photo_url }}" alt="Bukti"
                                                class="w-full h-full object-cover">
                                        </a>
                                    @else
                                        <div
                                            class="w-11 h-11 rounded-xl bg-[#EFE4D4] text-[#7A6A5C] flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <span
                                            class="font-semibold text-[#2D231C] block text-xs sm:text-[13px]">{{ $r->facility_name }}</span>
                                        <p class="text-xs text-[#7A6A5C] line-clamp-1 mt-0.5">{{ $r->description }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- Kamar & Penyewa -->
                            <td class="px-6 py-4">
                                <span class="font-semibold text-[#2D231C] block tabular-nums">Kamar
                                    {{ $r->room->room_number ?? '-' }}</span>
                                <span class="text-xs text-[#7A6A5C] block">{{ $r->user->name ?? '-' }}</span>
                            </td>

                            <!-- Waktu Lapor -->
                            <td class="px-6 py-4 whitespace-nowrap tabular-nums">
                                <span
                                    class="font-semibold text-[#2D231C] block">{{ $r->created_at->format('d M Y') }}</span>
                                <span class="text-xs text-[#7A6A5C] block">Pukul
                                    {{ $r->created_at->format('H:i') }}</span>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                @if ($r->status === 'resolved')
                                    <span
                                        class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EBF2E6] text-[#3F5E30] whitespace-nowrap">
                                        Selesai
                                    </span>
                                @elseif ($r->status === 'in_progress')
                                    <span
                                        class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F7ECD9] text-[#8A5A19] whitespace-nowrap">
                                        Diproses
                                    </span>
                                @else
                                    <span
                                        class="inline-block px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F9E6E2] text-[#9E4735] whitespace-nowrap">
                                        Dilaporkan
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <button type="button" wire:click="openDetailModal({{ $r->id }})"
                                        class="p-1.5 rounded-lg text-[#7A6A5C] hover:text-[#2D231C] hover:bg-[#EFE4D4] transition-colors cursor-pointer"
                                        title="Tindak Lanjut">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-[#7A6A5C] text-xs">
                                Tidak ada laporan kerusakan yang ditemukan.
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
                <span class="tabular-nums">data dari <strong class="font-semibold text-[#2D231C]">{{ $reports->total() }}</strong> unit</span>
            </div>

            <div class="flex items-center gap-1 tabular-nums">
                @if ($reports->onFirstPage())
                    <span
                        class="w-7 h-7 rounded-lg bg-[#F3ECE0] text-[#B8A594] flex items-center justify-center cursor-not-allowed">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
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

                @for ($page = 1; $page <= max(1, $reports->lastPage()); $page++)
                    @if ($page == $reports->currentPage())
                        <span
                            class="w-7 h-7 rounded-lg bg-[#A67B5B] text-[#FAF6EE] text-xs font-semibold flex items-center justify-center">{{ $page }}</span>
                    @else
                        <button wire:click="gotoPage({{ $page }})"
                            class="w-7 h-7 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#EFE4D4] text-xs font-medium flex items-center justify-center transition-colors cursor-pointer">{{ $page }}</button>
                    @endif
                @endfor

                @if ($reports->hasMorePages())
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

    <!-- MODAL TINDAK LANJUT -->
    @if ($showModal && $selectedReport)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog"
            aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity"
                wire:click="$set('showModal', false)"></div>

            <div class="relative z-10 min-h-screen flex items-center justify-center p-4">
                <div class="w-full max-w-lg rounded-2xl bg-[#FAF6EE] shadow-[0_12px_32px_rgba(45,35,28,0.16)] overflow-hidden text-xs text-[#2D231C]">

                    <div class="px-6 py-4 bg-[#A67B5B] flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-[#FAF6EE]">Tindak Lanjut:
                                {{ $selectedReport->facility_name }}</h3>
                            <p class="text-xs text-[#FAF6EE]/85">Perbarui status penanganan</p>
                        </div>

                        <button type="button" wire:click="$set('showModal', false)"
                            class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form wire:key="damage-form-{{ $selectedReport->id }}" wire:submit.prevent="updateReport" class="p-6 space-y-4">
                        @if ($errors->any())
                            <div class="rounded-xl bg-[#F9E6E2] px-3.5 py-2.5 text-xs text-[#9E4735] space-y-1">
                                <ul class="list-disc pl-4 space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="p-3.5 rounded-xl bg-[#F3ECE0] space-y-2 tabular-nums">
                            <div class="flex justify-between gap-2">
                                <span class="text-[#7A6A5C]">Kamar</span>
                                <strong class="font-semibold text-[#2D231C] text-right">{{ $selectedReport->room->room_number ?? '-' }}
                                    ({{ $selectedReport->room->name ?? '-' }})</strong>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-[#7A6A5C]">Pelapor</span>
                                <strong class="font-semibold text-[#2D231C] text-right">{{ $selectedReport->user->name ?? '-' }}
                                    ({{ $selectedReport->user->phone ?: $selectedReport->user->email }})</strong>
                            </div>
                            <div class="pt-2 border-t border-[#2D231C]/8">
                                <span class="text-[#7A6A5C] block">Keterangan Kerusakan</span>
                                <p class="text-[#2D231C] font-medium mt-0.5">{{ $selectedReport->description }}</p>
                            </div>
                        </div>

                        @if ($selectedReport->photo)
                            <div>
                                <span class="text-xs font-medium text-[#7A6A5C] block mb-1.5">Foto Bukti
                                    Kerusakan</span>
                                <div class="rounded-xl overflow-hidden bg-[#F3ECE0]">
                                    <img src="{{ $selectedReport->photo_url }}" alt="Bukti Kerusakan"
                                        class="max-h-48 object-contain mx-auto">
                                </div>
                            </div>
                        @endif

                        <div>
                            <label class="block font-medium text-[#2D231C] mb-1">Status Pengerjaan <span
                                    class="text-[#9E4735]">*</span></label>
                            <select wire:model="status"
                                class="w-full px-3.5 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30">
                                <option value="reported">Dilaporkan</option>
                                <option value="in_progress">Sedang Diproses</option>
                                <option value="resolved">Selesai Ditangani</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-medium text-[#2D231C] mb-1">Catatan Teknisi</label>
                            <textarea wire:model="admin_response" rows="3"
                                placeholder="Contoh: Teknisi telah memeriksa AC dan menambahkan freon"
                                class="w-full px-3.5 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] focus:bg-[#FAF6EE] focus:outline-none focus:ring-2 focus:ring-[#A67B5B]/30"></textarea>
                        </div>

                        <div class="pt-3 border-t border-[#2D231C]/8 flex items-center justify-end gap-2">
                            <button type="button" wire:click="$set('showModal', false)"
                                class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-5 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold hover:bg-[#8F6547] transition-colors cursor-pointer">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="space-y-5 pb-24">

    <!-- FORM DATA PROFIL -->
    <div class="bg-[#FAF6EE] rounded-lg border border-[#E2D6C3] overflow-hidden">
        <div class="px-5 py-3 bg-[#F3ECE0] border-b border-[#E2D6C3]">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#8F6547]">Profil & Identitas Penyewa</h3>
        </div>

        <form wire:submit.prevent="saveProfile" class="p-5 space-y-4 text-xs text-[#5C402C]">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-[#5C402C] mb-1.5">
                        Nama Lengkap <span class="text-[#9E4735]">*</span>
                    </label>
                    <input type="text"
                           wire:model="name"
                           placeholder="Nama lengkap"
                           class="w-full px-3 py-2.5 rounded-lg border border-[#DDD0BC] bg-[#F3ECE0]/60 text-[#5C402C] placeholder-[#9C785C] text-xs outline-none focus:ring-2 focus:ring-[#A67B5B]">
                    @error('name')
                        <span class="text-xs text-[#9E4735] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase text-[#5C402C] mb-1.5">
                        Email / Gmail <span class="text-[#9E4735]">*</span>
                    </label>
                    <input type="email"
                           wire:model="email"
                           placeholder="nama@email.com"
                           class="w-full px-3 py-2.5 rounded-lg border border-[#DDD0BC] bg-[#F3ECE0]/60 text-[#5C402C] placeholder-[#9C785C] text-xs outline-none focus:ring-2 focus:ring-[#A67B5B]">
                    @error('email')
                        <span class="text-xs text-[#9E4735] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-[11px] font-bold uppercase text-[#5C402C] mb-1.5">
                        No. Telepon <span class="text-[#9E4735]">*</span>
                    </label>
                    <input type="text"
                           wire:model="phone"
                           placeholder="08xxxxxxxxxx"
                           class="w-full px-3 py-2.5 rounded-lg border border-[#DDD0BC] bg-[#F3ECE0]/60 text-[#5C402C] placeholder-[#9C785C] text-xs outline-none focus:ring-2 focus:ring-[#A67B5B]">
                    @error('phone')
                        <span class="text-xs text-[#9E4735] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase text-[#5C402C] mb-1.5">
                        NIK / No. KTP <span class="text-[#9E4735]">*</span>
                    </label>
                    <input type="text"
                           wire:model="id_card_number"
                           placeholder="16 digit NIK"
                           class="w-full px-3 py-2.5 rounded-lg border border-[#DDD0BC] bg-[#F3ECE0]/60 text-[#5C402C] placeholder-[#9C785C] text-xs outline-none focus:ring-2 focus:ring-[#A67B5B]">
                    @error('id_card_number')
                        <span class="text-xs text-[#9E4735] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase text-[#5C402C] mb-1.5">
                    Foto KTP <span class="text-[#9E4735]">*</span>
                </label>
                <input type="file"
                       wire:model="ktp_photo"
                       accept="image/*"
                       class="w-full px-3 py-2 rounded-lg border border-[#DDD0BC] bg-[#F3ECE0]/60 text-xs text-[#7A563C] file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[#EFE4D4] file:text-[#5C402C] hover:file:bg-[#E2D6C3] cursor-pointer">
                <span wire:loading wire:target="ktp_photo" class="text-xs text-[#A67B5B] mt-1 block">
                    Mengunggah foto KTP...
                </span>
                @error('ktp_photo')
                    <span class="text-xs text-[#9E4735] mt-1 block">{{ $message }}</span>
                @enderror

                @if ($ktp_photo)
                    <div class="mt-2.5 text-xs text-[#8F6547]">
                        Preview:
                        <img src="{{ $ktp_photo->temporaryUrl() }}"
                             alt="Preview Foto KTP"
                             class="mt-1.5 h-24 rounded-lg border border-[#E2D6C3] object-cover">
                    </div>
                @elseif ($existing_ktp_photo)
                    <div class="mt-2.5 text-xs text-[#8F6547]">
                        Foto KTP tersimpan:
                        <img src="{{ str_starts_with($existing_ktp_photo, 'http') ? $existing_ktp_photo : asset(ltrim($existing_ktp_photo, '/')) }}"
                             alt="Foto KTP Tersimpan"
                             class="mt-1.5 h-24 rounded-lg border border-[#E2D6C3] object-cover">
                    </div>
                @endif
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase text-[#5C402C] mb-1.5">
                    Password Baru <span class="font-normal text-[#8F6547] normal-case">(opsional)</span>
                </label>
                <input type="password"
                       wire:model="password"
                       placeholder="Kosongkan jika tidak ingin mengubah password"
                       class="w-full px-3 py-2.5 rounded-lg border border-[#DDD0BC] bg-[#F3ECE0]/60 text-[#5C402C] placeholder-[#9C785C] text-xs outline-none focus:ring-2 focus:ring-[#A67B5B]">
                @error('password')
                    <span class="text-xs text-[#9E4735] mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="pt-4 border-t border-[#E8DEC9] flex items-center justify-between gap-2.5">
                <button type="button"
                        wire:click="$set('showLogoutModal', true)"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#F9E6E2] border border-[#E0B5AC] text-[#9E4735] font-bold text-xs hover:bg-[#F3D5CF] transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>

                <button type="submit"
                        wire:loading.attr="disabled"
                        class="px-5 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-bold text-xs hover:bg-[#8F6547] transition cursor-pointer">
                    <span wire:loading.remove wire:target="saveProfile">Simpan Profil</span>
                    <span wire:loading wire:target="saveProfile">Menyimpan...</span>
                </button>
            </div>
        </form>
    </div>

    <!-- POP-UP KONFIRMASI LOGOUT -->
    @if ($showLogoutModal)
        @teleport('body')
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true">
                <div class="fixed inset-0 bg-[#5C402C]/45 backdrop-blur-xs transition-opacity"
                     wire:click="$set('showLogoutModal', false)"></div>

                <div class="relative z-10 w-full max-w-sm rounded-xl bg-[#FAF6EE] p-5 text-center shadow-2xl space-y-3">
                    <div class="w-11 h-11 rounded-full bg-[#EFE4D4] text-[#5C402C] mx-auto flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </div>

                    <p class="text-sm font-bold text-[#5C402C]">Apakah yakin anda ingin keluar</p>

                    <div class="pt-1 flex items-center justify-center gap-2.5">
                        <button type="button"
                                wire:click="$set('showLogoutModal', false)"
                                class="px-4 py-2 rounded-lg bg-[#F3ECE0] text-[#5C402C] font-bold text-xs hover:bg-[#EFE4D4] transition cursor-pointer">
                            Batal
                        </button>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="px-5 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-bold text-xs hover:bg-[#8F6547] transition cursor-pointer">
                                Ya, Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endteleport
    @endif

    <!-- POP-UP DATA BELUM LENGKAP -->
    @if ($showIncompleteModal)
        @teleport('body')
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true">
                <div class="fixed inset-0 bg-[#5C402C]/45 backdrop-blur-xs transition-opacity"
                     wire:click="$set('showIncompleteModal', false)"></div>

                <div class="relative z-10 w-full max-w-sm rounded-xl bg-[#FAF6EE] p-5 text-center shadow-2xl space-y-3">
                    <div class="w-11 h-11 rounded-full bg-[#EFE4D4] text-[#5C402C] mx-auto flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>

                    <p class="text-sm font-bold text-[#5C402C]">Data belum lengkap, mohon diisi terlebih dahulu</p>

                    <div class="pt-1">
                        <button type="button"
                                wire:click="$set('showIncompleteModal', false)"
                                class="px-5 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-bold text-xs hover:bg-[#8F6547] transition cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        @endteleport
    @endif

</div>
<div class="fixed inset-0 z-40 grid grid-cols-1 lg:grid-cols-2 bg-[#F5EFE6] text-[#2D231C] overflow-y-auto lg:overflow-hidden [scrollbar-width:thin] [scrollbar-color:rgba(166,123,91,0.35)_transparent] [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-[#A67B5B]/35 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-[#A67B5B]/65 [&::-webkit-scrollbar-button]:hidden">

    <!-- KOLOM KIRI: FORM PROFIL (BISA SCROLL SAAT LAYAR PENDEK) -->
    <div class="flex flex-col px-6 sm:px-12 lg:px-16 py-8 pb-28 lg:h-full lg:overflow-y-auto [scrollbar-width:thin] [scrollbar-color:rgba(166,123,91,0.35)_transparent] [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-[#A67B5B]/35 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-[#A67B5B]/65 [&::-webkit-scrollbar-button]:hidden">
        <div class="w-full max-w-md mx-auto my-auto flex flex-col gap-4">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl sm:text-2xl font-semibold tracking-tight text-[#2D231C] leading-tight">Profil Akun</h1>
                    <p class="text-xs text-[#7A6A5C] mt-0.5">Lengkapi data diri dan foto KTP Anda untuk melanjutkan</p>
                </div>

                <button type="button"
                        wire:click="$set('showLogoutModal', true)"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#EFE4D4] hover:bg-[#E2D6C3] text-[#5C402C] text-xs font-semibold transition-colors cursor-pointer shrink-0">
                    <svg class="w-4 h-4 text-[#7A6A5C]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Keluar
                </button>
            </div>

            <x-toast-flash :action-url="route('home') . '#katalog'" action-label="Lihat katalog →" />

            <form wire:submit.prevent="saveProfile" class="flex flex-col gap-3">
                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-medium text-[#2D231C] mb-1">Nama Lengkap *</label>
                    <input id="name"
                           type="text"
                           wire:model="name"
                           placeholder="Nama lengkap"
                           class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-xs sm:text-sm text-[#2D231C] placeholder-[#7A6A5C] focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B] outline-none transition-colors">
                    @error('name')
                        <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-medium text-[#2D231C] mb-1">Email *</label>
                    <input id="email"
                           type="email"
                           wire:model="email"
                           placeholder="nama@gmail.com"
                           class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-xs sm:text-sm text-[#2D231C] placeholder-[#7A6A5C] focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B] outline-none transition-colors">
                    @error('email')
                        <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- No Telepon & NIK -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="phone" class="block text-xs font-medium text-[#2D231C] mb-1">No. Telepon *</label>
                        <input id="phone"
                               type="text"
                               wire:model="phone"
                               placeholder="08xxxxxxxxxx"
                               class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-xs sm:text-sm text-[#2D231C] placeholder-[#7A6A5C] tabular-nums focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B] outline-none transition-colors">
                        @error('phone')
                            <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="id_card_number" class="block text-xs font-medium text-[#2D231C] mb-1">NIK / No. KTP *</label>
                        <input id="id_card_number"
                               type="text"
                               wire:model="id_card_number"
                               placeholder="16 digit NIK"
                               class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-xs sm:text-sm text-[#2D231C] placeholder-[#7A6A5C] tabular-nums focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B] outline-none transition-colors">
                        @error('id_card_number')
                            <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Foto KTP -->
                <div>
                    <label for="ktp_photo" class="block text-xs font-medium text-[#2D231C] mb-1">Foto KTP *</label>
                    <input id="ktp_photo"
                           wire:key="ktp-photo-input-{{ $ktpUploadKey }}"
                           type="file"
                           wire:model="ktp_photo"
                           accept="image/*"
                           class="w-full px-2.5 py-1.5 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-xs text-[#5C402C] file:mr-2.5 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-[#EFE4D4] file:text-[#5C402C] hover:file:bg-[#E2D6C3] outline-none transition-colors cursor-pointer">
                    <span wire:loading wire:target="ktp_photo" class="mt-1 text-xs text-[#8F6547] block">
                        Mengunggah foto KTP...
                    </span>
                    @error('ktp_photo')
                        <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                    @enderror

                    @if ($ktp_photo && method_exists($ktp_photo, 'isPreviewable') && $ktp_photo->isPreviewable())
                        <div class="mt-2.5 space-y-1.5">
                            <span class="text-xs font-medium text-[#7A6A5C] block">Pratinjau foto KTP baru</span>
                            <div class="relative w-full max-w-[260px] rounded-xl overflow-hidden bg-[#EFE4D4] border border-[#E2D6C3]">
                                <img src="{{ $ktp_photo->temporaryUrl() }}"
                                     alt="Preview Foto KTP Baru"
                                     class="aspect-[16/10] w-full object-cover block">
                                <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded-md bg-[#2D231C]/75 text-[#FAF6EE] text-[11px] font-medium">
                                    Belum disimpan
                                </span>
                                <button type="button"
                                        wire:click="clearSelectedKtp"
                                        title="Batalkan pilihan foto"
                                        class="absolute top-2 right-2 w-6 h-6 rounded-lg bg-[#2D231C]/70 text-[#FAF6EE] hover:bg-[#9E4735] flex items-center justify-center transition-colors cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @elseif ($existing_ktp_photo)
                        @php
                            $savedKtpUrl = $this->existingKtpUrl;
                            $savedKtpViewUrl = $this->existingKtpViewUrl;
                        @endphp
                        <div wire:key="saved-ktp-preview-{{ md5($existing_ktp_photo) }}" class="mt-2.5 space-y-1.5">
                            <div class="flex items-center justify-between gap-2 max-w-[260px]">
                                <span class="text-xs font-medium text-[#7A6A5C]">Foto KTP tersimpan</span>
                                <a href="{{ $savedKtpViewUrl }}"
                                   target="_blank"
                                   class="text-xs font-medium text-[#8F6547] hover:text-[#5C402C] underline underline-offset-2 transition-colors">
                                    Lihat penuh
                                </a>
                            </div>
                            <div class="relative w-full max-w-[260px] rounded-xl overflow-hidden bg-[#EFE4D4] border border-[#E2D6C3]">
                                <img src="{{ $savedKtpUrl }}"
                                     alt="Foto KTP Tersimpan"
                                     class="aspect-[16/10] w-full object-cover block">
                                <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded-md bg-[#2D231C]/75 text-[#FAF6EE] text-[11px] font-medium">
                                    Tersimpan
                                </span>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Password Baru -->
                <div>
                    <label for="password" class="block text-xs font-medium text-[#2D231C] mb-1">
                        Password Baru <span class="font-normal text-[#7A6A5C]">(opsional)</span>
                    </label>
                    <input id="password"
                           type="password"
                           wire:model="password"
                           placeholder="Kosongkan jika tetap"
                           class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-xs sm:text-sm text-[#2D231C] placeholder-[#7A6A5C] focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B] outline-none transition-colors">
                    @error('password')
                        <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Simpan -->
                <div class="pt-2">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="w-full py-2.5 px-5 rounded-lg bg-[#A67B5B] hover:bg-[#8F6547] text-[#FAF6EE] text-xs sm:text-sm font-semibold transition-colors cursor-pointer">
                        <span wire:loading.remove wire:target="saveProfile">Simpan Profil</span>
                        <span wire:loading wire:target="saveProfile">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- KOLOM KANAN: FOTO KAMAR KOS -->
    <div class="hidden lg:block relative h-screen overflow-hidden bg-[#2D231C]">
        <img src="/images/kost.png" alt="Kamar Hunian One2Kost" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-[#241B15]/85 via-[#241B15]/25 to-transparent"></div>
        <div class="absolute bottom-24 left-12 right-12 text-[#FAF6EE] max-w-lg space-y-2.5">
            <span class="inline-block px-3.5 py-1 rounded-lg text-xs font-medium bg-[#2D231C]/55 text-[#FAF6EE]">
                Hunian nyaman & tertata
            </span>
            <h2 class="text-2xl font-semibold leading-snug">
                Kamar siap huni dengan fasilitas lengkap dan bersih
            </h2>
            <p class="text-xs sm:text-sm text-[#EFE4D4] leading-relaxed">
                Lengkapi nomor telepon, NIK, dan foto KTP agar pengajuan sewa kamar dapat diproses dengan lancar.
            </p>
        </div>
    </div>

    <!-- POP-UP KONFIRMASI LOGOUT -->
    @if ($showLogoutModal)
        @teleport('body')
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity"
                     wire:click="$set('showLogoutModal', false)"></div>

                <div class="relative z-10 w-full max-w-sm rounded-xl bg-[#FAF6EE] p-6 text-center shadow-[0_12px_32px_rgba(45,35,28,0.16)] space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-[#EFE4D4] text-[#8F6547] mx-auto flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </div>

                    <p class="text-sm font-semibold text-[#2D231C]">Apakah Anda yakin ingin keluar?</p>

                    <div class="pt-1 flex items-center justify-center gap-2.5">
                        <button type="button"
                                wire:click="$set('showLogoutModal', false)"
                                class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                            Batal
                        </button>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="px-5 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer">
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
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4" role="dialog" aria-modal="true">
                <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity"
                     wire:click="$set('showIncompleteModal', false)"></div>

                <div class="relative z-10 w-full max-w-sm rounded-xl bg-[#FAF6EE] p-6 text-center shadow-[0_12px_32px_rgba(45,35,28,0.16)] space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-[#EFE4D4] text-[#8F6547] mx-auto flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>

                    <p class="text-sm font-semibold text-[#2D231C]">Data belum lengkap, mohon diisi terlebih dahulu</p>

                    <div class="pt-1">
                        <button type="button"
                                wire:click="$set('showIncompleteModal', false)"
                                class="px-5 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        @endteleport
    @endif
</div>
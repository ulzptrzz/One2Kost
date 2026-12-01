<div class="fixed inset-0 z-40 grid grid-cols-1 lg:grid-cols-2 bg-[#FAF6EE] text-[#5C402C] overflow-y-auto">

    <!-- KOLOM KIRI: FORM PROFIL (GAYA LOGIN, TANPA KEMBALI KE BERANDA) -->
    <div class="flex flex-col justify-center px-6 sm:px-14 lg:px-20 py-10 pb-28">
        <div class="w-full max-w-md mx-auto flex flex-col gap-4">
            <div class="space-y-1">
                <h1 class="text-2xl font-bold tracking-tight text-[#5C402C]">Profil Akun</h1>
                <p class="text-xs sm:text-sm text-[#8F6547]">Lengkapi data diri dan foto KTP Anda untuk melanjutkan</p>
            </div>

            @if (session()->has('success'))
                <div class="px-3.5 py-2.5 rounded-xl bg-[#EBF2E6] border border-[#C6D8BA] text-[#3F5E30] text-xs font-medium flex items-center justify-between gap-2">
                    <span>{{ session('success') }}</span>
                    <a href="{{ route('home') }}#katalog" class="underline font-semibold shrink-0">Katalog →</a>
                </div>
            @endif

            <form wire:submit.prevent="saveProfile" class="flex flex-col gap-3">
                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-semibold text-[#5C402C] mb-1">Nama Lengkap *</label>
                    <input id="name"
                           type="text"
                           wire:model="name"
                           placeholder="Nama lengkap"
                           class="w-full px-3.5 py-2 rounded-xl border border-[#DDD0BC] bg-[#F3ECE0] text-sm text-[#5C402C] placeholder-[#A88B73] focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/25 focus:border-[#A67B5B] outline-none transition">
                    @error('name')
                        <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-[#5C402C] mb-1">Email *</label>
                    <input id="email"
                           type="email"
                           wire:model="email"
                           placeholder="nama@email.com"
                           class="w-full px-3.5 py-2 rounded-xl border border-[#DDD0BC] bg-[#F3ECE0] text-sm text-[#5C402C] placeholder-[#A88B73] focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/25 focus:border-[#A67B5B] outline-none transition">
                    @error('email')
                        <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- No Telepon & NIK -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="phone" class="block text-xs font-semibold text-[#5C402C] mb-1">No. Telepon *</label>
                        <input id="phone"
                               type="text"
                               wire:model="phone"
                               placeholder="08xxxxxxxxxx"
                               class="w-full px-3.5 py-2 rounded-xl border border-[#DDD0BC] bg-[#F3ECE0] text-sm text-[#5C402C] placeholder-[#A88B73] focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/25 focus:border-[#A67B5B] outline-none transition">
                        @error('phone')
                            <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="id_card_number" class="block text-xs font-semibold text-[#5C402C] mb-1">NIK / No. KTP *</label>
                        <input id="id_card_number"
                               type="text"
                               wire:model="id_card_number"
                               placeholder="16 digit NIK"
                               class="w-full px-3.5 py-2 rounded-xl border border-[#DDD0BC] bg-[#F3ECE0] text-sm text-[#5C402C] placeholder-[#A88B73] focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/25 focus:border-[#A67B5B] outline-none transition">
                        @error('id_card_number')
                            <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Foto KTP -->
                <div>
                    <label for="ktp_photo" class="block text-xs font-semibold text-[#5C402C] mb-1">Foto KTP *</label>
                    <input id="ktp_photo"
                           type="file"
                           wire:model="ktp_photo"
                           accept="image/*"
                           class="w-full px-3 py-1.5 rounded-xl border border-[#DDD0BC] bg-[#F3ECE0] text-xs text-[#5C402C] file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EFE4D4] file:text-[#5C402C] hover:file:bg-[#E2D6C3] focus:bg-[#FAF6EE] outline-none transition cursor-pointer">
                    <span wire:loading wire:target="ktp_photo" class="mt-1 text-xs text-[#8F6547] block">
                        Mengunggah foto KTP...
                    </span>
                    @error('ktp_photo')
                        <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                    @enderror

                    @if ($ktp_photo)
                        <div class="mt-2 flex items-center gap-2.5">
                            <img src="{{ $ktp_photo->temporaryUrl() }}" alt="Preview KTP" class="h-12 w-20 object-cover rounded-lg border border-[#DDD0BC]">
                            <span class="text-xs text-[#8F6547]">Pratinjau foto baru</span>
                        </div>
                    @elseif ($existing_ktp_photo)
                        <div class="mt-2 flex items-center gap-2.5">
                            <img src="{{ str_starts_with($existing_ktp_photo, 'http') ? $existing_ktp_photo : asset(ltrim($existing_ktp_photo, '/')) }}" alt="Foto KTP" class="h-12 w-20 object-cover rounded-lg border border-[#DDD0BC]">
                            <span class="text-xs text-[#8F6547]">Foto KTP tersimpan</span>
                        </div>
                    @endif
                </div>

                <!-- Password Baru -->
                <div>
                    <label for="password" class="block text-xs font-semibold text-[#5C402C] mb-1">
                        Password Baru <span class="font-normal text-[#8F6547]">(opsional)</span>
                    </label>
                    <input id="password"
                           type="password"
                           wire:model="password"
                           placeholder="Kosongkan jika tetap"
                           class="w-full px-3.5 py-2 rounded-xl border border-[#DDD0BC] bg-[#F3ECE0] text-sm text-[#5C402C] placeholder-[#A88B73] focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/25 focus:border-[#A67B5B] outline-none transition">
                    @error('password')
                        <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Simpan & Logout -->
                <div class="pt-1 flex flex-col gap-2.5">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="w-full py-2.5 px-5 rounded-full bg-[#A67B5B] hover:bg-[#8F6547] text-[#FAF6EE] text-sm font-semibold shadow-xs transition cursor-pointer">
                        <span wire:loading.remove wire:target="saveProfile">Simpan Profil</span>
                        <span wire:loading wire:target="saveProfile">Menyimpan...</span>
                    </button>

                    <button type="button"
                            wire:click="$set('showLogoutModal', true)"
                            class="w-full py-2 px-5 rounded-full border border-[#E0B5AC] bg-[#F9E6E2] hover:bg-[#F3D5CF] text-[#9E4735] text-xs font-semibold transition cursor-pointer">
                        Logout
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- KOLOM KANAN: FOTO KAMAR KOS (GAYA LOGIN) -->
    <div class="hidden lg:block relative min-h-screen overflow-hidden bg-[#2D231C]">
        <img src="/images/kost.png" alt="Kamar Hunian One2Kost" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-[#241B15]/85 via-[#241B15]/25 to-transparent"></div>
        <div class="absolute bottom-24 left-12 right-12 text-[#FAF6EE] max-w-lg space-y-2">
            <span class="inline-block px-3.5 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wider bg-[#FAF6EE]/15 backdrop-blur-md">
                HUNIAN NYAMAN & TERTATA
            </span>
            <h2 class="text-2xl font-bold leading-snug">
                Kamar siap huni dengan fasilitas lengkap dan bersih.
            </h2>
            <p class="text-xs sm:text-sm text-[#EAE0D5] leading-relaxed">
                Lengkapi nomor telepon, NIK, dan foto KTP agar pengajuan sewa kamar dapat diproses dengan lancar.
            </p>
        </div>
    </div>

    <!-- POP-UP KONFIRMASI LOGOUT -->
    @if ($showLogoutModal)
        @teleport('body')
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4" role="dialog" aria-modal="true">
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
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4" role="dialog" aria-modal="true">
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

    <x-bottom-nav />
</div>
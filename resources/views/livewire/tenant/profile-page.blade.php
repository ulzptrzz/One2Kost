<div class="min-h-screen grid grid-cols-1 lg:grid-cols-2 bg-[#F5EFE6] text-[#2D231C]">

    <!-- PANEL KIRI: FORM PROFIL -->
    <div class="flex flex-col justify-center px-6 sm:px-12 lg:px-16 py-10 pb-28">
        <div class="w-full max-w-md mx-auto space-y-5">

            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#2D231C]">
                    Profil Akun
                </h1>
                <p class="text-xs sm:text-sm text-[#6E5F53] mt-1">
                    Lengkapi data diri dan foto KTP Anda untuk melanjutkan sewa kamar.
                </p>
            </div>

            @if (session()->has('profile_success'))
                <div class="px-4 py-2.5 rounded-xl bg-[#EBF2E6] border border-[#C6D8BA] text-[#3F5E30] text-xs font-semibold flex items-center justify-between gap-3">
                    <span>{{ session('profile_success') }}</span>
                    <a href="{{ route('home') }}#katalog" class="underline font-bold shrink-0">
                        Ke Katalog →
                    </a>
                </div>
            @endif

            <form wire:submit.prevent="saveProfile" class="space-y-3.5 text-xs">
                <div>
                    <label class="block font-semibold text-[#2D231C] mb-1">
                        Nama Lengkap <span class="text-[#9E4735]">*</span>
                    </label>
                    <input type="text"
                           wire:model="name"
                           placeholder="Nama lengkap"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DDD0BC] bg-[#FAF6EE] text-[#2D231C] placeholder-[#9C785C] outline-none focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B]">
                    @error('name')
                        <span class="text-[11px] text-[#9E4735] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block font-semibold text-[#2D231C] mb-1">
                        Email / Gmail <span class="text-[#9E4735]">*</span>
                    </label>
                    <input type="email"
                           wire:model="email"
                           placeholder="nama@email.com"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DDD0BC] bg-[#FAF6EE] text-[#2D231C] placeholder-[#9C785C] outline-none focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B]">
                    @error('email')
                        <span class="text-[11px] text-[#9E4735] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-[#2D231C] mb-1">
                            No. Telepon <span class="text-[#9E4735]">*</span>
                        </label>
                        <input type="text"
                               wire:model="phone"
                               placeholder="08xxxxxxxxxx"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#DDD0BC] bg-[#FAF6EE] text-[#2D231C] placeholder-[#9C785C] outline-none focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B]">
                        @error('phone')
                            <span class="text-[11px] text-[#9E4735] mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-[#2D231C] mb-1">
                            NIK / No. KTP <span class="text-[#9E4735]">*</span>
                        </label>
                        <input type="text"
                               wire:model="id_card_number"
                               placeholder="16 digit NIK"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#DDD0BC] bg-[#FAF6EE] text-[#2D231C] placeholder-[#9C785C] outline-none focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B]">
                        @error('id_card_number')
                            <span class="text-[11px] text-[#9E4735] mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-[#2D231C] mb-1">
                        Foto KTP <span class="text-[#9E4735]">*</span>
                    </label>
                    <input type="file"
                           wire:model="ktp_photo"
                           accept="image/*"
                           class="w-full px-3 py-2 rounded-xl border border-[#DDD0BC] bg-[#FAF6EE] text-xs text-[#5C402C] file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EFE4D4] file:text-[#5C402C] hover:file:bg-[#E2D6C3] cursor-pointer">
                    <span wire:loading wire:target="ktp_photo" class="text-[11px] text-[#8F6547] mt-1 block">
                        Mengunggah foto KTP...
                    </span>
                    @error('ktp_photo')
                        <span class="text-[11px] text-[#9E4735] mt-1 block">{{ $message }}</span>
                    @enderror

                    @if ($ktp_photo)
                        <div class="mt-2 flex items-center gap-3">
                            <img src="{{ $ktp_photo->temporaryUrl() }}"
                                 alt="Preview Foto KTP"
                                 class="h-16 w-24 object-cover rounded-lg border border-[#DDD0BC]">
                            <span class="text-[11px] text-[#6E5F53]">Pratinjau foto baru</span>
                        </div>
                    @elseif ($existing_ktp_photo)
                        <div class="mt-2 flex items-center gap-3">
                            <img src="{{ str_starts_with($existing_ktp_photo, 'http') ? $existing_ktp_photo : asset(ltrim($existing_ktp_photo, '/')) }}"
                                 alt="Foto KTP Tersimpan"
                                 class="h-16 w-24 object-cover rounded-lg border border-[#DDD0BC]">
                            <span class="text-[11px] text-[#6E5F53]">Foto KTP tersimpan</span>
                        </div>
                    @endif
                </div>

                <div>
                    <label class="block font-semibold text-[#2D231C] mb-1">
                        Password Baru <span class="font-normal text-[#8C7D70]">(opsional)</span>
                    </label>
                    <input type="password"
                           wire:model="password"
                           placeholder="Kosongkan jika tetap"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DDD0BC] bg-[#FAF6EE] text-[#2D231C] placeholder-[#9C785C] outline-none focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B]">
                    @error('password')
                        <span class="text-[11px] text-[#9E4735] mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="pt-1.5">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="w-full py-2.5 px-5 rounded-full bg-[#A67B5B] hover:bg-[#8F6547] text-[#FAF6EE] font-bold text-xs sm:text-sm transition cursor-pointer">
                        <span wire:loading.remove wire:target="saveProfile">Simpan Profil</span>
                        <span wire:loading wire:target="saveProfile">Menyimpan...</span>
                    </button>
                </div>
            </form>

            <!-- TOMBOL LOGOUT RAPI (MEMBUKA POP-UP KONFIRMASI) -->
            <div class="pt-3 border-t border-[#E6DBC9] flex items-center justify-between text-xs">
                <span class="text-[#6E5F53]">Keluar dari akun ini</span>
                <button type="button"
                        wire:click="$set('showLogoutModal', true)"
                        class="px-4 py-1.5 rounded-full border border-[#DDD0BC] bg-[#FAF6EE] hover:bg-[#EFE4D4] text-[#5C402C] font-semibold transition cursor-pointer">
                    Logout
                </button>
            </div>
        </div>
    </div>

    <!-- PANEL KANAN: FOTO KAMAR KOS (SENADA HALAMAN LOGIN) -->
    <div class="hidden lg:block relative min-h-screen overflow-hidden bg-[#2D231C]">
        <img src="/images/kost.png" alt="Kamar Hunian One2Kost" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-[#241B15]/85 via-[#241B15]/25 to-transparent"></div>
        <div class="relative z-10 h-full flex flex-col justify-end p-12 pb-28 text-[#FAF6EE] max-w-lg space-y-2.5">
            <span class="inline-block w-fit px-3.5 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wider bg-[#FAF6EE]/15 backdrop-blur-md">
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
                <div class="fixed inset-0 bg-[#2D231C]/50 backdrop-blur-xs"
                     wire:click="$set('showLogoutModal', false)"></div>

                <div class="relative z-10 w-full max-w-sm rounded-2xl bg-[#FAF6EE] border border-[#E2D6C3] p-6 text-center shadow-2xl space-y-4">
                    <div class="w-12 h-12 mx-auto rounded-full bg-[#EFE4D4] flex items-center justify-center text-[#A67B5B]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </div>

                    <div class="space-y-1">
                        <h3 class="text-base font-extrabold text-[#5C402C]">
                            Apakah yakin anda ingin keluar
                        </h3>
                        <p class="text-xs text-[#7A563C]">
                            Sesi akun Anda saat ini akan diakhiri.
                        </p>
                    </div>

                    <div class="pt-1 flex items-center gap-2.5">
                        <button type="button"
                                wire:click="$set('showLogoutModal', false)"
                                class="flex-1 py-2.5 px-4 rounded-xl border border-[#DDD0BC] bg-[#F3ECE0] hover:bg-[#EFE4D4] text-[#5C402C] text-xs font-bold transition cursor-pointer">
                            Batal
                        </button>

                        <form method="POST" action="{{ route('logout') }}" class="flex-1">
                            @csrf
                            <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-xl bg-[#A67B5B] hover:bg-[#8F6547] text-[#FAF6EE] text-xs font-bold transition cursor-pointer">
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
                <div class="fixed inset-0 bg-[#2D231C]/50 backdrop-blur-xs"
                     wire:click="$set('showIncompleteModal', false)"></div>

                <div class="relative z-10 w-full max-w-sm rounded-2xl bg-[#FAF6EE] border border-[#E2D6C3] p-6 text-center shadow-2xl space-y-4">
                    <div class="w-12 h-12 mx-auto rounded-full bg-[#EFE4D4] flex items-center justify-center text-[#A67B5B]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 9v2m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.65 18h16.7a1 1 0 00.86-1.5l-7.5-13a1 1 0 00-1.72 0z" />
                        </svg>
                    </div>

                    <div class="space-y-1">
                        <h3 class="text-base font-extrabold text-[#5C402C]">
                            Data Belum Lengkap
                        </h3>
                        <p class="text-xs text-[#7A563C]">
                            Data belum lengkap, mohon diisi terlebih dahulu
                        </p>
                    </div>

                    <div class="pt-1">
                        <button type="button"
                                wire:click="$set('showIncompleteModal', false)"
                                class="w-full py-2.5 px-4 rounded-xl bg-[#A67B5B] hover:bg-[#8F6547] text-[#FAF6EE] text-xs font-bold transition cursor-pointer">
                            Isi Sekarang
                        </button>
                    </div>
                </div>
            </div>
        @endteleport
    @endif

    <x-bottom-nav />
</div>
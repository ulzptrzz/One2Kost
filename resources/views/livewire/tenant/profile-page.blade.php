<x-layouts::auth :title="__('Profil Akun')">
    <div class="flex flex-col gap-5">
        <div class="space-y-1">
            <h1 class="text-2xl font-bold tracking-tight text-[#5C402C]">Profil Akun</h1>
            <p class="text-xs sm:text-sm text-[#8F6547]">Lengkapi data diri dan foto KTP Anda untuk melanjutkan</p>
        </div>

        @if (session()->has('profile_success'))
            <div class="px-3.5 py-2.5 rounded-xl bg-[#EBF2E6] border border-[#C6D8BA] text-[#3F5E30] text-xs font-medium flex items-center justify-between gap-2">
                <span>{{ session('profile_success') }}</span>
                <a href="{{ route('home') }}#katalog" class="underline font-semibold shrink-0">Katalog →</a>
            </div>
        @endif

        <form wire:submit.prevent="saveProfile" class="flex flex-col gap-3.5">
            <!-- Nama Lengkap -->
            <div>
                <label for="name" class="block text-xs font-semibold text-[#5C402C] mb-1">Nama Lengkap *</label>
                <input id="name"
                       type="text"
                       wire:model="name"
                       placeholder="Nama lengkap"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#DDD0BC] bg-[#F3ECE0] text-sm text-[#5C402C] placeholder-[#A88B73] focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/25 focus:border-[#A67B5B] outline-none transition">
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
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#DDD0BC] bg-[#F3ECE0] text-sm text-[#5C402C] placeholder-[#A88B73] focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/25 focus:border-[#A67B5B] outline-none transition">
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
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DDD0BC] bg-[#F3ECE0] text-sm text-[#5C402C] placeholder-[#A88B73] focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/25 focus:border-[#A67B5B] outline-none transition">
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
                           class="w-full px-3.5 py-2.5 rounded-xl border border-[#DDD0BC] bg-[#F3ECE0] text-sm text-[#5C402C] placeholder-[#A88B73] focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/25 focus:border-[#A67B5B] outline-none transition">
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
                       class="w-full px-3 py-2 rounded-xl border border-[#DDD0BC] bg-[#F3ECE0] text-xs text-[#5C402C] file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EFE4D4] file:text-[#5C402C] hover:file:bg-[#E2D6C3] focus:bg-[#FAF6EE] outline-none transition cursor-pointer">
                <span wire:loading wire:target="ktp_photo" class="mt-1 text-xs text-[#8F6547] block">
                    Mengunggah foto KTP...
                </span>
                @error('ktp_photo')
                    <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                @enderror

                @if ($ktp_photo)
                    <div class="mt-2 flex items-center gap-2.5">
                        <img src="{{ $ktp_photo->temporaryUrl() }}" alt="Preview KTP" class="h-14 w-24 object-cover rounded-lg border border-[#DDD0BC]">
                        <span class="text-xs text-[#8F6547]">Pratinjau foto baru</span>
                    </div>
                @elseif ($existing_ktp_photo)
                    <div class="mt-2 flex items-center gap-2.5">
                        <img src="{{ str_starts_with($existing_ktp_photo, 'http') ? $existing_ktp_photo : asset(ltrim($existing_ktp_photo, '/')) }}" alt="Foto KTP" class="h-14 w-24 object-cover rounded-lg border border-[#DDD0BC]">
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
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#DDD0BC] bg-[#F3ECE0] text-sm text-[#5C402C] placeholder-[#A88B73] focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/25 focus:border-[#A67B5B] outline-none transition">
                @error('password')
                    <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-1">
                <button type="submit"
                        wire:loading.attr="disabled"
                        class="w-full py-2.5 px-5 rounded-full bg-[#A67B5B] hover:bg-[#8F6547] text-[#FAF6EE] text-sm font-semibold shadow-xs transition cursor-pointer">
                    <span wire:loading.remove wire:target="saveProfile">Simpan Profil</span>
                    <span wire:loading wire:target="saveProfile">Menyimpan...</span>
                </button>
            </div>
        </form>

        <!-- Logout -->
        <div class="pt-2 border-t border-[#E6DBC9] flex items-center justify-between text-xs sm:text-sm text-[#8F6547]">
            <span>Keluar dari akun ini?</span>
            <button type="button"
                    wire:click="$set('showLogoutModal', true)"
                    class="text-[#5C402C] hover:text-[#9E4735] font-semibold underline-offset-2 hover:underline transition cursor-pointer">
                Logout
            </button>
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
</x-layouts::auth>
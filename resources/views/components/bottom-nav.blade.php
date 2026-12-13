@php
    $isAdmin = auth()->check() && auth()->user()->role === 'admin';
    $isGuest = ! auth()->check();
@endphp

<nav aria-label="Navigasi Utama One2Kost"
     x-data="{
         activeTab: '{{ request()->routeIs('home') ? 'home' : (request()->routeIs('tenant.history') || request()->routeIs('tenant.payments') || request()->routeIs('tenant.dashboard') ? 'history' : (request()->routeIs('tenant.damages') ? 'damage' : (request()->routeIs('tenant.guests') ? 'visitor' : (request()->routeIs('tenant.profile') ? 'profile' : '')))) }}',
         showAdminBlockedModal: false,
         showGuestLoginModal: false,
         blockedFeatureName: '',
         init() {
             if (this.activeTab === 'home' && window.location.hash === '#katalog') {
                 this.activeTab = 'kamar';
             }
             window.addEventListener('hashchange', () => {
                 if (window.location.hash === '#katalog') {
                     this.activeTab = 'kamar';
                 } else if (this.activeTab === 'kamar' && !window.location.hash) {
                     this.activeTab = 'home';
                 }
             });
         },
         goHome(e) {
             if ({{ request()->routeIs('home') ? 'true' : 'false' }}) {
                 e.preventDefault();
                 this.activeTab = 'home';
                 history.replaceState(null, '', '{{ route('home') }}');
                 document.getElementById('main-scroll')?.scrollTo({ top: 0, behavior: 'smooth' });
             }
         },
         goKamar(e) {
             if ({{ request()->routeIs('home') ? 'true' : 'false' }}) {
                 e.preventDefault();
                 this.activeTab = 'kamar';
                 history.replaceState(null, '', '#katalog');
                 document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
             }
         },
         handleTenantMenu(e, featureLabel) {
             @if ($isAdmin)
                 e.preventDefault();
                 this.blockedFeatureName = featureLabel;
                 this.showAdminBlockedModal = true;
             @elseif ($isGuest)
                 e.preventDefault();
                 this.blockedFeatureName = featureLabel;
                 this.showGuestLoginModal = true;
             @endif
         }
     }"
     class="fixed bottom-0 inset-x-0 w-full z-50 bg-[#FAF6EE] px-1.5 py-1.5 shadow-[0_-2px_12px_rgba(45,35,28,0.06)]
            sm:bottom-4 sm:inset-x-auto sm:left-1/2 sm:-translate-x-1/2 sm:w-auto sm:max-w-md sm:rounded-xl sm:px-2 sm:py-1.5 sm:shadow-[0_8px_24px_rgba(45,35,28,0.1)]">
    <div class="max-w-sm mx-auto grid grid-cols-6 gap-0.5 sm:gap-1 items-center justify-items-center">

        <!-- Beranda -->
        <a href="{{ route('home') }}"
           @click="goHome($event)"
           :class="activeTab === 'home' ? 'bg-[#EFE2D0] text-[#5C402C]' : 'text-[#7A6A5C] hover:bg-[#EFE2D0]/70 hover:text-[#5C402C]'"
           class="group flex flex-col items-center justify-center w-full sm:w-14 h-12 rounded-lg transition-colors duration-150">
            <svg class="w-6 h-6 shrink-0"
                 fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="text-[11px] font-semibold mt-0.5 leading-none"
                  x-show="activeTab === 'home'"
                  x-cloak>
                Home
            </span>
        </a>

        <!-- Daftar Kamar -->
        <a href="{{ route('home') }}#katalog"
           @click="goKamar($event)"
           :class="activeTab === 'kamar' ? 'bg-[#EFE2D0] text-[#5C402C]' : 'text-[#7A6A5C] hover:bg-[#EFE2D0]/70 hover:text-[#5C402C]'"
           class="group flex flex-col items-center justify-center w-full sm:w-14 h-12 rounded-lg transition-colors duration-150">
            <svg class="w-6 h-6 shrink-0"
                 fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <span class="text-[11px] font-semibold mt-0.5 leading-none"
                  x-show="activeTab === 'kamar'"
                  x-cloak>
                Kamar
            </span>
        </a>

        <!-- Laporan Pembayaran -->
        <a href="{{ auth()->check() ? route('tenant.history') : route('login') }}"
           @click="handleTenantMenu($event, 'Pembayaran & Riwayat Sewa')"
           :class="activeTab === 'history' ? 'bg-[#EFE2D0] text-[#5C402C]' : 'text-[#7A6A5C] hover:bg-[#EFE2D0]/70 hover:text-[#5C402C]'"
           class="group flex flex-col items-center justify-center w-full sm:w-14 h-12 rounded-lg transition-colors duration-150">
            <svg class="w-6 h-6 shrink-0"
                 fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span class="text-[11px] font-semibold mt-0.5 leading-none"
                  x-show="activeTab === 'history'"
                  x-cloak>
                Riwayat
            </span>
        </a>

        <!-- Kerusakan Kamar -->
        <a href="{{ auth()->check() ? route('tenant.damages') : route('login') }}"
           @click="handleTenantMenu($event, 'Laporan Kerusakan Fasilitas')"
           :class="activeTab === 'damage' ? 'bg-[#EFE2D0] text-[#5C402C]' : 'text-[#7A6A5C] hover:bg-[#EFE2D0]/70 hover:text-[#5C402C]'"
           class="group flex flex-col items-center justify-center w-full sm:w-14 h-12 rounded-lg transition-colors duration-150">
            <svg class="w-6 h-6 shrink-0"
                 fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="text-[11px] font-semibold mt-0.5 leading-none"
                  x-show="activeTab === 'damage'"
                  x-cloak>
                Kendala
            </span>
        </a>

        <!-- Pengunjung Kamar -->
        <a href="{{ auth()->check() ? route('tenant.guests') : route('login') }}"
           @click="handleTenantMenu($event, 'Laporan Kunjungan Tamu')"
           :class="activeTab === 'visitor' ? 'bg-[#EFE2D0] text-[#5C402C]' : 'text-[#7A6A5C] hover:bg-[#EFE2D0]/70 hover:text-[#5C402C]'"
           class="group flex flex-col items-center justify-center w-full sm:w-14 h-12 rounded-lg transition-colors duration-150">
            <svg class="w-6 h-6 shrink-0"
                 fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span class="text-[11px] font-semibold mt-0.5 leading-none"
                  x-show="activeTab === 'visitor'"
                  x-cloak>
                Tamu
            </span>
        </a>

        <!-- 6. Halaman login / Profil Penyewa -->
        @auth
            <a href="{{ route('tenant.profile') }}"
               :class="activeTab === 'profile' ? 'bg-[#EFE2D0] text-[#5C402C]' : 'text-[#7A6A5C] hover:bg-[#EFE2D0]/70 hover:text-[#5C402C]'"
               class="group flex flex-col items-center justify-center w-full sm:w-14 h-12 rounded-lg transition-colors duration-150">
                <svg class="w-6 h-6 shrink-0"
                     fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="text-[11px] font-semibold mt-0.5 leading-none"
                      x-show="activeTab === 'profile'"
                      x-cloak>
                    Profil
                </span>
            </a>
        @else
            <a href="{{ route('login') }}"
               class="group flex flex-col items-center justify-center w-full sm:w-14 h-12 rounded-lg transition-colors duration-150 text-[#7A6A5C] hover:bg-[#EFE2D0]/70 hover:text-[#5C402C]">
                <svg class="w-6 h-6 shrink-0"
                     fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </a>
        @endauth

    </div>

    <!-- POP-UP AKSES DITOLAK UNTUK ADMIN -->
    @if ($isAdmin)
        <template x-teleport="body">
            <div x-show="showAdminBlockedModal"
                 x-cloak
                 class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
                 role="dialog"
                 aria-modal="true">
                <div class="fixed inset-0 bg-[#2D231C]/50"
                     @click="showAdminBlockedModal = false"></div>

                <div class="relative z-10 w-full max-w-sm rounded-2xl bg-[#FAF6EE] p-6 text-center shadow-[0_12px_32px_rgba(45,35,28,0.16)] space-y-4">
                    <!-- Icon Silang Cokelat Muda di Tengah -->
                    <div class="w-12 h-12 mx-auto rounded-xl bg-[#EFE4D4] flex items-center justify-center text-[#A67B5B]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>

                    <div class="space-y-1.5">
                        <h3 class="text-base font-semibold text-[#2D231C]">
                            Anda Tidak Bisa Mengakses Ini
                        </h3>
                        <p class="text-xs text-[#5C402C] leading-relaxed">
                            Menu <span class="font-semibold text-[#2D231C]" x-text="blockedFeatureName"></span> hanya tersedia untuk akun penyewa.
                        </p>
                    </div>

                    <div class="pt-1">
                        <button type="button"
                                @click="showAdminBlockedModal = false"
                                class="w-full py-2.5 px-4 rounded-lg bg-[#A67B5B] hover:bg-[#8F6547] text-[#FAF6EE] text-xs font-semibold transition-colors cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </template>
    @endif

    <!-- POP-UP LOGIN UNTUK PENGUNJUNG (GUEST) -->
    @if ($isGuest)
        <template x-teleport="body">
            <div x-show="showGuestLoginModal"
                 x-cloak
                 @keydown.escape.window="showGuestLoginModal = false"
                 class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="guest-login-modal-title">
                <div class="fixed inset-0 bg-[#2D231C]/50"
                     @click="showGuestLoginModal = false"></div>

                <div class="relative z-10 w-full max-w-sm rounded-2xl bg-[#FAF6EE] p-6 text-center shadow-[0_12px_32px_rgba(45,35,28,0.16)] space-y-4">
                    <button type="button"
                            @click="showGuestLoginModal = false"
                            aria-label="Tutup"
                            class="absolute top-3.5 right-3.5 w-7 h-7 rounded-lg text-[#7A6A5C] hover:text-[#2D231C] hover:bg-[#EFE4D4] flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <!-- Ikon Gembok Cokelat Muda di Tengah -->
                    <div class="w-12 h-12 mx-auto rounded-xl bg-[#EFE4D4] flex items-center justify-center text-[#A67B5B]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>

                    <div class="space-y-1.5">
                        <h3 id="guest-login-modal-title" class="text-base font-semibold text-[#2D231C]">
                            Silakan Login Terlebih Dahulu
                        </h3>
                        <p class="text-xs text-[#5C402C] leading-relaxed">
                            Login dulu untuk membuka menu <span class="font-semibold text-[#2D231C]" x-text="blockedFeatureName"></span>.
                        </p>
                    </div>

                    <div class="pt-1">
                        <a href="{{ route('login') }}"
                           class="block w-full py-2.5 px-4 rounded-lg bg-[#A67B5B] hover:bg-[#8F6547] text-[#FAF6EE] text-xs font-semibold transition-colors cursor-pointer">
                            Login
                        </a>
                    </div>
                </div>
            </div>
        </template>
    @endif
</nav>
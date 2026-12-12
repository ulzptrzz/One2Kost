<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-[#F5EFE6] h-full overflow-hidden">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'One2Kost' }}</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body
    class="h-screen overflow-hidden flex flex-col bg-[#F5EFE6] text-[#2D231C] antialiased selection:bg-[#A67B5B] selection:text-white">

    <!-- Header Diam di Atas -->
    <header class="shrink-0 z-40 w-full bg-[#FAF6EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 sm:h-16 flex items-center justify-between gap-4 sm:gap-6">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 shrink-0">
                <span class="text-base sm:text-xl font-semibold tracking-tight text-[#2D231C] leading-none">
                    One<span class="text-[#A67B5B]">2Kost</span>
                </span>
            </a>

            <!-- Search Bar di Kanan -->
            <div class="flex items-center justify-end flex-1 min-w-0 max-w-xs sm:max-w-sm">
                <!-- Search Bar -->
                <div x-data="{ keyword: '' }" class="relative w-full min-w-0">
                    <span class="absolute inset-y-0 left-3 flex items-center text-[#7A6A5C] pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input type="text"
                           x-model="keyword"
                           @input.debounce.300ms="
                               window.dispatchEvent(new CustomEvent('update-room-search', { detail: keyword }));
                               const container = document.getElementById('main-scroll');
                               if (keyword.length > 0 && container && container.scrollTop < 300) {
                                   document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                               }
                           "
                           placeholder="Cari kamar"
                           class="w-full pl-9 pr-8 py-2 rounded-lg bg-[#EFE4D4]/75 text-xs sm:text-sm text-[#2D231C] placeholder-[#7A6A5C] focus:bg-[#F5EFE6] focus:ring-2 focus:ring-[#A67B5B]/30 outline-none transition-colors">
                    <button type="button"
                            x-show="keyword.length > 0"
                            x-cloak
                            @click="keyword = ''; window.dispatchEvent(new CustomEvent('update-room-search', { detail: '' }))"
                            aria-label="Hapus pencarian"
                            class="absolute inset-y-0 right-2.5 flex items-center text-[#7A6A5C] hover:text-[#2D231C] cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Area Scroll Mulai Tepat di Bawah Header -->
    <div id="main-scroll"
         x-data="{ showScrollTop: false }"
         @scroll="showScrollTop = ($el.scrollTop > 350)"
         class="flex-1 overflow-y-auto scroll-smooth flex flex-col
                [&::-webkit-scrollbar]:w-2
                [&::-webkit-scrollbar-track]:bg-[#F3ECE0]
                [&::-webkit-scrollbar-thumb]:bg-[#C9B49A]
                [&::-webkit-scrollbar-thumb]:rounded-full
                [&::-webkit-scrollbar-thumb]:border-2
                [&::-webkit-scrollbar-thumb]:border-[#F3ECE0]
                hover:[&::-webkit-scrollbar-thumb]:bg-[#A67B5B]">

        <!-- Page Body -->
        <main class="flex-grow">
            {{ $slot }}
        </main>

       <!-- Footer -->
        <footer id="kontak" class="bg-[#EDE3D4] text-[#5C402C] mt-10 pt-10 pb-32 sm:pb-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="flex flex-col md:flex-row justify-between gap-8 md:gap-10">
                    <!-- Kiri: Brand & Deskripsi -->
                    <div class="space-y-2.5 max-w-sm">
                        <div class="flex items-center gap-2.5">
                            <span class="text-xl font-semibold text-[#2D231C] tracking-tight">One<span class="text-[#A67B5B]">2Kost</span></span>
                        </div>
                        <p class="text-xs text-[#5C402C] leading-relaxed">
                            Platform penyewaan kost dengan cek jadwal kamar langsung, opsi DP 50%, dan pengelolaan tagihan bulanan yang rapi.
                        </p>
                    </div>

                    <!-- Kanan: Tipe Kamar & Kontak + Maps -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 sm:gap-10 lg:gap-14 w-full md:w-auto md:flex-1 md:max-w-2xl">
                        <div>
                            <h4 class="text-xs font-semibold text-[#2D231C] mb-3">Tipe Kamar Favorit</h4>
                            <ul class="space-y-2 text-xs">
                                <li><span class="text-[#2D231C] font-medium">Standard Room</span> — <span class="tabular-nums">Mulai Rp 1,4 jt / bln</span></li>
                                <li><span class="text-[#2D231C] font-medium">Deluxe Room</span> — <span class="tabular-nums">Mulai Rp 1,8 jt / bln</span></li>
                                <li><span class="text-[#2D231C] font-medium">VIP Room</span> — <span class="tabular-nums">Mulai Rp 2,5 jt / bln</span></li>
                            </ul>
                        </div>

                        <div class="space-y-3">
                            <h4 class="text-xs font-semibold text-[#2D231C]">Kontak & Lokasi</h4>
                            <ul class="space-y-2 text-xs text-[#5C402C]">
                                <li class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-[#A67B5B] shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    <span class="tabular-nums">WhatsApp: 0812-3456-7890</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-[#A67B5B] shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <span>Email: pengelola@one2kost.com</span>
                                </li>
                            </ul>

                            <div class="pt-1 overflow-hidden rounded-xl">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.2860978271433!2d106.99812997402505!3d-6.225958660972802!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698c71cf814d97%3A0xd22a5d56809f070a!2sSummarecon%20Mall%20Bekasi!5e0!3m2!1sen!2sid!4v1796997379793!5m2!1sen!2sid"
                                    class="w-full h-40 sm:h-44 block"
                                    style="border:0;"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="strict-origin-when-cross-origin"></iframe>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-2 text-center text-xs text-[#7A6A5C] flex flex-col sm:flex-row justify-between items-center gap-1.5 sm:gap-2">
                    <p>&copy; {{ date('Y') }} One2Kost</p>
                    <p>Sistem Pengelolaan Hunian Kost</p>
                </div>
            </div>
        </footer>

        <!-- TOMBOL SCROLL KE ATAS -->
        <div class="fixed bottom-20 sm:bottom-4 right-4 sm:right-6 z-40">
            <button x-show="showScrollTop"
                    x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-2 scale-90"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 translate-y-2 scale-90"
                    @click="document.getElementById('main-scroll').scrollTo({ top: 0, behavior: 'smooth' })"
                    aria-label="Kembali ke atas"
                    class="w-10 h-10 rounded-lg bg-[#FAF6EE] text-[#5C402C] hover:bg-[#A67B5B] hover:text-[#FAF6EE] shadow-[0_2px_8px_rgba(45,35,28,0.1)] flex items-center justify-center transition-colors duration-150 cursor-pointer">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                </svg>
            </button>
        </div>
    </div>

    <x-bottom-nav />

    @livewireScripts
</body>

</html>
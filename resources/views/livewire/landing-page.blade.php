@php
    $hasExistingBooking = auth()->check() && \App\Models\Booking::where('user_id', auth()->id())
        ->whereNotIn('status', ['cancelled', 'rejected', 'completed', 'expired'])
        ->exists();
@endphp

<div class="bg-[#F5EFE6] text-[#2D231C] space-y-14 sm:space-y-20 pb-24 sm:pb-16" x-data="{ showAlreadyBookedAlert: false }">
    <x-toast-flash />

    <!-- POP-UP PERINGATAN JIKA SUDAH MEMILIKI SEWA / PENGAJUAN AKTIF -->
    @teleport('body')
        <div x-show="showAlreadyBookedAlert" x-cloak
             class="fixed inset-0 z-[9999] flex items-center justify-center p-4" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity"
                 @click="showAlreadyBookedAlert = false"></div>
            <div class="relative z-10 w-full max-w-sm rounded-2xl bg-[#FAF6EE] p-5 text-center shadow-[0_12px_32px_rgba(45,35,28,0.16)] space-y-3">
                <div class="w-11 h-11 rounded-xl bg-[#EFE4D4] text-[#7A563C] mx-auto flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <p class="text-sm font-semibold text-[#2D231C]">Anda Sudah Memiliki Sewa / Pengajuan Aktif</p>
                <p class="text-xs text-[#5C402C] leading-relaxed">
                    Setiap penyewa hanya dapat menyewa 1 kamar. Selesaikan atau batalkan pengajuan/sewa yang sedang berjalan terlebih dahulu.
                </p>
                <div class="pt-1 flex items-center justify-center gap-2">
                    <a href="{{ route('tenant.payments') }}"
                        class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E4D5C0] transition-colors">
                        Cek Riwayat Sewa
                    </a>
                    <button type="button" @click="showAlreadyBookedAlert = false"
                        class="px-4 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endteleport

    <!-- HERO SECTION -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 sm:pt-6" x-data="{
        currentSlide: 0,
        totalSlides: {{ count($sliders) > 0 ? count($sliders) : 1 }},
        pointerStartX: null,
        isDragging: false,
        autoplayTimer: null,
        startAutoplay() {
            this.stopAutoplay();
            if (this.totalSlides > 1) {
                this.autoplayTimer = setInterval(() => {
                    this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                }, 6500);
            }
        },
        stopAutoplay() {
            if (this.autoplayTimer) {
                clearInterval(this.autoplayTimer);
                this.autoplayTimer = null;
            }
        },
        nextSlide() {
            if (this.totalSlides > 1) {
                this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
            }
        },
        prevSlide() {
            if (this.totalSlides > 1) {
                this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
            }
        },
        onPointerDown(e) {
            if (this.totalSlides <= 1) return;
            this.pointerStartX = e.clientX;
            this.isDragging = true;
            this.stopAutoplay();
        },
        onPointerUp(e) {
            if (!this.isDragging || this.pointerStartX === null) return;
            const deltaX = this.pointerStartX - e.clientX;
            if (Math.abs(deltaX) > 40) {
                deltaX > 0 ? this.nextSlide() : this.prevSlide();
            }
            this.pointerStartX = null;
            this.isDragging = false;
            this.startAutoplay();
        },
        onPointerCancel() {
            this.pointerStartX = null;
            this.isDragging = false;
            this.startAutoplay();
        }
    }" x-init="startAutoplay()">

        <div @pointerdown="onPointerDown($event)" @pointerup="onPointerUp($event)"
            @pointercancel="onPointerCancel()"
            :class="totalSlides > 1 ? (isDragging ? 'cursor-grabbing select-none' : 'cursor-grab select-none') : ''"
            class="relative rounded-xl sm:rounded-2xl overflow-hidden min-h-[340px] sm:min-h-[460px] lg:min-h-[520px] flex items-end touch-pan-y">
            @forelse($sliders as $index => $slider)
                <div x-show="currentSlide === {{ $index }}" x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="w-full h-full">

                    <img src="{{ $slider->image_url }}" alt="{{ $slider->title ?? 'Foto Area Kost' }}"
                        draggable="false" class="absolute inset-0 w-full h-full object-cover pointer-events-none">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#241B15]/90 via-[#241B15]/40 to-transparent">
                    </div>

                    <div class="relative z-20 px-5 sm:px-10 lg:px-14 pt-16 sm:pt-28 pb-12 sm:pb-16 max-w-2xl space-y-2.5 sm:space-y-3.5">
                        @php
                            $heroTitle = trim((string) $slider->title);
                            $heroTitle = $heroTitle !== '' ? rtrim($heroTitle, '.') : 'Cek Kamar Kosong dan Atur Jadwal Masuk dari Sini';
                        @endphp

                        <h1 class="text-2xl sm:text-4xl lg:text-[42px] font-semibold tracking-tight text-[#FAF6EE] leading-[1.18]">
                            {{ $heroTitle }}
                        </h1>

                        <p class="text-xs sm:text-base text-[#EAE0D5] leading-relaxed max-w-xl">
                            {{ $slider->subtitle ?: 'Lihat jadwal ketersediaan setiap unit secara langsung, pilih durasi sewa 1–24 bulan, dan atur pembayaran DP 50% atau lunas tanpa perlu bolak-balik chat.' }}
                        </p>

                        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 pt-1.5 sm:pt-2">
                            <a href="{{ $slider->button_link ?: '#katalog' }}"
                                class="inline-flex items-center gap-2 px-4 py-2 sm:px-5 sm:py-2.5 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs sm:text-sm hover:bg-[#8F6547] transition-colors">
                                <span>{{ $slider->button_text ?: 'Pilih Kamar' }}</span>
                                <span aria-hidden="true">→</span>
                            </a>
                            <a href="#alur-sewa"
                                class="inline-flex items-center px-4 py-2 sm:px-5 sm:py-2.5 rounded-lg bg-[#FAF6EE]/15 text-[#FAF6EE] font-medium text-xs sm:text-sm hover:bg-[#FAF6EE]/25 transition-colors">
                                Cara Booking
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="relative z-20 px-5 sm:px-10 lg:px-14 pt-16 sm:pt-24 pb-12 sm:pb-16 max-w-2xl space-y-2.5 sm:space-y-3.5">
                    <h1 class="text-2xl sm:text-4xl font-semibold tracking-tight text-[#FAF6EE] leading-[1.18]">
                        Cek Kamar Kosong dan Atur Jadwal Masuk dari Sini
                    </h1>
                    <p class="text-xs sm:text-base text-[#EAE0D5] leading-relaxed max-w-xl">
                        Lihat jadwal ketersediaan setiap unit secara langsung, pilih durasi sewa 1–24 bulan, dan kelola pembayaran lunas atau DP 50% dalam satu tempat.
                    </p>
                    <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 pt-1.5 sm:pt-2">
                        <a href="#katalog"
                            class="inline-flex items-center gap-2 px-4 py-2 sm:px-5 sm:py-2.5 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs sm:text-sm hover:bg-[#8F6547] transition-colors">
                            <span>Pilih Kamar</span>
                            <span aria-hidden="true">→</span>
                        </a>
                        <a href="#alur-sewa"
                            class="inline-flex items-center px-4 py-2 sm:px-5 sm:py-2.5 rounded-lg bg-[#FAF6EE]/15 text-[#FAF6EE] font-medium text-xs sm:text-sm hover:bg-[#FAF6EE]/25 transition-colors">
                            Cara Booking
                        </a>
                    </div>
                </div>
            @endforelse

            @if (count($sliders) > 1)
                <div class="absolute bottom-4 right-5 sm:bottom-6 sm:right-12 z-30 flex items-center gap-1.5 sm:gap-2"
                    @pointerdown.stop>
                    @foreach ($sliders as $index => $slider)
                        <button type="button" @click="currentSlide = {{ $index }}; startAutoplay()"
                            :class="currentSlide === {{ $index }} ? 'w-5 sm:w-6 bg-[#C29A78]' :
                                'w-1.5 sm:w-2 bg-[#DFD2BE]/60 hover:bg-[#DFD2BE]'"
                            class="h-1.5 rounded-full transition-[width,background-color] duration-300 cursor-pointer"></button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

   <!-- KATALOG KAMAR -->
    <section id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6 sm:mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-semibold text-[#2D231C] tracking-tight">Daftar Kamar</h2>
                <p class="text-sm text-[#5C402C] mt-1">Pilih kamar untuk melihat detail fasilitas atau mengecek tanggal
                    masuk yang tersedia</p>
            </div>
        </div>

        @if (count($rooms) === 0)
            <div class="text-center py-16 bg-[#FAF6EE] rounded-2xl">
                <p class="text-base font-semibold text-[#2D231C]">Tidak ada kamar yang cocok dengan filter ini.</p>
                <p class="text-sm text-[#5C402C] mt-1">Coba ubah pilihan tipe atau rentang harga di atas.</p>
            </div>
        @else
            <div wire:key="room-grid-{{ md5($rooms->pluck('id')->join('-')) }}" x-data="{
                activeRoom: 0,
                totalRooms: {{ count($rooms) }},
                syncActiveFromScroll() {
                    const el = this.$refs.roomScroller;
                    if (!el || !el.clientWidth || this.totalRooms <= 1) return;
                    this.activeRoom = Math.min(
                        this.totalRooms - 1,
                        Math.max(0, Math.round(el.scrollLeft / el.clientWidth))
                    );
                },
                goToRoom(index) {
                    if (this.totalRooms <= 0) return;
                    const clamped = ((index % this.totalRooms) + this.totalRooms) % this.totalRooms;
                    const el = this.$refs.roomScroller;
                    this.activeRoom = clamped;
                    if (!el) return;
                    el.scrollTo({
                        left: clamped * el.clientWidth,
                        behavior: 'smooth'
                    });
                }
            }">
                <div x-ref="roomScroller" x-on:scroll.debounce.80ms="syncActiveFromScroll()"
                    class="flex md:grid md:grid-cols-2 lg:grid-cols-3 gap-0 md:gap-6 lg:gap-7 overflow-x-auto md:overflow-visible snap-x snap-mandatory scroll-smooth [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    @foreach ($rooms as $room)
                        @php
                            $roomPhotos = $room->all_images_urls ?? [$room->main_image_url];
                        @endphp
                        <article wire:key="room-card-{{ $room->id }}"
                            class="w-full md:w-auto shrink-0 md:shrink snap-center md:snap-align-none bg-[#FAF6EE] rounded-2xl overflow-hidden shadow-[0_1px_3px_rgba(45,35,28,0.06)] hover:shadow-[0_6px_18px_rgba(45,35,28,0.08)] transition-shadow flex flex-col group">

                            <!-- AREA GAMBAR BISA DIGESER / SCROLL -->
                            <div x-data="{
                                active: 0,
                                photos: @js($roomPhotos),
                                startX: 0,
                                next() { this.active = (this.active + 1) % this.photos.length },
                                prev() { this.active = (this.active - 1 + this.photos.length) % this.photos.length }
                            }" x-on:touchstart="startX = $event.changedTouches[0].screenX"
                                x-on:touchend="let d = startX - $event.changedTouches[0].screenX; if (Math.abs(d) > 35) { d > 0 ? next() : prev() }"
                                class="relative h-52 sm:h-56 overflow-hidden bg-[#E8DEC8] select-none">

                                <img :src="photos[active]" alt="{{ $room->name }}"
                                    class="w-full h-full object-cover">

                                <div
                                    class="absolute inset-0 bg-gradient-to-b from-black/25 via-transparent to-black/30 pointer-events-none">
                                </div>

                                <!-- Badge Type Room-->
                                <div class="absolute top-3.5 left-3.5 z-10">
                                    <span
                                        class="px-2.5 py-1 rounded-md text-xs font-medium bg-[#2D231C]/70 text-[#FAF6EE]">
                                        {{ $room->room_type }} • Lt. {{ $room->floor }}
                                    </span>
                                </div>

                                <!-- Badge Status -->
                                <div class="absolute top-3.5 right-3.5 z-10">
                                    @if ($room->status === 'available')
                                        <span
                                            class="px-2.5 py-1 rounded-md text-xs font-semibold bg-[#5B8552] text-[#FAF6EE]">
                                            Tersedia
                                        </span>
                                    @elseif($room->status === 'occupied')
                                        <span
                                            class="px-2.5 py-1 rounded-md text-xs font-semibold bg-[#2D231C]/80 text-[#FAF6EE]">
                                            Terisi
                                        </span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 rounded-md text-xs font-semibold bg-[#B8845A] text-[#FAF6EE]">
                                            Konfirmasi
                                        </span>
                                    @endif
                                </div>

                                <!-- Navigasi Foto -->
                                <button type="button" x-show="photos.length > 1" x-on:click.stop="prev()"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-lg bg-[#2D231C]/55 text-[#FAF6EE] hover:bg-[#2D231C]/75 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>
                                <button type="button" x-show="photos.length > 1" x-on:click.stop="next()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-8 h-8 rounded-lg bg-[#2D231C]/55 text-[#FAF6EE] hover:bg-[#2D231C]/75 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>

                                <!-- DOTS INDIKATOR FOTO DI BAWAH -->
                                <div x-show="photos.length > 1"
                                    class="absolute bottom-3 inset-x-0 z-10 flex items-center justify-center gap-1.5">
                                    <template x-for="(p, i) in photos" :key="i">
                                        <button type="button" x-on:click.stop="active = i"
                                            :class="active === i ? 'w-5 bg-[#FAF6EE]' :
                                                'w-1.5 bg-[#FAF6EE]/60 hover:bg-[#FAF6EE]/90'"
                                            class="h-1.5 rounded-full transition-[width,background-color] duration-200 cursor-pointer"></button>
                                    </template>
                                </div>
                            </div>

                            <!-- BODY CARD KAMAR -->
                            <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-4">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span
                                            class="px-2 py-0.5 rounded-md text-xs font-mono font-medium bg-[#EFE4D4] text-[#7A563C]">
                                            #{{ $room->room_number }}
                                        </span>
                                        @if ($room->size)
                                            <span class="text-xs font-medium text-[#7A6A5C] tabular-nums">
                                                Luas {{ $room->size }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="text-lg font-semibold text-[#2D231C] leading-snug">
                                        {{ $room->name }}
                                    </h3>

                                    <p class="text-xs sm:text-sm text-[#5C402C] line-clamp-2 leading-relaxed">
                                        {{ $room->description }}
                                    </p>
                                </div>

                                <div class="space-y-3.5">
                                    <div
                                        class="bg-[#F3ECE0] rounded-xl px-3.5 py-2.5 flex items-center justify-between gap-3">
                                        <div>
                                            <span class="text-xs text-[#7A6A5C] block">Tarif Bulanan</span>
                                            <div class="leading-tight mt-0.5">
                                                <span
                                                    class="text-base sm:text-lg font-semibold tabular-nums text-[#2D231C]">{{ $room->formatted_monthly_price }}</span>
                                                <span class="text-xs text-[#5C402C]">/bln</span>
                                            </div>
                                        </div>

                                        @if ($room->annual_price)
                                            <div class="text-right">
                                                <span class="text-xs text-[#7A6A5C] block">Tahunan</span>
                                                <span
                                                    class="text-xs font-medium tabular-nums text-[#5C402C]">{{ $room->formatted_annual_price }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-2">
                                        @if ($hasExistingBooking)
                                            <button type="button" @click="showAlreadyBookedAlert = true"
                                                class="flex-1 py-2.5 px-4 rounded-lg font-semibold text-xs sm:text-sm bg-[#EFE4D4] text-[#7A563C] hover:bg-[#E4D5C0] transition-colors cursor-pointer whitespace-nowrap">
                                                Sudah Ada Sewa Aktif
                                            </button>
                                        @else
                                            <button type="button" wire:click="openBookingModal({{ $room->id }})"
                                                class="flex-1 py-2.5 px-4 rounded-lg font-semibold text-xs sm:text-sm transition-colors cursor-pointer whitespace-nowrap
                                                    {{ $room->status === 'available' ? 'bg-[#A67B5B] text-[#FAF6EE] hover:bg-[#8F6547]' : 'bg-[#EFE4D4] text-[#7A563C] hover:bg-[#E4D5C0]' }}">
                                                {{ $room->status === 'available' ? 'Ajukan Sewa Kamar' : 'Cek Jadwal & Antri' }}
                                            </button>
                                        @endif

                                        <button type="button" wire:click="openRoomDetailModal({{ $room->id }})"
                                            class="px-3.5 py-2.5 rounded-lg bg-[#F3ECE0] text-[#5C402C] hover:bg-[#EFE4D4] font-semibold text-xs sm:text-sm inline-flex items-center justify-center gap-1.5 transition-colors cursor-pointer shrink-0"
                                            title="Lihat Detail Kamar">
                                            <svg class="w-4 h-4 text-[#7A563C]" fill="none" stroke="currentColor"
                                                stroke-width="1.75" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            <span>Detail</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- INDIKATOR TITIK KAMAR -->
                @if (count($rooms) > 1)
                    <div class="flex md:hidden items-center justify-center gap-1.5 mt-3">
                        @foreach ($rooms as $index => $room)
                            <button type="button" wire:key="room-dot-{{ $room->id }}" @click="goToRoom({{ $index }})"
                                :class="activeRoom === {{ $index }} ? 'w-5 bg-[#C29A78]' :
                                    'w-1.5 bg-[#DFD2BE] hover:bg-[#C29A78]/70'"
                                class="h-1.5 rounded-full transition-[width,background-color] duration-300 cursor-pointer"
                                aria-label="Geser ke kamar {{ $index + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </section>

    <!-- POP-UP MODAL DETAIL KAMAR -->
    @if ($showRoomDetailModal && $detailRoom)
        @php $detailImages = $detailRoom->all_images_urls; @endphp
        @teleport('body')
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4" role="dialog" aria-modal="true">

                <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity"
                    wire:click="closeRoomDetailModal"></div>

                <div
                    class="relative z-10 w-full max-w-lg max-h-[85dvh] flex flex-col rounded-2xl bg-[#FAF6EE] shadow-[0_12px_32px_rgba(45,35,28,0.16)] overflow-hidden text-left">

                    <div x-data="{
                        active: 0,
                        images: @js($detailImages),
                        touchStartX: 0,
                        next() { this.active = (this.active + 1) % this.images.length },
                        prev() { this.active = (this.active - 1 + this.images.length) % this.images.length }
                    }" x-on:touchstart="touchStartX = $event.changedTouches[0].screenX"
                        x-on:touchend="let diff = touchStartX - $event.changedTouches[0].screenX; if (Math.abs(diff) > 40) { diff > 0 ? next() : prev() }"
                        class="relative h-48 sm:h-52 w-full bg-[#EFE4D4] shrink-0 select-none overflow-hidden">

                        <template x-for="(img, idx) in images" :key="idx">
                            <img x-show="active === idx" :src="img" alt="{{ $detailRoom->name }}"
                                class="w-full h-full object-cover transition-opacity duration-300">
                        </template>

                        <div
                            class="absolute inset-x-0 top-0 h-16 bg-gradient-to-b from-black/35 to-transparent pointer-events-none">
                        </div>
                        <div
                            class="absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-black/40 to-transparent pointer-events-none">
                        </div>

                        <div class="absolute top-4 left-4 z-10 flex items-center gap-2">
                            <span
                                class="px-2.5 py-1 rounded-md text-xs font-medium bg-[#2D231C]/70 text-[#FAF6EE]">
                                {{ $detailRoom->room_type }} • Lantai {{ $detailRoom->floor }}
                            </span>
                            @if ($detailRoom->status === 'available')
                                <span
                                    class="px-2.5 py-1 rounded-md text-xs font-semibold bg-[#5B8552] text-[#FAF6EE]">
                                    Tersedia
                                </span>
                            @elseif($detailRoom->status === 'occupied')
                                <span
                                    class="px-2.5 py-1 rounded-md text-xs font-semibold bg-[#2D231C]/80 text-[#FAF6EE]">
                                    Terisi
                                </span>
                            @else
                                <span
                                    class="px-2.5 py-1 rounded-md text-xs font-semibold bg-[#B8845A] text-[#FAF6EE]">
                                    Konfirmasi
                                </span>
                            @endif
                        </div>

                        <button type="button" wire:click="closeRoomDetailModal"
                            class="absolute top-3.5 right-3.5 z-10 w-8 h-8 rounded-lg bg-[#2D231C]/55 text-[#FAF6EE] hover:bg-[#2D231C]/75 flex items-center justify-center transition-colors cursor-pointer"
                            title="Tutup">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>

                        <button type="button" x-show="images.length > 1" x-on:click="prev()"
                            class="absolute left-2.5 top-1/2 -translate-y-1/2 w-7 h-7 rounded-lg bg-[#2D231C]/55 text-[#FAF6EE] hover:bg-[#2D231C]/75 flex items-center justify-center cursor-pointer transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7" />
                            </svg>
                        </button>
                        <button type="button" x-show="images.length > 1" x-on:click="next()"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 w-7 h-7 rounded-lg bg-[#2D231C]/55 text-[#FAF6EE] hover:bg-[#2D231C]/75 flex items-center justify-center cursor-pointer transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </button>

                        <div x-show="images.length > 1"
                            class="absolute bottom-2.5 inset-x-3.5 z-10 flex items-center justify-between">
                            <span
                                class="px-2 py-0.5 rounded-md bg-[#2D231C]/70 text-white text-xs font-medium tabular-nums">
                                Foto <span x-text="active + 1"></span> dari <span x-text="images.length"></span>
                            </span>
                            <div class="flex items-center gap-1.5">
                                <template x-for="(img, idx) in images" :key="idx">
                                    <button type="button" x-on:click="active = idx"
                                        :class="active === idx ? 'w-4 bg-white' : 'w-1.5 bg-white/60'"
                                        class="h-1.5 rounded-full transition-[width,background-color] duration-200 cursor-pointer"></button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div
                        class="p-5 space-y-4 overflow-y-auto flex-1 text-xs
                            [&::-webkit-scrollbar]:w-1.5
                            [&::-webkit-scrollbar-track]:bg-transparent
                            [&::-webkit-scrollbar-thumb]:bg-[#D5C6B2]
                            [&::-webkit-scrollbar-thumb]:rounded-full
                            hover:[&::-webkit-scrollbar-thumb]:bg-[#A67B5B]">

                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="text-base font-semibold text-[#2D231C] leading-snug">
                                        {{ $detailRoom->name }}</h3>
                                    <span
                                        class="px-2 py-0.5 rounded-md bg-[#EFE4D4] text-[#7A563C] font-mono font-semibold text-xs">
                                        #{{ $detailRoom->room_number }}
                                    </span>
                                </div>
                                <p class="text-xs text-[#7A6A5C] mt-1">
                                    Luas kamar <strong class="text-[#2D231C] font-medium tabular-nums">{{ $detailRoom->size }}</strong> •
                                    Berada di <strong class="text-[#2D231C] font-medium tabular-nums">Lantai {{ $detailRoom->floor }}</strong>
                                </p>
                            </div>

                            <div class="sm:text-right shrink-0">
                                <div class="text-base font-semibold tabular-nums text-[#2D231C]">
                                    {{ $detailRoom->formatted_monthly_price }}<span
                                        class="text-xs font-normal text-[#7A6A5C]"> /bulan</span>
                                </div>
                                @if ($detailRoom->annual_price)
                                    <span class="text-xs tabular-nums text-[#7A6A5C] block">Tarif Tahunan:
                                        {{ $detailRoom->formatted_annual_price }}</span>
                                @endif
                            </div>
                        </div>

                        @if ($detailRoom->description)
                            <div class="space-y-1.5">
                                <span class="text-xs font-semibold text-[#5C402C] block">
                                    Deskripsi Kamar
                                </span>
                                <div
                                    class="p-3.5 rounded-xl bg-[#F3ECE0] text-[#5C402C] text-xs leading-relaxed break-words">
                                    <p>{{ trim($detailRoom->description) }}</p>
                                </div>
                            </div>
                        @endif

                        <div>
                            <span class="text-xs font-semibold text-[#5C402C] block mb-2">
                                Fasilitas Kamar
                            </span>

                            @if (is_array($detailRoom->facilities) && count($detailRoom->facilities) > 0)
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                    @foreach ($detailRoom->facilities as $fac)
                                        <div
                                            class="flex items-center gap-1.5 px-2.5 py-2 rounded-lg bg-[#F3ECE0] text-[#2D231C] font-medium text-xs">
                                            <svg class="w-3.5 h-3.5 text-[#A67B5B] shrink-0" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span class="truncate">{{ $fac }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-xs text-[#7A6A5C]">Belum ada rincian fasilitas.</p>
                            @endif
                        </div>
                    </div>

                    <div class="px-5 py-3.5 bg-[#F3ECE0]/80 flex items-center justify-end gap-2.5 shrink-0">
                        <button type="button" wire:click="closeRoomDetailModal"
                            class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                            Tutup
                        </button>
                        @if ($hasExistingBooking)
                            <button type="button" wire:click="closeRoomDetailModal" @click="showAlreadyBookedAlert = true"
                                class="px-5 py-2 rounded-lg bg-[#EFE4D4] text-[#7A563C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                                Sudah Ada Sewa Aktif
                            </button>
                        @else
                            <button type="button" wire:click="bookFromDetail({{ $detailRoom->id }})"
                                class="px-5 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer">
                                {{ $detailRoom->status === 'available' ? 'Ajukan Sewa' : 'Antri Sewa Kamar' }}
                            </button>
                        @endif
                    </div>

                </div>
            </div>
        @endteleport
    @endif

    <!-- Modal Pengajuan Sewa -->
    @php $bookingRoom = $this->selectedRoom; @endphp
    @if ($showBookingModal && $bookingRoom)
        @teleport('body')
            <div x-data="{
                showConflictPopup: @js((bool) $hasConflict),
                showWaitingPopup: @js((bool) ($isWaitingList && !$hasConflict)),
                lastConflict: @js((bool) $hasConflict),
                lastWaiting: @js((bool) ($isWaitingList && !$hasConflict)),
                init() {
                    this.$watch('$wire.hasConflict', (val) => {
                        if (val && !this.lastConflict) {
                            this.showConflictPopup = true;
                            this.showWaitingPopup = false;
                        } else if (!val) {
                            this.showConflictPopup = false;
                        }
                        this.lastConflict = val;
                    });
                    this.$watch('$wire.isWaitingList', (val) => {
                        const waitingActive = Boolean(val && !this.$wire.hasConflict);
                        if (waitingActive && !this.lastWaiting) {
                            this.showWaitingPopup = true;
                            this.showConflictPopup = false;
                        } else if (!waitingActive) {
                            this.showWaitingPopup = false;
                        }
                        this.lastWaiting = waitingActive;
                    });
                }
            }" class="fixed inset-0 z-[9999] flex items-center justify-center p-4" aria-labelledby="modal-title"
                role="dialog" aria-modal="true">
                <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity"
                    wire:click="closeBookingModal"></div>

                <div
                    class="relative z-10 w-full max-w-2xl max-h-[85dvh] flex flex-col overflow-hidden rounded-2xl bg-[#FAF6EE] text-left shadow-[0_12px_32px_rgba(45,35,28,0.16)]">

                    <div class="px-5 py-3.5 bg-[#A67B5B] text-[#FAF6EE] flex items-center justify-between gap-3 shrink-0">
                        <div class="min-w-0">
                            <span class="text-xs font-medium text-[#FAF6EE]/90 block">
                                Pengajuan Sewa Kamar
                            </span>
                            <h3 class="text-sm sm:text-base font-semibold text-[#FAF6EE] truncate tabular-nums">
                                {{ $bookingRoom->name }} — Kamar {{ $bookingRoom->room_number }}
                            </h3>
                        </div>
                        <button type="button" wire:click="closeBookingModal"
                            class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] p-1 shrink-0 cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-5 sm:p-6 space-y-4 overflow-y-auto flex-1 text-xs">
                        @if ($bookingSuccess && $createdBooking)
                            <div class="py-2 space-y-4">
                                <div
                                    class="inline-flex items-center px-3 py-1 rounded-md bg-[#EFE4D4] text-[#5C402C] text-xs font-medium">
                                    Pengajuan Tercatat
                                </div>
                                <h4 class="text-lg font-semibold text-[#2D231C]">Booking Berhasil Dibuat</h4>
                                <p class="text-xs sm:text-sm text-[#5C402C] leading-relaxed">
                                    @if ($createdBooking->status === 'waiting_renewal_confirmation')
                                        Pengajuan Anda masuk ke daftar tunggu. Pembayaran baru perlu dilakukan setelah
                                        penghuni saat ini mengonfirmasi tanggal keluar.
                                    @else
                                        Kode booking Anda adalah <span
                                            class="font-mono font-semibold text-[#5C402C] bg-[#EFE4D4] px-2.5 py-0.5 rounded-md tabular-nums">{{ $createdBooking->booking_code }}</span>.
                                        Silakan lanjutkan pembayaran melalui halaman pembayaran.
                                    @endif
                                </p>

                                <div class="p-4 rounded-xl bg-[#F3ECE0] text-xs space-y-2">
                                    <div class="flex justify-between gap-3"><span class="text-[#8F6547]">Kamar</span>
                                        <strong class="text-[#5C402C] font-semibold tabular-nums">{{ $bookingRoom->room_number }}
                                            ({{ $bookingRoom->room_type }})</strong>
                                    </div>
                                    <div class="flex justify-between gap-3"><span class="text-[#8F6547]">Periode Sewa</span>
                                        <strong
                                            class="text-[#5C402C] font-semibold tabular-nums">{{ $createdBooking->start_date->format('d M Y') }}
                                            – {{ $createdBooking->end_date->format('d M Y') }}</strong>
                                    </div>
                                    <div class="flex justify-between gap-3"><span class="text-[#8F6547]">Skema Bayar</span>
                                        <strong
                                            class="text-[#5C402C] font-semibold">{{ $createdBooking->payment_scheme === 'dp' ? 'DP 50%' : 'Lunas' }}</strong>
                                    </div>
                                    <div class="flex justify-between gap-3 pt-2 border-t border-[#E2D6C3]"><span class="text-[#8F6547]">Total Biaya</span>
                                        <strong
                                            class="text-[#2D231C] font-semibold tabular-nums">{{ $createdBooking->formatted_total_price }}</strong>
                                    </div>
                                </div>

                                <div class="pt-2 flex items-center justify-start">
                                    <a href="{{ route('tenant.payments') }}"
                                        class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors">
                                        Lanjut ke Pembayaran
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div>
                                    <label class="block text-xs font-semibold text-[#2D231C] mb-1">Tanggal Mulai Sewa
                                        <span class="text-[#9E4735]">*</span></label>
                                    <input type="date" wire:model.live="startDate"
                                        class="w-full px-3 py-2 rounded-lg border border-[#DDD0BC] bg-[#F3ECE0]/60 text-[#2D231C] text-xs outline-none focus:ring-2 focus:ring-[#A67B5B]">
                                    @error('startDate')
                                        <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-[#2D231C] mb-1">Durasi Sewa <span
                                            class="text-[#9E4735]">*</span></label>
                                    <select wire:model.live="durationMonths"
                                        class="w-full px-3 py-2 rounded-lg border border-[#DDD0BC] bg-[#F3ECE0]/60 text-[#2D231C] text-xs outline-none focus:ring-2 focus:ring-[#A67B5B]">
                                        <option value="1">1 Bulan</option>
                                        <option value="3">3 Bulan</option>
                                        <option value="6">6 Bulan</option>
                                        <option value="12">12 Bulan (1 Tahun)</option>
                                        <option value="24">24 Bulan (2 Tahun)</option>
                                    </select>
                                    @error('durationMonths')
                                        <span class="text-xs text-[#9E4735]">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- POP-UP BENTROK TANGGAL PENYEWA LAMA -->
                            <div x-show="showConflictPopup && @js((bool) $hasConflict)" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="fixed inset-0 z-[10000] flex items-center justify-center p-4" role="alertdialog"
                                aria-modal="true">
                                <div class="fixed inset-0 bg-[#2D231C]/50"
                                    @click="showConflictPopup = false"></div>
                                <div
                                    class="relative z-10 w-full max-w-md rounded-2xl bg-[#FAF6EE] shadow-[0_12px_32px_rgba(45,35,28,0.16)] overflow-hidden text-left">
                                    <div class="px-4 py-3 bg-[#9E4735] text-[#FAF6EE] flex items-center justify-between gap-2">
                                        <span class="font-semibold text-xs">Jadwal Kamar Bentrok</span>
                                        <button type="button" @click="showConflictPopup = false"
                                            class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] p-0.5 cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="p-4 space-y-2.5 text-xs text-[#5C402C]">
                                        <p class="font-semibold text-sm text-[#9E4735]">Jadwal Kamar Tidak Tersedia di Tanggal Ini</p>
                                        <p class="leading-relaxed text-[#5C402C]">{{ $conflictMessage }}</p>
                                        <p class="text-xs font-medium text-[#2D231C] pt-1">
                                            Pilih tanggal mulai setelah <strong class="tabular-nums">{{ $currentOccupantEndDate }}</strong>
                                            untuk masuk ke daftar antrian kamar ini.
                                        </p>
                                        <div class="pt-3 border-t border-[#2D231C]/8 flex justify-end">
                                            <button type="button" @click="showConflictPopup = false"
                                                class="px-4 py-1.5 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer">
                                                Mengerti
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- POP-UP MASUK DAFTAR TUNGGU (WAITING LIST) -->
                            <div x-show="showWaitingPopup && @js((bool) ($isWaitingList && !$hasConflict))" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="fixed inset-0 z-[10000] flex items-center justify-center p-4" role="alertdialog"
                                aria-modal="true">
                                <div class="fixed inset-0 bg-[#2D231C]/50"
                                    @click="showWaitingPopup = false"></div>
                                <div
                                    class="relative z-10 w-full max-w-md rounded-2xl bg-[#FAF6EE] shadow-[0_12px_32px_rgba(45,35,28,0.16)] overflow-hidden text-left">
                                    <div class="px-4 py-3 bg-[#B8845A] text-[#FAF6EE] flex items-center justify-between gap-2">
                                        <span class="font-semibold text-xs">Informasi Daftar Tunggu</span>
                                        <button type="button" @click="showWaitingPopup = false"
                                            class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] p-0.5 cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="p-4 space-y-2.5 text-xs text-[#5C402C]">
                                        <p class="font-semibold text-sm text-[#8A5A19]">Masuk Daftar Tunggu (Waiting List)</p>
                                        <p class="leading-relaxed text-[#5C402C]">{{ $waitingListExplanation }}</p>
                                        <p class="text-xs text-[#8A5A19]">
                                            Tagihan belum perlu dibayar sebelum penghuni sebelumnya mengonfirmasi
                                            kepindahan.
                                        </p>
                                        <div class="pt-3 border-t border-[#2D231C]/8 flex justify-end">
                                            <button type="button" @click="showWaitingPopup = false"
                                                class="px-4 py-1.5 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer">
                                                Mengerti
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#2D231C] mb-1.5">Skema Pembayaran</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    <label
                                        class="flex items-start gap-2.5 p-3 rounded-lg border cursor-pointer transition-colors {{ $paymentScheme === 'full' ? 'bg-[#EFE4D4]/85 border-[#A67B5B]' : 'bg-[#F3ECE0]/60 border-[#DDD0BC] hover:bg-[#EFE4D4]/50' }}">
                                        <input type="radio" wire:model.live="paymentScheme" value="full"
                                            class="mt-0.5 accent-[#A67B5B]">
                                        <div>
                                            <p class="text-xs font-semibold text-[#2D231C]">Bayar Lunas (100%)</p>
                                            <p class="text-xs text-[#7A6A5C]">Pelunasan penuh di awal sewa</p>
                                        </div>
                                    </label>

                                    <label
                                        class="flex items-start gap-2.5 p-3 rounded-lg border cursor-pointer transition-colors {{ $paymentScheme === 'dp' ? 'bg-[#EFE4D4]/85 border-[#A67B5B]' : 'bg-[#F3ECE0]/60 border-[#DDD0BC] hover:bg-[#EFE4D4]/50' }}">
                                        <input type="radio" wire:model.live="paymentScheme" value="dp"
                                            class="mt-0.5 accent-[#A67B5B]">
                                        <div>
                                            <p class="text-xs font-semibold text-[#2D231C]">Down Payment (DP 50%)</p>
                                            <p class="text-xs text-[#7A6A5C]">Sisa dilunasi sebelum masuk</p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="p-3.5 rounded-xl bg-[#F3ECE0] space-y-2 text-xs">
                                <div class="flex justify-between text-[#7A6A5C]">
                                    <span>Tanggal Selesai Sewa</span>
                                    <span class="font-semibold tabular-nums text-[#2D231C]">{{ $calculatedEndDate ?: '-' }}</span>
                                </div>
                                <div class="flex justify-between text-[#7A6A5C]">
                                    <span>Total Biaya Sewa</span>
                                    <span class="font-semibold tabular-nums text-sm text-[#2D231C]">Rp
                                        {{ number_format($calculatedTotalPrice, 0, ',', '.') }}</span>
                                </div>
                                @if ($paymentScheme === 'dp')
                                    <div class="pt-2 border-t border-[#2D231C]/8 flex justify-between text-[#5C402C] font-semibold">
                                        <span>Pembayaran DP (50%)</span>
                                        <span class="tabular-nums">Rp {{ number_format($calculatedDpAmount, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between text-[#7A6A5C]">
                                        <span>Sisa Pelunasan</span>
                                        <span class="font-semibold tabular-nums text-[#2D231C]">Rp
                                            {{ number_format($calculatedRemainingAmount, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-[#2D231C] mb-1">Catatan
                                    (Opsional)</label>
                                <textarea wire:model="notes" rows="2" placeholder="Perkiraan jam kedatangan atau catatan tambahan"
                                    class="w-full px-3 py-2 rounded-lg border border-[#DDD0BC] bg-[#F3ECE0]/60 text-[#2D231C] placeholder-[#7A6A5C] text-xs outline-none focus:ring-2 focus:ring-[#A67B5B]"></textarea>
                            </div>

                            <div class="pt-2 flex items-center justify-end gap-2.5">
                                <button type="button" wire:click="closeBookingModal"
                                    class="px-4 py-2 rounded-lg bg-[#F3ECE0] text-[#5C402C] font-semibold text-xs hover:bg-[#EFE4D4] cursor-pointer transition-colors">
                                    Batal
                                </button>

                                <button type="button" wire:click="submitBooking"
                                    {{ $hasConflict ? 'disabled' : '' }}
                                    class="px-4 py-2 rounded-lg font-semibold text-xs text-[#FAF6EE] transition-colors
                                        {{ $hasConflict ? 'bg-[#B89F86] cursor-not-allowed' : 'bg-[#A67B5B] hover:bg-[#8F6547] cursor-pointer' }}">
                                    @if ($hasConflict)
                                        Pilih Tanggal Lain
                                    @elseif($isWaitingList)
                                        Masuk Daftar Antrian
                                    @else
                                        Kirim Pengajuan Sewa
                                    @endif
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endteleport
    @endif

    <!-- SECTION FASILITAS KOST-->
    <section id="keunggulan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6 sm:mb-7">
            <div>
                <h2 class="text-xl sm:text-2xl font-semibold text-[#2D231C] tracking-tight">Fasilitas Kost</h2>
                <p class="text-xs sm:text-sm text-[#5C402C] mt-1">Kenyamanan bersama untuk seluruh penghuni</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            @if ($landingFacilities->isNotEmpty())
                @foreach ($landingFacilities as $facility)
                    @php
                        $facNameLower = mb_strtolower($facility->name);
                    @endphp
                    <div wire:key="landing-facility-{{ $facility->id }}"
                        class="bg-[#FAF6EE] rounded-2xl p-5 shadow-[0_1px_3px_rgba(45,35,28,0.06)]">
                        <div class="flex items-center gap-3 mb-2.5">
                            <div
                                class="w-9 h-9 rounded-lg bg-[#EFE4D4] text-[#A67B5B] flex items-center justify-center shrink-0">
                                @if (str_contains($facNameLower, '24 jam') || str_contains($facNameLower, 'akses'))
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @elseif (str_contains($facNameLower, 'wifi') || str_contains($facNameLower, 'internet'))
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                                    </svg>
                                @elseif (str_contains($facNameLower, 'perbaikan') || str_contains($facNameLower, 'service') || str_contains($facNameLower, 'teknisi'))
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                @elseif (str_contains($facNameLower, 'parkir'))
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                @elseif (str_contains($facNameLower, 'dapur'))
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                @elseif (str_contains($facNameLower, 'dp') || str_contains($facNameLower, 'bayar'))
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                @endif
                            </div>
                            <h4 class="text-sm sm:text-base font-semibold text-[#2D231C] leading-snug">{{ $facility->name }}</h4>
                        </div>
                        <p class="text-xs text-[#5C402C] leading-relaxed">
                            {{ $facility->description ?: 'Fasilitas tersedia untuk kenyamanan seluruh penghuni' }}
                        </p>
                    </div>
                @endforeach
            @else
                <div class="bg-[#FAF6EE] rounded-2xl p-5 shadow-[0_1px_3px_rgba(45,35,28,0.06)]">
                    <div class="flex items-center gap-3 mb-2.5">
                        <div
                            class="w-9 h-9 rounded-lg bg-[#EFE4D4] text-[#A67B5B] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h4 class="text-sm sm:text-base font-semibold text-[#2D231C] leading-snug">Akses 24 Jam</h4>
                    </div>
                    <p class="text-xs text-[#5C402C] leading-relaxed">Gerbang kartu & CCTV aktif sepanjang hari</p>
                </div>

                <div class="bg-[#FAF6EE] rounded-2xl p-5 shadow-[0_1px_3px_rgba(45,35,28,0.06)]">
                    <div class="flex items-center gap-3 mb-2.5">
                        <div
                            class="w-9 h-9 rounded-lg bg-[#EFE4D4] text-[#A67B5B] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                            </svg>
                        </div>
                        <h4 class="text-sm sm:text-base font-semibold text-[#2D231C] leading-snug">WiFi Tiap Lantai</h4>
                    </div>
                    <p class="text-xs text-[#5C402C] leading-relaxed">Koneksi fiber stabil untuk kerja & kuliah</p>
                </div>

                <div class="bg-[#FAF6EE] rounded-2xl p-5 shadow-[0_1px_3px_rgba(45,35,28,0.06)]">
                    <div class="flex items-center gap-3 mb-2.5">
                        <div
                            class="w-9 h-9 rounded-lg bg-[#EFE4D4] text-[#A67B5B] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h4 class="text-sm sm:text-base font-semibold text-[#2D231C] leading-snug">Perbaikan Cepat</h4>
                    </div>
                    <p class="text-xs text-[#5C402C] leading-relaxed">Lapor kendala kamar langsung dari akun</p>
                </div>

                <div class="bg-[#FAF6EE] rounded-2xl p-5 shadow-[0_1px_3px_rgba(45,35,28,0.06)]">
                    <div class="flex items-center gap-3 mb-2.5">
                        <div
                            class="w-9 h-9 rounded-lg bg-[#EFE4D4] text-[#A67B5B] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h4 class="text-sm sm:text-base font-semibold text-[#2D231C] leading-snug">Bisa DP 50%</h4>
                    </div>
                    <p class="text-xs text-[#5C402C] leading-relaxed">Booking kamar lebih awal dengan uang muka</p>
                </div>
            @endif
        </div>
    </section>

    <!-- SECTION ALUR SEWA -->
    <section id="alur-sewa" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-8 md:mb-10">
            <h2 class="text-2xl sm:text-3xl font-semibold text-[#2D231C] tracking-tight">Cara Booking & Sistem Antrian</h2>
            <p class="text-xs sm:text-sm text-[#5C402C] mt-1.5">Ikuti 4 tahapan terstruktur mulai dari memilih kamar
                hingga siap check-in</p>
        </div>

        <div class="space-y-0">
            <!-- LANGKAH 1 -->
            <div class="grid grid-cols-[32px_1fr] md:grid-cols-[1fr_72px_1fr] items-stretch md:items-center gap-x-3.5 md:gap-0">
                <!-- TIMELINE NOMOR MOBILE -->
                <div class="flex md:hidden flex-col items-center">
                    <div
                        class="w-7 h-7 rounded-full bg-[#EFE4D4] text-[#7A563C] font-semibold tabular-nums text-xs flex items-center justify-center shrink-0 mt-1">
                        1
                    </div>
                    <div class="w-0.5 flex-1 bg-[#DFD2BE] my-1.5"></div>
                </div>

                <!-- KONTEN MOBILE + DESKTOP -->
                <div class="pb-5 md:pb-0 md:contents">
                    <div class="bg-[#FAF6EE] rounded-2xl p-4 sm:p-5">
                        <div class="flex items-center justify-between gap-2 text-xs font-medium text-[#7A6A5C] mb-1">
                            <span>Langkah 1</span>
                            <span class="md:hidden text-xs font-medium text-[#A67B5B]">Tahap Pertama</span>
                        </div>
                        <h4 class="text-base font-semibold text-[#2D231C]">Pilih Kamar & Tanggal Masuk</h4>
                        <p class="mt-2 text-xs text-[#7A6A5C] tabular-nums">
                            1–24 Bulan • Cek Real-time • Tanpa Chat Admin
                        </p>

                        <!-- PENJELASAN TAHAP DI MOBILE  -->
                        <div class="md:hidden mt-3 pt-3 border-t border-[#2D231C]/6">
                            <h3 class="text-sm font-semibold text-[#2D231C]">Tentukan Unit & Durasi Sewa</h3>
                            <p class="text-xs text-[#5C402C] mt-1 leading-relaxed">
                                Buka katalog kamar, tinjau fasilitas serta foto tiap ruangan, lalu pilih tanggal mulai masuk dan
                                durasi sewa sesuai kebutuhan Anda.
                            </p>
                        </div>
                    </div>

                    <!-- TIMELINE TENGAH DESKTOP -->
                    <div class="hidden md:flex flex-col items-center self-stretch">
                        <div class="w-0.5 flex-1 bg-transparent"></div>
                        <div
                            class="w-8 h-8 rounded-full bg-[#EFE4D4] text-[#7A563C] font-semibold tabular-nums text-xs flex items-center justify-center shrink-0 my-1">
                            1
                        </div>
                        <div class="w-0.5 flex-1 bg-[#DFD2BE]"></div>
                    </div>

                    <!-- PENJELASAN KANAN DESKTOP -->
                    <div class="hidden md:block md:pl-4 md:py-6">
                        <h3 class="text-base sm:text-lg font-semibold text-[#2D231C]">Tentukan Unit & Durasi Sewa</h3>
                        <p class="text-xs sm:text-sm text-[#5C402C] mt-1.5 leading-relaxed">
                            Buka katalog kamar, tinjau fasilitas serta foto tiap ruangan, lalu pilih tanggal mulai masuk dan
                            durasi sewa sesuai kebutuhan Anda.
                        </p>
                    </div>
                </div>
            </div>

            <!-- LANGKAH 2 -->
            <div class="grid grid-cols-[32px_1fr] md:grid-cols-[1fr_72px_1fr] items-stretch md:items-center gap-x-3.5 md:gap-0">
                <!-- TIMELINE NOMOR MOBILE -->
                <div class="flex md:hidden flex-col items-center">
                    <div
                        class="w-7 h-7 rounded-full bg-[#EFE4D4] text-[#7A563C] font-semibold tabular-nums text-xs flex items-center justify-center shrink-0 mt-1">
                        2
                    </div>
                    <div class="w-0.5 flex-1 bg-[#DFD2BE] my-1.5"></div>
                </div>

                <!-- KONTEN MOBILE + DESKTOP -->
                <div class="pb-5 md:pb-0 md:contents">
                    <div class="bg-[#FAF6EE] rounded-2xl p-4 sm:p-5">
                        <div class="flex items-center justify-between gap-2 text-xs font-medium text-[#7A6A5C] mb-1">
                            <span>Langkah 2</span>
                            <span class="md:hidden text-xs font-medium text-[#A67B5B]">Tahap Kedua</span>
                        </div>
                        <h4 class="text-base font-semibold text-[#2D231C]">Cek Bentrok & Antrian Otomatis</h4>
                        <p class="mt-2 text-xs text-[#7A6A5C]">
                            Deteksi Jadwal • Opsi Waiting List
                        </p>

                        <!-- PENJELASAN TAHAP DI MOBILE -->
                        <div class="md:hidden mt-3 pt-3 border-t border-[#2D231C]/6">
                            <h3 class="text-sm font-semibold text-[#2D231C]">Validasi Ketersediaan Jadwal</h3>
                            <p class="text-xs text-[#5C402C] mt-1 leading-relaxed">
                                Sistem mengecek jadwal penghuni aktif secara otomatis. Jika kamar sedang terisi, pengajuan Anda
                                dicatat sebagai daftar tunggu setelah masa sewa penghuni lama selesai.
                            </p>
                        </div>
                    </div>

                    <!-- TIMELINE TENGAH DESKTOP -->
                    <div class="hidden md:flex flex-col items-center self-stretch">
                        <div class="w-0.5 flex-1 bg-[#DFD2BE]"></div>
                        <div
                            class="w-8 h-8 rounded-full bg-[#EFE4D4] text-[#7A563C] font-semibold tabular-nums text-xs flex items-center justify-center shrink-0 my-1">
                            2
                        </div>
                        <div class="w-0.5 flex-1 bg-[#DFD2BE]"></div>
                    </div>

                    <!-- PENJELASAN KANAN DESKTOP -->
                    <div class="hidden md:block md:pl-4 md:py-6">
                        <h3 class="text-base sm:text-lg font-semibold text-[#2D231C]">Validasi Ketersediaan Jadwal</h3>
                        <p class="text-xs sm:text-sm text-[#5C402C] mt-1.5 leading-relaxed">
                            Sistem mengecek jadwal penghuni aktif secara otomatis. Jika kamar sedang terisi, pengajuan Anda
                            dicatat sebagai daftar tunggu setelah masa sewa penghuni lama selesai.
                        </p>
                    </div>
                </div>
            </div>

            <!-- LANGKAH 3 -->
            <div class="grid grid-cols-[32px_1fr] md:grid-cols-[1fr_72px_1fr] items-stretch md:items-center gap-x-3.5 md:gap-0">
                <!-- TIMELINE NOMOR MOBILE -->
                <div class="flex md:hidden flex-col items-center">
                    <div
                        class="w-7 h-7 rounded-full bg-[#EFE4D4] text-[#7A563C] font-semibold tabular-nums text-xs flex items-center justify-center shrink-0 mt-1">
                        3
                    </div>
                    <div class="w-0.5 flex-1 bg-[#DFD2BE] my-1.5"></div>
                </div>

                <!-- KONTEN MOBILE + DESKTOP -->
                <div class="pb-5 md:pb-0 md:contents">
                    <div class="bg-[#FAF6EE] rounded-2xl p-4 sm:p-5">
                        <div class="flex items-center justify-between gap-2 text-xs font-medium text-[#7A6A5C] mb-1">
                            <span>Langkah 3</span>
                            <span class="md:hidden text-xs font-medium text-[#A67B5B]">Tahap Ketiga</span>
                        </div>
                        <h4 class="text-base font-semibold text-[#2D231C]">Transfer & Unggah Bukti Bayar</h4>
                        <p class="mt-2 text-xs text-[#7A6A5C]">
                            Lunas 100% • Bisa DP 50%
                        </p>

                        <!-- PENJELASAN TAHAP DI MOBILE (MENYATU DI DALAM CARD) -->
                        <div class="md:hidden mt-3 pt-3 border-t border-[#2D231C]/6">
                            <h3 class="text-sm font-semibold text-[#2D231C]">Pilih Skema Lunas atau DP 50%</h3>
                            <p class="text-xs text-[#5C402C] mt-1 leading-relaxed">
                                Transfer biaya sewa ke rekening resmi pengelola dan unggah bukti pembayaran langsung melalui
                                dashboard penyewa dengan kode booking unik Anda.
                            </p>
                        </div>
                    </div>

                    <!-- TIMELINE TENGAH DESKTOP -->
                    <div class="hidden md:flex flex-col items-center self-stretch">
                        <div class="w-0.5 flex-1 bg-[#DFD2BE]"></div>
                        <div
                            class="w-8 h-8 rounded-full bg-[#EFE4D4] text-[#7A563C] font-semibold tabular-nums text-xs flex items-center justify-center shrink-0 my-1">
                            3
                        </div>
                        <div class="w-0.5 flex-1 bg-[#DFD2BE]"></div>
                    </div>

                    <!-- PENJELASAN KANAN DESKTOP -->
                    <div class="hidden md:block md:pl-4 md:py-6">
                        <h3 class="text-base sm:text-lg font-semibold text-[#2D231C]">Pilih Skema Lunas atau DP 50%</h3>
                        <p class="text-xs sm:text-sm text-[#5C402C] mt-1.5 leading-relaxed">
                            Transfer biaya sewa ke rekening resmi pengelola dan unggah bukti pembayaran langsung melalui
                            dashboard penyewa dengan kode booking unik Anda.
                        </p>
                    </div>
                </div>
            </div>

            <!-- LANGKAH 4 -->
            <div class="grid grid-cols-[32px_1fr] md:grid-cols-[1fr_72px_1fr] items-stretch md:items-center gap-x-3.5 md:gap-0">
                <!-- TIMELINE NOMOR MOBILE -->
                <div class="flex md:hidden flex-col items-center">
                    <div
                        class="w-7 h-7 rounded-full bg-[#EFE4D4] text-[#7A563C] font-semibold tabular-nums text-xs flex items-center justify-center shrink-0 mt-1">
                        4
                    </div>
                </div>

                <!-- KONTEN MOBILE + DESKTOP -->
                <div class="md:contents">
                    <div class="bg-[#FAF6EE] rounded-2xl p-4 sm:p-5">
                        <div class="flex items-center justify-between gap-2 text-xs font-medium text-[#7A6A5C] mb-1">
                            <span>Langkah 4</span>
                            <span class="md:hidden text-xs font-medium text-[#A67B5B]">Tahap Keempat</span>
                        </div>
                        <h4 class="text-base font-semibold text-[#2D231C]">Verifikasi & Siap Check-in</h4>
                        <p class="mt-2 text-xs text-[#7A6A5C]">
                            Invoice PDF • Pengingat Perpanjangan
                        </p>

                        <!-- PENJELASAN TAHAP DI MOBILE (MENYATU DI DALAM CARD) -->
                        <div class="md:hidden mt-3 pt-3 border-t border-[#2D231C]/6">
                            <h3 class="text-sm font-semibold text-[#2D231C]">Kamar Aktif Sesuai Jadwal</h3>
                            <p class="text-xs text-[#5C402C] mt-1 leading-relaxed">
                                Setelah pembayaran diverifikasi pengelola, status kamar langsung aktif, kwitansi PDF siap
                                diunduh, dan Anda siap menempati kamar sesuai tanggal masuk.
                            </p>
                        </div>
                    </div>

                    <!-- TIMELINE TENGAH DESKTOP -->
                    <div class="hidden md:flex flex-col items-center self-stretch">
                        <div class="w-0.5 flex-1 bg-[#DFD2BE]"></div>
                        <div
                            class="w-8 h-8 rounded-full bg-[#EFE4D4] text-[#7A563C] font-semibold tabular-nums text-xs flex items-center justify-center shrink-0 my-1">
                            4
                        </div>
                        <div class="w-0.5 flex-1 bg-transparent"></div>
                    </div>

                    <!-- PENJELASAN KANAN DESKTOP -->
                    <div class="hidden md:block md:pl-4 md:py-6">
                        <h3 class="text-base sm:text-lg font-semibold text-[#2D231C]">Kamar Aktif Sesuai Jadwal</h3>
                        <p class="text-xs sm:text-sm text-[#5C402C] mt-1.5 leading-relaxed">
                            Setelah pembayaran diverifikasi pengelola, status kamar langsung aktif, kwitansi PDF siap
                            diunduh, dan Anda siap menempati kamar sesuai tanggal masuk.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION FAQ (PERTANYAAN UMUM) -->
    <section id="faq" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-8 sm:mb-10">
            <h2 class="text-2xl sm:text-3xl font-semibold text-[#2D231C] tracking-tight">Pertanyaan Umum</h2>
            <p class="text-xs sm:text-sm text-[#5C402C] mt-1.5">Jawaban singkat seputar cara booking, pembayaran DP,
                dan aturan kost</p>
        </div>

        <div x-data="{ activeFaq: 0 }" class="space-y-2.5">
            <!-- FAQ 1 -->
            <div class="bg-[#FAF6EE] rounded-2xl transition-colors duration-200"
                :class="activeFaq === 0 ? 'bg-[#FAF6EE] shadow-[0_2px_10px_rgba(45,35,28,0.05)]' : 'hover:bg-[#FAF6EE]/85'">
                <button type="button" @click="activeFaq = activeFaq === 0 ? null : 0"
                    class="w-full px-5 py-4 flex items-center justify-between gap-4 text-left cursor-pointer">
                    <span class="text-sm sm:text-base font-semibold text-[#2D231C] transition-colors"
                        :class="activeFaq === 0 ? 'text-[#7A563C]' : ''">
                        Apakah saya bisa membayar DP 50%?
                    </span>
                    <span
                        class="w-7 h-7 rounded-lg text-[#7A563C] flex items-center justify-center shrink-0 transition-transform duration-300 ease-out"
                        :class="activeFaq === 0 ? 'rotate-180' : ''">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </button>
                <div x-show="activeFaq === 0" x-cloak x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1"
                    class="px-5 pb-4 text-xs sm:text-sm text-[#5C402C] leading-relaxed">
                    <div class="pt-3 border-t border-[#2D231C]/6">
                        Ya, jika opsi DP tersedia untuk kamar tersebut, Anda dapat membayar 50% terlebih dahulu sesuai
                        ketentuan pengelola, dan sisanya dilunasi sebelum tanggal masuk.
                    </div>
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="bg-[#FAF6EE] rounded-2xl transition-colors duration-200"
                :class="activeFaq === 1 ? 'bg-[#FAF6EE] shadow-[0_2px_10px_rgba(45,35,28,0.05)]' : 'hover:bg-[#FAF6EE]/85'">
                <button type="button" @click="activeFaq = activeFaq === 1 ? null : 1"
                    class="w-full px-5 py-4 flex items-center justify-between gap-4 text-left cursor-pointer">
                    <span class="text-sm sm:text-base font-semibold text-[#2D231C] transition-colors"
                        :class="activeFaq === 1 ? 'text-[#7A563C]' : ''">
                        Bagaimana jika kamar yang saya inginkan sedang terisi?
                    </span>
                    <span
                        class="w-7 h-7 rounded-lg text-[#7A563C] flex items-center justify-center shrink-0 transition-transform duration-300 ease-out"
                        :class="activeFaq === 1 ? 'rotate-180' : ''">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </button>
                <div x-show="activeFaq === 1" x-cloak x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1"
                    class="px-5 pb-4 text-xs sm:text-sm text-[#5C402C] leading-relaxed">
                    <div class="pt-3 border-t border-[#2D231C]/6">
                        Anda tetap dapat mengajukan sewa untuk tanggal setelah masa sewa penghuni saat ini berakhir.
                        Pengajuan Anda akan masuk ke daftar antrian dan pembayaran baru dibuka setelah penghuni lama
                        mengonfirmasi kepindahan.
                    </div>
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="bg-[#FAF6EE] rounded-2xl transition-colors duration-200"
                :class="activeFaq === 2 ? 'bg-[#FAF6EE] shadow-[0_2px_10px_rgba(45,35,28,0.05)]' : 'hover:bg-[#FAF6EE]/85'">
                <button type="button" @click="activeFaq = activeFaq === 2 ? null : 2"
                    class="w-full px-5 py-4 flex items-center justify-between gap-4 text-left cursor-pointer">
                    <span class="text-sm sm:text-base font-semibold text-[#2D231C] transition-colors"
                        :class="activeFaq === 2 ? 'text-[#7A563C]' : ''">
                        Berapa lama proses verifikasi setelah saya unggah bukti transfer?
                    </span>
                    <span
                        class="w-7 h-7 rounded-lg text-[#7A563C] flex items-center justify-center shrink-0 transition-transform duration-300 ease-out"
                        :class="activeFaq === 2 ? 'rotate-180' : ''">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </button>
                <div x-show="activeFaq === 2" x-cloak x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1"
                    class="px-5 pb-4 text-xs sm:text-sm text-[#5C402C] leading-relaxed">
                    <div class="pt-3 border-t border-[#2D231C]/6">
                        Pengelola memverifikasi pembayaran maksimal 1×24 jam setelah bukti transfer diunggah. Setelah
                        disetujui, status kamar otomatis aktif dan kwitansi PDF bisa langsung diunduh dari dashboard
                        penyewa.
                    </div>
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="bg-[#FAF6EE] rounded-2xl transition-colors duration-200"
                :class="activeFaq === 3 ? 'bg-[#FAF6EE] shadow-[0_2px_10px_rgba(45,35,28,0.05)]' : 'hover:bg-[#FAF6EE]/85'">
                <button type="button" @click="activeFaq = activeFaq === 3 ? null : 3"
                    class="w-full px-5 py-4 flex items-center justify-between gap-4 text-left cursor-pointer">
                    <span class="text-sm sm:text-base font-semibold text-[#2D231C] transition-colors"
                        :class="activeFaq === 3 ? 'text-[#7A563C]' : ''">
                        Apakah biaya sewa bulanan sudah termasuk listrik dan WiFi?
                    </span>
                    <span
                        class="w-7 h-7 rounded-lg text-[#7A563C] flex items-center justify-center shrink-0 transition-transform duration-300 ease-out"
                        :class="activeFaq === 3 ? 'rotate-180' : ''">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </button>
                <div x-show="activeFaq === 3" x-cloak x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1"
                    class="px-5 pb-4 text-xs sm:text-sm text-[#5C402C] leading-relaxed">
                    <div class="pt-3 border-t border-[#2D231C]/6">
                        Tarif sewa sudah mencakup akses WiFi tiap lantai, air bersih, serta keamanan 24 jam. Untuk
                        pemakaian listrik masing-masing kamar menggunakan sistem token prabayar mandiri.
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
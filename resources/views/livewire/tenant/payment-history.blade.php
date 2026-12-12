<div class="space-y-5 pb-28" x-data="{ showAlreadyPaidModal: false, showNoBookingModal: false }">

    <!-- HEADER BAR -->
    <div class="flex flex-row items-center justify-between gap-3">
        <div class="min-w-0">
            <h2 class="text-lg sm:text-xl font-semibold text-[#2D231C] tracking-tight">Riwayat Sewa</h2>
        </div>

        @php
            $hasAnyBooking = $activeBooking || $payableBookings->isNotEmpty() || $waitingBookings->isNotEmpty();
            $isContractFullyPaid = $activeBooking && $payableBookings->isEmpty() && !$dpBookingPendingSettlement;
        @endphp

        @if(!$hasAnyBooking)
            <button type="button" @click="showNoBookingModal = true"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Bukti Transfer
            </button>
        @elseif($isContractFullyPaid)
            <button type="button" @click="showAlreadyPaidModal = true"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Bukti Transfer
            </button>
        @else
            <button wire:click="openUploadModal"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Bukti Transfer
            </button>
        @endif
    </div>

    <!-- POP-UP ANDA BELUM MEMESAN KAMAR -->
    @teleport('body')
        <div x-show="showNoBookingModal" x-cloak
             class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity" @click="showNoBookingModal = false"></div>
            <div class="relative z-10 w-full max-w-sm rounded-2xl bg-[#FAF6EE] p-6 text-center shadow-[0_12px_32px_rgba(45,35,28,0.16)] space-y-4">
                <div class="w-12 h-12 rounded-xl bg-[#EFE4D4] text-[#8F6547] mx-auto flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <p class="text-sm font-semibold text-[#2D231C]">Anda Belum Memesan Kamar</p>
                <div class="pt-1">
                    <button type="button" @click="showNoBookingModal = false"
                        class="px-5 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endteleport

    <!-- POP-UP SUDAH MEMBAYAR MASA SEWA KONTRAK -->
    @teleport('body')
        <div x-show="showAlreadyPaidModal" x-cloak
             class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity" @click="showAlreadyPaidModal = false"></div>
            <div class="relative z-10 w-full max-w-sm rounded-2xl bg-[#FAF6EE] p-6 text-center shadow-[0_12px_32px_rgba(45,35,28,0.16)] space-y-4">
                <div class="w-12 h-12 rounded-xl bg-[#EFE4D4] text-[#8F6547] mx-auto flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <p class="text-sm font-semibold text-[#2D231C]">Anda sudah membayar masa sewa kontrak</p>
                <div class="pt-1">
                    <button type="button" @click="showAlreadyPaidModal = false"
                        class="px-5 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endteleport

    <!-- NOTIFIKASI SUKSES / PERPANJANGAN -->
    @if(session()->has('success') || session()->has('renewal_message'))
        <div class="p-3.5 rounded-xl bg-[#EBF2E6] text-[#3F5E30] text-xs font-medium flex items-center gap-2.5">
            <svg class="w-4 h-4 text-[#5B8552] shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <div>{{ session('success') ?? session('renewal_message') }}</div>
        </div>
    @endif

    <!-- PERINGATAN SISA PELUNASAN DP -->
    @if($dpBookingPendingSettlement)
        <div class="p-4 rounded-2xl bg-[#F7ECD9] text-[#2D231C]">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-[#C2812E] text-[#FAF6EE] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <span class="px-2 py-0.5 rounded-md text-xs font-medium bg-[#C2812E]/15 text-[#8A5A19]">Penting</span>
                        <h3 class="text-sm font-semibold text-[#2D231C] mt-1">Anda Memiliki Sisa Tagihan Pelunasan</h3>
                        <p class="text-xs text-[#5C402C] mt-0.5 leading-relaxed">
                            DP untuk <strong class="font-semibold">Kamar {{ $dpBookingPendingSettlement->room->room_number }}</strong> telah diterima. Mohon lunasi sisa tagihan sebesar <strong class="text-[#9E4735] font-semibold tabular-nums">{{ $dpBookingPendingSettlement->formatted_remaining_amount }}</strong> sebelum <span class="tabular-nums">{{ $dpBookingPendingSettlement->start_date->format('d M Y') }}</span>.
                        </p>
                    </div>
                </div>
                <button wire:click="openUploadModal" class="px-4 py-2 rounded-lg bg-[#A67B5B] hover:bg-[#8F6547] text-[#FAF6EE] font-semibold text-xs shrink-0 transition-colors cursor-pointer">
                    Upload Pelunasan
                </button>
            </div>
        </div>
    @endif

    <!-- BAGIAN 1: INFORMASI KAMAR & MASA SEWA SAYA -->
    <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden">
        <div class="px-5 py-3.5 bg-[#F3ECE0] border-b border-[#2D231C]/8 flex items-center justify-between">
            <h3 class="text-xs font-semibold text-[#5C402C]">Informasi Kamar</h3>
        </div>

        <div class="p-5">
            @if($activeBooking)
                @php
                    $daysRemaining = $activeBooking->end_date
                        ? \Carbon\Carbon::today()->startOfDay()->diffInDays($activeBooking->end_date->copy()->startOfDay(), false)
                        : null;
                    $canConfirmRenewal = !is_null($daysRemaining) && $daysRemaining <= 14 && $daysRemaining >= 0;
                @endphp

                <div class="flex flex-col sm:flex-row gap-5">
                    <div class="w-full sm:w-44 h-32 rounded-xl overflow-hidden bg-[#EFE4D4] shrink-0 relative">
                        <img src="{{ $activeBooking->room->main_image_url }}" alt="Kamar" class="w-full h-full object-cover">
                        <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded-md text-xs font-medium bg-[#2D231C]/75 text-[#FAF6EE] tabular-nums">
                            Lantai {{ $activeBooking->room->floor }}
                        </span>
                    </div>

                    <div class="flex-1 space-y-3">
                        <div>
                            <span class="text-xs font-medium text-[#8F6547]">{{ $activeBooking->room->room_type }}</span>
                            <h4 class="text-base font-semibold text-[#2D231C] tabular-nums">{{ $activeBooking->room->name }} (No. {{ $activeBooking->room->room_number }})</h4>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                            <div class="p-3 rounded-xl bg-[#F3ECE0]">
                                <span class="text-[#7A6A5C] block text-xs font-medium">Tanggal Mulai</span>
                                <span class="font-semibold text-[#2D231C] tabular-nums">{{ $activeBooking->start_date->format('d M Y') }}</span>
                            </div>
                            <div class="p-3 rounded-xl bg-[#F3ECE0]">
                                <span class="text-[#7A6A5C] block text-xs font-medium">Tanggal Berakhir</span>
                                <span class="font-semibold text-[#2D231C] tabular-nums">{{ $activeBooking->end_date->format('d M Y') }}</span>
                            </div>
                            <div class="p-3 rounded-xl bg-[#F3ECE0]">
                                <span class="text-[#7A6A5C] block text-xs font-medium">Durasi Sewa</span>
                                <span class="font-semibold text-[#2D231C] tabular-nums">{{ $activeBooking->duration_months }} Bulan</span>
                            </div>
                            <div class="p-3 rounded-xl bg-[#F3ECE0]">
                                <span class="text-[#7A6A5C] block text-xs font-medium">Skema Bayar</span>
                                <span class="font-semibold text-[#2D231C]">{{ $activeBooking->payment_scheme === 'dp' ? 'DP 50%' : 'Lunas Penuh' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                @if($canConfirmRenewal)
                    <!-- Konfirmasi Perpanjangan Sewa (Muncul saat sisa masa sewa <= 2 minggu / 14 hari) -->
                    <div x-data="{
                        renewalChoice: null,
                        confirmAction() {
                            if (!this.renewalChoice) return;
                            $wire.confirmRenewal({{ $activeBooking->id }}, this.renewalChoice);
                            this.renewalChoice = null;
                        }
                    }" class="mt-4 bg-[#F3ECE0] rounded-xl p-3.5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold text-[#2D231C]">Status Rencana Sewa Mendatang</p>
                                <div class="flex flex-wrap items-center gap-2 mt-1">
                                    <span class="px-2.5 py-0.5 rounded-md text-xs font-medium
                                        {{ $activeBooking->renewal_status === 'renewing' ? 'bg-[#EBF2E6] text-[#3F5E30]' : ($activeBooking->renewal_status === 'moving_out' ? 'bg-[#F9E6E2] text-[#9E4735]' : 'bg-[#EFE4D4] text-[#5C402C]') }}">
                                        {{ $activeBooking->renewal_status_label }}
                                    </span>
                                    <span class="text-xs text-[#7A6A5C]">Membantu penentuan antrian calon penghuni baru</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button" @click="renewalChoice = 'renewing'"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors cursor-pointer {{ $activeBooking->renewal_status === 'renewing' ? 'bg-[#5B8552] text-[#FAF6EE]' : 'bg-[#FAF6EE] text-[#3F5E30] hover:bg-[#EBF2E6]' }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    Ingin Perpanjang
                                </button>
                                <button type="button" @click="renewalChoice = 'moving_out'"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors cursor-pointer {{ $activeBooking->renewal_status === 'moving_out' ? 'bg-[#9E4735] text-[#FAF6EE]' : 'bg-[#FAF6EE] text-[#9E4735] hover:bg-[#F9E6E2]' }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    Rencana Pindah
                                </button>
                            </div>
                        </div>

                        <!-- POP-UP KONFIRMASI PERPANJANGAN / RENCANA PINDAH -->
                        @teleport('body')
                            <div x-show="renewalChoice !== null" x-cloak
                                 class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6"
                                 role="dialog" aria-modal="true">
                                <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity"
                                     @click="renewalChoice = null"></div>

                                <div class="relative z-10 w-full max-w-sm rounded-2xl bg-[#FAF6EE] shadow-[0_12px_32px_rgba(45,35,28,0.16)] overflow-hidden text-center">
                                    <div :class="renewalChoice === 'renewing' ? 'bg-[#5B8552]' : 'bg-[#9E4735]'"
                                         class="px-5 py-3.5 text-[#FAF6EE] flex items-center justify-between gap-3">
                                        <h3 class="text-sm font-semibold"
                                            x-text="renewalChoice === 'renewing' ? 'Konfirmasi Perpanjang Sewa' : 'Konfirmasi Rencana Pindah'"></h3>
                                        <button type="button" @click="renewalChoice = null"
                                            class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] p-1 cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="p-5 space-y-4 text-xs text-[#2D231C]">
                                        <div :class="renewalChoice === 'renewing' ? 'bg-[#EBF2E6] text-[#3F5E30]' : 'bg-[#F9E6E2] text-[#9E4735]'"
                                             class="w-12 h-12 rounded-xl mx-auto flex items-center justify-center">
                                            <svg x-show="renewalChoice === 'renewing'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <svg x-show="renewalChoice === 'moving_out'" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                            </svg>
                                        </div>

                                        <div class="space-y-1">
                                            <p class="text-sm font-semibold text-[#2D231C]"
                                               x-text="renewalChoice === 'renewing'
                                                   ? 'Apakah Anda yakin ingin memperpanjang sewa kamar ini?'
                                                   : 'Apakah Anda yakin berencana pindah setelah masa sewa berakhir?'"></p>
                                            <p class="text-xs text-[#7A6A5C] leading-relaxed"
                                               x-text="renewalChoice === 'renewing'
                                                   ? 'Status rencana sewa Anda akan dicatat sebagai ingin perpanjang.'
                                                   : 'Status rencana sewa Anda akan dicatat sebagai rencana pindah dan membuka antrian kamar.'"></p>
                                        </div>

                                        <div class="pt-1 flex items-center justify-center gap-3">
                                            <button type="button" @click="confirmAction()"
                                                :class="renewalChoice === 'renewing' ? 'bg-[#5B8552] hover:bg-[#496D41]' : 'bg-[#9E4735] hover:bg-[#823828]'"
                                                class="px-5 py-2 rounded-lg text-[#FAF6EE] font-semibold text-xs transition-colors cursor-pointer">
                                                Ya
                                            </button>
                                            <button type="button" @click="renewalChoice = null"
                                                class="px-5 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                                                Tidak
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endteleport
                    </div>
                @endif
            @else
                <div class="py-8 text-center text-[#7A6A5C] space-y-2.5">
                    <p class="text-xs font-semibold text-[#2D231C]">Anda belum memiliki kamar sewa aktif saat ini</p>
                    <p class="text-xs text-[#7A6A5C] max-w-sm mx-auto">Silakan lihat katalog kamar di halaman utama untuk memilih kamar dan mengajukan sewa baru.</p>
                    <div class="pt-1">
                        <a href="{{ route('home') }}#katalog" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] text-xs font-semibold hover:bg-[#8F6547] transition-colors">
                            Cari Kamar Tersedia
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- PENGAJUAN SEWA & ANTRIAN (JIKA ADA) -->
    @if(count($waitingBookings) > 0)
        <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden">
            <div class="px-5 py-3.5 bg-[#F3ECE0] border-b border-[#2D231C]/8 flex items-center gap-2">
                <svg class="w-4 h-4 text-[#7A6A5C]" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <h3 class="text-xs font-semibold text-[#5C402C]">Status Pengajuan Sewa & Antrian Anda</h3>
            </div>
            <div class="divide-y divide-[#2D231C]/8 px-5">
                @foreach($waitingBookings as $wb)
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono font-semibold text-xs bg-[#EFE4D4] px-2 py-0.5 rounded-md text-[#5C402C] whitespace-nowrap tabular-nums">{{ $wb->booking_code }}</span>
                                <h4 class="font-semibold text-xs text-[#2D231C] tabular-nums">{{ $wb->room->name }} (No. {{ $wb->room->room_number }})</h4>
                            </div>
                            <p class="text-xs text-[#7A6A5C] mt-1 tabular-nums">
                                {{ $wb->start_date->format('d M Y') }} s.d. {{ $wb->end_date->format('d M Y') }} ({{ $wb->duration_months }} Bulan) • Total: <strong class="font-semibold text-[#2D231C]">{{ $wb->formatted_total_price }}</strong>
                            </p>
                        </div>
                        <div class="flex items-center gap-2 self-start sm:self-center">
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-medium whitespace-nowrap {{ $wb->status === 'waiting_renewal_confirmation' ? 'bg-[#F7ECD9] text-[#8A5A19]' : 'bg-[#EFE4D4] text-[#5C402C]' }}">
                                {{ $wb->status_label }}
                            </span>
                            @if(in_array($wb->status, ['pending_payment', 'waiting_renewal_confirmation']))
                                <button type="button"
                                    wire:click="openCancelModal({{ $wb->id }})"
                                    title="Batal Memesan Kamar"
                                    class="w-7 h-7 rounded-lg bg-[#F9E6E2] text-[#9E4735] hover:bg-[#9E4735] hover:text-[#FAF6EE] flex items-center justify-center transition-colors cursor-pointer shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- POP-UP KONFIRMASI & FORM ALASAN BATAL MEMESAN -->
    @if($showCancelModal)
        @teleport('body')
            <div wire:key="cancel-modal-{{ $cancellingBookingId }}"
                 x-data="{ confirmedCancel: @js($errors->has('cancelReason')) }"
                 class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6"
                 role="dialog" aria-modal="true">
                <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity"
                     wire:click="closeCancelModal"></div>

                <div class="relative z-10 w-full max-w-md rounded-2xl bg-[#FAF6EE] shadow-[0_12px_32px_rgba(45,35,28,0.16)] overflow-hidden text-left">
                    <div class="px-5 py-3.5 bg-[#9E4735] text-[#FAF6EE] flex items-center justify-between gap-3">
                        <h3 class="text-sm font-semibold">Batalkan Pemesanan Kamar</h3>
                        <button type="button" wire:click="closeCancelModal"
                            class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] p-1 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-5 space-y-4 text-xs text-[#2D231C]">
                        <div x-show="!confirmedCancel" class="space-y-4 text-center py-2">
                            <div class="w-12 h-12 rounded-xl bg-[#F9E6E2] text-[#9E4735] mx-auto flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-[#2D231C]">
                                Apakah Anda yakin batal memesan kamar?
                            </p>
                            <div class="pt-2 flex items-center justify-center gap-3">
                                <button type="button" @click="confirmedCancel = true"
                                    class="px-5 py-2 rounded-lg bg-[#9E4735] text-[#FAF6EE] font-semibold text-xs hover:bg-[#823828] transition-colors cursor-pointer">
                                    Ya
                                </button>
                                <button type="button" wire:click="closeCancelModal"
                                    class="px-5 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                                    Tidak
                                </button>
                            </div>
                        </div>

                        <form x-show="confirmedCancel" x-cloak wire:submit.prevent="cancelBooking" class="space-y-4">
                            <div>
                                <label class="block text-xs font-medium text-[#2D231C] mb-1.5">
                                    Alasan batal memesan <span class="text-[#9E4735]">*</span>
                                </label>
                                <textarea wire:model="cancelReason" rows="3" required
                                    placeholder="Tuliskan alasan Anda membatalkan pemesanan kamar..."
                                    class="w-full px-3 py-2.5 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] placeholder-[#7A6A5C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#9E4735]/30"></textarea>
                                @error('cancelReason')
                                    <span class="text-xs text-[#9E4735] mt-1 block font-medium">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="pt-3 border-t border-[#2D231C]/8 flex items-center justify-end gap-2">
                                <button type="button" @click="confirmedCancel = false"
                                    class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                                    Kembali
                                </button>
                                <button type="submit" wire:loading.attr="disabled"
                                    class="px-4 py-2 rounded-lg bg-[#9E4735] text-[#FAF6EE] font-semibold text-xs hover:bg-[#823828] transition-colors cursor-pointer">
                                    Konfirmasi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endteleport
    @endif

    <!-- BAGIAN 2: REKENING TUJUAN -->
    <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] p-5 space-y-3">
        <h3 class="text-xs font-semibold text-[#5C402C]">Rekening Bank Pengelola</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            @foreach($bankAccounts as $bank)
                <div class="p-3.5 rounded-xl bg-[#F3ECE0]" x-data="{ copied: false }">
                    <span class="text-xs font-medium text-[#8F6547]">{{ $bank->bank_name }}</span>
                    <div class="flex items-center justify-between gap-2 mt-0.5">
                        <p class="text-sm font-mono font-semibold text-[#2D231C] tabular-nums">{{ $bank->account_number }}</p>
                        <button type="button"
                                @click="navigator.clipboard.writeText('{{ $bank->account_number }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                class="p-1.5 rounded-lg text-[#7A6A5C] hover:text-[#2D231C] hover:bg-[#EFE4D4] transition-colors cursor-pointer shrink-0"
                                title="Salin nomor rekening">
                            <svg x-show="!copied" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <svg x-show="copied" x-cloak class="w-4 h-4 text-[#3F5E30]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>
                    </div>
                    <p class="text-xs text-[#7A6A5C] mt-0.5 truncate">a.n. {{ $bank->account_holder }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- TABEL HISTORI & BUKTI PEMBAYARAN -->
    <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden">
        <div class="px-5 py-3.5 bg-[#F3ECE0] border-b border-[#2D231C]/8 flex items-center justify-between">
            <h3 class="text-xs font-semibold text-[#5C402C]">Histori Pembayaran</h3>
        </div>

        <div class="overflow-x-auto
                    [&::-webkit-scrollbar]:h-2
                    [&::-webkit-scrollbar-track]:bg-[#F3ECE0]
                    [&::-webkit-scrollbar-thumb]:bg-[#C9B49A]
                    [&::-webkit-scrollbar-thumb]:rounded-full
                    hover:[&::-webkit-scrollbar-thumb]:bg-[#A67B5B]">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#F3ECE0]/70 text-[#7A6A5C] text-xs font-medium border-b border-[#2D231C]/8 whitespace-nowrap">
                        <th class="px-5 py-3 min-w-[180px]">Kamar</th>
                        <th class="px-5 py-3 min-w-[175px]">Tipe Pembayaran</th>
                        <th class="px-5 py-3 min-w-[125px]">Nominal</th>
                        <th class="px-5 py-3 min-w-[130px]">Tanggal Transfer</th>
                        <th class="px-5 py-3 min-w-[115px]">Bukti Foto</th>
                        <th class="px-5 py-3 min-w-[135px]">Status Verifikasi</th>
                        <th class="px-5 py-3 min-w-[160px]">Catatan Pengelola</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#2D231C]/8 text-[#2D231C]">
                    @forelse($payments as $p)
                        <tr class="hover:bg-[#F3ECE0]/50 transition-colors">
                            <td class="px-5 py-3.5 align-top">
                                <span class="inline-block font-mono font-medium text-xs bg-[#EFE4D4] text-[#5C402C] px-2.5 py-0.5 rounded-md whitespace-nowrap tabular-nums">
                                    {{ $p->booking->booking_code ?? '-' }}
                                </span>
                                <div class="text-xs font-semibold text-[#2D231C] mt-1.5 leading-snug">
                                    {{ $p->booking->room->name ?? 'Kamar Kost' }}
                                </div>
                            </td>
                            <td class="px-5 py-3.5 align-top">
                                <span class="font-semibold text-[#2D231C] block">{{ $p->payment_type_label }}</span>
                                <span class="block text-xs text-[#7A6A5C] mt-0.5 leading-relaxed">
                                    {{ $p->sender_name ? "Pengirim: {$p->sender_name} ({$p->sender_bank})" : 'Belum ada data pengirim' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 align-top font-semibold text-[#2D231C] whitespace-nowrap tabular-nums">
                                {{ $p->formatted_amount }}
                            </td>
                            <td class="px-5 py-3.5 align-top text-[#5C402C] whitespace-nowrap tabular-nums">
                                {{ $p->payment_date ? $p->payment_date->format('d M Y') : '-' }}
                            </td>
                            <td class="px-5 py-3.5 align-top whitespace-nowrap">
                                @if($p->proof_image)
                                    <a href="{{ $p->proof_image_url }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-medium text-xs hover:bg-[#E2D6C3] transition-colors">
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-xs text-[#7A6A5C]">Belum diunggah</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 align-top whitespace-nowrap">
                                @if(empty($p->proof_image))
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EFE4D4] text-[#5C402C]">Belum Ada</span>
                                @elseif($p->status === 'approved')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EBF2E6] text-[#3F5E30]">
                                        <svg class="w-3.5 h-3.5 text-[#5B8552]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        Disetujui
                                    </span>
                                @elseif($p->status === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F7ECD9] text-[#8A5A19]">Diproses</span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F9E6E2] text-[#9E4735]">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        Ditolak
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 align-top text-xs text-[#7A6A5C] leading-relaxed">
                                {{ $p->admin_notes ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-[#7A6A5C] text-xs">
                                Belum ada riwayat transaksi pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-[#2D231C]/8 bg-[#F3ECE0]/40">
            {{ $payments->links() }}
        </div>
    </div>

    <!-- MODAL FORM UNGGAH BUKTI TRANSFER -->
    @if($showUploadModal)
        @teleport('body')
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                <!-- Backdrop -->
                <div class="fixed inset-0 bg-[#2D231C]/50 transition-opacity" wire:click="$set('showUploadModal', false)"></div>

                <!-- Kotak Modal Tengah -->
                <div class="relative z-10 w-full max-w-lg max-h-[82dvh] flex flex-col overflow-hidden rounded-2xl bg-[#FAF6EE] text-left shadow-[0_12px_32px_rgba(45,35,28,0.16)]">

                    <div class="px-5 py-3.5 bg-[#A67B5B] text-[#FAF6EE] flex items-center justify-between gap-3 shrink-0">
                        <div>
                            <span class="text-xs font-medium text-[#FAF6EE]/85 block">Verifikasi Transaksi</span>
                            <h3 class="text-sm font-semibold text-[#FAF6EE]">Unggah Bukti Pembayaran</h3>
                        </div>
                        <button type="button" wire:click="$set('showUploadModal', false)" class="text-[#FAF6EE]/80 hover:text-[#FAF6EE] p-1 cursor-pointer shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Form dengan Scrollbar -->
                    <form wire:submit.prevent="submitPayment"
                          class="p-5 space-y-4 text-xs text-[#2D231C] overflow-y-auto flex-1
                                 [&::-webkit-scrollbar]:w-2
                                 [&::-webkit-scrollbar-track]:bg-[#F3ECE0]
                                 [&::-webkit-scrollbar-thumb]:bg-[#C9B49A]
                                 [&::-webkit-scrollbar-thumb]:rounded-full
                                 [&::-webkit-scrollbar-thumb]:border-2
                                 [&::-webkit-scrollbar-thumb]:border-[#F3ECE0]
                                 hover:[&::-webkit-scrollbar-thumb]:bg-[#A67B5B]">

                        <div>
                            <label class="block text-xs font-medium text-[#2D231C] mb-1.5">Pilih Tagihan Booking <span class="text-[#9E4735]">*</span></label>
                            <select wire:model.live="selectedBookingId" class="w-full px-3 py-2.5 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                <option value="">-- Pilih Booking Kamar --</option>
                                @foreach($payableBookings as $b)
                                    <option value="{{ $b->id }}">
                                        {{ $b->booking_code }} - {{ $b->room->name }} (Status: {{ $b->status_label }})
                                    </option>
                                @endforeach
                            </select>
                            @error('selectedBookingId') <span class="text-xs text-[#9E4735] mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block text-xs font-medium text-[#2D231C] mb-1.5">Jenis Pembayaran <span class="text-[#9E4735]">*</span></label>
                                <select wire:model.live="paymentType" class="w-full px-3 py-2.5 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                    <option value="full">Bayar Lunas</option>
                                    <option value="dp">Uang Muka (DP 50%)</option>
                                    <option value="settlement">Pelunasan Sisa</option>
                                </select>
                                @error('paymentType') <span class="text-xs text-[#9E4735] mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div x-data="{
                                rawAmount: @entangle('amount'),
                                formatted: '',
                                init() {
                                    this.syncFromRaw(this.rawAmount);
                                    this.$watch('rawAmount', value => this.syncFromRaw(value));
                                },
                                syncFromRaw(val) {
                                    let digits = String(val ?? '').replace(/\D/g, '');
                                    this.formatted = digits ? digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
                                },
                                onInput(e) {
                                    let digits = e.target.value.replace(/\D/g, '');
                                    this.rawAmount = digits ? parseInt(digits, 10) : '';
                                    this.formatted = digits ? digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
                                }
                            }">
                                <label class="block text-xs font-medium text-[#2D231C] mb-1.5">Nominal Transfer (Rp) <span class="text-[#9E4735]">*</span></label>
                                <input type="text" inputmode="numeric" :value="formatted" @input="onInput($event)" placeholder="0" class="w-full px-3 py-2.5 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-xs font-semibold text-[#2D231C] tabular-nums outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                @error('amount') <span class="text-xs text-[#9E4735] mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-[#2D231C] mb-1.5">Ditransfer ke Rekening <span class="text-[#9E4735]">*</span></label>
                            <select wire:model="bankAccountId" class="w-full px-3 py-2.5 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                @foreach($bankAccounts as $bank)
                                    <option value="{{ $bank->id }}">
                                        {{ $bank->bank_name }} - {{ $bank->account_number }} a.n. {{ $bank->account_holder }}
                                    </option>
                                @endforeach
                            </select>
                            @error('bankAccountId') <span class="text-xs text-[#9E4735] mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block text-xs font-medium text-[#2D231C] mb-1.5">Nama Pemilik Rekening <span class="text-[#9E4735]">*</span></label>
                                <input type="text" wire:model="senderName" placeholder="Contoh: Ahmad Pratama" class="w-full px-3 py-2.5 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] placeholder-[#7A6A5C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                @error('senderName') <span class="text-xs text-[#9E4735] mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-[#2D231C] mb-1.5">Bank Pengirim <span class="text-[#9E4735]">*</span></label>
                                <input type="text" wire:model="senderBank" placeholder="Contoh: BCA / Mandiri" class="w-full px-3 py-2.5 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] placeholder-[#7A6A5C] text-xs outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                                @error('senderBank') <span class="text-xs text-[#9E4735] mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-[#2D231C] mb-1.5">Tanggal Transfer <span class="text-[#9E4735]">*</span></label>
                            <input type="date" wire:model="paymentDate" class="w-full px-3 py-2.5 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-[#2D231C] text-xs tabular-nums outline-none focus:bg-[#FAF6EE] focus:ring-2 focus:ring-[#A67B5B]/30">
                            @error('paymentDate') <span class="text-xs text-[#9E4735] mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-[#2D231C] mb-1.5">Foto Bukti Transfer (Resi/Struk/Screenshot) <span class="text-[#9E4735]">*</span></label>
                            <input type="file" wire:model="proofImage" accept="image/*" class="w-full px-3 py-2 rounded-lg border border-[#2D231C]/10 bg-[#F3ECE0]/70 text-xs text-[#5C402C] file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-[#EFE4D4] file:text-[#5C402C] hover:file:bg-[#E2D6C3]">
                            <span wire:loading wire:target="proofImage" class="text-xs text-[#8F6547] mt-1 block">Mengunggah gambar...</span>
                            @error('proofImage') <span class="text-xs text-[#9E4735] mt-1 block">{{ $message }}</span> @enderror

                            @if ($proofImage)
                                <div class="mt-2.5 text-xs text-[#7A6A5C]">
                                    Pratinjau:
                                    <img src="{{ $proofImage->temporaryUrl() }}" class="mt-1.5 h-24 rounded-lg object-cover">
                                </div>
                            @endif
                        </div>

                        <div class="pt-4 border-t border-[#2D231C]/8 flex items-center justify-end gap-2.5">
                            <button type="button" wire:click="$set('showUploadModal', false)" class="px-4 py-2 rounded-lg bg-[#EFE4D4] text-[#5C402C] font-semibold text-xs hover:bg-[#E2D6C3] transition-colors cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" wire:loading.attr="disabled" class="px-4 py-2 rounded-lg bg-[#A67B5B] text-[#FAF6EE] font-semibold text-xs hover:bg-[#8F6547] transition-colors cursor-pointer">
                                Kirim Bukti Transfer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endteleport
    @endif
</div>
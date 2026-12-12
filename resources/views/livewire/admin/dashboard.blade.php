<div class="space-y-6">

    <!-- BARIS 1: 4 TOP KPI CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        <!-- Card 1: Total Kamar -->
        <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <div class="text-2xl font-semibold text-[#2D231C] leading-tight tabular-nums">
                        {{ $occupiedRooms }} <span class="text-sm font-medium text-[#7A6A5C]">/ {{ $totalRooms }}</span>
                    </div>
                    <p class="text-xs font-medium text-[#7A6A5C] mt-1">Kamar Terisi</p>
                </div>
                <div class="w-9 h-9 rounded-lg bg-[#EFE4D4] text-[#8F6547] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
            <div class="mt-3.5 pt-2.5 border-t border-[#2D231C]/8 flex items-center justify-between text-xs">
                <span class="font-medium text-[#3F5E30] tabular-nums">{{ $availableRooms }} kamar tersedia</span>
                <a href="{{ route('admin.rooms') }}" class="text-[#8F6547] hover:text-[#2D231C] hover:underline font-medium">Detail</a>
            </div>
        </div>

        <!-- Card 2: Pendapatan Bulan Ini -->
        <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <div class="text-2xl font-semibold text-[#2D231C] leading-tight truncate tabular-nums">
                        Rp {{ number_format($currentMonthRevenue, 0, ',', '.') }}
                    </div>
                    <p class="text-xs font-medium text-[#7A6A5C] mt-1">Pendapatan Bulan Ini</p>
                </div>
                <div class="w-9 h-9 rounded-lg bg-[#EBF2E6] text-[#3F5E30] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-3.5 pt-2.5 border-t border-[#2D231C]/8 flex items-center justify-between text-xs">
                <span class="text-[#7A6A5C] tabular-nums">Total kas: <strong class="font-semibold text-[#2D231C]">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong></span>
            </div>
        </div>

        <!-- Card 3: Verifikasi & Sisa DP -->
        <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <div class="text-2xl font-semibold text-[#8A5A19] leading-tight tabular-nums">
                        {{ $pendingPaymentsCount }}
                    </div>
                    <p class="text-xs font-medium text-[#7A6A5C] mt-1">Menunggu Verifikasi</p>
                </div>
                <div class="w-9 h-9 rounded-lg bg-[#F7ECD9] text-[#8A5A19] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
            <div class="mt-3.5 pt-2.5 border-t border-[#2D231C]/8 flex items-center justify-between text-xs">
                <span class="text-[#7A6A5C] tabular-nums">{{ $unpaidDpBookings->count() }} penyewa belum lunas DP</span>
                <a href="{{ route('admin.payments') }}" class="text-[#8F6547] hover:text-[#2D231C] hover:underline font-medium">Cek</a>
            </div>
        </div>

        <!-- Card 4: Masa Sewa Hampir Habis & Kerusakan -->
        <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <div class="text-2xl font-semibold text-[#9E4735] leading-tight tabular-nums">
                        {{ $expiringBookings->count() }}
                    </div>
                    <p class="text-xs font-medium text-[#7A6A5C] mt-1">Sewa Segera Berakhir</p>
                </div>
                <div class="w-9 h-9 rounded-lg bg-[#F9E6E2] text-[#9E4735] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-3.5 pt-2.5 border-t border-[#2D231C]/8 flex items-center justify-between text-xs">
                <span class="text-[#9E4735] font-medium tabular-nums">{{ $pendingDamagesCount }} laporan kerusakan aktif</span>
                <a href="{{ route('admin.damages') }}" class="text-[#8F6547] hover:text-[#2D231C] hover:underline font-medium">Lihat</a>
            </div>
        </div>

    </div>

    <!-- BARIS 2: BELUM MELUNASI SISA DP & MASA SEWA SEGERA BERAKHIR -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        <!-- Kiri: Belum Melunasi Sisa DP -->
        <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-[#2D231C]/8 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-semibold text-[#2D231C]">Belum Melunasi Sisa DP</h3>
                        @if($unpaidDpBookings->count() > 0)
                            <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-[#F9E6E2] text-[#9E4735] tabular-nums">
                                {{ $unpaidDpBookings->count() }}
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-[#7A6A5C] mt-0.5">Penyewa skema DP yang masih memiliki sisa tagihan</p>
                </div>
                <a href="{{ route('admin.payments') }}" class="text-xs font-medium text-[#8F6547] hover:text-[#2D231C] hover:underline shrink-0">
                    Lihat Semua
                </a>
            </div>

            <div class="divide-y divide-[#2D231C]/8 flex-1">
                @forelse($unpaidDpBookings as $dp)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4 hover:bg-[#F3ECE0]/50 transition-colors">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-semibold text-xs text-[#2D231C] truncate">{{ $dp->user->name ?? '-' }}</span>
                                <span class="px-2 py-0.5 rounded-md bg-[#EFE4D4] text-[#5C402C] font-mono font-medium text-xs shrink-0 tabular-nums">
                                    {{ $dp->room->room_number ?? '-' }}
                                </span>
                            </div>
                            <p class="text-xs text-[#7A6A5C] mt-1 truncate tabular-nums">
                                <span class="font-mono text-[#5C402C]">{{ $dp->booking_code }}</span>
                                <span class="mx-1">•</span>
                                Mulai {{ $dp->start_date ? $dp->start_date->format('d M Y') : '-' }}
                            </p>
                        </div>

                        <div class="text-right shrink-0">
                            <span class="font-semibold text-xs text-[#9E4735] block whitespace-nowrap tabular-nums">
                                Rp {{ number_format($dp->remaining_amount, 0, ',', '.') }}
                            </span>
                            <span class="inline-block mt-1 px-2 py-0.5 rounded-md text-[11px] font-medium bg-[#F9E6E2] text-[#9E4735] whitespace-nowrap">
                                Belum Lunas
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="py-10 px-5 text-center text-[#7A6A5C] text-xs">
                        Tidak ada penyewa dengan tunggakan pelunasan DP.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Kanan: Masa Sewa Segera Berakhir -->
        <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-[#2D231C]/8 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-semibold text-[#2D231C]">Masa Sewa Segera Berakhir</h3>
                        @if($expiringBookings->count() > 0)
                            <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-[#F7ECD9] text-[#8A5A19] tabular-nums">
                                {{ $expiringBookings->count() }}
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-[#7A6A5C] mt-0.5">Kontrak kamar berakhir dalam 30 hari ke depan</p>
                </div>
                <a href="{{ route('admin.tenants') }}" class="text-xs font-medium text-[#8F6547] hover:text-[#2D231C] hover:underline shrink-0">
                    Lihat Semua
                </a>
            </div>

            <div class="divide-y divide-[#2D231C]/8 flex-1">
                @forelse($expiringBookings as $exp)
                    @php
                        $daysLeft = (int) now()->startOfDay()->diffInDays($exp->end_date->startOfDay(), false);
                    @endphp
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4 hover:bg-[#F3ECE0]/50 transition-colors">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-semibold text-xs text-[#2D231C] truncate">{{ $exp->user->name ?? '-' }}</span>
                                <span class="px-2 py-0.5 rounded-md bg-[#EFE4D4] text-[#5C402C] font-mono font-medium text-xs shrink-0 tabular-nums">
                                    {{ $exp->room->room_number ?? '-' }}
                                </span>
                            </div>
                            <p class="text-xs text-[#7A6A5C] mt-1 tabular-nums">
                                Berakhir: <strong class="font-semibold text-[#2D231C]">{{ $exp->end_date->format('d M Y') }}</strong>
                                <span class="mx-1">•</span>
                                @if($exp->renewal_status === 'renewing')
                                    <span class="text-[#3F5E30] font-medium">Akan Perpanjang</span>
                                @elseif($exp->renewal_status === 'moving_out')
                                    <span class="text-[#9E4735] font-medium">Akan Pindah</span>
                                @else
                                    <span class="text-[#8A5A19]">Belum Konfirmasi</span>
                                @endif
                            </p>
                        </div>

                        <div class="text-right shrink-0">
                            @if($daysLeft < 0)
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#9E4735] text-[#FAF6EE] whitespace-nowrap tabular-nums">
                                    Lewat {{ abs($daysLeft) }} hari
                                </span>
                            @elseif($daysLeft === 0)
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#9E4735] text-[#FAF6EE] whitespace-nowrap">
                                    Berakhir Hari Ini
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F7ECD9] text-[#8A5A19] whitespace-nowrap tabular-nums">
                                    {{ $daysLeft }} hari lagi
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-10 px-5 text-center text-[#7A6A5C] text-xs">
                        Tidak ada masa sewa yang berakhir dalam 30 hari ke depan.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- BARIS 3: PEMBAYARAN TERBARU & LAPORAN KERUSAKAN -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        <!-- Pembayaran Masuk Terbaru -->
        <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-[#2D231C]/8 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-[#2D231C]">Pembayaran Masuk Terbaru</h3>
                    <p class="text-xs text-[#7A6A5C] mt-0.5">Bukti transfer yang baru diunggah penyewa</p>
                </div>
                <a href="{{ route('admin.payments') }}" class="text-xs font-medium text-[#8F6547] hover:text-[#2D231C] hover:underline shrink-0">
                    Lihat Semua
                </a>
            </div>

            <div class="divide-y divide-[#2D231C]/8 flex-1">
                @forelse($recentPayments as $p)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4 hover:bg-[#F3ECE0]/50 transition-colors">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-xs text-[#2D231C] whitespace-nowrap tabular-nums">{{ $p->formatted_amount }}</span>
                                <span class="text-xs text-[#7A6A5C] truncate">({{ $p->payment_type_label }})</span>
                            </div>
                            <p class="text-xs text-[#7A6A5C] mt-0.5 truncate tabular-nums">
                                {{ $p->user->name ?? 'Penyewa' }} • Kamar {{ $p->booking->room->room_number ?? '-' }}
                            </p>
                        </div>

                        <div class="shrink-0">
                            @if($p->status === 'approved')
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#EBF2E6] text-[#3F5E30] whitespace-nowrap">Diterima</span>
                            @elseif($p->status === 'pending')
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F7ECD9] text-[#8A5A19] whitespace-nowrap">Perlu Verifikasi</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F9E6E2] text-[#9E4735] whitespace-nowrap">Ditolak</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-10 px-5 text-center text-[#7A6A5C] text-xs">
                        Belum ada transaksi pembayaran masuk.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Laporan Kerusakan Fasilitas -->
        <div class="bg-[#FAF6EE] rounded-2xl shadow-[0_1px_3px_rgba(45,35,28,0.06)] overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-[#2D231C]/8 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-[#2D231C]">Laporan Kerusakan Fasilitas</h3>
                    <p class="text-xs text-[#7A6A5C] mt-0.5">Komplain fasilitas aktif yang perlu ditangani</p>
                </div>
                <a href="{{ route('admin.damages') }}" class="text-xs font-medium text-[#8F6547] hover:text-[#2D231C] hover:underline shrink-0">
                    Lihat Semua
                </a>
            </div>

            <div class="divide-y divide-[#2D231C]/8 flex-1">
                @forelse($recentDamages as $d)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4 hover:bg-[#F3ECE0]/50 transition-colors">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-xs text-[#2D231C] truncate">{{ $d->facility_name }}</span>
                                <span class="text-xs text-[#7A6A5C] shrink-0 tabular-nums">• Kamar {{ $d->room->room_number ?? '-' }}</span>
                            </div>
                            <p class="text-xs text-[#5C402C] mt-0.5 truncate">{{ $d->description }}</p>
                        </div>

                        <div class="shrink-0">
                            <span class="px-2.5 py-0.5 rounded-md text-xs font-medium whitespace-nowrap {{ $d->status === 'in_progress' ? 'bg-[#F7ECD9] text-[#8A5A19]' : 'bg-[#F9E6E2] text-[#9E4735]' }}">
                                {{ $d->status_label }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="py-10 px-5 text-center text-[#7A6A5C] text-xs">
                        Tidak ada laporan kerusakan aktif.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
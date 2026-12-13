<?php

namespace App\Livewire;

use App\Models\BankAccount;
use App\Models\Booking;
use App\Models\Facility;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Slider;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;

class LandingPage extends Component
{
    // Filter properties
    public $search = '';

    public $filterType = '';

    public $filterStatus = '';

    public $filterPriceMax = '';

    // Detail Room Modal
    public bool $showRoomDetailModal = false;

    public ?Room $detailRoom = null;

    // Selected Room for booking
    public ?int $selectedRoomId = null;

    public bool $showBookingModal = false;

    // Booking form fields
    public $startDate = '';

    public $durationMonths = 1;

    public $rentalType = 'monthly';

    public $paymentScheme = 'full'; // 'full' or 'dp'

    public $notes = '';

    // Conflict & Waiting list states
    public $hasConflict = false;

    public $conflictMessage = '';

    public $currentOccupantEndDate = '';

    public $isWaitingList = false;

    public $waitingListExplanation = '';

    // Calculated amounts
    public $calculatedEndDate = '';

    public $calculatedTotalPrice = 0;

    public $calculatedDpAmount = 0;

    public $calculatedRemainingAmount = 0;

    // Success State
    public $bookingSuccess = false;

    public $createdBooking = null;

    protected $rules = [
        'startDate' => 'required|date',
        'durationMonths' => 'required|integer|min:1|max:24',
        'paymentScheme' => 'required|in:full,dp',
    ];

    public function getSelectedRoomProperty(): ?Room
    {
        if (! $this->selectedRoomId) {
            return null;
        }

        return Room::with(['activeBooking', 'roomType'])->find($this->selectedRoomId);
    }

    public function mount()
    {
        $this->startDate = Carbon::now('Asia/Jakarta')->addDay()->toDateString();
    }

    #[On('update-room-search')]
    public function updateSearch(string $keyword = ''): void
    {
        $this->search = trim($keyword);
    }

    protected function ensureProfileReadyForBooking($roomId): bool
    {
        if (! auth()->check()) {
            session()->put('intended_room_id', $roomId);
            $this->redirectRoute('login');

            return false;
        }

        $user = auth()->user();

        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            session()->flash('booking_error', 'Akun Pengelola (Admin) tidak dapat melakukan booking kamar. Gunakan akun penyewa.');

            return false;
        }

        if (method_exists($user, 'hasCompleteProfile') && ! $user->hasCompleteProfile()) {
            session()->flash('incomplete_profile_popup', true);
            session()->put('pending_booking_room_id', $roomId);
            $this->redirectRoute('tenant.profile', ['incomplete' => 1]);

            return false;
        }

        return true;
    }

    public function openRoomDetailModal($roomId)
    {
        $this->detailRoom = Room::with(['activeBooking', 'roomType', 'facilityItems'])->findOrFail($roomId);
        $this->showRoomDetailModal = true;
    }

    public function closeRoomDetailModal()
    {
        $this->showRoomDetailModal = false;
        $this->detailRoom = null;
    }

    public function openRoomDetail($roomId)
    {
        $this->openRoomDetailModal($roomId);
    }

    public function closeRoomDetail()
    {
        $this->closeRoomDetailModal();
    }

    public function openDetailModal($roomId)
    {
        $this->openRoomDetailModal($roomId);
    }

    public function closeDetailModal()
    {
        $this->closeRoomDetailModal();
    }

    public function bookFromDetail($roomId)
    {
        if (! $this->ensureProfileReadyForBooking($roomId)) {
            return;
        }

        $this->showRoomDetailModal = false;
        $this->detailRoom = null;
        $this->openBookingModal($roomId);
    }

    public function openBookingModal($roomId)
    {
        try {
            if (! $this->ensureProfileReadyForBooking($roomId)) {
                return;
            }

            $room = Room::with(['activeBooking', 'roomType'])->findOrFail($roomId);

            $this->showRoomDetailModal = false;
            $this->selectedRoomId = $room->id;
            $this->showBookingModal = true;
            $this->bookingSuccess = false;
            $this->createdBooking = null;

            if (! $this->startDate) {
                $this->startDate = Carbon::now('Asia/Jakarta')->addDay()->toDateString();
            }

            $this->calculateSchedule();
        } catch (\Throwable $e) {
            Log::error('Gagal membuka modal booking: '.$e->getMessage(), [
                'room_id' => $roomId,
                'user_id' => auth()->id(),
            ]);
            session()->flash('booking_error', 'Terjadi kendala saat memuat formulir sewa. Silakan coba lagi.');
        }
    }

    public function closeBookingModal()
    {
        $this->showBookingModal = false;
        $this->selectedRoomId = null;
        $this->hasConflict = false;
        $this->isWaitingList = false;
        $this->bookingSuccess = false;
        $this->createdBooking = null;
    }

    public function updatedStartDate()
    {
        $this->calculateSchedule();
    }

    public function updatedDurationMonths()
    {
        $this->calculateSchedule();
    }

    public function updatedRentalType()
    {
        $this->calculateSchedule();
    }

    public function updatedPaymentScheme()
    {
        $this->calculateSchedule();
    }

    public function calculateSchedule()
    {
        $room = $this->selectedRoom;
        if (! $room || ! $this->startDate) {
            return;
        }

        try {
            $start = Carbon::parse($this->startDate)->startOfDay();
            $months = max(1, (int) $this->durationMonths);
            $end = $start->copy()->addMonths($months);
            $this->calculatedEndDate = $end->format('d M Y');

            if ($this->rentalType === 'annual' && $room->annual_price) {
                $years = ceil($months / 12);
                $this->calculatedTotalPrice = (float) $room->annual_price * $years;
            } else {
                $this->calculatedTotalPrice = (float) $room->monthly_price * $months;
            }

            if ($this->paymentScheme === 'dp') {
                $this->calculatedDpAmount = $this->calculatedTotalPrice * 0.5;
                $this->calculatedRemainingAmount = $this->calculatedTotalPrice - $this->calculatedDpAmount;
            } else {
                $this->calculatedDpAmount = 0;
                $this->calculatedRemainingAmount = 0;
            }

            $activeBooking = Booking::where('room_id', $room->id)
                ->whereIn('status', ['active', 'dp_paid'])
                ->orderBy('end_date', 'desc')
                ->first();

            $this->hasConflict = false;
            $this->isWaitingList = false;
            $this->conflictMessage = '';
            $this->currentOccupantEndDate = '';

            if ($activeBooking && $activeBooking->end_date) {
                $tenantEnd = Carbon::parse($activeBooking->end_date)->startOfDay();
                $this->currentOccupantEndDate = $tenantEnd->translatedFormat('d F Y');

                if ($start->lte($tenantEnd)) {
                    $this->hasConflict = true;
                    $this->conflictMessage = "Kamar {$room->room_number} masih terisi oleh penghuni saat ini hingga tanggal {$this->currentOccupantEndDate}. Silakan pilih tanggal mulai sewa setelah tanggal {$this->currentOccupantEndDate}.";
                } else {
                    $this->isWaitingList = true;
                    $this->waitingListExplanation = "Kamar {$room->room_number} sedang dihuni hingga {$this->currentOccupantEndDate}. Pengajuan sewa Anda mulai {$start->format('d M Y')} akan dicatat sebagai daftar tunggu dengan status 'Menunggu Konfirmasi Penghuni Lama'. Pembayaran dibuka setelah penghuni lama mengonfirmasi pindah.";
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal menghitung jadwal sewa: '.$e->getMessage());
        }
    }

    public function submitBooking()
    {
        try {
            $room = $this->selectedRoom;
            $roomId = $room?->id;

            if (! $roomId) {
                session()->flash('booking_error', 'Kamar belum dipilih. Silakan tutup dan buka kembali formulir sewa.');

                return;
            }

            if (! $this->ensureProfileReadyForBooking($roomId)) {
                return;
            }

            $this->validate();

            $todayWib = Carbon::now('Asia/Jakarta')->startOfDay();
            $start = Carbon::parse($this->startDate)->startOfDay();

            if ($start->lt($todayWib)) {
                $this->addError('startDate', 'Tanggal mulai sewa tidak boleh sebelum hari ini.');

                return;
            }

            $this->calculateSchedule();

            if ($this->hasConflict) {
                session()->flash('booking_error', $this->conflictMessage);

                return;
            }

            $months = max(1, (int) $this->durationMonths);
            $end = $start->copy()->addMonths($months);

            $bookingCode = 'TMS-'.strtoupper(Str::random(3)).'-'.rand(1000, 9999);
            $initialStatus = $this->isWaitingList ? 'waiting_renewal_confirmation' : 'pending_payment';

            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'user_id' => auth()->id(),
                'room_id' => $room->id,
                'start_date' => $start->toDateString(),
                'duration_months' => $months,
                'end_date' => $end->toDateString(),
                'rental_type' => $this->rentalType,
                'total_price' => $this->calculatedTotalPrice,
                'payment_scheme' => $this->paymentScheme,
                'dp_amount' => $this->calculatedDpAmount,
                'remaining_amount' => $this->calculatedRemainingAmount,
                'status' => $initialStatus,
                'renewal_status' => 'pending',
                'notes' => $this->notes,
            ]);

            $this->createdBooking = $booking;
            $this->bookingSuccess = true;
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Error submitBooking di LandingPage: '.$e->getMessage(), [
                'room_id' => $this->selectedRoomId,
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString(),
            ]);

            session()->flash(
                'booking_error',
                'Gagal menyimpan pengajuan sewa: '.$e->getMessage()
            );
        }
    }

    public function render()
    {
        $sliders = Slider::active()->get();
        $bankAccounts = BankAccount::active()->get();

        $query = Room::query()->where('show_on_landing', true);

        $searchTerm = trim((string) $this->search);

        if ($searchTerm !== '') {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', '%'.$searchTerm.'%')
                    ->orWhere('room_number', 'like', '%'.$searchTerm.'%')
                    ->orWhereHas('roomType', function ($rt) use ($searchTerm) {
                        $rt->where('name', 'like', '%'.$searchTerm.'%');
                    });
            });
        }

        if ($this->filterType) {
            $query->whereHas('roomType', function ($rt) {
                $rt->where('name', $this->filterType);
            });
        }

        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterPriceMax) {
            $query->where('monthly_price', '<=', (float) $this->filterPriceMax);
        }

        $rooms = $query->with(['activeBooking', 'roomType', 'facilityItems'])
            ->orderBy('room_number', 'asc')
            ->get();

        $roomTypes = RoomType::where('is_active', true)
            ->orderBy('name')
            ->pluck('name');

        $landingFacilities = Facility::query()
            ->where('is_active', true)
            ->where('show_on_landing', true)
            ->orderBy('id', 'asc')
            ->get();

        return view('livewire.landing-page', compact('sliders', 'bankAccounts', 'rooms', 'roomTypes', 'landingFacilities'))
            ->layout('layouts.tms-public', ['title' => 'Sistem Informasi Kost Modern']);
    }
}

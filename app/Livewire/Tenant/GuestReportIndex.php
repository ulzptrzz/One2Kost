<?php

namespace App\Livewire\Tenant;

use App\Models\Booking;
use App\Models\GuestReport;
use Carbon\Carbon;
use Livewire\Component;

class GuestReportIndex extends Component
{
    public $showCreateModal = false;

    // Form fields
    public $guestName = '';

    public $relationship = 'Teman';

    public $visitDate = '';

    public $visitTime = '';

    public $duration = '2 Jam';

    public $purpose = '';

    public $guestPhone = '';

    protected $rules = [
        'guestName' => 'required|string|max:100',
        'relationship' => 'required|string|max:50',
        'visitDate' => 'required|date',
        'visitTime' => ['required', 'date_format:H:i'],
        'duration' => 'required|string|max:50',
        'purpose' => 'required|string|min:5',
        'guestPhone' => 'nullable|string|max:20',
    ];

    protected $messages = [
        'guestName.required' => 'Nama tamu wajib diisi.',
        'relationship.required' => 'Hubungan tamu wajib dipilih.',
        'visitDate.required' => 'Tanggal kunjungan wajib diisi.',
        'visitDate.date' => 'Format tanggal kunjungan tidak valid.',
        'visitTime.required' => 'Jam berkunjung wajib dipilih.',
        'visitTime.date_format' => 'Format jam berkunjung harus HH:MM (contoh: 19:00).',
        'duration.required' => 'Perkiraan durasi wajib dipilih.',
        'purpose.required' => 'Keperluan kunjungan wajib diisi.',
        'purpose.min' => 'Keperluan kunjungan minimal 5 karakter.',
    ];

    public function mount()
    {
        $this->visitDate = Carbon::today()->toDateString();
        $this->visitTime = '19:00';
    }

    public function openCreateModal()
    {
        $this->reset(['guestName', 'purpose', 'guestPhone']);
        $this->visitDate = Carbon::today()->toDateString();
        $this->visitTime = '19:00';
        $this->relationship = 'Teman';
        $this->duration = '1-2 Jam';
        $this->resetValidation();
        $this->showCreateModal = true;
    }

    public function submitGuestReport()
    {
        $this->visitTime = trim((string) $this->visitTime);
        $this->validate();

        $formattedVisitTime = Carbon::createFromFormat('H:i', $this->visitTime)->format('H:i');

        $user = auth()->user();
        $activeBooking = Booking::where('user_id', $user->id)
            ->whereIn('status', ['active', 'dp_paid'])
            ->first();

        GuestReport::create([
            'user_id' => $user->id,
            'room_id' => $activeBooking ? $activeBooking->room_id : null,
            'guest_name' => $this->guestName,
            'relationship' => $this->relationship,
            'visit_date' => $this->visitDate,
            'visit_time' => $formattedVisitTime,
            'duration' => $this->duration,
            'purpose' => $this->purpose,
            'guest_phone' => $this->guestPhone,
            'status' => 'recorded',
        ]);

        $this->showCreateModal = false;
        $this->reset(['guestName', 'purpose', 'guestPhone']);

        session()->flash('success', 'Laporan kunjungan tamu berhasil dicatat ke sistem.');
    }

    public function render()
    {
        $userId = auth()->id();

        $reports = GuestReport::with('room')
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10);

        $hasBooking = Booking::where('user_id', $userId)
            ->whereNotIn('status', ['cancelled', 'rejected', 'expired'])
            ->exists();

        return view('livewire.tenant.guest-report-index', compact('reports', 'hasBooking'))
            ->layout('layouts.tms-tenant', ['title' => 'Laporan Kunjungan Tamu']);
    }
}

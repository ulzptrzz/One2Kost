<?php

namespace App\Livewire\Admin;

use App\Models\DamageReport;
use App\Models\GuestReport;
use App\Models\Payment;
use Livewire\Component;

class NotificationBell extends Component
{
    public function render()
    {
        $recentPayments = Payment::with(['user', 'booking'])
            ->where('status', 'pending')
            ->latest()
            ->take(4)
            ->get();

        $recentDamages = DamageReport::with(['user', 'room'])
            ->where('status', 'reported')
            ->latest()
            ->take(4)
            ->get();

        $recentGuests = GuestReport::with(['user', 'room'])
            ->where('status', 'recorded')
            ->latest()
            ->take(4)
            ->get();

        $hasNotifications = $recentPayments->isNotEmpty()
            || $recentDamages->isNotEmpty()
            || $recentGuests->isNotEmpty();

        return view('livewire.admin.notification-bell', compact(
            'recentPayments',
            'recentDamages',
            'recentGuests',
            'hasNotifications'
        ));
    }
}
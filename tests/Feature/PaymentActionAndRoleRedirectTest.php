<?php

use App\Livewire\Admin\PaymentManagement;
use App\Models\BankAccount;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function makePaymentFixture(string $status): array
{
    $admin = User::factory()->create(['role' => 'admin']);
    $tenant = User::factory()->create(['role' => 'tenant']);
    $type = RoomType::create([
        'name' => 'Standard '.uniqid(),
        'default_size' => '3 x 4 m',
        'base_monthly_price' => 1500000,
        'is_active' => true,
    ]);
    $room = Room::create([
        'room_number' => 'P'.random_int(100, 999),
        'name' => 'Kamar Uji',
        'room_type_id' => $type->id,
        'floor' => 1,
        'monthly_price' => 1500000,
        'size' => '3 x 4 m',
        'status' => 'available',
    ]);
    $bank = BankAccount::create([
        'bank_name' => 'BCA',
        'account_number' => '1234567890',
        'account_holder' => 'One2Kost',
        'is_active' => true,
    ]);
    $booking = Booking::create([
        'booking_code' => 'TMS-TEST-'.random_int(1000, 9999),
        'user_id' => $tenant->id,
        'room_id' => $room->id,
        'start_date' => now()->toDateString(),
        'duration_months' => 1,
        'end_date' => now()->addMonth()->toDateString(),
        'rental_type' => 'monthly',
        'total_price' => 1500000,
        'payment_scheme' => 'full',
        'dp_amount' => 0,
        'remaining_amount' => 1500000,
        'status' => 'payment_under_review',
        'renewal_status' => 'pending',
    ]);
    $payment = Payment::create([
        'booking_id' => $booking->id,
        'user_id' => $tenant->id,
        'bank_account_id' => $bank->id,
        'payment_type' => 'full',
        'amount' => 1500000,
        'payment_date' => now()->toDateString(),
        'proof_image' => '/images/kost.png',
        'sender_name' => 'Penyewa Uji',
        'sender_bank' => 'BCA',
        'status' => $status,
    ]);

    return [$admin, $tenant, $payment];
}

test('payment action column shows verify button only for pending payments and switches to earth-tone checkmark when approved', function () {
    [$admin, , $payment] = makePaymentFixture('pending');

    $component = Livewire::actingAs($admin)
        ->test(PaymentManagement::class);

    $component
        ->assertSeeHtml('openVerifyModal('.$payment->id.')')
        ->call('openVerifyModal', $payment->id)
        ->assertSet('showVerifyModal', true)
        ->call('approvePayment')
        ->assertSet('showVerifyModal', false)
        ->assertDontSeeHtml('openVerifyModal('.$payment->id.')')
        ->assertSeeHtml('title="Disetujui"')
        ->assertSeeHtml('text-[#8F6547]');

    // Attempting to reopen verify modal on an already approved payment is ignored
    $component
        ->call('openVerifyModal', $payment->id)
        ->assertSet('showVerifyModal', false);
});

test('payment action column hides verify button and renders cross icon for rejected payments', function () {
    [$admin, , $payment] = makePaymentFixture('rejected');

    Livewire::actingAs($admin)
        ->test(PaymentManagement::class)
        ->assertDontSeeHtml('openVerifyModal('.$payment->id.')')
        ->assertSeeHtml('title="Ditolak"')
        ->assertSeeHtml('text-[#9E4735]');
});

test('tenant accessing admin routes is redirected to home with flash error message', function (string $adminPath) {
    $tenant = User::factory()->create(['role' => 'tenant']);

    $response = $this->actingAs($tenant)->get($adminPath);

    $response
        ->assertRedirect(route('home'))
        ->assertSessionHas('error', 'Akses ditolak. Halaman ini hanya dapat diakses oleh Admin.');

    $this->actingAs($tenant)
        ->withSession(['error' => 'Akses ditolak. Halaman ini hanya dapat diakses oleh Admin.'])
        ->get(route('home'))
        ->assertOk()
        ->assertSee('Akses ditolak. Halaman ini hanya dapat diakses oleh Admin.');
})->with([
    '/admin',
    '/admin/dashboard',
    '/admin/kamar',
    '/admin/pembayaran',
]);

test('admin accessing tenant routes is safely redirected to admin dashboard without 500 error', function (string $tenantPath) {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get($tenantPath)
        ->assertRedirect(route('admin.dashboard'));
})->with([
    '/tenant',
    '/tenant/history',
    '/tenant/profil',
    '/tenant/laporan-kerusakan',
    '/tenant/laporan-tamu',
]);

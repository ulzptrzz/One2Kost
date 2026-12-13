<?php

use App\Livewire\Admin\FacilityManagement;
use App\Livewire\Admin\RoomManagement;
use App\Livewire\LandingPage;
use App\Models\Facility;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Database\Seeders\FacilitySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('guest landing page uses login popup modal instead of locked page links for tenant bottom nav menus', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertDontSee('/portal/akses-terkunci/')
        ->assertSee('showGuestLoginModal')
        ->assertSee('Silakan Login Terlebih Dahulu')
        ->assertSee('Login dulu untuk membuka menu')
        ->assertSeeHtml('href="'.route('login').'"');

    $this->get('/portal/akses-terkunci/history')
        ->assertRedirect(route('login'));
});

test('login page renders status alert using floating toast instead of inline bordered box', function () {
    $statusMessage = 'Password berhasil diperbarui! Silakan login dengan password baru.';

    $response = $this->withSession(['status' => $statusMessage])
        ->get(route('login'));

    $response->assertOk()
        ->assertSee('fixed top-20 right-4')
        ->assertSee($statusMessage)
        ->assertDontSee('border-[#E2D6C3]');
});

test('tenant history page includes warm brown custom scrollbar styles', function () {
    $tenant = User::factory()->create(['role' => 'tenant']);

    $response = $this->actingAs($tenant)->get(route('tenant.history'));

    $response->assertOk()
        ->assertSee('#A67B5B')
        ->assertSee('#8F6547')
        ->assertSee('#F3ECE0');
});

test('admin can control room visibility on landing page via show_on_landing checkbox', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $type = RoomType::create([
        'name' => 'Standard',
        'default_size' => '3 x 4 m',
        'base_monthly_price' => 1500000,
        'is_active' => true,
    ]);

    Livewire::actingAs($admin)
        ->test(RoomManagement::class)
        ->call('openCreateModal')
        ->assertSet('show_on_landing', true)
        ->set('room_number', 'D101')
        ->set('name', 'Kamar Tampil Depan')
        ->set('room_type', $type->name)
        ->set('floor', 1)
        ->set('monthly_price', '1.500.000')
        ->set('size', '3 x 4 m')
        ->set('status', 'available')
        ->set('show_on_landing', true)
        ->call('saveRoom')
        ->assertHasNoErrors();

    Livewire::actingAs($admin)
        ->test(RoomManagement::class)
        ->call('openCreateModal')
        ->set('room_number', 'D102')
        ->set('name', 'Kamar Tersembunyi')
        ->set('room_type', $type->name)
        ->set('floor', 1)
        ->set('monthly_price', '1.600.000')
        ->set('size', '3 x 4 m')
        ->set('status', 'available')
        ->set('show_on_landing', false)
        ->call('saveRoom')
        ->assertHasNoErrors();

    expect(Room::where('room_number', 'D101')->value('show_on_landing'))->toBeTrue()
        ->and(Room::where('room_number', 'D102')->value('show_on_landing'))->toBeFalse();

    Livewire::test(LandingPage::class)
        ->assertSee('Kamar Tampil Depan')
        ->assertDontSee('Kamar Tersembunyi');
});

test('admin can save facility description and show_on_landing flag and landing page displays featured facilities', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    // Fallback default facilities appear when none are marked show_on_landing
    Livewire::test(LandingPage::class)
        ->assertSee('Akses 24 Jam')
        ->assertSee('Booking kamar lebih awal dengan uang muka');

    Livewire::actingAs($admin)
        ->test(FacilityManagement::class)
        ->call('openCreateModal')
        ->assertSet('show_on_landing', false)
        ->set('name', 'Keamanan Smart Lock')
        ->set('category', 'Umum')
        ->set('description', 'Pintu gerbang kartu akses aktif sepanjang hari')
        ->set('is_active', true)
        ->set('show_on_landing', true)
        ->call('saveFacility')
        ->assertHasNoErrors()
        ->assertSet('showModal', false);

    $facility = Facility::where('name', 'Keamanan Smart Lock')->firstOrFail();

    expect($facility->description)->toBe('Pintu gerbang kartu akses aktif sepanjang hari')
        ->and($facility->show_on_landing)->toBeTrue();

    Livewire::test(LandingPage::class)
        ->assertSee('Keamanan Smart Lock')
        ->assertSee('Pintu gerbang kartu akses aktif sepanjang hari')
        ->assertDontSee('Booking kamar lebih awal dengan uang muka');
});

test('facility seeder seeds complete facilities with 4 featured landing items idempotently', function () {
    $this->seed(FacilitySeeder::class);
    $firstCount = Facility::count();

    $this->seed(FacilitySeeder::class);

    expect(Facility::count())->toBe($firstCount)
        ->and(Facility::where('show_on_landing', true)->count())->toBe(4)
        ->and(Facility::whereNull('description')->count())->toBe(0);
});

<?php

use App\Livewire\Admin\RoomManagement;
use App\Livewire\Admin\RoomTypeManagement;
use App\Livewire\Tenant\ProfilePage;
use App\Models\Facility;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('admin can edit an existing room with formatted prices and modal closes on save', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $standard = RoomType::create([
        'name' => 'Standard',
        'default_size' => '3 x 4 m',
        'base_monthly_price' => 1500000,
        'is_active' => true,
    ]);
    $deluxe = RoomType::create([
        'name' => 'Deluxe',
        'default_size' => '3.5 x 4.5 m',
        'base_monthly_price' => 2000000,
        'is_active' => true,
    ]);
    $ac = Facility::create(['name' => 'AC', 'category' => 'Elektronik', 'is_active' => true]);

    $room = Room::create([
        'room_number' => 'A101',
        'name' => 'Kamar Standard Awal',
        'room_type_id' => $standard->id,
        'floor' => 1,
        'monthly_price' => 1500000,
        'annual_price' => 16500000,
        'size' => '3 x 4 m',
        'description' => 'Deskripsi awal',
        'status' => 'available',
    ]);
    $room->facilityItems()->sync([$ac->id]);

    $room->load('roomType');
    expect($room->room_type)->toBe('Standard');

    Livewire::actingAs($admin)
        ->test(RoomManagement::class)
        ->call('openEditModal', $room->id)
        ->assertSet('showModal', true)
        ->assertSet('isEdit', true)
        ->assertSet('room_type', 'Standard')
        ->assertSet('monthly_price', '1.500.000')
        ->assertSet('annual_price', '16.500.000')
        ->set('name', 'Kamar Deluxe Baru')
        ->set('room_type', $deluxe->name)
        ->set('monthly_price', '2.250.000')
        ->set('annual_price', '24.000.000')
        ->call('saveRoom')
        ->assertHasNoErrors()
        ->assertSet('showModal', false);

    $room->refresh()->load('roomType');

    expect($room->name)->toBe('Kamar Deluxe Baru')
        ->and($room->room_type_id)->toBe($deluxe->id)
        ->and($room->room_type)->toBe('Deluxe')
        ->and((float) $room->monthly_price)->toBe(2250000.0)
        ->and((float) $room->annual_price)->toBe(24000000.0);
});

test('edit room modal falls back to first active room type when room has no room type relation', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $activeType = RoomType::create([
        'name' => 'Deluxe',
        'default_size' => '3.5 x 4 m',
        'base_monthly_price' => 1800000,
        'is_active' => true,
    ]);

    $room = Room::create([
        'room_number' => 'B205',
        'name' => 'Kamar Tanpa Tipe',
        'room_type_id' => null,
        'floor' => 2,
        'monthly_price' => 1700000,
        'annual_price' => null,
        'size' => '3 x 4 m',
        'status' => 'available',
    ]);

    Livewire::actingAs($admin)
        ->test(RoomManagement::class)
        ->call('openEditModal', $room->id)
        ->assertSet('room_type', $activeType->name)
        ->call('saveRoom')
        ->assertHasNoErrors()
        ->assertSet('showModal', false);

    expect($room->fresh()->room_type_id)->toBe($activeType->id);
});

test('edit room modal displays validation error summary and preserves formatted price on failure', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $standard = RoomType::create([
        'name' => 'Standard',
        'default_size' => '3 x 4 m',
        'base_monthly_price' => 1500000,
        'is_active' => true,
    ]);

    $room = Room::create([
        'room_number' => 'C301',
        'name' => 'Kamar C301',
        'room_type_id' => $standard->id,
        'floor' => 3,
        'monthly_price' => 1500000,
        'size' => '3 x 4 m',
        'status' => 'available',
    ]);

    Livewire::actingAs($admin)
        ->test(RoomManagement::class)
        ->call('openEditModal', $room->id)
        ->set('name', '')
        ->set('monthly_price', '1.850.000')
        ->call('saveRoom')
        ->assertHasErrors(['name'])
        ->assertSet('showModal', true)
        ->assertSet('monthly_price', '1.850.000')
        ->assertSee('Periksa kembali data kamar berikut');
});

test('admin can edit room type with formatted base monthly price', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $type = RoomType::create([
        'name' => 'Executive',
        'default_size' => '4 x 5 m',
        'base_monthly_price' => 2500000,
        'is_active' => true,
    ]);

    Livewire::actingAs($admin)
        ->test(RoomTypeManagement::class)
        ->call('openEditModal', $type->id)
        ->assertSet('base_monthly_price', '2.500.000')
        ->set('base_monthly_price', '2.750.000')
        ->call('saveRoomType')
        ->assertHasNoErrors()
        ->assertSet('showModal', false);

    expect((float) $type->fresh()->base_monthly_price)->toBe(2750000.0);
});

test('tenant profile saves ktp photo persistently as data uri and serves full view via authenticated media route', function () {
    Storage::fake('public');

    $tenant = User::factory()->create([
        'role' => 'tenant',
        'email' => 'penyewa.ktp@gmail.com',
        'phone' => '081234567890',
        'id_card_number' => '3171012345670009',
        'ktp_image' => null,
    ]);
    $otherTenant = User::factory()->create(['role' => 'tenant']);
    $admin = User::factory()->create(['role' => 'admin']);

    $ktpFile = UploadedFile::fake()->image('ktp-penyewa.jpg', 1600, 1000);

    $component = Livewire::actingAs($tenant)
        ->test(ProfilePage::class)
        ->set('ktp_photo', $ktpFile)
        ->call('saveProfile')
        ->assertHasNoErrors()
        ->assertSet('ktp_photo', null);

    $tenant->refresh();

    expect($tenant->ktp_image)->not->toBeNull()
        ->and($tenant->ktp_image)->toStartWith('data:image/jpeg;base64,');

    $expectedUrl = FileUploadService::url($tenant->ktp_image);
    $component->assertSee($expectedUrl)
        ->assertSee('Foto KTP tersimpan')
        ->assertSee(route('media.ktp', ['user' => $tenant->id]));

    // Owner and admin can view the full KTP image directly even when ephemeral disk is empty
    $this->actingAs($tenant)
        ->get($tenant->ktp_full_view_url)
        ->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg');

    $this->actingAs($admin)
        ->get($tenant->ktp_full_view_url)
        ->assertOk()
        ->assertHeader('Content-Type', 'image/jpeg');

    // Other tenants cannot view someone else's KTP
    $this->actingAs($otherTenant)
        ->get($tenant->ktp_full_view_url)
        ->assertForbidden();

    // Legacy storage/ktp/... path also resolves to /uploads/ktp/... without colliding with private /storage
    Storage::disk('public')->put('ktp/legacy-ktp.jpg', 'fake-image-bytes');
    expect(FileUploadService::url('storage/ktp/legacy-ktp.jpg'))->toContain('/uploads/ktp/legacy-ktp.jpg');
    $this->get('/uploads/ktp/legacy-ktp.jpg')->assertOk();
});

test('floating toast renders in top-right corner with earth-tone palette and no green classes', function () {
    $html = Blade::render('<x-floating-toast />');

    expect($html)
        ->toContain('fixed top-20 right-4')
        ->toContain('inline-flex items-center gap-3 w-auto max-w-sm')
        ->toContain('bg-[#A67B5B]')
        ->toContain('bg-[#F9E6E2]')
        ->not->toContain('left-4')
        ->not->toContain('#5B8552')
        ->not->toContain('#EBF2E6')
        ->not->toContain('#3F5E30')
        ->not->toContain('bg-green-')
        ->not->toContain('text-green-');
});

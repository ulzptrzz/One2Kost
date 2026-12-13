<?php

namespace App\Livewire\Tenant;

use App\Rules\GmailEmail;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProfilePage extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $id_card_number = '';

    public string $password = '';

    public $ktp_photo;

    public ?string $existing_ktp_photo = null;

    public int $ktpUploadKey = 0;

    public bool $showIncompleteModal = false;

    public bool $showLogoutModal = false;

    public ?int $pendingBookingRoomId = null;

    public function mount(): void
    {
        $user = auth()->user();

        $this->name = (string) $user->name;
        $this->email = (string) $user->email;
        $this->phone = (string) ($user->phone ?? '');
        $this->id_card_number = (string) ($user->id_card_number ?? '');
        $this->existing_ktp_photo = $user->ktp_image;
        $this->pendingBookingRoomId = session('pending_booking_room_id');

        if (session('incomplete_profile_popup') || (request()->boolean('incomplete') && ! $user->hasCompleteProfile())) {
            $this->showIncompleteModal = true;
        }
    }

    public function clearSelectedKtp(): void
    {
        $this->ktp_photo = null;
        $this->ktpUploadKey++;
        $this->resetValidation('ktp_photo');
    }

    public function getExistingKtpUrlProperty(): string
    {
        return FileUploadService::url($this->existing_ktp_photo);
    }

    public function getExistingKtpViewUrlProperty(): string
    {
        $stored = trim((string) ($this->existing_ktp_photo ?? ''));

        if ($stored === '') {
            return '';
        }

        if (str_starts_with($stored, 'data:') && auth()->check()) {
            return route('media.ktp', [
                'user' => auth()->id(),
                'v' => substr(md5($stored), 0, 12),
            ]);
        }

        return FileUploadService::url($stored);
    }

    public function saveProfile(): void
    {
        $user = auth()->user();

        $this->email = Str::lower(trim($this->email));

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', new GmailEmail, Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'min:9', 'max:20'],
            'id_card_number' => ['required', 'string', 'min:12', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'],
            'ktp_photo' => [$this->existing_ktp_photo ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan akun lain.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.min' => 'Nomor telepon minimal 9 digit.',
            'id_card_number.required' => 'NIK / Nomor KTP wajib diisi.',
            'id_card_number.min' => 'NIK / Nomor KTP minimal 12 digit.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'ktp_photo.required' => 'Foto KTP wajib diunggah.',
            'ktp_photo.image' => 'File KTP harus berupa gambar.',
            'ktp_photo.max' => 'Ukuran foto KTP maksimal 5 MB.',
        ]);

        $data = [
            'name' => trim($this->name),
            'email' => trim($this->email),
            'phone' => trim($this->phone),
            'id_card_number' => trim($this->id_card_number),
        ];

        if (filled($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->ktp_photo) {
            $data['ktp_image'] = FileUploadService::uploadAsDataUri($this->ktp_photo);
        }

        $user->update($data);
        $user->refresh();

        $this->existing_ktp_photo = $user->ktp_image;
        $this->password = '';
        $this->ktp_photo = null;
        $this->ktpUploadKey++;
        $this->showIncompleteModal = false;

        session()->forget(['incomplete_profile_popup', 'pending_booking_room_id']);
        session()->flash('success', 'Data profil berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.tenant.profile-page')
            ->layout('layouts.tms-tenant', ['title' => 'Profil Penyewa']);
    }
}

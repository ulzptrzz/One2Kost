<?php

namespace App\Livewire\Tenant;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.tms-public')]
#[Title('Profil Penyewa — One2Kost')]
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

    public bool $showIncompleteModal = false;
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

        if (session('incomplete_profile_popup') || (request()->boolean('incomplete') && !$user->hasCompleteProfile())) {
            $this->showIncompleteModal = true;
        }
    }

    public function saveProfile(): void
    {
        $user = auth()->user();

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'min:9', 'max:20'],
            'id_card_number' => ['required', 'string', 'min:12', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'],
            'ktp_photo' => [$this->existing_ktp_photo ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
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
            'ktp_photo.max' => 'Ukuran foto KTP maksimal 3 MB.',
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
            $uploadDir = public_path('uploads/ktp');
            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            if ($this->existing_ktp_photo && !str_starts_with($this->existing_ktp_photo, 'http')) {
                $oldFile = public_path(ltrim($this->existing_ktp_photo, '/'));
                if (File::exists($oldFile)) {
                    File::delete($oldFile);
                }
            }

            $filename = 'ktp_' . $user->id . '_' . time() . '.' . $this->ktp_photo->getClientOriginalExtension();
            File::copy($this->ktp_photo->getRealPath(), $uploadDir . '/' . $filename);

            $relativePath = '/uploads/ktp/' . $filename;
            $data['ktp_image'] = $relativePath;
            $this->existing_ktp_photo = $relativePath;
        }

        $user->update($data);

        $this->password = '';
        $this->ktp_photo = null;
        $this->showIncompleteModal = false;

        session()->forget(['incomplete_profile_popup', 'pending_booking_room_id']);
        session()->flash('profile_success', 'Data profil berhasil disimpan dan sudah lengkap.');
    }

    public function render()
    {
        return view('livewire.tenant.profile-page');
    }
}
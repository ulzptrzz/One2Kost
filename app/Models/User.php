<?php

namespace App\Models;

use App\Services\FileUploadService;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $role
 * @property string|null $phone
 * @property string|null $id_card_number
 * @property string|null $ktp_image
 * @property string|null $avatar
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'id_card_number',
        'ktp_image',
        'avatar',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTenant(): bool
    {
        return $this->role === 'tenant';
    }

    public function hasCompleteProfile(): bool
    {
        return filled($this->name)
            && filled($this->email)
            && filled($this->phone)
            && filled($this->id_card_number)
            && filled($this->ktp_image);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class)->latest();
    }

    public function activeBooking()
    {
        return $this->hasOne(Booking::class)->whereIn('status', ['active', 'dp_paid'])->latestOfMany();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function damageReports()
    {
        return $this->hasMany(DamageReport::class)->latest();
    }

    public function guestReports()
    {
        return $this->hasMany(GuestReport::class)->latest();
    }

    public function getKtpImageUrlAttribute(): string
    {
        return FileUploadService::url($this->ktp_image);
    }

    public function getKtpFullViewUrlAttribute(): string
    {
        $stored = trim((string) ($this->ktp_image ?? ''));

        if ($stored === '') {
            return '';
        }

        if (str_starts_with($stored, 'data:')) {
            return route('media.ktp', [
                'user' => $this->id,
                'v' => substr(md5($stored), 0, 12),
            ]);
        }

        return FileUploadService::url($stored);
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }
}

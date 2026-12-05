<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLES = [
        'admin',
        'manager',
        'staff',
        'rider',
        'customer',
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public static function normalizeEmail(?string $email): ?string
    {
        if ($email === null) {
            return null;
        }

        $trimmed = strtolower(trim($email));

        return $trimmed === '' ? null : $trimmed;
    }

    public static function normalizePhone(?string $phone): ?string
    {
        if ($phone === null) {
            return null;
        }

        $digits = preg_replace('/[^\d+]/', '', trim($phone)) ?? '';
        $digits = ltrim($digits, '+');

        if ($digits === '') {
            return null;
        }

        // Optional India 10-digit normalization: 9876543210 -> 919876543210
        if (strlen($digits) === 10) {
            $digits = '91' . $digits;
        }

        return $digits;
    }

    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            if ($user->isDirty('email')) {
                $user->email = self::normalizeEmail($user->email);
            }

            if ($user->isDirty('phone')) {
                $user->phone = self::normalizePhone($user->phone);
            }
        });
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }
}
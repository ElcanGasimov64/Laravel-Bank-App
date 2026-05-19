<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    /**
     * İstifadəçinin bank hesabı (Wallet) ilə əlaqəsi
     */
    /**
     * İstifadəçi qeydiyyatdan keçdiyi an avtomatik bank hesabı yaradan sehrli funksiya
     */
    protected static function booted()
    {
        static::created(function ($user) {
            $user->wallet()->create([
                'account_number' => 'ACC' . rand(100000, 999999), // Təsadüfi 6 rəqəmli hesab nömrəsi
                'balance' => 0.00, // İlkin balans
                'daily_limit' => 1000.00, // Günlük standart limit
                'pin_code' => '1234', // Standart PİN kod
                'is_blocked' => false
            ]);
        });
    }public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }
}

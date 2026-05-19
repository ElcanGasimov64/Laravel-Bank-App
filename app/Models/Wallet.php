<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    // Hansı sütunların doldurulmasına icazə verildiyini qeyd edirik
    protected $fillable = [
        'user_id',
        'account_number',
        'balance',
        'daily_limit',
        'pin_code',
        'is_blocked'
    ];

    /**
     * Hesabın hansı istifadəçiyə aid olduğunu bildirən əlaqə
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
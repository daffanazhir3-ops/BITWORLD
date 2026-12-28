<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Player extends Model
{
    protected $fillable = [
        'user_id',
        'guest_token',
        'username',
        'avatar',
        'level',
        'xp',
        'coins',
    ];

    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'xp' => 'integer',
            'coins' => 'integer',
        ];
    }

    // Player terhubung dengan akun pengguna.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Riwayat jawaban pemain.
    public function answers(): HasMany
    {
        return $this->hasMany(PlayerAnswer::class);
    }

    // Progress quest pemain.
    public function quests(): HasMany
    {
        return $this->hasMany(PlayerQuest::class);
    }

    // Achievement yang dimiliki pemain.
    public function achievements(): HasMany
    {
        return $this->hasMany(PlayerAchievement::class);
    }

    // Riwayat transaksi pemain.
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}

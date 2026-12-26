<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Achievement extends Model
{
    protected $fillable = [
        'title',
        'description',
        'icon',
        'condition_type',
        'condition_value',
        'reward_xp',
        'reward_coins',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'condition_value' => 'integer',
            'reward_xp' => 'integer',
            'reward_coins' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function playerAchievements(): HasMany
    {
        return $this->hasMany(PlayerAchievement::class);
    }
}

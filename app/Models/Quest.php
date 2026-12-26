<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quest extends Model
{
    protected $fillable = [
        'title',
        'description',
        'type',
        'target',
        'reward_xp',
        'reward_coins',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'target' => 'integer',
            'reward_xp' => 'integer',
            'reward_coins' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function playerQuests(): HasMany
    {
        return $this->hasMany(PlayerQuest::class);
    }
}

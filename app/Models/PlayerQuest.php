<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayerQuest extends Model
{
    protected $fillable = [
        'player_id',
        'quest_id',
        'progress',
        'is_completed',
        'claimed_at',
    ];

    protected function casts(): array
    {
        return [
            'progress' => 'integer',
            'is_completed' => 'boolean',
            'claimed_at' => 'datetime',
        ];
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function quest(): BelongsTo
    {
        return $this->belongsTo(Quest::class);
    }
}

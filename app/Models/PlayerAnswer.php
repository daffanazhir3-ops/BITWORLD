<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayerAnswer extends Model
{
    protected $fillable = [
        'player_id',
        'question_id',
        'submitted_answer',
        'is_correct',
        'xp_awarded',
        'answered_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_answer' => 'array',
            'is_correct' => 'boolean',
            'xp_awarded' => 'integer',
            'answered_at' => 'datetime',
        ];
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}

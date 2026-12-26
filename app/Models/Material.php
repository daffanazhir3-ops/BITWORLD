<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    protected $fillable = [
        'area_id',
        'title',
        'slug',
        'content',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    // Materi dimiliki oleh satu area.
    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    // Satu materi memiliki banyak soal.
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'icon',
        'description',
        'unlock_level',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'unlock_level' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // Satu area memiliki banyak materi.
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }
}

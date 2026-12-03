<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'country',
        'region',
        'city',
    ];

    public function tours(): HasMany
    {
        return $this->hasMany(Tour::class);
    }

    public function hotels(): HasMany
    {
        return $this->hasMany(Hotel::class);
    }

    protected function casts(): array
    {
        return [
            'country' => 'string',
            'region' => 'string',
            'city' => 'string',
        ];
    }
}

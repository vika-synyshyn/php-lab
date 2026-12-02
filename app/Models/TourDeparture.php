<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourDeparture extends Model
{
    use HasFactory;

    public const STATUSES = [
        'scheduled',
        'completed',
        'cancelled',
    ];

    protected $fillable = [
        'tour_id',
        'departure_date',
        'capacity',
        'price',
        'available_places',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tour_id' => 'integer',
            'departure_date' => 'date:Y-m-d',
            'capacity' => 'integer',
            'available_places' => 'integer',
            'price' => 'decimal:2',
            'status' => 'string',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}

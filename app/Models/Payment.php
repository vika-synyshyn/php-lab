<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending',
        'paid',
        'failed',
        'refunded',
        'cancelled',
    ];

    public const METHODS = [
        'cash',
        'card',
        'bank_transfer',
    ];

    protected $fillable = [
        'booking_id',
        'amount',
        'method',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'booking_id' => 'integer',
            'amount' => 'decimal:2',
            'method' => 'string',
            'status' => 'string',
            'paid_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}

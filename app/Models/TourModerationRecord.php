<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourModerationRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_id',
        'moderator_id',
        'decision',
        'reason',
    ];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderator_id');
    }

    protected function casts(): array
    {
        return [
            'tour_id' => 'integer',
            'moderator_id' => 'integer',
            'decision' => 'string',
            'reason' => 'string',
        ];
    }

    public const DECISIONS = ['approved', 'rejected'];
}

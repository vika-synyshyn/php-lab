<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tour;
use App\Models\TourModerationRecord;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TourModerationService
{
    public function paginate(Tour $tour): LengthAwarePaginator
    {
        return $tour->moderationRecords()
            ->with('moderator')
            ->orderByDesc('id')
            ->paginate(10);
    }

    public function create(
        Tour $tour,
        array $data,
        User $moderator
    ): TourModerationRecord {
        return DB::transaction(function () use ($tour, $data, $moderator): TourModerationRecord {
            $data['moderator_id'] = $moderator->id;

            $record = $tour->moderationRecords()->create($data);

            $this->updateTourStatus($tour);

            return $record;
        });
    }

    public function update(
        TourModerationRecord $record,
        array $data
    ): TourModerationRecord {
        return DB::transaction(function () use ($record, $data): TourModerationRecord {
            $record->update($data);

            $this->updateTourStatus($record->tour);

            return $record->refresh();
        });
    }

    public function delete(TourModerationRecord $record): void
    {
        DB::transaction(function () use ($record): void {
            $tour = $record->tour;

            $record->delete();

            $this->updateTourStatus($tour);
        });
    }

    private function updateTourStatus(Tour $tour): void
    {
        $latestRecord = $tour->moderationRecords()
            ->orderByDesc('id')
            ->first();

        $tour->update([
            'status' => $latestRecord?->decision === 'approved'
                ? 'published'
                : 'draft',
        ]);
    }
}

<?php

declare(strict_types=1);

namespace App\DTO;

final readonly class TourData
{
    /** @param list<int>|null $hotelIds */
    private function __construct(
        public string $title,
        public int $categoryId,
        public int $destinationId,
        public int $durationDays,
        public string $basePrice,
        public ?string $description = null,
        public ?array $hotelIds = null,
        public bool $hasDescription = false,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            categoryId: (int) $data['category_id'],
            destinationId: (int) $data['destination_id'],
            durationDays: (int) $data['duration_days'],
            basePrice: (string) $data['base_price'],
            description: $data['description'] ?? null,
            hotelIds: isset($data['hotel_ids'])
                ? array_values(array_map('intval', $data['hotel_ids']))
                : null,
            hasDescription: array_key_exists('description', $data),
        );
    }

    public function attributes(): array
    {
        $attributes = [
            'title' => $this->title,
            'category_id' => $this->categoryId,
            'destination_id' => $this->destinationId,
            'duration_days' => $this->durationDays,
            'base_price' => $this->basePrice,
        ];

        if ($this->hasDescription) {
            $attributes['description'] = $this->description;
        }

        return $attributes;
    }
}

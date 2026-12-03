<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Tour;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendTourCreatedNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $tourId
    ) {}

    public function handle(Mailer $mailer): void
    {
        $tour = Tour::with('manager')->find($this->tourId);

        if (! $tour || ! $tour->manager) {
            return;
        }

        $mailer->raw(
            "Тур «{$tour->title}» успішно створено та збережено як чернетку.",
            function ($message) use ($tour): void {
                $message
                    ->to($tour->manager->email)
                    ->subject('Створення туристичної пропозиції');
            }
        );
    }
}

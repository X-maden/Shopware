<?php

declare(strict_types=1);

namespace BumbalIntegration\Application\UseCase\BookVisit;

use DateTimeInterface;

class BookVisitCommand
{
    public function __construct(
        private readonly string $slotId,
        private readonly DateTimeInterface $date,
        private readonly int $duration
    ) {
    }

    public function getSlotId(): string
    {
        return $this->slotId;
    }

    public function getDate(): DateTimeInterface
    {
        return $this->date;
    }

    public function getDuration(): int
    {
        return $this->duration;
    }
}


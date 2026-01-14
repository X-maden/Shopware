<?php

declare(strict_types=1);

namespace BumbalIntegration\Domain\Model;

use DateTimeInterface;

class AvailableSlot
{
    public function __construct(
        private readonly DateTimeInterface $date,
        private readonly string $slotId,
        private readonly int $duration
    ) {
    }

    public function getDate(): DateTimeInterface
    {
        return $this->date;
    }

    public function getSlotId(): string
    {
        return $this->slotId;
    }

    public function getDuration(): int
    {
        return $this->duration;
    }
}


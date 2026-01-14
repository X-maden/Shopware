<?php

declare(strict_types=1);

namespace BumbalIntegration\Domain\Model;

use DateTimeInterface;

class Visit
{
    public function __construct(
        private readonly string $visitId,
        private readonly DateTimeInterface $scheduledDate,
        private readonly int $duration,
        private readonly string $status
    ) {
    }

    public function getVisitId(): string
    {
        return $this->visitId;
    }

    public function getScheduledDate(): DateTimeInterface
    {
        return $this->scheduledDate;
    }

    public function getDuration(): int
    {
        return $this->duration;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
}


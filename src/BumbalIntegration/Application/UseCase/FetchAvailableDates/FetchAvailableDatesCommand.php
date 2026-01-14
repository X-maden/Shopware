<?php

declare(strict_types=1);

namespace BumbalIntegration\Application\UseCase\FetchAvailableDates;

class FetchAvailableDatesCommand
{
    public function __construct(
        private readonly int $totalTime,
        private readonly int $maxDays
    ) {
    }

    public function getTotalTime(): int
    {
        return $this->totalTime;
    }

    public function getMaxDays(): int
    {
        return $this->maxDays;
    }
}


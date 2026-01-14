<?php

declare(strict_types=1);

namespace BumbalIntegration\Application\UseCase\FetchAvailableDates;

use BumbalIntegration\Domain\Model\AvailableSlot;

class FetchAvailableDatesResult
{
    /**
     * @param AvailableSlot[] $availableSlots
     */
    public function __construct(
        private readonly array $availableSlots
    ) {
    }

    /**
     * @return AvailableSlot[]
     */
    public function getAvailableSlots(): array
    {
        return $this->availableSlots;
    }
}


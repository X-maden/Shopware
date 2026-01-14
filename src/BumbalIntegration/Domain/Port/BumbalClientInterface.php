<?php

declare(strict_types=1);

namespace BumbalIntegration\Domain\Port;

use BumbalIntegration\Domain\Model\AvailableSlot;
use DateTimeInterface;

interface BumbalClientInterface
{
    /**
     * Fetches available slots from Bumbal API
     *
     * @param DateTimeInterface $startDate
     * @param DateTimeInterface $endDate
     * @param int $totalTime Required duration in minutes
     * @return AvailableSlot[]
     */
    public function fetchAvailableSlots(DateTimeInterface $startDate, DateTimeInterface $endDate, int $totalTime): array;

    /**
     * Verifies if a specific slot is still available
     *
     * @param string $slotId
     * @return bool
     */
    public function verifySlotAvailability(string $slotId): bool;

    /**
     * Creates a visit/activity in Bumbal
     *
     * @param string $slotId
     * @param DateTimeInterface $date
     * @param int $duration
     * @return string The visit identifier
     */
    public function createVisit(string $slotId, DateTimeInterface $date, int $duration): string;

    /**
     * Cancels a visit in Bumbal
     *
     * @param string $visitId
     * @return void
     */
    public function cancelVisit(string $visitId): void;
}


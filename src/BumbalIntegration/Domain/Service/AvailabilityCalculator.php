<?php

declare(strict_types=1);

namespace BumbalIntegration\Domain\Service;

use BumbalIntegration\Domain\ValueObject\AvailabilityCriteria;
use DateTime;
use DateTimeInterface;

class AvailabilityCalculator
{
    /**
     * Calculates the start date for availability search based on criteria
     */
    public function calculateStartDate(AvailabilityCriteria $criteria): DateTimeInterface
    {
        // Start from tomorrow (today + 1 day)
        $startDate = new DateTime('tomorrow');
        return $startDate;
    }

    /**
     * Calculates the end date for availability search based on criteria
     */
    public function calculateEndDate(AvailabilityCriteria $criteria): DateTimeInterface
    {
        $startDate = $this->calculateStartDate($criteria);
        $endDate = clone $startDate;
        $endDate->modify(sprintf('+%d days', $criteria->getMaxDays()));
        
        return $endDate;
    }

    /**
     * Validates if a slot matches the criteria
     */
    public function isSlotValid(array $slot, AvailabilityCriteria $criteria): bool
    {
        if (!isset($slot['duration']) || !isset($slot['available'])) {
            return false;
        }

        // Check if slot duration matches or exceeds required time
        if ($slot['duration'] < $criteria->getTotalTime()) {
            return false;
        }

        // Check if slot is available
        if (!$slot['available']) {
            return false;
        }

        return true;
    }
}


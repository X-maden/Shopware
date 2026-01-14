<?php

declare(strict_types=1);

namespace BumbalIntegration\Application\UseCase\FetchAvailableDates;

use BumbalIntegration\Domain\Port\BumbalClientInterface;
use BumbalIntegration\Domain\Service\AvailabilityCalculator;
use BumbalIntegration\Domain\ValueObject\AvailabilityCriteria;

class FetchAvailableDatesHandler
{
    public function __construct(
        private readonly BumbalClientInterface $bumbalClient,
        private readonly AvailabilityCalculator $availabilityCalculator
    ) {
    }

    public function handle(FetchAvailableDatesCommand $command): FetchAvailableDatesResult
    {
        $criteria = new AvailabilityCriteria(
            $command->getTotalTime(),
            $command->getMaxDays()
        );

        $startDate = $this->availabilityCalculator->calculateStartDate($criteria);
        $endDate = $this->availabilityCalculator->calculateEndDate($criteria);

        $availableSlots = $this->bumbalClient->fetchAvailableSlots(
            $startDate,
            $endDate,
            $criteria->getTotalTime()
        );

        return new FetchAvailableDatesResult($availableSlots);
    }
}


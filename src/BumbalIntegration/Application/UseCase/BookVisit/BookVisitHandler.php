<?php

declare(strict_types=1);

namespace BumbalIntegration\Application\UseCase\BookVisit;

use BumbalIntegration\Domain\Port\BumbalClientInterface;
use RuntimeException;

class BookVisitHandler
{
    public function __construct(
        private readonly BumbalClientInterface $bumbalClient
    ) {
    }

    public function handle(BookVisitCommand $command): string
    {
        // First, verify that the selected slot is still available
        if (!$this->bumbalClient->verifySlotAvailability($command->getSlotId())) {
            throw new RuntimeException(sprintf('Slot %s is no longer available', $command->getSlotId()));
        }

        // Create/set the activity in Bumbal
        $visitId = $this->bumbalClient->createVisit(
            $command->getSlotId(),
            $command->getDate(),
            $command->getDuration()
        );

        if (empty($visitId)) {
            throw new RuntimeException('Failed to create visit in Bumbal');
        }

        // Return the identifier of the visit created in Bumbal
        return $visitId;
    }
}


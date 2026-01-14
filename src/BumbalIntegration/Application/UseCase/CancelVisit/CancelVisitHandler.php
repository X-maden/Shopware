<?php

declare(strict_types=1);

namespace BumbalIntegration\Application\UseCase\CancelVisit;

use BumbalIntegration\Domain\Port\BumbalClientInterface;

class CancelVisitHandler
{
    public function __construct(
        private readonly BumbalClientInterface $bumbalClient
    ) {
    }

    public function handle(CancelVisitCommand $command): void
    {
        // Remove the visit from the Bumbal calendar
        $this->bumbalClient->cancelVisit($command->getVisitId());
    }
}


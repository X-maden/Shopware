<?php

declare(strict_types=1);

namespace BumbalIntegration\Application\UseCase\CancelVisit;

class CancelVisitCommand
{
    public function __construct(
        private readonly string $visitId
    ) {
    }

    public function getVisitId(): string
    {
        return $this->visitId;
    }
}


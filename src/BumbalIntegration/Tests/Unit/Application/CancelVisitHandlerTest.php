<?php

declare(strict_types=1);

namespace BumbalIntegration\Tests\Unit\Application;

use BumbalIntegration\Application\UseCase\CancelVisit\CancelVisitCommand;
use BumbalIntegration\Application\UseCase\CancelVisit\CancelVisitHandler;
use BumbalIntegration\Domain\Port\BumbalClientInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class CancelVisitHandlerTest extends TestCase
{
    private CancelVisitHandler $handler;
    private BumbalClientInterface&MockObject $bumbalClient;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bumbalClient = $this->createMock(BumbalClientInterface::class);
        $this->handler = new CancelVisitHandler($this->bumbalClient);
    }

    public function testHandleCancelsVisit(): void
    {
        $command = new CancelVisitCommand('visit-123');

        $this->bumbalClient
            ->expects($this->once())
            ->method('cancelVisit')
            ->with('visit-123');

        $this->handler->handle($command);
    }
}


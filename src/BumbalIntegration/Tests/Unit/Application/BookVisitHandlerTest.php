<?php

declare(strict_types=1);

namespace BumbalIntegration\Tests\Unit\Application;

use BumbalIntegration\Application\UseCase\BookVisit\BookVisitCommand;
use BumbalIntegration\Application\UseCase\BookVisit\BookVisitHandler;
use BumbalIntegration\Domain\Port\BumbalClientInterface;
use DateTime;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class BookVisitHandlerTest extends TestCase
{
    private BookVisitHandler $handler;
    private BumbalClientInterface&MockObject $bumbalClient;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bumbalClient = $this->createMock(BumbalClientInterface::class);
        $this->handler = new BookVisitHandler($this->bumbalClient);
    }

    public function testHandleCreatesVisitWhenSlotIsAvailable(): void
    {
        $date = new DateTime('+1 day');
        $command = new BookVisitCommand('slot-123', $date, 90);
        $expectedVisitId = 'visit-456';

        $this->bumbalClient
            ->expects($this->once())
            ->method('verifySlotAvailability')
            ->with('slot-123')
            ->willReturn(true);

        $this->bumbalClient
            ->expects($this->once())
            ->method('createVisit')
            ->with('slot-123', $date, 90)
            ->willReturn($expectedVisitId);

        $result = $this->handler->handle($command);

        $this->assertEquals($expectedVisitId, $result);
    }

    public function testHandleThrowsExceptionWhenSlotIsNotAvailable(): void
    {
        $date = new DateTime('+1 day');
        $command = new BookVisitCommand('slot-123', $date, 90);

        $this->bumbalClient
            ->expects($this->once())
            ->method('verifySlotAvailability')
            ->with('slot-123')
            ->willReturn(false);

        $this->bumbalClient
            ->expects($this->never())
            ->method('createVisit');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Slot slot-123 is no longer available');

        $this->handler->handle($command);
    }

    public function testHandleThrowsExceptionWhenVisitCreationFails(): void
    {
        $date = new DateTime('+1 day');
        $command = new BookVisitCommand('slot-123', $date, 90);

        $this->bumbalClient
            ->expects($this->once())
            ->method('verifySlotAvailability')
            ->with('slot-123')
            ->willReturn(true);

        $this->bumbalClient
            ->expects($this->once())
            ->method('createVisit')
            ->with('slot-123', $date, 90)
            ->willReturn('');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Failed to create visit in Bumbal');

        $this->handler->handle($command);
    }
}


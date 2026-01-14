<?php

declare(strict_types=1);

namespace BumbalIntegration\Tests\Unit\Application;

use BumbalIntegration\Application\UseCase\FetchAvailableDates\FetchAvailableDatesCommand;
use BumbalIntegration\Application\UseCase\FetchAvailableDates\FetchAvailableDatesHandler;
use BumbalIntegration\Application\UseCase\FetchAvailableDates\FetchAvailableDatesResult;
use BumbalIntegration\Domain\Model\AvailableSlot;
use BumbalIntegration\Domain\Port\BumbalClientInterface;
use BumbalIntegration\Domain\Service\AvailabilityCalculator;
use DateTime;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class FetchAvailableDatesHandlerTest extends TestCase
{
    private FetchAvailableDatesHandler $handler;
    private BumbalClientInterface&MockObject $bumbalClient;
    private AvailabilityCalculator $availabilityCalculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bumbalClient = $this->createMock(BumbalClientInterface::class);
        $this->availabilityCalculator = new AvailabilityCalculator();
        $this->handler = new FetchAvailableDatesHandler($this->bumbalClient, $this->availabilityCalculator);
    }

    public function testHandleReturnsAvailableSlots(): void
    {
        $command = new FetchAvailableDatesCommand(60, 7);

        $expectedSlots = [
            new AvailableSlot(new DateTime('+1 day'), 'slot-1', 90),
            new AvailableSlot(new DateTime('+2 days'), 'slot-2', 120),
        ];

        $startDate = $this->availabilityCalculator->calculateStartDate(
            new \BumbalIntegration\Domain\ValueObject\AvailabilityCriteria(60, 7)
        );
        $endDate = $this->availabilityCalculator->calculateEndDate(
            new \BumbalIntegration\Domain\ValueObject\AvailabilityCriteria(60, 7)
        );

        $this->bumbalClient
            ->expects($this->once())
            ->method('fetchAvailableSlots')
            ->with($startDate, $endDate, 60)
            ->willReturn($expectedSlots);

        $result = $this->handler->handle($command);

        $this->assertInstanceOf(FetchAvailableDatesResult::class, $result);
        $this->assertCount(2, $result->getAvailableSlots());
        $this->assertEquals($expectedSlots, $result->getAvailableSlots());
    }

    public function testHandleReturnsEmptyArrayWhenNoSlotsAvailable(): void
    {
        $command = new FetchAvailableDatesCommand(60, 7);

        $startDate = $this->availabilityCalculator->calculateStartDate(
            new \BumbalIntegration\Domain\ValueObject\AvailabilityCriteria(60, 7)
        );
        $endDate = $this->availabilityCalculator->calculateEndDate(
            new \BumbalIntegration\Domain\ValueObject\AvailabilityCriteria(60, 7)
        );

        $this->bumbalClient
            ->expects($this->once())
            ->method('fetchAvailableSlots')
            ->with($startDate, $endDate, 60)
            ->willReturn([]);

        $result = $this->handler->handle($command);

        $this->assertInstanceOf(FetchAvailableDatesResult::class, $result);
        $this->assertCount(0, $result->getAvailableSlots());
    }
}


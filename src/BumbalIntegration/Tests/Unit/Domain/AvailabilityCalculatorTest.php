<?php

declare(strict_types=1);

namespace BumbalIntegration\Tests\Unit\Domain;

use BumbalIntegration\Domain\Service\AvailabilityCalculator;
use BumbalIntegration\Domain\ValueObject\AvailabilityCriteria;
use DateTime;
use PHPUnit\Framework\TestCase;

class AvailabilityCalculatorTest extends TestCase
{
    private AvailabilityCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new AvailabilityCalculator();
    }

    public function testCalculateStartDateReturnsTomorrow(): void
    {
        $criteria = new AvailabilityCriteria(60, 7);
        $startDate = $this->calculator->calculateStartDate($criteria);

        $expectedDate = new DateTime('tomorrow');
        $this->assertEquals($expectedDate->format('Y-m-d'), $startDate->format('Y-m-d'));
    }

    public function testCalculateEndDateAddsMaxDays(): void
    {
        $criteria = new AvailabilityCriteria(60, 7);
        $endDate = $this->calculator->calculateEndDate($criteria);

        $expectedDate = new DateTime('tomorrow');
        $expectedDate->modify('+7 days');

        $this->assertEquals($expectedDate->format('Y-m-d'), $endDate->format('Y-m-d'));
    }

    public function testIsSlotValidReturnsTrueForValidSlot(): void
    {
        $criteria = new AvailabilityCriteria(60, 7);
        $slot = [
            'duration' => 90,
            'available' => true,
        ];

        $this->assertTrue($this->calculator->isSlotValid($slot, $criteria));
    }

    public function testIsSlotValidReturnsFalseForInsufficientDuration(): void
    {
        $criteria = new AvailabilityCriteria(60, 7);
        $slot = [
            'duration' => 30,
            'available' => true,
        ];

        $this->assertFalse($this->calculator->isSlotValid($slot, $criteria));
    }

    public function testIsSlotValidReturnsFalseForUnavailableSlot(): void
    {
        $criteria = new AvailabilityCriteria(60, 7);
        $slot = [
            'duration' => 90,
            'available' => false,
        ];

        $this->assertFalse($this->calculator->isSlotValid($slot, $criteria));
    }

    public function testIsSlotValidReturnsFalseForMissingFields(): void
    {
        $criteria = new AvailabilityCriteria(60, 7);
        $slot = [
            'duration' => 90,
        ];

        $this->assertFalse($this->calculator->isSlotValid($slot, $criteria));
    }
}


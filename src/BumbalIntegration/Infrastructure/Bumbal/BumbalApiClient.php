<?php

declare(strict_types=1);

namespace BumbalIntegration\Infrastructure\Bumbal;

use BumbalIntegration\Domain\Model\AvailableSlot;
use BumbalIntegration\Domain\Port\BumbalClientInterface;
use DateTime;
use DateTimeInterface;

class BumbalApiClient implements BumbalClientInterface
{
    private string $apiBaseUrl;
    private string $apiKey;

    public function __construct(string $apiBaseUrl, string $apiKey)
    {
        $this->apiBaseUrl = $apiBaseUrl;
        $this->apiKey = $apiKey;
    }

    /**
     * @inheritDoc
     */
    public function fetchAvailableSlots(DateTimeInterface $startDate, DateTimeInterface $endDate, int $totalTime): array
    {
        // Make API call to Bumbal to fetch available slots
        $response = $this->makeApiRequest('GET', '/api/availability', [
            'start_date' => $startDate->format('Y-m-d\TH:i:s\Z'),
            'end_date' => $endDate->format('Y-m-d\TH:i:s\Z'),
            'duration' => $totalTime,
        ]);

        $slots = [];
        foreach ($response['slots'] ?? [] as $slotData) {
            $slots[] = new AvailableSlot(
                new DateTime($slotData['date']),
                $slotData['slot_id'],
                $slotData['duration']
            );
        }

        return $slots;
    }

    /**
     * @inheritDoc
     */
    public function verifySlotAvailability(string $slotId): bool
    {
        $response = $this->makeApiRequest('GET', sprintf('/api/slots/%s/availability', $slotId));

        return $response['available'] ?? false;
    }

    /**
     * @inheritDoc
     */
    public function createVisit(string $slotId, DateTimeInterface $date, int $duration): string
    {
        $response = $this->makeApiRequest('POST', '/api/activities', [
            'slot_id' => $slotId,
            'date' => $date->format('Y-m-d\TH:i:s\Z'),
            'duration' => $duration,
        ]);

        return $response['activity_id'] ?? '';
    }

    /**
     * @inheritDoc
     */
    public function cancelVisit(string $visitId): void
    {
        $this->makeApiRequest('DELETE', sprintf('/api/activities/%s', $visitId));
    }

    /**
     * Makes an API request to Bumbal
     *
     * @param string $method HTTP method
     * @param string $endpoint API endpoint
     * @param array $data Request data
     * @return array Response data
     */
    private function makeApiRequest(string $method, string $endpoint, array $data = []): array
    {
        $url = rtrim($this->apiBaseUrl, '/') . $endpoint;

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey,
            ],
        ]);

        if (!empty($data) && in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        } elseif (!empty($data) && $method === 'GET') {
            $url .= '?' . http_build_query($data);
            curl_setopt($ch, CURLOPT_URL, $url);
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode >= 400) {
            throw new \RuntimeException(sprintf('Bumbal API error: HTTP %d - %s', $httpCode, $response));
        }

        return json_decode($response, true) ?? [];
    }
}


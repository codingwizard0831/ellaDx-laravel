<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Factories;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Lightit\Shared\Domain\DataTransferObjects\Junction\JunctionLabTestDTO;
use Lightit\Shared\Domain\DataTransferObjects\Junction\JunctionOrderDataDTO;
use Lightit\Shared\Domain\DataTransferObjects\Junction\JunctionOrderDetailsDTO;
use Lightit\Shared\Domain\DataTransferObjects\Junction\JunctionOrderEventDTO;
use Lightit\Shared\Domain\DataTransferObjects\Junction\JunctionWalkInTestDataDTO;
use Lightit\Shared\Domain\DataTransferObjects\Junction\JunctionWebhookDTO;
use Lightit\Shared\Domain\Enums\JunctionOrderEvents;
use Lightit\Shared\Domain\Enums\JunctionTestType;
use Lightit\Shared\Domain\Enums\JunctionWalkInStatus;

/**
 * @phpstan-type JunctionWalkInTestData array{
 *     id: string,
 * }
 * @phpstan-type JunctionOrderDetailsData array{
 *     type: string,
 *     data: JunctionWalkInTestData
 * }
 * @phpstan-type JunctionLabTestData array{
 *     name: string,
 *     method: string,
 * }
 * @phpstan-type JunctionOrderEventData array{
 *     id: int,
 *     status: string,
 *     created_at: string
 * }
 * @phpstan-type JunctionOrderData array{
 *     id: string,
 *     details: JunctionOrderDetailsData,
 *     lab_test: JunctionLabTestData,
 *     events: array<JunctionOrderEventData>
 * }
 * @phpstan-type JunctionWebhookData array{
 *     client_user_id: string,
 *     user_id: string,
 *     event_type: string,
 *     data: JunctionOrderData
 * }
 */
final class JunctionDtoFactory
{
    /** @param JunctionWebhookData $webhookData */
    public static function fromWebhookData(array $webhookData): JunctionWebhookDTO
    {
        return new JunctionWebhookDTO(
            clientUserId: $webhookData['client_user_id'],
            userId: $webhookData['user_id'],
            eventType: JunctionOrderEvents::from($webhookData['event_type']),
            data: self::createOrderDataDto($webhookData['data']),
        );
    }

    /** @param JunctionOrderData $data */
    private static function createOrderDataDto(array $data): JunctionOrderDataDTO
    {
        return new JunctionOrderDataDTO(
            id: $data['id'],
            details: self::createOrderDetailsDto($data['details']),
            events: self::createOrderEventsDto($data['events']),
            labTest: self::createLabTestDto($data['lab_test']),
        );
    }

    /** @param JunctionOrderDetailsData $details */
    private static function createOrderDetailsDto(array $details): JunctionOrderDetailsDTO
    {
        $testType = JunctionTestType::from($details['type']);

        return new JunctionOrderDetailsDTO(
            type: $testType,
            data: match ($testType) {
                JunctionTestType::WalkInTest => self::createWalkInTestDataDto($details['data']),
                default => $details['data'],
            },
        );
    }

    /**
     * @param JunctionOrderEventData[] $events
     *
     * @return Collection<int, JunctionOrderEventDTO>
     */
    private static function createOrderEventsDto(array $events): Collection
    {
        return collect($events)->map(
            fn (array $event) => new JunctionOrderEventDTO(
                id: $event['id'],
                createdAt: new Carbon($event['created_at']),
                status: JunctionWalkInStatus::tryFrom($event['status']) ?? $event['status'],
            )
        );
    }

    /** @param JunctionLabTestData $labTest */
    private static function createLabTestDto(array $labTest): JunctionLabTestDTO
    {
        return new JunctionLabTestDTO(
            name: $labTest['name'],
            method: $labTest['method'],
        );
    }

    /** @param JunctionWalkInTestData $data */
    private static function createWalkInTestDataDto(array $data): JunctionWalkInTestDataDTO
    {
        return new JunctionWalkInTestDataDTO(id: $data['id']);
    }
}

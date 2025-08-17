<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Labs\Domain\Actions;

use Lightit\Fifty410\Labs\Domain\Enums\LabStatus;
use Lightit\Fifty410\Labs\Domain\Models\Lab;
use Lightit\Shared\Domain\Enums\JunctionWalkInStatus;

final readonly class UpdateWalkInLabAction
{
    public function execute(
        string $externalId,
        JunctionWalkInStatus $externalStatus,
    ): void {
        $lab = Lab::where('junction_id', $externalId)->firstOrFail();

        $updateData = ['status' => $this->mapJunctionStatusToLabStatus($externalStatus), ];

        if (
            $externalStatus == JunctionWalkInStatus::RequisitionCreated
            || $externalStatus == JunctionWalkInStatus::RequisitionBypassed
        ) {
            $updateData['has_requisition'] = true;
        }

        $lab->update($updateData);
    }

    private function mapJunctionStatusToLabStatus(JunctionWalkInStatus $junctionStatus): LabStatus
    {
        return match ($junctionStatus) {
            JunctionWalkInStatus::Ordered => LabStatus::Received,
            JunctionWalkInStatus::RequisitionCreated,
            JunctionWalkInStatus::RequisitionBypassed,
            JunctionWalkInStatus::AppointmentPending,
            JunctionWalkInStatus::AppointmentScheduled,
            JunctionWalkInStatus::AppointmentCancelled,
            JunctionWalkInStatus::PartialResults => LabStatus::InProgress,
            JunctionWalkInStatus::Completed => LabStatus::Completed,
            JunctionWalkInStatus::SampleError => LabStatus::Failed,
            JunctionWalkInStatus::Cancelled => LabStatus::Cancelled,
        };
    }
}

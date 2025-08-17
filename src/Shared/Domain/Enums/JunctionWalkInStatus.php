<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Enums;

enum JunctionWalkInStatus: string
{
    case Ordered = 'received.walk_in_test.ordered';
    case RequisitionCreated = 'received.walk_in_test.requisition_created';
    case RequisitionBypassed = 'received.walk_in_test.requisition_bypassed';
    case AppointmentPending = 'collecting_sample.walk_in_test.appointment_pending';
    case AppointmentScheduled = 'collecting_sample.walk_in_test.appointment_scheduled';
    case AppointmentCancelled = 'collecting_sample.walk_in_test.appointment_cancelled';
    case PartialResults = 'sample_with_lab.walk_in_test.partial_results';
    case Completed = 'completed.walk_in_test.completed';
    case SampleError = 'failed.walk_in_test.sample_error';
    case Cancelled = 'cancelled.walk_in_test.cancelled';
}

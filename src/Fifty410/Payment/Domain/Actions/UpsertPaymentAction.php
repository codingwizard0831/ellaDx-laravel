<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\Actions;

use Lightit\Fifty410\Payment\Domain\DataTransferObjects\UpsertPaymentDTO;
use Lightit\Fifty410\Payment\Domain\Enums\PaymentStatus;
use Lightit\Fifty410\Payment\Domain\Models\Payment;

final readonly class UpsertPaymentAction
{
    public function execute(UpsertPaymentDTO $upsertPaymentDTO): Payment
    {
        $payment = Payment::whereExternalId($upsertPaymentDTO->externalId)
            ->whereNot('status', PaymentStatus::Cancelled)
            ->first();

        if (! $payment) {
            return $this->createPayment($upsertPaymentDTO);
        }

        if ($payment->amount_in_cents !== $upsertPaymentDTO->amountInCents) {
            return $this->replacePayment($payment, $upsertPaymentDTO);
        }

        $payment->update(['status' => $upsertPaymentDTO->status]);

        return $payment;
    }

    private function createPayment(UpsertPaymentDTO $dto): Payment
    {
        return Payment::create([
            'external_id' => $dto->externalId,
            'payable_id' => $dto->payable->id,
            'payable_type' => $dto->payable->getMorphClass(),
            'amount_in_cents' => $dto->amountInCents,
            'status' => $dto->status,
        ]);
    }

    private function replacePayment(Payment $existingPayment, UpsertPaymentDTO $dto): Payment
    {
        $existingPayment->update(['status' => PaymentStatus::Cancelled]);

        return $this->createPayment($dto);
    }
}

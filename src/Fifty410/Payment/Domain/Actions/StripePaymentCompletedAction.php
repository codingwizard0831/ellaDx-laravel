<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\Actions;

use Exception;
use LengthException;
use Lightit\Fifty410\IntakeForms\Domain\Contracts\FormServiceInterface;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Lightit\Fifty410\Patients\Domain\Models\PatientPlan;
use Lightit\Fifty410\Payment\Domain\Contracts\PaymentEventDtoInterface;
use Lightit\Fifty410\Payment\Domain\Contracts\SuperbillServiceInterface;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\CreateSuperbillDTO;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\SuperbillDTO;

final readonly class StripePaymentCompletedAction implements PaymentEventActionInterface
{
    public function __construct(
        private SuperbillServiceInterface $superbillService,
        private FormServiceInterface $formService,
    ) {
    }

    /**
     * @param  PaymentEventDtoInterface<array{
     *      metadata?: array{chartNoteId?: string, patientId?: string, planId: string},
     *      amount_total: int
     *  }>  $dto
     *
     * @return SuperbillDTO|null
     *
     * @throws Exception
     */
    public function execute(PaymentEventDtoInterface $dto): mixed
    {
        $paymentData = $dto->getData();

        /** @var string|null $chartNoteId */
        $chartNoteId = $paymentData['metadata']['chartNoteId'] ?? null;

        /** @var string|null $ehrPatientId */
        $ehrPatientId = $paymentData['metadata']['patientId'] ?? null;

        if (! $chartNoteId) {
            return null;
        }

        if ($ehrPatientId) {
            // $paymentLinks = ActivePaymentLink::where('patient_id', $ehrPatientId)->get();

            // foreach ($paymentLinks as $paymentLink) {
            //     $this->paymentService->deactivatePaymentLink($paymentLink->payment_link_id);
            //     $paymentLink->delete();
            // }
        }

        $chartNoteAnswer = $this->formService->getFormAnswerGroupById($chartNoteId);

        /** @var string|null */
        $planId = $paymentData['metadata']['planId'] ?? null;
        if ($planId && $ehrPatientId) {
            $this->registerPatientPlan($ehrPatientId, $planId);
        }

        return $this->superbillService->createSuperbill(
            new CreateSuperbillDTO(
                priceInCents: $paymentData['amount_total'],
                patient: $chartNoteAnswer->patient,
                provider: $chartNoteAnswer->signers->first()->provider ?? throw new LengthException(
                    'No signers found',
                ),
            ),
        );
    }

    private function registerPatientPlan(string $ehrPatientId, string $internalPlanId): void
    {
        $internalPatientId = Patient::where('ehr_id', $ehrPatientId)->firstOrFail()->id;

        PatientPlan::create([
            'patient_id' => $internalPatientId,
            'plan_id' => $internalPlanId,
        ]);
    }
}

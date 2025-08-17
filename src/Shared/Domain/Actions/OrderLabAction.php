<?php

declare(strict_types=1);

namespace Lightit\Shared\Domain\Actions;

use Exception;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\PersonalInfoDTO;
use Lightit\Fifty410\IntakeForms\Domain\DataTransferObjects\ShippingAddressDTO;
use Lightit\Fifty410\Labs\Domain\Actions\CreateLabAction;
use Lightit\Fifty410\Labs\Domain\Actions\MakeJunctionOrderForPatientAction;
use Lightit\Fifty410\Labs\Domain\DataTransferObjects\CreateLabDTO;
use Lightit\Fifty410\Labs\Domain\Models\Lab;
use Lightit\Fifty410\Patients\Domain\Actions\ReceivePatientInPortalAction;
use Lightit\Fifty410\Patients\Domain\DataTransferObjects\ReceivePatientDTO;
use Lightit\Fifty410\Payment\Domain\Actions\UpsertPaymentAction;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\UpsertPaymentDTO;
use Lightit\Fifty410\Payment\Domain\Enums\PaymentStatus;
use Lightit\Fifty410\Products\Domain\Models\Product;
use Lightit\Shared\App\Integrations\Junction\Exceptions\JunctionOrderCreationException;
use Lightit\Shared\App\Integrations\Stripe\DataTransferObjects\PaymentIntentDTO;
use Sentry\Severity;
use Sentry\State\Scope;
use function Sentry\captureException;
use function Sentry\withScope;

final readonly class OrderLabAction
{
    public function __construct(
        private MakeJunctionOrderForPatientAction $makeJunctionOrderForPatient,
        private ReceivePatientInPortalAction $receivePatientInPortal,
        private UpsertPaymentAction $upsertPayment,
        private CreateLabAction $createLab,
    ) {
    }

    public function execute(
        string $labName,
        PersonalInfoDTO $submitter,
        ShippingAddressDTO $shippingAddress,
        PaymentIntentDTO $successfulPayment,
    ): void {
        $labProduct = Product::whereName($labName)->firstOrFail();

        $patient = $this->receivePatientInPortal->execute(new ReceivePatientDTO(
            email: $submitter->email,
            firstName: $submitter->firstName,
            lastName: $submitter->lastName,
            junctionId: null,
        ));
        /** @var Lab */
        $lab = $this->createLab->execute(new CreateLabDTO(
            externalId: 'temp-id',
            patientId: $patient->id,
            labName: $labProduct->name,
        ));
        $this->upsertPayment->execute(new UpsertPaymentDTO(
            externalId: $successfulPayment->id,
            payable: $lab,
            amountInCents: $successfulPayment->amountInCents,
            status: PaymentStatus::Paid,
        ));

        try {
            $orderId = $this->makeJunctionOrderForPatient->execute(
                $submitter,
                $shippingAddress,
                $patient,
                $labProduct->external_id,
            );

            $lab->update(['junction_id' => $orderId]);
        } catch (Exception $ex) {
            withScope(
                function (Scope $scope) use ($ex, $lab) {
                    $scope->setTag('error_type', 'junction_order_creation_failed');
                    $scope->setTag('payment_status', 'charged_but_order_failed');
                    $scope->setLevel(Severity::fatal());

                    $scope->setContext('lab', [
                        'lab_id' => $lab->id,
                    ]);

                    captureException(new JunctionOrderCreationException(previous: $ex));
                }
            );
        }
    }
}

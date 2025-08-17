<?php

declare(strict_types=1);

namespace Lightit\HersDX\Patients\Domain\Actions;

use Exception;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Lightit\Fifty410\Patients\Domain\Actions\StoreInternalPatientAction;
use Lightit\Fifty410\Patients\Domain\Contracts\MessageServiceInterface;
use Lightit\Fifty410\Patients\Domain\Contracts\PatientServiceInterface;
use Lightit\Fifty410\Patients\Domain\Exceptions\PatientNotFoundException;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Lightit\Shared\Domain\InteractWithSupportChat;

class RegisterHersDXPatientAndChargeAction
{
    use InteractWithSupportChat;

    public function __construct(
        private StoreInternalPatientAction $storeInternalPatientAction,
        private PatientServiceInterface $patientService,
        private MessageServiceInterface $messageService,
    ) {
    }

    /**
     * @throws Exception
     */
    public function execute(
        string $email,
        string $cardToken,
        int $priceInCents,
        array $metaData = [],
    ): void {
        $patientDTO = $this->patientService->getByEmail($email);

        if (is_null($patientDTO)) {
            throw new PatientNotFoundException('Patient not found for email: ' . $email);
        }

        $patient = $this->storeInternalPatientAction->execute($patientDTO->id);

        $metaData['ehr_id'] = $patient->ehr_id;

        try {
            // $this->paymentService->chargePayment(
            //     $cardToken,
            //     $priceInCents,
            //     $metaData,
            // );

            try {
                $webhookUrl = Config::string('fifty410.labs_webhook_url');
                Http::post($webhookUrl, $metaData);
            } catch (Exception $ex) {
                $systemAndSupportConversation = $this->getOrCreateSystemAdminConversationWithCustomerSupport();
                $this->messageService->sendMessage(
                    $systemAndSupportConversation->id,
                    $this->getSystemAdminId(),
                    $this->getZapierErrorMessage($patient, $priceInCents, $metaData, $ex),
                );
            }
        } catch (Exception $ex) {
            $this->handleException($patient, $priceInCents, $ex);
        }
    }

    /**
     * @throws Exception
     */
    private function handleException(Patient $patient, int $priceInCents, Exception $ex): void
    {
        $conversationWithPatient = $this->getOrCreatePatientConversationWithCustomerSupport($patient->ehr_id);
        $this->messageService->sendMessage(
            $conversationWithPatient->id,
            $this->getCustomerSupportId(),
            'We apologize, but there was an issue processing your payment. Our support team has been notified and will contact you soon to resolve this matter.',
        );
        $systemAndSupportConversation = $this->getOrCreateSystemAdminConversationWithCustomerSupport();
        $this->messageService->sendMessage(
            $systemAndSupportConversation->id,
            $this->getSystemAdminId(),
            $this->getPaymentErrorMessage($patient, $priceInCents, $ex),
        );
    }

    private function getPaymentErrorMessage(Patient $patient, int $priceInCents, Exception $ex): string
    {
        return sprintf(
            'Payment processing failed for HersDX patient: <br><br>Email: %s <br>Healthie ID: %s. <br>Amount attempted: $ %s. <br><br>With the error: <strong>%s</strong> <br><br> Timestamp: %s',
            $patient->email,
            $patient->ehr_id,
            number_format($priceInCents / 100, 2),
            $ex->getMessage(),
            now()->format('Y-m-d H:i:s'),
        );
    }

    private function getZapierErrorMessage(Patient $patient, int $priceInCents, array $metaData, Exception $ex): string
    {
        return sprintf(
            'Failed to fill spreed sheet for HersDX patient: <br><br>Email: %s <br>Healthie ID: %s. <br>Amount charged: $ %s. <br>Detail: %s <br><br>With the error: <strong>%s</strong> <br><br> Timestamp: %s',
            $patient->email,
            $patient->ehr_id,
            number_format($priceInCents / 100, 2),
            json_encode($metaData, JSON_PRETTY_PRINT),
            $ex->getMessage(),
            now()->format('Y-m-d H:i:s'),
        );
    }
}

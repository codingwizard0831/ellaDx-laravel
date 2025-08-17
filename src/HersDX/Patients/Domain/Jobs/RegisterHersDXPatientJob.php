<?php

declare(strict_types=1);

namespace Lightit\HersDX\Patients\Domain\Jobs;

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;
use Lightit\Fifty410\Patients\Domain\Contracts\MessageServiceInterface;
use Lightit\HersDX\Patients\App\Mails\RegistrationErrorMail;
use Lightit\HersDX\Patients\Domain\Actions\RegisterHersDXPatientAndChargeAction;
use Lightit\Shared\Domain\DataTransferObjects\FormsortAnswerDto;
use Lightit\Shared\Domain\InteractWithSupportChat;
use Throwable;

class RegisterHersDXPatientJob implements ShouldQueue
{
    use Dispatchable;
    use Queueable;
    use InteractsWithQueue;
    use InteractWithSupportChat;
    use SerializesModels;

    /** @var array{
     *     stripe: string,
     *     p: string,
     *     email: string,
     *     first_name: string,
     *     last_name: string,
     *     address: array{address_1: string, city: string, state: string},
     *     treatment: string,
     * } $answers
     */
    protected array $answers;

    public function __construct(
        FormsortAnswerDto $formsortAnswer,
    ) {
        /** @phpstan-ignore-next-line */
        $this->answers = $formsortAnswer->answers;
    }

    public function tries(): int
    {
        return 3;
    }

    public function backoff(): array
    {
        $oneMinuteInSeconds = 60;

        return [
            $oneMinuteInSeconds,
            10 * $oneMinuteInSeconds,
            30 * $oneMinuteInSeconds,
        ];
    }

    /**
     * @throws \Exception
     */
    public function handle(
        RegisterHersDXPatientAndChargeAction $action,
    ): void {
        $priceInCents = (int) (floatval($this->answers['p']) * 100);
        $addr = $this->answers['address']['address_1'];
        $city = $this->answers['address']['city'];
        $state = $this->answers['address']['state'];
        $action->execute(
            $this->answers['email'],
            $this->answers['stripe'],
            $priceInCents,
            metaData: [
                'first_name' => $this->answers['first_name'],
                'last_name' => $this->answers['last_name'],
                'address' => "$addr, $city, $state",
                'treatment' => $this->answers['treatment'],
                'purchase_date' => now()->format('m/d/Y'),
            ],
        );
    }

    /**
     * @throws BindingResolutionException
     * @throws Exception
     */
    public function failed(
        Throwable|null $exception,
    ): void {
        $messageService = App::make(MessageServiceInterface::class);
        $this->messageService = $messageService;

        $conversation = $this->getOrCreateSystemAdminConversationWithCustomerSupport();
        $this->messageService->sendMessage(
            $conversation->id,
            $this->getSystemAdminId(),
            'Failed to registration patient for email: ' . $this->answers['email'] . '<br><br>' .
            'Error: ' . $exception?->getMessage(),
        );

        Mail::to($this->answers['email'])
            ->send(new RegistrationErrorMail());
    }
}

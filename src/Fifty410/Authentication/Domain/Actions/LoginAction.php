<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\Domain\Actions;

use Illuminate\Contracts\Auth\Factory;

use Lightit\Fifty410\Authentication\Domain\DataTransferObjects\LoginDto;
use Lightit\Fifty410\Authentication\Domain\DataTransferObjects\LoginResultDto;
use Lightit\Fifty410\Authentication\Domain\Exceptions\InvalidCredentialsException;
use Lightit\Fifty410\Patients\Domain\Contracts\PatientServiceInterface;
use Lightit\Fifty410\Patients\Domain\Exceptions\HealthiePatientNotFoundException;
use Lightit\Fifty410\Patients\Domain\Exceptions\PatientWithoutPasswordException;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Tymon\JWTAuth\JWTGuard;

final readonly class LoginAction
{
    public function __construct(
        private PatientServiceInterface $ehrPatientService,
        private Factory $authFactory,
        private SendChangePasswordEmailAction $resetLinkAction,
    ) {
    }

    /**
     * @throws PatientWithoutPasswordException|InvalidCredentialsException|HealthiePatientNotFoundException
     */
    public function execute(LoginDto $loginDto): LoginResultDto
    {
        $patient = Patient::where('email', 'ILIKE', $loginDto->email)->first();

        if ($patient && ! $patient->hasPassword()) {
            $this->resetLinkAction->execute($patient->email);

            throw new PatientWithoutPasswordException();
        }

        /** @var JWTGuard $guarder */
        $guarder = $this->authFactory->guard('api');

        $credentials = [
            'email' =>  $patient?->email,
            'password' => $loginDto->password,
        ];
        /** @var string $token */
        $token = $guarder->attempt($credentials);

        if (! $token) {
            throw new InvalidCredentialsException();
        }

        /** @var Patient $patient */
        $patient = $guarder->user();

        $patientDTO = $this->ehrPatientService->getById(
            $patient->ehr_id,
        ) ?? throw new HealthiePatientNotFoundException();

        return new LoginResultDto(
            accessToken: $token,
            tokenType: 'bearer',
            expiresIn: $guarder->factory()->getTTL() * 60,
            patient: $patientDTO,
        );
    }
}

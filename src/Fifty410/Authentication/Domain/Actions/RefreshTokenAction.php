<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Authentication\Domain\Actions;

use Exception;
use Illuminate\Contracts\Auth\Factory;
use Lightit\Fifty410\Authentication\Domain\DataTransferObjects\LoginResultDto;
use Lightit\Fifty410\Authentication\Domain\Exceptions\AuthenticationException;
use Lightit\Fifty410\Patients\Domain\Contracts\PatientServiceInterface;
use Lightit\Fifty410\Patients\Domain\Exceptions\PatientNotFoundException;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\JWTGuard;

final readonly class RefreshTokenAction
{
    public function __construct(private Factory $authFactory, private PatientServiceInterface $ehrPatientService)
    {
    }

    /**
     * @throws Exception
     */
    public function execute(): LoginResultDto
    {
        /** @var JWTGuard $guarder */
        $guarder = $this->authFactory->guard('api');

        try {
            $token = $guarder->refresh(forceForever: true, resetClaims: true);
            $guarder->setToken($token);
        } catch (JWTException $e) {
            throw new AuthenticationException($e->getMessage());
        }

        /** @var Patient $patient */
        $patient = $guarder->userOrFail();

        $patientDTO = $this->ehrPatientService->getById($patient->ehr_id) ?? throw new PatientNotFoundException();

        return new LoginResultDto(
            accessToken: $token,
            tokenType: 'bearer',
            expiresIn: $guarder->factory()->getTTL() * 60,
            patient: $patientDTO,
        );
    }
}

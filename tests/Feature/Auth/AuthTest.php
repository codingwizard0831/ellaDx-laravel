<?php

declare(strict_types=1);

use Lightit\Fifty410\Patients\Domain\Contracts\PatientServiceInterface;
use Lightit\Fifty410\Patients\Domain\Models\Patient;
use Symfony\Component\HttpFoundation\Response;

use Tests\DataTransferObjectFactories\PatientDTOFactory;
use function Pest\Laravel\instance;
use function Pest\Laravel\partialMock;
use function Pest\Laravel\postJson;
use function Pest\Laravel\withToken;

beforeEach()->with('patient');

describe('Testing login action', function () {
    it('can login successfully', function (Patient $patient) {
        $patientServiceMock = partialMock(PatientServiceInterface::class)
            ->shouldReceive('getById')
            ->with($patient->ehr_id)
            ->andReturn(PatientDTOFactory::make([
                'id' => $patient->ehr_id,
            ]))
            ->getMock();

        instance(PatientServiceInterface::class, $patientServiceMock);

        postJson('api/auth/login', [
            'email' => $patient->email,
            'password' => 'password',
        ])
            ->assertOk()
            ->assertJsonStructure([
                'status',
                'success',
                'data' => [
                    'accessToken',
                    'tokenType',
                    'expiresIn',
                    'patient',
                ],
            ]);
    });

    it("can't login with invalid credential", function (Patient $patient) {
        postJson('api/auth/login', [
            'email' => $patient->email,
            'password' => 'wrong_password',
        ])
            ->assertUnauthorized()
            ->assertJson([
                'status' => Response::HTTP_UNAUTHORIZED,
                'success' => false,
                'error' => [
                    'code' => 'invalid_credentials',
                ],
            ]);
    });

    it("should return invalid credentials when email wasn't found", function () {
        postJson('api/auth/login', [
            'email' => 'non_existing_email@gmail.com',
            'password' => 'password',
        ])
            ->assertUnauthorized()
            ->assertJson([
                'status' => Response::HTTP_UNAUTHORIZED,
                'success' => false,
                'error' => [
                    'code' => 'invalid_credentials',
                ],
            ]);
    });


    it('should logout successfully', function (Patient $user) {
        $bearer = getBearerTokenFor($user);

        withToken($bearer)
            ->postJson('api/auth/logout')
            ->assertNoContent();
    });

    it('should refresh token', function (Patient $patient) {
        $patientServiceMock = partialMock(PatientServiceInterface::class)
            ->shouldReceive('getById')
            ->with($patient->ehr_id)
            ->andReturn(PatientDTOFactory::make([
                'id' => $patient->ehr_id,
            ]))
            ->getMock();

        instance(PatientServiceInterface::class, $patientServiceMock);

        $bearer = getBearerTokenFor($patient);

        withToken($bearer)
            ->postJson('api/auth/refresh-token')
            ->assertOk()
            ->assertJsonStructure([
                'status',
                'success',
                'data' => [
                    'accessToken',
                    'tokenType',
                    'expiresIn',
                    'patient',
                ],
            ]);
    });


    it('should not refresh token when it was invalidated', function (Patient $user) {
        $bearer = getBearerTokenFor($user);

        withToken($bearer)
            ->postJson('api/auth/logout')
            ->assertNoContent();

        withToken($bearer)
            ->postJson('api/auth/refresh-token')
            ->assertUnauthorized()
            ->assertJson([
                'status' => Response::HTTP_UNAUTHORIZED,
                'success' => false,
                'error' => [
                    'code' => 'unauthenticated',
                ],
            ]);
    });
});

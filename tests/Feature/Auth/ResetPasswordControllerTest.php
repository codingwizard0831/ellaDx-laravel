<?php

declare(strict_types=1);

use Database\Factories\PatientFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

use Lightit\Fifty410\Patients\Domain\Models\Patient;
use function Pest\Laravel\postJson;

beforeEach()->with('patient');

describe('Testing password reset functionality', function () {
    it('resets the password', function (Patient $patient) {
        $token = Password::createToken($patient);

        $password = 'MyNewPassword1234!';

        postJson("api/password/reset?token={$token}", [
            'email' => Crypt::encryptString($patient->email),
            'password' => $password,
            'passwordConfirmation' => $password,
        ])
            ->assertOk()
            ->assertJson([
                'status' => JsonResponse::HTTP_OK,
                'success' => true,
                'data' => [
                    'message' => 'Your password has been reset.',
                ],
            ]);

        $patient->refresh();

        $pass = (string) $patient->password;
        expect(Hash::check('password', $pass))->toBeFalse();
        expect(Hash::check($password, $pass))->toBeTrue();
    });

    it("doesn't reset the password if the token is invalid", function (Patient $patient) {
        postJson('api/password/reset?token=MyData', [
            'email' => Crypt::encryptString($patient->email),
            'password' => 'MyNewPassword1234!',
            'passwordConfirmation' => 'MyNewPassword1234!',
        ])
            ->assertBadRequest()
            ->assertJson([
                'status' => JsonResponse::HTTP_BAD_REQUEST,
                'success' => false,
                'error' => [
                    'code' => 'reset_password',
                    'message' => 'This password reset token is invalid.',
                ],
            ]);

        $patient->refresh();

        $pass = (string) $patient->password;
        expect(Hash::check('password', $pass))->toBeTrue();
        expect(Hash::check('password1234', $pass))->toBeFalse();
    });

    it(
        "doesn't reset the password if the email doesn't correspond to the user the token was generated for",
        function (Patient $patient) {
            $token = Password::createToken($patient);

            $password = 'MyNewPassword1234!';

            $patientWithoutToken = PatientFactory::new()->createOne();

            postJson("api/password/reset?token={$token}", [
                'email' => Crypt::encryptString($patientWithoutToken->email),
                'password' => $password,
                'passwordConfirmation' => $password,
            ])
                ->assertBadRequest()
                ->assertJson([
                    'status' => JsonResponse::HTTP_BAD_REQUEST,
                    'success' => false,
                    'error' => [
                        'code' => 'reset_password',
                        'message' => 'This password reset token is invalid.',
                    ],
                ]);

            $patient->refresh();

            $passWithToken = (string) $patient->password;
            expect(Hash::check('password', $passWithToken))->toBeTrue();
            expect(Hash::check($password, $passWithToken))->toBeFalse();

            $patientWithoutToken->refresh();

            $passWithoutToken = (string) $patientWithoutToken->password;
            expect(Hash::check('password', $passWithoutToken))->toBeTrue();
            expect(Hash::check($password, $passWithoutToken))->toBeFalse();
        }
    );

    it(
        "doesn't reset the password if the new password doesn't comply with validation rules",
        function (Patient $patient) {
            $token = Password::createToken($patient);
            $patientWithoutToken = PatientFactory::new()->createOne();

            $invalidPassword = 'invalid';

            postJson("api/password/reset?token={$token}", [
                'email' => Crypt::encryptString($patientWithoutToken->email),
                'password' => $invalidPassword,
                'passwordConfirmation' => $invalidPassword,
            ])
                ->assertUnprocessable()
                ->assertJson([
                    'status' => JsonResponse::HTTP_UNPROCESSABLE_ENTITY,
                    'success' => false,
                    'error' => [
                        'code' => 'validation_failed',
                        'fields' => [
                            'password' => [
                                'The password field must be at least 8 characters.',
                                'The password field must contain at least one uppercase and one lowercase letter.',
                                'The password field must contain at least one symbol.',
                                'The password field must contain at least one number.',
                            ],
                        ],
                    ],
                ]);

            $patient->refresh();

            $passWithToken = (string) $patient->password;
            expect(Hash::check('password', $passWithToken))->toBeTrue();
            expect(Hash::check($invalidPassword, $passWithToken))->toBeFalse();
        }
    );
});

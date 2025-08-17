<?php

declare(strict_types=1);


use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Event;

use Lightit\Fifty410\Patients\Domain\Models\Patient;
use function Pest\Laravel\postJson;

beforeEach()->with('patient');

it('sends the password reset link', function (Patient $patient) {
    Event::fake();

    postJson('api/password/forgot', [
        'email' => $patient->email,
    ])
        ->assertOk()
        ->assertJson([
            'status' => JsonResponse::HTTP_OK,
            'success' => true,
            'data' => [
                'message' => 'We have emailed your password reset link.',
            ],
        ]);

    Event::assertDispatched(PasswordResetLinkSent::class);
});


it("doesn't send the password reset link if the email address doesn't comply with the email rules", function () {
    Event::fake();

    postJson('api/password/forgot', [
        'email' => 'test@s.com',
    ])->assertUnprocessable()->assertJson([
        'status' => JsonResponse::HTTP_UNPROCESSABLE_ENTITY,
        'success' => false,
        'error' => [
            'code' => 'validation_failed',
            'message' => 'The given data failed to pass validation.',
            'fields' => [
                'email' => [
                    'The email field must be a valid email address.',
                ],
            ],
        ],
    ]);

    Event::assertNotDispatched(PasswordResetLinkSent::class);
});

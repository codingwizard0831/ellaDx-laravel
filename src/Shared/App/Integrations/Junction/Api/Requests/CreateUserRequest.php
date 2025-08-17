<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Junction\Api\Requests;

use Lightit\Shared\App\Exceptions\JunctionRequestException;
use Lightit\Shared\App\Integrations\Junction\DataTransferObjects\JunctionCreateUserDTO;
use Lightit\Shared\App\Integrations\Junction\JunctionService;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * @phpstan-import-type JunctionCreateUserResponse from JunctionService
 */
final class CreateUserRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        public JunctionCreateUserDTO $user,
    ) {
    }

    public function defaultBody(): array
    {
        return [
            'client_user_id' => $this->user->clientUserId,
        ];
    }

    public function resolveEndpoint(): string
    {
        return '/user';
    }

    public function createDtoFromResponse(Response $response): string
    {
        /** @var JunctionCreateUserResponse $responseData */
        $responseData = $response->json();

        return $responseData['user_id'] ?? throw new JunctionRequestException(
            $responseData['detail']['error_message'] ?? 'Unknown error occurred',
        );
    }
}

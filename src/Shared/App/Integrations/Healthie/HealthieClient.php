<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Healthie;

use GraphQL\Client;
use GraphQL\Exception\QueryError;
use GraphQL\Query;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

use Lightit\Shared\App\Exceptions\HealthieClientException;
use Psr\Http\Message\ResponseInterface;

use function Sentry\captureMessage;

final class HealthieClient
{
    private Client $client;

    private PendingRequest $httpClient;

    public function __construct()
    {
        $this->initClient();
    }

    private function initClient(): void
    {
        $endpoint = Config::string('services.healthie.api_endpoint');
        $apiKey = Config::string('services.healthie.api_key');

        $headers = ['AuthorizationSource' => 'API', 'Authorization' => "Basic $apiKey"];

        $this->client = new Client(
            $endpoint,
            $headers,
        );

        $this->httpClient = Http::withHeaders($headers)
            ->withResponseMiddleware(function (ResponseInterface $response) {
                if ($response->getStatusCode() >= 400) {
                    captureMessage($response->getReasonPhrase());

                    throw new HealthieClientException();
                }

                return $response;
            });
    }

    /**
     * @throws HealthieClientException
     */
    public function makeRequest(Query $query, array $variables = [], string|null $key = null): array
    {
        $response = [];

        try {
            $response = (array) $this->client->runQuery($query, true, $variables)->getData();
        } catch (QueryError $err) {
            if (Arr::get($err->getErrorDetails(), 'extensions.code') === 'NOT_FOUND') {
                $response = $key ? [$key => null] : [];
            } else {
                $response = ['messages' => [['message' => 'GraphQL error: ' . $err->getMessage()]]];
            }
        }

        $response = $key ? (array) Arr::get($response, $key) : $response;

        $this->throwExceptionsIfError($response);

        return $response;
    }

    protected function throwExceptionsIfError(array $response): void
    {
        $messages = Arr::get($response, 'messages');

        if ($messages) {
            // @phpstan-ignore-next-line
            $message = $messages[0]['message'];

            /** @var string $message */
            captureMessage($message);

            throw new HealthieClientException();
        }
    }

    /**
     * @param array{input: array<string, mixed>} $variables
     *
     * @throws HealthieClientException
     */
    public function uploadFile(
        Query $mutation,
        array $variables,
        UploadedFile $file,
        string|null $key = null,
    ): array {
        $endpoint = Config::string('services.healthie.api_endpoint');

        $variables['input']['file'] = null;

        $requestData = [
            [
                'name' => 'operations',
                'contents' => json_encode([
                    'variables' => $variables,
                    'query' => $mutation->__toString(),
                ]),
            ],
            [
                'name' => 'map',
                'contents' => '{"0":["variables.input.file"]}',
            ],
            [
                'name' => '0',
                'contents' => $file->getContent(),
                'filename' => $file->getClientOriginalName(),
                'headers' => ['Content-Type' => $file->getMimeType()],
            ],
        ];

        $response = $this->httpClient
            ->asMultipart()
            ->post($endpoint, $requestData);

        $responseData = (array) $response->json(key: 'data');

        return $key ? (array) Arr::get($responseData, $key) : $responseData;
    }

    public function getHttpClient(): PendingRequest
    {
        return $this->httpClient;
    }
}

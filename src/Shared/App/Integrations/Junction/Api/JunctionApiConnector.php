<?php

declare(strict_types=1);

namespace Lightit\Shared\App\Integrations\Junction\Api;

use Illuminate\Support\Facades\Config;
use Lightit\Shared\App\Integrations\Junction\Enums\JunctionVersionEnum;
use Saloon\Http\Connector;

final class JunctionApiConnector extends Connector
{
    private JunctionVersionEnum $version = JunctionVersionEnum::V2;

    public function withVersion(JunctionVersionEnum $version): self
    {
        $new = clone $this;
        $new->version = $version;

        return $new;
    }

    public function resolveBaseUrl(): string
    {
        $baseUrl = Config::string('services.junction.api.base_url');

        return $baseUrl . '/' . $this->version->value;
    }

    protected function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'x-vital-api-key' => config('services.junction.api.key'),
        ];
    }
}

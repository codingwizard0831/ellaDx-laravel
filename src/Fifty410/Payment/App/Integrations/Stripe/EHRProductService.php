<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\App\Integrations\Stripe;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;
use Lightit\Fifty410\Payment\Domain\Contracts\ProductServiceInterface;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\PlanDTO;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\ProductDTO;
use Lightit\Fifty410\Payment\Domain\Exceptions\PlanWithOutPriceException;
use Stripe\Exception\ApiErrorException;
use Stripe\Price;
use Stripe\Product;
use Stripe\StripeClient;

final class EHRProductService implements ProductServiceInterface
{
    private readonly StripeClient $stripeClient;

    public function __construct()
    {
        $this->stripeClient = new StripeClient(Config::string('services.stripe.api.key'));
    }

    /**
     * @throws ApiErrorException
     */
    public function createProduct(string $name): ProductDTO
    {
        $product = $this->stripeClient->products->create([
            'name' => $name,
        ]);

        return new ProductDTO(
            id: $product->id,
            name: $product->name,
        );
    }

    /**
     * @throws ApiErrorException
     */
    public function createPlan(string $productId, string $name, int $price): PlanDTO
    {
        $price = $this->stripeClient->prices->create([
            'product' => $productId,
            'nickname' => $name,
            'unit_amount' => $price,
            'currency' => 'usd',
            'billing_scheme' => 'per_unit',
        ]);

        return $this->toPlanDTO($price);
    }

    /**
     * @return Collection<int, ProductDTO>
     *
     * @throws ApiErrorException
     */
    public function searchProductByName(string $name): Collection
    {
        $result = $this->stripeClient->products->search([
            'query' => "name:'$name'",
        ]);

        return collect($result->data)
            ->map(fn (Product $product) => new ProductDTO(
                id: $product->id,
                name: $product->name,
            ));
    }

    /**
     * @return Collection<int, PlanDTO>
     *
     * @throws ApiErrorException
     */
    public function searchPlan(string $name): Collection
    {
        $result = $this->stripeClient->prices->search([
            'query' => "name:'$name' AND active:'true'",
        ]);

        return collect($result->data)
            ->map(fn (Price $price) => $this->toPlanDTO($price));
    }

    /**
     * @return Collection<int, PlanDTO>
     *
     * @throws ApiErrorException
     */
    public function getPlansByProduct(string $productId): Collection
    {
        $prices = $this->stripeClient->prices->all(['product' => $productId]);

        return collect($prices->data)
            ->map(fn (Price $price) => $this->toPlanDTO($price));
    }

    /**
     * @throws ApiErrorException
     */
    public function deactivatePlan(string $planId): void
    {
        $this->stripeClient->prices->update($planId, ['active' => false]);
    }

    private function toPlanDTO(Price $price): PlanDTO
    {
        return new PlanDTO(
            id: $price->id,
            name: $price->nickname ?? '',
            priceInCents: $price->unit_amount ?? throw new PlanWithOutPriceException(),
            active: $price->active,
        );
    }

    public function activatePlan(string $planId): PlanDTO
    {
        $price = $this->stripeClient->prices->update($planId, [
            'active' => true,
        ]);

        return $this->toPlanDTO($price);
    }

    /**
     * @throws ApiErrorException
     */
    public function getPlanById(string $planId): PlanDTO
    {
        $price = $this->stripeClient->prices->retrieve($planId);

        return $this->toPlanDTO($price);
    }
}

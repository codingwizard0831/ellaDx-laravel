<?php

declare(strict_types=1);

namespace Lightit\Fifty410\Payment\Domain\Contracts;

use Illuminate\Support\Collection;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\PlanDTO;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\ProductDTO;

interface ProductServiceInterface
{
    public function createProduct(string $name): ProductDTO;

    public function createPlan(string $productId, string $name, int $price): PlanDTO;

    /**
     * @return Collection<int, ProductDTO>
     */
    public function searchProductByName(string $name): Collection;

    /**
     * @return Collection<int, PlanDTO>
     */
    public function searchPlan(string $name): Collection;

    public function getPlanById(string $planId): PlanDTO;

    /**
     * @return Collection<int, PlanDTO>
     */
    public function getPlansByProduct(string $productId): Collection;

    public function deactivatePlan(string $planId): void;

    public function activatePlan(string $planId): PlanDTO;
}

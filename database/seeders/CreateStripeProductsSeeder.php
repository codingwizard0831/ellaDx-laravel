<?php

declare(strict_types=1);

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Lightit\Fifty410\Payment\Domain\Contracts\ProductServiceInterface;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\PlanDTO;
use Lightit\Fifty410\Payment\Domain\DataTransferObjects\ProductDTO;

/**
 * @phpstan-type PlanData array{name: string, price_in_cents: int}
 */
final class CreateStripeProductsSeeder extends Seeder
{
    public function __construct(private readonly ProductServiceInterface $productService)
    {
    }

    public function run(): void
    {
        $this->createProductAndPlans(
            productName: 'Semaglutide - 8-Week Program',
            plans: [
                ['name' => 'Starter plan', 'price_in_cents' => 29900],
                ['name' => 'Moderate plan', 'price_in_cents' => 49900],
                ['name' => 'Advanced plan', 'price_in_cents' => 49900],
                ['name' => 'High Dose plan', 'price_in_cents' => 49900],
                ['name' => 'Max plan', 'price_in_cents' => 49900],
            ],
        );
        $this->createProductAndPlans(
            productName: 'Semaglutide - 12-Week Program',
            plans: [
                ['name' => 'Starter plan', 'price_in_cents' => 39900],
                ['name' => 'Moderate plan', 'price_in_cents' => 59900],
                ['name' => 'Advanced plan', 'price_in_cents' => 59900],
                ['name' => 'Maintenance plan', 'price_in_cents' => 59900],
                ['name' => 'High Dose plan', 'price_in_cents' => 59900],
                ['name' => 'Max Dose plan', 'price_in_cents' => 69900],
            ],
        );
        $this->createProductAndPlans(
            productName: 'Semaglutide - 24-Week Program',
            plans: [
                ['name' => 'Program 4: Advanced', 'price_in_cents' => 94900],
                ['name' => 'Program 5: Intensive', 'price_in_cents' => 104900],
                ['name' => 'Program 6: Max Strength', 'price_in_cents' => 114900],
            ],
        );

        $this->createProductAndPlans(
            productName: 'Tirzepatide - 4-Week Program',
            plans: [
                ['name' => 'Entry', 'price_in_cents' => 23900],
                ['name' => 'Beginner', 'price_in_cents' => 24900],
                ['name' => 'Moderate', 'price_in_cents' => 29900],
                ['name' => 'Standard', 'price_in_cents' => 32900],
                ['name' => 'Advanced', 'price_in_cents' => 38900],
                ['name' => 'Max', 'price_in_cents' => 39900],
            ],
        );
        $this->createProductAndPlans(
            productName: 'Tirzepatide - 8-Week Program',
            plans: [
                ['name' => 'Starter plan', 'price_in_cents' => 44900],
                ['name' => 'Moderate plan', 'price_in_cents' => 69900],
                ['name' => 'Advanced plan', 'price_in_cents' => 74900],
                ['name' => 'High Dose plan 10 mg', 'price_in_cents' => 74900],
                ['name' => 'Max plan 12.5 mg', 'price_in_cents' => 89900],
                ['name' => 'Max plan 15 mg', 'price_in_cents' => 89900],
            ],
        );
        $this->createProductAndPlans(
            productName: 'Tirzepatide - 12-Week Program',
            plans: [
                ['name' => 'Consistent 5mg', 'price_in_cents' => 69900],
                ['name' => 'Consistent 7.5mg', 'price_in_cents' => 74900],
                ['name' => 'Starter plan', 'price_in_cents' => 69900],
                ['name' => 'Moderate plan', 'price_in_cents' => 89900],
                ['name' => 'Advanced plan', 'price_in_cents' => 89900],
                ['name' => 'Max plan 10 mg', 'price_in_cents' => 89900],
                ['name' => 'Max plan 12.5 mg', 'price_in_cents' => 104900],
                ['name' => 'Max plan 15 mg', 'price_in_cents' => 104900],
            ],
        );

        $this->createProductAndPlans(
            productName: 'Tirzepatide - 24-Week Program',
            plans: [
                ['name' => 'Compounded 7.5mg', 'price_in_cents' => 134900],
                ['name' => 'Compounded 10mg', 'price_in_cents' => 169900],
                ['name' => 'Compounded 12.5mg', 'price_in_cents' => 179900],
                ['name' => 'Compounded 15mg', 'price_in_cents' => 194900],
            ],
        );
    }


    /**
     * @param  string  $productName
     * @param  array<int, PlanData>  $plans
     * @return void
     */
    private function createProductAndPlans(string $productName, array $plans): void
    {
        $this->command->info("Search product by name: {$productName}");
        $products = $this->productService->searchProductByName($productName);

        if ($products->isEmpty()) {
            $product = $this->productService->createProduct($productName);
            $this->command->info("Creating product in Stripe: {$product->name}");

            sleep(seconds: 5); // we need to wait for stripe to finish creating the product before creating plans
        } else {
            $product = $products->first();
            $this->command->info("Retrieved product from Stripe: {$product->name}");

        }

        $currentPlans = $this->productService->getPlansByProduct($product->id);

        $currentPlans->isEmpty() ?
            $this->createProductsPlans($product, $plans) :
            $this->updateProductsPlans($product, $currentPlans, $plans);
    }

    /**
     * @param  ProductDTO  $product
     * @param  PlanData[]  $plans
     * @return void
     */
    private function createProductsPlans(ProductDTO $product, array $plans): void
    {
        foreach ($plans as $plan) {
            $this->command->info("Creating plan: {$plan['name']} for product: {$product->name}");

            $this->productService->createPlan(
                productId: $product->id,
                name: $plan['name'],
                price: $plan['price_in_cents'],
            );
        }
    }

    /**
     * @param  ProductDTO  $product
     * @param  Collection<int, PlanDTO>  $currentPlans
     * @param  PlanData[]  $newPlans
     * @return void
     */
    private function updateProductsPlans(ProductDTO $product, Collection $currentPlans, array $newPlans): void
    {
        /** @var Collection<string, PlanDTO> $currentPlanMap */
        $currentPlanMap = $currentPlans->keyBy(fn(PlanDTO $plan) => "$plan->name.$plan->priceInCents");
        $newPlanMap = collect($newPlans)->keyBy(fn($plan) => "$plan[name].$plan[price_in_cents]");

        $toDeactivate = $currentPlanMap->diffKeys($newPlanMap);
        $toCreate = $newPlanMap->diffKeys($currentPlanMap);
        $toUpdate = $newPlanMap->intersectByKeys($currentPlanMap);

        $this->command->info("Plans to deactivate: {$toDeactivate->count()}");
        $toDeactivate->each(function ($plan) {
            $this->command->info("Deactivating plan: {$plan->name}");
            $this->productService->deactivatePlan($plan->id);
        });

        $this->command->info("Plans to create: {$toCreate->count()}");
        $toCreate->each(function ($plan) use ($product) {
            $this->command->info("Creating plan: {$plan['name']} for product: {$product->name}");
            $this->productService->createPlan(
                productId: $product->id,
                name: $plan['name'],
                price: $plan['price_in_cents'],
            );
        });

        $this->command->info("Plans to update: {$toUpdate->count()}");
        $toUpdate->each(function ($newPlan) use ($currentPlanMap) {
            /** @var PlanDTO $currentPlan */
            $currentPlan = $currentPlanMap["$newPlan[name].$newPlan[price_in_cents]"];
            if ($currentPlan->active === false) {
                $this->command->info("Activating plan: {$currentPlan->name}");
                $this->productService->activatePlan($currentPlan->id);
            } else {
                $this->command->info("Plan already active: {$currentPlan->name}");
            }
        });
    }

}

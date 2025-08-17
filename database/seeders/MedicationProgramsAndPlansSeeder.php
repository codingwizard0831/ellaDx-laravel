<?php

declare(strict_types=1);

namespace Database\Seeders;

use Exception;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Lightit\Fifty410\Payment\Domain\Contracts\ProductServiceInterface;
use Lightit\Shared\Domain\Models\Medication;
use Lightit\Shared\Domain\Models\Program;
use Symfony\Component\Console\Command\Command;
use Throwable;

/**
 * @phpstan-type PlanData array{name: string, initial_dosage: string, description: string}
 * @phpstan-type ProgramData array{name: string, length_in_weeks: int, plans: PlanData[]}
 */
final class MedicationProgramsAndPlansSeeder extends Seeder
{

    public function __construct(private readonly ProductServiceInterface $productService)
    {
    }

    /** @description This seeder should be run after the CreateStripeProductsSeeder
     * @throws Exception|Throwable
     */
    public function run(): void
    {
        DB::transaction(function () {
            $dataToSeed = [
                [
                    'medicationName' => 'Semaglutide',
                    'programs' => [
                        [
                            'name' => '8-Week Program',
                            'length_in_weeks' => 8,
                            'plans' => [
                                [
                                    'name' => 'Starter plan',
                                    'initial_dosage' => "0.25 mg",
                                    'description' => 'Semaglutide progressing from 0.25mg/mL → 0.5mg/mL.
Recommended for first-time users starting their weight loss journey.',
                                ],
                                [
                                    'name' => 'Moderate plan',
                                    'initial_dosage' => "0.5 mg",
                                    'description' => 'Semaglutide progressing from 0.5mg/mL → 1.0mg/mL.
Recommended for patients requiring moderate dosage adjustments.',
                                ],
                                [
                                    'name' => 'Advanced plan',
                                    'initial_dosage' => "1 mg",
                                    'description' => 'Semaglutide progressing from 1.0mg/mL → 1.5mg/mL.
Recommended for individuals who need higher dosage adjustments to achieve their weight loss goals.',
                                ],
                                [
                                    'name' => 'High Dose plan',
                                    'initial_dosage' => "1.5 mg",
                                    'description' => 'Semaglutide progressing from 1.5mg/mL → 2.0mg/mL.
Recommended for patients with higher weight loss goals requiring a steady high dose.',
                                ],
                                [
                                    'name' => 'Max plan',
                                    'initial_dosage' => "2 mg",
                                    'description' => 'Semaglutide progressing from 2.0mg/mL → 2.5mg/mL.
Recommended for individuals who have been on Semaglutide and need the maximum dose for optimal results.',
                                ],
                            ],
                        ],
                        [
                            'name' => '12-Week Program',
                            'length_in_weeks' => 12,
                            'plans' => [
                                [
                                    'name' => 'Starter plan',
                                    'initial_dosage' => "0.25 mg",
                                    'description' => 'Semaglutide progressing from 0.25mg/mL → 0.5mg/mL → 1mg/mL.
Recommended for first-time users starting their weight loss journey.',
                                ],
                                [
                                    'name' => 'Moderate plan',
                                    'initial_dosage' => "0.5 mg",
                                    'description' => 'Semaglutide progressing from 0.5mg/mL → 1.0mg/mL → 1.5mg/mL
Recommended for patients requiring moderate dosage adjustments.',
                                ],
                                [
                                    'name' => 'Advanced plan',
                                    'initial_dosage' => "1 mg",
                                    'description' => 'Semaglutide progressing from 1.0mg/mL → 1.5mg/mL → 2.0mg/mL.
Recommended for individuals who need higher dosage adjustments to achieve their weight loss goals.',
                                ],
                                [
                                    'name' => 'Maintenance plan',
                                    'initial_dosage' => "1.5 mg",
                                    'description' => 'Semaglutide progressing from 1.5mg/mL → 1.5mg/mL → 1.5mg/mL
Recommended for individuals who have been on Semaglutide and need the maximum dose for optimal results.',
                                ],
                                [
                                    'name' => 'High Dose plan',
                                    'initial_dosage' => "2 mg",
                                    'description' => 'Semaglutide progressing from 2.0mg/mL → 2.0mg/mL → 2.0mg/mL
Recommended for patients with higher weight loss goals requiring a steady high dose.',
                                ],
                                [
                                    'name' => 'Max Dose plan',
                                    'initial_dosage' => "2.5 mg",
                                    'description' => 'Semaglutide progressing from 2.5mg/mL → 2.5mg/mL → 2.5mg/mL
Recommended for individuals who have been on Semaglutide and need the maximum dose for optimal results.',
                                ],
                            ],
                        ],

                        [
                            'name' => '24-Week Program',
                            'length_in_weeks' => 24,
                            'plans' => [
                                [
                                    'name' => 'Program 4: Advanced',
                                    'initial_dosage' => "1.5 mg",
                                    'description' => 'Semaglutide 1.5 mg x 24 weeks
Recommended for patients maintaining higher dosage long-term.',
                                ],
                                [
                                    'name' => 'Program 5: Intensive',
                                    'initial_dosage' => "2 mg",
                                    'description' => 'Semaglutide 2 mg x 24 weeks
Recommended for individuals requiring consistent higher dosing.',
                                ],
                                [
                                    'name' => 'Program 6: Max Strength',
                                    'initial_dosage' => "2.5 mg",
                                    'description' => 'Semaglutide 2.5 mg x 24 weeks
Recommended for patients at the maximum maintenance dose.',
                                ],
                            ],
                        ],
                    ],
                ],

                [
                    'medicationName' => 'Tirzepatide',
                    'programs' => [
                        [
                            'name' => '4-Week Program',
                            'length_in_weeks' => 4,
                            'plans' => [
                                [
                                    'name' => 'Entry',
                                    'initial_dosage' => "2.5 mg",
                                    'description' => 'Perfect for getting started with GIP/GLP-1 therapy.',
                                ],
                                [
                                    'name' => 'Beginner',
                                    'initial_dosage' => "5 mg",
                                    'description' => 'Perfect for getting started with GIP/GLP-1 therapy.',
                                ],
                                [
                                    'name' => 'Moderate',
                                    'initial_dosage' => "7.5 mg",
                                    'description' => 'Perfect for getting started with GIP/GLP-1 therapy.',
                                ],
                                [
                                    'name' => 'Standard',
                                    'initial_dosage' => "10 mg",
                                    'description' => 'Perfect for getting started with GIP/GLP-1 therapy.',
                                ],
                                [
                                    'name' => 'Advanced',
                                    'initial_dosage' => "12.5 mg",
                                    'description' => 'Perfect for getting started with GIP/GLP-1 therapy.',
                                ],
                                [
                                    'name' => 'Max',
                                    'initial_dosage' => "15 mg",
                                    'description' => 'Perfect for getting started with GIP/GLP-1 therapy.',
                                ],
                            ],
                        ],

                        [
                            'name' => '8-Week Program',
                            'length_in_weeks' => 8,
                            'plans' => [
                                [
                                    'name' => 'Starter plan',
                                    'initial_dosage' => "2.5 mg",
                                    'description' => 'Tirzepatide progressing from 2.5mg/mL → 5mg/mL
Ideal for patients ready to stay consistent for 2 months.',
                                ],
                                [
                                    'name' => 'Moderate plan',
                                    'initial_dosage' => "5 mg",
                                    'description' => 'Tirzepatide progressing from 5mg/mL → 7.5mg/mL
Ideal for patients ready to stay consistent for 2 months.',
                                ],
                                [
                                    'name' => 'Advanced plan',
                                    'initial_dosage' => "7.5 mg",
                                    'description' => 'Tirzepatide progressing from 7.5mg/mL → 10mg/mL
Ideal for patients ready to stay consistent for 2 months.',
                                ],
                                [
                                    'name' => 'High Dose plan 10 mg',
                                    'initial_dosage' => "10 mg",
                                    'description' => 'Ideal for patients ready to stay consistent for 2 months.',
                                ],
                                [
                                    'name' => 'Max plan 12.5 mg',
                                    'initial_dosage' => "12.5 mg",
                                    'description' => 'Ideal for patients ready to stay consistent for 2 months.',
                                ],
                                [
                                    'name' => 'Max plan 15 mg',
                                    'initial_dosage' => "15 mg",
                                    'description' => 'Ideal for patients ready to stay consistent for 2 months.',
                                ],
                            ],
                        ],

                        [
                            'name' => '12-Week Program',
                            'length_in_weeks' => 12,
                            'plans' => [
                                [
                                    'name' => 'Consistent 5mg',
                                    'initial_dosage' => "5 mg",
                                    'description' => 'Best for patients committed to long-term results.',
                                ],
                                [
                                    'name' => 'Consistent 7.5mg',
                                    'initial_dosage' => "7.5 mg",
                                    'description' => 'Best for patients committed to long-term results.',
                                ],
                                [
                                    'name' => 'Starter plan',
                                    'initial_dosage' => "2.5 mg",
                                    'description' => 'Tirzepatide progressing from 2.5mg/mL → 5mg/mL → 7.5mg/mL
Best for patients committed to long-term results.',
                                ],
                                [
                                    'name' => 'Moderate plan',
                                    'initial_dosage' => "5 mg",
                                    'description' => 'Tirzepatide progressing from 5mg/mL → 7.5mg/mL → 10mg/mL
Best for patients committed to long-term results.',
                                ],
                                [
                                    'name' => 'Advanced plan',
                                    'initial_dosage' => "7.5 mg",
                                    'description' => 'Tirzepatide progressing from 7.5mg/mL → 10mg/mL → 12.5mg/mL
Best for patients committed to long-term results.',
                                ],
                                [
                                    'name' => 'Max plan 10 mg',
                                    'initial_dosage' => "10 mg",
                                    'description' => 'Best for patients committed to long-term results.',
                                ],
                                [
                                    'name' => 'Max plan 12.5 mg',
                                    'initial_dosage' => "12.5 mg",
                                    'description' => 'Best for patients committed to long-term results.',
                                ],
                                [
                                    'name' => 'Max plan 15 mg',
                                    'initial_dosage' => "15 mg",
                                    'description' => 'Best for patients committed to long-term results.',
                                ],
                            ],
                        ],

                        [
                            'name' => '24-Week Program',
                            'length_in_weeks' => 24,
                            'plans' => [
                                [
                                    'name' => 'Compounded 7.5mg',
                                    'initial_dosage' => "7.5 mg",
                                    'description' => '',
                                ],
                                [
                                    'name' => 'Compounded 10mg',
                                    'initial_dosage' => "10 mg",
                                    'description' => '',
                                ],
                                [
                                    'name' => 'Compounded 12.5mg',
                                    'initial_dosage' => "12.5 mg",
                                    'description' => '',
                                ],
                                [
                                    'name' => 'Compounded 15mg',
                                    'initial_dosage' => "15 mg",
                                    'description' => '',
                                ],
                            ],
                        ],
                    ],
                ],
            ];

            $abortPartialSave = false;
            foreach ($dataToSeed as $item) {
                foreach ($item['programs'] as $program) {
                    $result = $this->createMedicationProgramsAndPlans(
                        medicationName: $item['medicationName'],
                        program: $program,
                    );
                    $abortPartialSave = $abortPartialSave === true || $result === Command::FAILURE;
                }
            }

            if ($abortPartialSave) {
                throw new Exception('One or more seeding operations failed.');
            }
        });
    }

    /**
     * @param  ProgramData  $program
     * @throws Exception
     */
    private function createMedicationProgramsAndPlans(string $medicationName, array $program): int
    {
        /** @var Medication $medication */
        $medication = Medication::firstOrCreate([
            'name' => $medicationName,
        ]);

        /** @var Program $newProgram */
        $newProgram = $medication->programs()->firstOrCreate([
            'name' => $program['name'],
            'length_in_weeks' => $program['length_in_weeks'],
        ]);

        $stripeProducts = $this->productService->searchProductByName("$medication->name - $program[name]");

        if ($stripeProducts->isEmpty()) {
            $this->command->error("No stripeProducts found for medication ($medication->name - $program[name])");
            return Command::FAILURE;
        } else {
            $stripeProduct = $stripeProducts->first();
        }

        $stripePlans = $this->productService->getPlansByProduct($stripeProduct->id);

        $plans = $program['plans'];
        foreach ($plans as $plan) {
            $stripePlan = $stripePlans->firstWhere('name', $plan['name']);
            if (!$stripePlan || !$stripePlan->active) {
                $this->command->error(
                    "No plan found in stripe for the stripeProduct $stripeProduct->name with plan name: $plan[name]",
                );

                return Command::FAILURE;
            }

            $existingPlan = $newProgram->plans()->where('stripe_id', $stripePlan->id)->first();
            if (!$existingPlan) {
                $newProgram->plans()->create([
                    'stripe_id' => $stripePlan->id,
                    ...$plan,
                ]);
                $this->command->info("Created plan: {$plan['name']} for program: {$program['name']}");
            } else {
                $existingPlan->update($plan);
                $this->command->info("Updated plan: {$plan['name']} for program: {$program['name']}");
            }
        }

        return Command::SUCCESS;
    }
}

<?php

declare(strict_types=1);

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Lightit\Fifty410\Patients\Domain\Models\Patient;

/**
 * @extends Factory<Patient>
 */
final class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition(): array
    {
        return [
          'ehr_id' => $this->faker->uuid(),
          'email' => $this->faker->freeEmail,
          'password' => Hash::make('password'),
        ];
    }
}

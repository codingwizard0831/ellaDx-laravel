<?php

declare(strict_types=1);

namespace Tests\DataTransferObjectFactories;

use Faker\Factory;
use Faker\Generator;

/**
 * @phpstan-type Attributes array<string, mixed>
 * @phpstan-type StateCallback callable(Attributes): Attributes
 *
 * @template T
 */
abstract class DTOFactory
{
    protected Generator $faker;

    /** @var array<int, StateCallback> */
    protected array $states = [];

    final public function __construct()
    {
        $this->faker = Factory::create();
    }

    /** @return static<T> */
    public static function new(): static
    {
        /** @var static<T> $instance */
        $instance = new static();

        return $instance;
    }

    /** @return Attributes */
    abstract public function definition(): array;

    /**
     * @param Attributes $attributes
     *
     * @return Attributes
     */
    public function raw(array $attributes = []): array
    {
        $definition = $this->definition();

        foreach ($this->states as $state) {
            $result = $state($definition);
            $definition = array_merge($definition, $result);
        }

        return [...$definition, ...$attributes];
    }

    /**
     * @param StateCallback $state
     *
     * @phpstan-return static
     */
    public function state(callable $state): self
    {
        $this->states[] = $state;

        return $this;
    }

    /**
     * @param Attributes $attributes
     *
     * @return T
     */
    abstract public function create(array $attributes = []): mixed;
}

<?php

namespace App\Services\Couriers;

use App\Contracts\CourierInterface;
use InvalidArgumentException;

class CourierManager
{
    private array $couriers = [];

    public function register(string $slug, string $serviceClass): void
    {
        if (!is_subclass_of($serviceClass, CourierInterface::class)) {
            throw new InvalidArgumentException(
                "Courier service [{$serviceClass}] must implement CourierInterface."
            );
        }

        $this->couriers[$slug] = $serviceClass;
    }

    public function get(string $slug): CourierInterface
    {
        if (!isset($this->couriers[$slug])) {
            throw new InvalidArgumentException(
                "Courier [{$slug}] is not registered."
            );
        }

        return app($this->couriers[$slug]);
    }

    public function all(): array
    {
        return array_keys($this->couriers);
    }

    
}

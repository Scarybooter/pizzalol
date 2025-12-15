<?php
declare(strict_types=1);

namespace PizzaKazan;
use PizzaProduct\Pizza;
use PizzaProduct\PizzaStore;

class KazanPizzaStore extends PizzaStore
{
    protected function createPizza(string $type): Pizza
    {
        return match ($type) {
            'tomato'    => new TomatoPizza(),
            default     => throw new \InvalidArgumentException("Неизвестный тип: $type"),
        };
    }
}
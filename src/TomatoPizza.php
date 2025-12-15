<?php
declare(strict_types=1);

namespace PizzaKazan;
use PizzaProduct\Pizza;

class TomatoPizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Томатная пицца';
        $this->sauce = 'Томатный соус';
        $this->toppings = ['Малосольные огурчики', 'Колбаса'];
    }
}
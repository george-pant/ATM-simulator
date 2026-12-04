<?php

declare(strict_types=1);

namespace App\Domain;

class BanknoteStack
{
    public function __construct(
        public int $denomination,
        public int $quantity,
    ) {
        if ( 0 >= $denomination || 0 > $quantity) {
            throw new \InvalidArgumentException();
        }
    }

    public function getTotal(): int
    {
        return $this->denomination * $this->quantity;
    }

    public function subtract(int $quantity): self
    {
        if (0 >= $quantity || $quantity > $this->quantity) {
            throw new \InvalidArgumentException();
        }

        $this->quantity-=$quantity;
        return $this;
    }
}
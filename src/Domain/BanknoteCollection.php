<?php

declare(strict_types=1);

namespace App\Domain;

final class BanknoteCollection
{
    /** @param BanknoteStack[] $banknoteStacks */
    public function __construct(
        private readonly array $banknoteStacks,
    ) {
        if (!array_is_list($banknoteStacks)) {
            throw new \InvalidArgumentException('Expected a list.');
        }

        $denominations = [];

        foreach ($banknoteStacks as $banknoteStack) {
            if (!$banknoteStack instanceof BanknoteStack) {
                throw new \TypeError('BanknoteCollection entries must be BanknoteStack objects.');
            }

            $denomination = $banknoteStack->denomination;

            if (isset($denominations[$denomination])) {
                throw new \InvalidArgumentException("Duplicate banknote denomination: $denomination.");
            }

            $denominations[$denomination] = true;
        }
    }

    public function getTotal(): int
    {
        $total = 0;

        foreach ($this->banknoteStacks as $banknoteStack) {
            $total += $banknoteStack->getTotal();
        }

        return $total;
    }

    /** @return list<BanknoteStack> */
    public function getBanknoteStacks(): array
    {
        return $this->banknoteStacks;
    }

    public function getStackByDenomination($denomination): BanknoteStack | null
    {
        return array_find($this->getBanknoteStacks(), fn($stack) => $stack->denomination === $denomination);
    }

    public function subtract(self $other): void
    {
        $deductions = [];

        foreach ($other->getBanknoteStacks() as $otherStack) {
            $quantity = $otherStack->quantity;

            if ($quantity <= 0) {
                throw new \InvalidArgumentException('Deduction quantity must be positive.');
            }

            $ownStack = $this->getStackByDenomination($otherStack->denomination);

            if ($ownStack === null || $quantity > $ownStack->quantity) {
                throw new \UnderflowException('Not enough notes of the requested denomination.');
            }

            $deductions[] = [$ownStack, $quantity];
        }

        foreach ($deductions as [$stack, $quantity]) {
            $stack->subtract($quantity);
        }
    }
}

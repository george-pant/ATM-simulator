<?php

declare(strict_types=1);

namespace App\Application\Dispensing;

use App\Application\Contract\DispenseStrategy;
use App\Domain\BanknoteCollection;
use App\Domain\BanknoteStack;

final class FixedDenominationStrategy implements DispenseStrategy
{
    public function calculate(BanknoteCollection $available, int $amount): BanknoteCollection
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Withdrawal amount must be positive.');
        }

        if ($amount % 10 !== 0 || $amount === 10 || $amount === 30) {
            throw new \UnderflowException('This ATM only dispenses $50 and $20 notes.');
        }

        $fiftiesAvailable = $available->getStackByDenomination(50)?->quantity ?? 0;
        $twentiesAvailable = $available->getStackByDenomination(20)?->quantity ?? 0;
        $fifties = min(intdiv($amount, 50), $fiftiesAvailable );

            for ($i = 0; $i < 2 && $fifties >=0;$i++, $fifties--) {
                $remaining = $amount - ($fifties * 50);
                $twenties = intdiv($remaining, 20);
                if ($remaining % 20 === 0 && $twentiesAvailable >= $twenties) {
                    $selected = [];

                    if ($fifties > 0) {
                        $selected[] = new BanknoteStack(50, $fifties);
                    }

                    if ($twenties > 0) {
                        $selected[] = new BanknoteStack(20, $twenties);
                    }

                    return new BanknoteCollection($selected);
                }
            }

         throw new \UnderflowException('The available banknotes cannot make the requested amount.');
    }
}

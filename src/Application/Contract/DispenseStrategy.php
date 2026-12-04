<?php

declare(strict_types=1);

namespace App\Application\Contract;

use App\Domain\BanknoteCollection;

interface DispenseStrategy
{
    /**
     * @throws \InvalidArgumentException If the amount is invalid for this strategy.
     * @throws \UnderflowException If the available notes cannot make the requested amount.
     */

    public function calculate(BanknoteCollection $available, int $amount): BanknoteCollection;
}

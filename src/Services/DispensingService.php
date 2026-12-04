<?php

declare(strict_types=1);

namespace App\Services;

use App\Application\Contract\DispenseStrategy;
use App\Domain\BanknoteCollection;

final readonly class DispensingService
{
    public function __construct(
        private DispenseStrategy $strategy,
    ) {
    }

    public function dispense(
        BanknoteCollection $available,
        int $amount,
    ): BanknoteCollection {
        $banknotesToDispense = $this->strategy->calculate($available, $amount);
        $available->subtract($banknotesToDispense);

        return $banknotesToDispense;
    }
}

<?php

declare(strict_types=1);

use App\Application\Dispensing\FixedDenominationStrategy;
use App\Domain\BanknoteCollection;
use App\Domain\BanknoteStack;
use App\Services\DispensingService;

require dirname(__DIR__) . '/vendor/autoload.php';

$configPath = dirname(__DIR__) . '/config/init.json';

try {
    $available = loadInitialStock($configPath);
} catch (JsonException | InvalidArgumentException | RuntimeException $exception) {
    fwrite(STDERR, "Invalid ATM config ($configPath): {$exception->getMessage()}\n");
    exit(1);
}

$service = new DispensingService(new FixedDenominationStrategy());

echo "ATM initialized. Enter a withdrawal amount or 'exit'.\n";

while (true) {
    $notesBreakdown = fn($bankNotesCollection): string => implode(" - ",array_map(
        fn (BanknoteStack $stack): string => sprintf(
            '$%d × %d',
            $stack->denomination,
            $stack->quantity,
        ),
        $bankNotesCollection->getBanknoteStacks(),
    ));

    printf("\nAvailable balance: $%d (%s)\n", $available->getTotal(), $notesBreakdown($available)?: 'no notes');
    echo 'Withdrawal amount: ';

    $line = fgets(STDIN);
    if ($line === false) {
        break;
    }

    $input = trim($line);
    if (strtolower($input) === 'exit') {
        break;
    }

    $amount = filter_var($input, FILTER_VALIDATE_INT);
    if ($amount === false || $amount <= 0) {
        echo "Please enter a positive whole number.\n";
        continue;
    }

    try {
        $dispensed = $service->dispense($available, $amount);
        echo "Dispensed: \${$dispensed->getTotal()}\n". $notesBreakdown($dispensed) ."\n";
    } catch (\InvalidArgumentException | \UnderflowException $exception) {
        echo "Withdrawal rejected: {$exception->getMessage()}\n";
    }
}

echo "\nSession ended.\n";

function loadInitialStock(string $configPath): BanknoteCollection
{
    $json = @file_get_contents($configPath);
    if ($json === false) {
        throw new RuntimeException('Could not read the file.');
    }

    $config = json_decode($json, flags: JSON_THROW_ON_ERROR);
    $allowed = $config->allowedBanknotes ?? null;
    $entries = $config->initialStacks ?? null;

    if (!is_array($allowed) || $allowed === [] || !is_array($entries)) {
        throw new InvalidArgumentException('Expected allowedBanknotes and initialStacks arrays.');
    }

    $stacks = [];
    foreach ($entries as $entry) {
        $denomination = $entry->denomination ?? null;
        $quantity = $entry->quantity ?? null;

        if (!is_int($denomination) || !in_array($denomination, $allowed, true) || !is_int($quantity) || $quantity < 0) {
            throw new InvalidArgumentException('Each initial stack needs an allowed denomination and a nonnegative integer quantity.');
        }

        $stacks[] = new BanknoteStack($denomination, $quantity);
    }

    return new BanknoteCollection($stacks);
}

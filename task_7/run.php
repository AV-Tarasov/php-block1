<?php

declare(strict_types=1);

$n = 2000000;

function arraySource(int $n): array
{
    $result = [];

    for ($i = 1; $i <= $n; $i++) {
        $result[] = $i;
    }

    return $result;
}

function generatorSource(int $n): Generator
{
    for ($i = 1; $i <= $n; $i++) {
        yield $i;
    }
}


function runTest(string $name, callable $source, int $n): void
{
    $startMemory = memory_get_peak_usage(true);
    $startTime = microtime(true);

    $sum = 0;

    foreach ($source($n) as $value) {
        $sum += $value;
    }

    $endTime = microtime(true);
    $endMemory = memory_get_peak_usage(true);

    echo $name . "\n";
    echo "Сумма: " . $sum . "\n";
    echo "Память: " . ($endMemory - $startMemory) . "\n";
    echo "Время: " . round($endTime - $startTime, 4) . "\n";
}

runTest("array", 'arraySource', $n);
runTest("generator", 'generatorSource', $n);
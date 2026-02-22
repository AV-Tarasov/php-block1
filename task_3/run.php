<?php

declare(strict_types=1);


$bigArray = range(1, 200000);

function passByValue(array $a): int
{
    return count($a);
}

function passByValueAndModify(array $a): int
{
    $a[0] = 999;
    return count($a);
}
function passByReference(array &$a): int
{
    $a[0] = 999;
    return count($a);
}

function benchmark(string $name, callable $fn, array $data): void
{
    $memBefore = memory_get_usage(false);
    $start = microtime(true);

    $fn($data);

    $time = microtime(true) - $start;
    $memAfter = memory_get_usage(false);

    echo str_pad($name, 25);
    echo str_pad((string)$memBefore, 15);
    echo str_pad((string)$memAfter, 15);
    echo number_format($time, 5) . "\n";
}

echo str_pad("Кейс", 25);
echo str_pad("Память до", 15);
echo str_pad("Память после", 15);
echo "Время\n";
echo str_repeat("-", 60) . "\n";



benchmark("passByValue", 'passByValue', $bigArray);
benchmark("passByValueAndModify", 'passByValueAndModify', $bigArray);
benchmark("passByReference", 'passByReference', $bigArray);
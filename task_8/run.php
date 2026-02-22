<?php

declare(strict_types=1);

function add(int $a, int $b): int
{
    return $a + $b;
}

try {
    add("10", 5);
} catch (Throwable $e) {

    echo get_class($e) . "\n";
    echo $e->getMessage() . "\n\n";
}


try {
    throw new RuntimeException("Error");
} catch (Throwable $e) {

    echo get_class($e) . "\n";
    echo $e->getMessage() . "\n\n";
}


try {
    nonExistingFunction();
} catch (Throwable $e) {
    echo get_class($e) . "\n";
    echo $e->getMessage() . "\n\n";
}
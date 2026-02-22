<?php

function sum(int $a, int $b): int {
    return $a + $b;
}

echo sum("1", "2") ."\n";
echo sum(1.2, 2.8) ."\n";
echo sum(null, 1) ."\n";
<?php

$x = 10;

$a = function () use ($x) {
    return $x;
};

$x = 20;

echo $a() . "\n";



$x = 10;

$b = function () use (&$x) {
    return $x;
};

$x = 20;

echo $b() . "\n";
<?php

class Node
{
    public ?Node $ref = null;
}

$mode = 'no-gc';

foreach ($argv as $arg) {
    if ($arg === '--mode=with-gc') {
        $mode = 'with-gc';
    }
}

echo "$mode\n";

$iterations = 50000;
$step = 1000;

for ($i = 1; $i <= $iterations; $i++) {

    $a = new Node();
    $b = new Node();

    $a->ref = $b;
    $b->ref = $a;

    if ($i % $step === 0) {
        echo "$i: " . memory_get_usage() . "\n";

        if ($mode === 'with-gc') {
            gc_collect_cycles();
        }
    }
}

//php run.php --mode=no-gc
//php run.php --mode=with-gc
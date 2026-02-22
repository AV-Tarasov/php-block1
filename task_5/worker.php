<?php

function work()
{
    static $counter = 0;

    $counter++;
    echo "Counter: $counter\n";
}

for ($i = 0; $i < 30; $i++) {
    work();
    usleep(200000);
}
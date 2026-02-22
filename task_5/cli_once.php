<?php

function work()
{
    static $counter = 0;

    $counter++;
    echo "Counter: $counter\n";
}

work();
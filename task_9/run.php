<?php

declare(strict_types=1);

class RangeCollection implements Iterator, Countable
{
    private int $start;
    private int $end;
    private int $current;

    public function __construct(int $start, int $end)
    {
        $this->start = $start;
        $this->end = $end;
        $this->current = $start;
    }

    // Countable
    public function count(): int
    {
        return $this->end - $this->start + 1;
    }


    public function current(): mixed
    {
        return $this->current;
    }

    public function key(): mixed
    {
        return $this->current;
    }

    public function next(): void
    {
        $this->current++;
    }

    public function rewind(): void
    {
        $this->current = $this->start;
    }

    public function valid(): bool
    {
        return $this->current <= $this->end;
    }
}

$range = new RangeCollection(2, 8);

foreach ($range as $n) {
    echo $n . "\n";
}

echo "count: " . count($range);
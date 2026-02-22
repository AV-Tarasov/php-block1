<?php

declare(strict_types=1);

function normalizeId(int|string $id): string
{
    if (is_int($id)) {
        return (string)$id;
    }
    return trim($id);
}

function countAndIterate(Countable&Iterator $obj): int
{
    $count = 0;
    foreach ($obj as $item) {
        $count++;
    }
    return $count;
}

class OnlyCountable implements Countable
{
    private array $items;

    public function __construct(array $items)
    {
        $this->items = $items;
    }

    public function count(): int
    {
        return count($this->items);
    }
}

class FullCollection implements Countable, Iterator
{
    private array $items;
    private int $i = 0;
    public function __construct(array $items)
    {
        $this->items = $items;
    }
    public function count(): int
    {
        return count($this->items);
    }
    public function current(): mixed
    {
        return $this->items[$this->i];
    }
    public function key(): mixed
    {
        return $this->i;
    }
    public function next(): void
    {
        $this->i++;
    }
    public function rewind(): void
    {
        $this->i = 0;
    }
    public function valid(): bool
    {
        return $this->i < count($this->items);
    }
}

echo normalizeId(123) . "\n";
echo normalizeId("  abc  ") . "\n";

$onlyCountable = new OnlyCountable([1, 2, 3]);

try {
    echo countAndIterate($onlyCountable) . "\n";
} catch (TypeError $e) {
    echo "Ошибка: " . $e->getMessage() . "\n";
}

$full = new FullCollection([1, 2, 3, 4, 5]);
echo countAndIterate($full) . "\n";
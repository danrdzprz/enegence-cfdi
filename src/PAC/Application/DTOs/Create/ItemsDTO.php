<?php

namespace Src\PAC\Domain\Entities;

use Src\PAC\Domain\Entities\Item;

final class Items implements \ArrayAccess, \IteratorAggregate, \Countable
{
    private array $items = [];

    public function __construct(array $items = [])
    {
        foreach ($items as $item) {
            $this->items[] = Item::create($item);
        }
    }

    public static function create(array $data): static
    {
        $items = [];
        foreach ($data as $itemData) {
            $items[] = Item::create($itemData);
        }
        return new self($items);
    }

    public function toArray(): array
    {
        $array = [];
        foreach ($this->items as $item) {
            $array[] = $item->toArray();
        }
        return $array;
    }

    public function offsetExists($offset): bool
    {
        return isset($this->items[$offset]);
    }

    public function offsetGet($offset): ?Item
    {
        return $this->items[$offset] ?? null;
    }

    public function offsetSet($offset, $value): void
    {
        if ($offset === null) {
            $this->items[] = Item::create($value);
        } else {
            $this->items[$offset] = Item::create($value);
        }
    }

    public function offsetUnset($offset): void
    {
        unset($this->items[$offset]);
    }

    public function getIterator(): \Traversable
    {
        return new \ArrayIterator($this->items);
    }

    public function count(): int
    {
        return count($this->items);
    }
}

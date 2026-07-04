<?php

namespace App\Libraries;

/**
 * TransactionQueue
 *
 * Simple FIFO queue ADT. Elements are only ever added at the rear
 * (enqueue) and removed from the front (dequeue), which guarantees
 * transactions are processed in the order they arrived.
 *
 * enqueue() : O(1)
 * dequeue() : O(1) amortized (array_shift is O(n) in raw PHP arrays;
 *             for a production system back this with a doubly linked
 *             list or an offset pointer to keep it strictly O(1))
 * peek()    : O(1)
 * drainAll(): O(n)
 */
class TransactionQueue
{
    /** @var array<int, array> */
    protected array $items = [];

    public function enqueue(array $transaction): void
    {
        $this->items[] = $transaction;
    }

    public function dequeue(): ?array
    {
        if (empty($this->items)) {
            return null;
        }

        return array_shift($this->items);
    }

    public function peek(): ?array
    {
        return $this->items[0] ?? null;
    }

    public function isEmpty(): bool
    {
        return empty($this->items);
    }

    public function count(): int
    {
        return count($this->items);
    }

    /**
     * Empty the whole queue and return everything that was in it,
     * in FIFO order. Used right before committing a new block.
     */
    public function drainAll(): array
    {
        $all = array_values($this->items);
        $this->items = [];

        return $all;
    }

    public function toArray(): array
    {
        return array_values($this->items);
    }
}

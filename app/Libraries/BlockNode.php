<?php

namespace App\Libraries;

/**
 * BlockNode
 *
 * A single node of the TeaBlockchain singly linked list. Each block
 * stores the batch of transactions committed together, the Merkle Root
 * summarizing them, a pointer (hash) to the previous block, and its
 * own identity hash. `next` links to the following block, or null
 * if this is the tail.
 */
class BlockNode
{
    public int $index;
    public string $timestamp;
    public array $transactions;
    public string $merkleRoot;
    public string $prevHash;
    public string $hash;
    public ?BlockNode $next = null;

    public function __construct(
        int $index,
        string $timestamp,
        array $transactions,
        string $merkleRoot,
        string $prevHash
    ) {
        $this->index = $index;
        $this->timestamp = $timestamp;
        $this->transactions = $transactions;
        $this->merkleRoot = $merkleRoot;
        $this->prevHash = $prevHash;
        $this->hash = self::computeHash($index, $timestamp, $merkleRoot, $prevHash);
    }

    public static function computeHash(int $index, string $timestamp, string $merkleRoot, string $prevHash): string
    {
        return hash('sha256', $index . $timestamp . $merkleRoot . $prevHash);
    }
}

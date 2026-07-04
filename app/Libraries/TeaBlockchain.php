<?php

namespace App\Libraries;

/**
 * TeaBlockchain
 *
 * Singly linked list of BlockNode objects. head -> ... -> tail.
 * Every new block is linked to the previous one via prevHash, which
 * is what makes the chain tamper-evident: change any transaction
 * inside a committed block and its recomputed Merkle Root no longer
 * matches the one stored at commit time.
 */
class TeaBlockchain
{
    public ?BlockNode $head = null;
    public ?BlockNode $tail = null;
    protected int $length = 0;

    public function __construct()
    {
        $this->createGenesisBlock();
    }

    protected function createGenesisBlock(): void
    {
        // Use the same buildRoot() an empty block would produce, so
        // validateChain() recomputes an identical root for block #0.
        $merkleRoot = MerkleTree::buildRoot([]);
        $genesis = new BlockNode(0, date('c'), [], $merkleRoot, str_repeat('0', 8));

        $this->head = $genesis;
        $this->tail = $genesis;
        $this->length = 1;
    }

    /**
     * addBlock() — O(n log n), dominated by MerkleTree::buildRoot()
     */
    public function addBlock(array $transactions): BlockNode
    {
        $merkleRoot = MerkleTree::buildRoot($transactions);
        $index = $this->length;
        $timestamp = date('c');
        $prevHash = $this->tail->hash;

        $block = new BlockNode($index, $timestamp, $transactions, $merkleRoot, $prevHash);

        $this->tail->next = $block;
        $this->tail = $block;
        $this->length++;

        return $block;
    }

    public function count(): int
    {
        return $this->length;
    }

    /** @return BlockNode[] */
    public function toArray(): array
    {
        $blocks = [];
        $node = $this->head;

        while ($node !== null) {
            $blocks[] = $node;
            $node = $node->next;
        }

        return $blocks;
    }

    /**
     * getBlockByIndex() — O(n), linear traversal from head
     */
    public function getBlockByIndex(int $index): ?BlockNode
    {
        $node = $this->head;

        while ($node !== null) {
            if ($node->index === $index) {
                return $node;
            }
            $node = $node->next;
        }

        return null;
    }

    /**
     * validateChain() — O(n)
     *
     * Walks the whole chain once. For each block it:
     *  1. Recomputes the Merkle Root from the block's current transaction
     *     data and compares it against the root stored at commit time
     *     (detects manipulation of transaction data).
     *  2. Compares the block's stored prevHash against the previous
     *     block's stored hash (detects a broken link).
     * Once a block fails, every block after it is also reported as
     * unreliable, since the chain of trust is broken from that point on.
     *
     * @return array<int, array{index:int, dataOk:bool, linkOk:bool, ok:bool}>
     */
    public function validateChain(): array
    {
        $results = [];
        $node = $this->head;
        $prevNode = null;
        $brokenSoFar = false;

        while ($node !== null) {
            $recomputedRoot = MerkleTree::buildRoot($node->transactions);
            $dataOk = hash_equals($recomputedRoot, $node->merkleRoot);
            $linkOk = $prevNode === null ? true : hash_equals($node->prevHash, $prevNode->hash);
            $ok = $dataOk && $linkOk && !$brokenSoFar;

            if (!$ok) {
                $brokenSoFar = true;
            }

            $results[] = [
                'index'  => $node->index,
                'dataOk' => $dataOk,
                'linkOk' => $linkOk,
                'ok'     => $ok,
            ];

            $prevNode = $node;
            $node = $node->next;
        }

        return $results;
    }

    /**
     * searchByProduk() — O(n x m), n blocks, m transactions per block
     */
    public function searchByProduk(string $kodeProduk): array
    {
        $jejak = [];
        $node = $this->head;

        while ($node !== null) {
            foreach ($node->transactions as $index => $tx) {
                if (($tx['data']['kodeProduk'] ?? null) === $kodeProduk) {
                    $jejak[] = [
                        'block'     => $node->index,
                        'txIndex'   => $index,
                        'timestamp' => $node->timestamp,
                        'role'      => $tx['role'],
                        'data'      => $tx['data'],
                    ];
                }
            }
            $node = $node->next;
        }

        return $jejak;
    }

    /** All distinct kodeProduk values seen anywhere in the committed chain */
    public function knownCodes(): array
    {
        $codes = [];
        $node = $this->head;

        while ($node !== null) {
            foreach ($node->transactions as $tx) {
                if (! empty($tx['data']['kodeProduk'])) {
                    $codes[$tx['data']['kodeProduk']] = true;
                }
            }
            $node = $node->next;
        }

        return array_keys($codes);
    }
}

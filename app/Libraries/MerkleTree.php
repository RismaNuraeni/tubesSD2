<?php

namespace App\Libraries;

/**
 * MerkleTree
 *
 * Binary tree ADT used to summarize a set of transactions into a single
 * Merkle Root. Every leaf is the SHA-256 hash of one transaction; every
 * internal node is the SHA-256 hash of the concatenation of its two
 * children. Used by TeaBlockchain::addBlock() and validateChain().
 *
 * build():  O(n log n) — n leaves, log n levels, each level touches every node once.
 * verify(): O(log n)   — not implemented here since the UI recomputes the whole
 *                        root for simplicity, but a single-path verify only
 *                        needs the sibling hashes along the branch to the root.
 */
class MerkleTree
{
    /**
     * @param array $transactions Array of transaction arrays (role, data, enqueuedAt)
     */
    public static function buildRoot(array $transactions): string
    {
        if (empty($transactions)) {
            return hash('sha256', 'EMPTY_BLOCK');
        }

        // Leaves: hash of each transaction
        $level = array_map(
            static fn ($tx) => hash('sha256', json_encode($tx)),
            $transactions
        );

        // Reduce level by level until a single root hash remains
        while (count($level) > 1) {
            $next = [];
            $count = count($level);

            for ($i = 0; $i < $count; $i += 2) {
                $left  = $level[$i];
                $right = $level[$i + 1] ?? $level[$i]; // duplicate last node if odd count
                $next[] = hash('sha256', $left . $right);
            }

            $level = $next;
        }

        return $level[0];
    }
}

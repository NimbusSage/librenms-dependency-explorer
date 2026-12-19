<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Graph;

/**
 * For every device, how many other devices become unreachable if it fails.
 *
 * Works on the SCC condensation so cycles count once. Descendant sets are
 * packed bitsets: a 5,000 node chain stays a few megabytes.
 */
final class BlastRadius
{
    /** @var array<int, int> */
    private const BYTE_BITS = [
        0, 1, 1, 2, 1, 2, 2, 3, 1, 2, 2, 3, 2, 3, 3, 4,
        1, 2, 2, 3, 2, 3, 3, 4, 2, 3, 3, 4, 3, 4, 4, 5,
        1, 2, 2, 3, 2, 3, 3, 4, 2, 3, 3, 4, 3, 4, 4, 5,
        2, 3, 3, 4, 3, 4, 4, 5, 3, 4, 4, 5, 4, 5, 5, 6,
        1, 2, 2, 3, 2, 3, 3, 4, 2, 3, 3, 4, 3, 4, 4, 5,
        2, 3, 3, 4, 3, 4, 4, 5, 3, 4, 4, 5, 4, 5, 5, 6,
        2, 3, 3, 4, 3, 4, 4, 5, 3, 4, 4, 5, 4, 5, 5, 6,
        3, 4, 4, 5, 4, 5, 5, 6, 4, 5, 5, 6, 5, 6, 6, 7,
        1, 2, 2, 3, 2, 3, 3, 4, 2, 3, 3, 4, 3, 4, 4, 5,
        2, 3, 3, 4, 3, 4, 4, 5, 3, 4, 4, 5, 4, 5, 5, 6,
        2, 3, 3, 4, 3, 4, 4, 5, 3, 4, 4, 5, 4, 5, 5, 6,
        3, 4, 4, 5, 4, 5, 5, 6, 4, 5, 5, 6, 5, 6, 6, 7,
        2, 3, 3, 4, 3, 4, 4, 5, 3, 4, 4, 5, 4, 5, 5, 6,
        3, 4, 4, 5, 4, 5, 5, 6, 4, 5, 5, 6, 5, 6, 6, 7,
        3, 4, 4, 5, 4, 5, 5, 6, 4, 5, 5, 6, 5, 6, 6, 7,
        4, 5, 5, 6, 5, 6, 6, 7, 5, 6, 6, 7, 6, 7, 7, 8,
    ];

    /**
     * @param  array{compOf: array<int, int>, members: array<int, list<int>>, dag: array<int, list<int>>}  $condensation
     * @return array<int, int> node id => number of other reachable devices
     */
    public function compute(DependencyGraph $graph, array $condensation): array
    {
        $members = $condensation['members'];
        $dag = $condensation['dag'];
        $bytes = intdiv(count($members) + 7, 8);
        $reach = [];

        foreach (array_reverse($this->topologicalOrder($members, $dag)) as $component) {
            $bits = str_repeat("\0", $bytes);

            foreach ($dag[$component] ?? [] as $child) {
                $bits |= $this->withBit($reach[$child], $child);
            }

            $reach[$component] = $bits;
        }

        $result = [];

        foreach ($graph->nodes as $id => $node) {
            $component = $condensation['compOf'][$id];
            $result[$id] = $this->popcount($reach[$component]) + count($members[$component]) - 1;
        }

        return $result;
    }

    /**
     * @param  array<int, list<int>>  $members
     * @param  array<int, list<int>>  $dag
     * @return list<int>
     */
    private function topologicalOrder(array $members, array $dag): array
    {
        $indegree = array_fill_keys(array_keys($members), 0);

        foreach ($dag as $targets) {
            foreach ($targets as $target) {
                $indegree[$target]++;
            }
        }

        $queue = [];

        foreach ($indegree as $component => $degree) {
            if ($degree === 0) {
                $queue[] = $component;
            }
        }

        $order = [];

        while ($queue !== []) {
            $component = array_shift($queue);
            $order[] = $component;

            foreach ($dag[$component] ?? [] as $target) {
                if (--$indegree[$target] === 0) {
                    $queue[] = $target;
                }
            }
        }

        return $order;
    }

    private function withBit(string $bits, int $id): string
    {
        $byte = intdiv($id, 8);

        if ($byte >= strlen($bits)) {
            return $bits;
        }

        $bits[$byte] = chr(ord($bits[$byte]) | (1 << ($id % 8)));

        return $bits;
    }

    private function popcount(string $bits): int
    {
        $count = 0;

        for ($i = 0, $length = strlen($bits); $i < $length; $i++) {
            $count += self::BYTE_BITS[ord($bits[$i])];
        }

        return $count;
    }
}

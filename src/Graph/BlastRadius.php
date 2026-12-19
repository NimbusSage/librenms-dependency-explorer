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
            $result[$id] = $this->memberCount($reach[$component], $members) + count($members[$component]) - 1;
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
        $head = 0;

        while ($head < count($queue)) {
            $component = $queue[$head++];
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

    /**
     * @param  array<int, list<int>>  $members
     */
    private function memberCount(string $bits, array $members): int
    {
        $count = 0;

        for ($byte = 0, $length = strlen($bits); $byte < $length; $byte++) {
            $value = ord($bits[$byte]);

            if ($value === 0) {
                continue;
            }

            for ($bit = 0; $bit < 8; $bit++) {
                if ($value & (1 << $bit)) {
                    $count += count($members[($byte * 8) + $bit] ?? []);
                }
            }
        }

        return $count;
    }
}

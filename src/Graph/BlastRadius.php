<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Graph;

/**
 * For every device, how many other devices become unreachable if it fails.
 *
 * Works on the SCC condensation so cycles count once. Descendant sets are
 * packed bitsets with one bit per linked component. Components without links
 * get no bitset, because a large install has mostly standalone devices.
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
        $linked = $this->linkedComponents($dag);
        $position = array_flip($linked);
        $sizes = array_map(fn (int $component): int => count($members[$component]), $linked);
        $bytes = intdiv(count($linked) + 7, 8);
        $reach = [];

        foreach (array_reverse($this->topologicalOrder($linked, $dag)) as $component) {
            $bits = str_repeat("\0", $bytes);

            foreach ($dag[$component] ?? [] as $child) {
                $bits |= $this->withBit($reach[$child], $position[$child]);
            }

            $reach[$component] = $bits;
        }

        $downstream = array_map(fn (string $bits): int => $this->memberCount($bits, $sizes), $reach);
        $result = [];

        foreach ($graph->nodes as $id => $node) {
            $component = $condensation['compOf'][$id];
            $result[$id] = ($downstream[$component] ?? 0) + count($members[$component]) - 1;
        }

        return $result;
    }

    /**
     * @param  array<int, list<int>>  $dag
     * @return list<int> components with at least one edge to another component
     */
    private function linkedComponents(array $dag): array
    {
        $linked = [];

        foreach ($dag as $from => $targets) {
            $linked[$from] = true;

            foreach ($targets as $target) {
                $linked[$target] = true;
            }
        }

        return array_keys($linked);
    }

    /**
     * @param  list<int>  $components
     * @param  array<int, list<int>>  $dag
     * @return list<int>
     */
    private function topologicalOrder(array $components, array $dag): array
    {
        $indegree = array_fill_keys($components, 0);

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

    private function withBit(string $bits, int $position): string
    {
        $byte = intdiv($position, 8);

        if ($byte >= strlen($bits)) {
            return $bits;
        }

        $bits[$byte] = chr(ord($bits[$byte]) | (1 << ($position % 8)));

        return $bits;
    }

    /**
     * @param  list<int>  $sizes  devices per component, by bit position
     */
    private function memberCount(string $bits, array $sizes): int
    {
        $count = 0;

        for ($byte = 0, $length = strlen($bits); $byte < $length; $byte++) {
            $value = ord($bits[$byte]);

            if ($value === 0) {
                continue;
            }

            for ($bit = 0; $bit < 8; $bit++) {
                if ($value & (1 << $bit)) {
                    $count += $sizes[($byte * 8) + $bit];
                }
            }
        }

        return $count;
    }
}

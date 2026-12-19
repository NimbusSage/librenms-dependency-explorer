<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Graph;

final class CycleDetector
{
    /**
     * Strongly connected components that are cycles: more than one node, or a
     * single node with a self loop.
     *
     * @return list<list<int>>
     */
    public function cycles(DependencyGraph $graph): array
    {
        return array_values(array_filter(
            $this->stronglyConnectedComponents($graph),
            fn (array $component): bool => count($component) > 1
                || in_array($component[0], $graph->childrenOf($component[0]), true),
        ));
    }

    /**
     * Kosaraju's algorithm, iterative so a deep graph cannot blow the stack.
     * Components are sorted internally and returned largest first.
     *
     * @return list<list<int>>
     */
    public function stronglyConnectedComponents(DependencyGraph $graph): array
    {
        $visited = [];
        $order = [];

        foreach (array_keys($graph->nodes) as $start) {
            if (isset($visited[$start])) {
                continue;
            }

            $visited[$start] = true;
            $stack = [[$start, 0]];

            while ($stack !== []) {
                $top = count($stack) - 1;
                [$node, $index] = $stack[$top];
                $children = $graph->childrenOf($node);

                if ($index < count($children)) {
                    $stack[$top][1]++;
                    $child = $children[$index];

                    if (! isset($visited[$child])) {
                        $visited[$child] = true;
                        $stack[] = [$child, 0];
                    }

                    continue;
                }

                $order[] = $node;
                array_pop($stack);
            }
        }

        $assigned = [];
        $components = [];

        foreach (array_reverse($order) as $start) {
            if (isset($assigned[$start])) {
                continue;
            }

            $component = [];
            $stack = [$start];
            $assigned[$start] = true;

            while ($stack !== []) {
                $node = array_pop($stack);
                $component[] = $node;

                foreach ($graph->parentsOf($node) as $parent) {
                    if (! isset($assigned[$parent])) {
                        $assigned[$parent] = true;
                        $stack[] = $parent;
                    }
                }
            }

            sort($component);
            $components[] = $component;
        }

        usort($components, fn (array $a, array $b): int => count($b) <=> count($a) ?: $a[0] <=> $b[0]);

        return $components;
    }
}

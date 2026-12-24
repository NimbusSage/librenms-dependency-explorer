<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Graph;

final class MetricsCalculator
{
    /**
     * @param  array{compOf: array<int, int>, members: array<int, list<int>>, dag: array<int, list<int>>}|null  $condensed
     */
    public function calculate(DependencyGraph $graph, ?array $condensed = null): GraphMetrics
    {
        $components = $this->components($graph);
        $componentOf = [];

        foreach ($components as $index => $ids) {
            foreach ($ids as $id) {
                $componentOf[$id] = $index + 1;
            }
        }

        $topParents = $this->topBy($graph->nodes, fn (GraphNode $node): int => count($graph->childrenOf($node->id)));
        $topChildren = $this->topBy($graph->nodes, fn (GraphNode $node): int => count($graph->parentsOf($node->id)));
        $cycles = new CycleDetector();
        $condensation = new Condensation();
        $condensed ??= $condensation->build($graph);

        $isolated = 0;
        foreach ($graph->nodes as $node) {
            if ($graph->childrenOf($node->id) === [] && $graph->parentsOf($node->id) === []) {
                $isolated++;
            }
        }

        return new GraphMetrics(
            count($graph->nodes),
            count($graph->edges),
            count($components),
            $isolated,
            count($cycles->cycles($graph)),
            $condensation->longestPath($condensed),
            $topParents,
            $topChildren,
            array_map(fn (array $ids): array => ['id' => $ids[0] ?? 0, 'size' => count($ids)], $components),
            $componentOf,
        );
    }

    /**
     * Undirected connected components, treated as if every edge were bidirectional.
     *
     * @return list<list<int>> sorted node ids of each component, largest component first
     */
    private function components(DependencyGraph $graph): array
    {
        $seen = [];
        $components = [];

        foreach (array_keys($graph->nodes) as $start) {
            if (isset($seen[$start])) {
                continue;
            }

            $component = [];
            $stack = [$start];

            while ($stack !== []) {
                $current = array_pop($stack);

                if (isset($seen[$current])) {
                    continue;
                }

                $seen[$current] = true;
                $component[] = $current;

                foreach ([...$graph->childrenOf($current), ...$graph->parentsOf($current)] as $neighbour) {
                    $stack[] = $neighbour;
                }
            }

            sort($component);
            $components[] = $component;
        }

        usort($components, fn (array $a, array $b): int => count($b) <=> count($a) ?: $a[0] <=> $b[0]);

        return $components;
    }

    /**
     * @param  array<int, GraphNode>  $nodes
     * @return list<array{id:int,label:string,count:int}>
     */
    private function topBy(array $nodes, callable $count, int $limit = 5): array
    {
        $rows = [];

        foreach ($nodes as $node) {
            $rows[] = ['id' => $node->id, 'label' => $node->label, 'count' => $count($node)];
        }

        usort($rows, fn (array $a, array $b): int => $b['count'] <=> $a['count'] ?: $a['id'] <=> $b['id']);

        return array_values(array_filter(array_slice($rows, 0, $limit), fn (array $row): bool => $row['count'] > 0));
    }
}

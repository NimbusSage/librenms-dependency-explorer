<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Graph;

final class Condensation
{
    /**
     * Collapse every strongly connected component into one DAG node.
     *
     * @return array{compOf: array<int, int>, members: array<int, list<int>>, dag: array<int, list<int>>}
     */
    public function build(DependencyGraph $graph): array
    {
        $components = (new CycleDetector())->stronglyConnectedComponents($graph);
        $compOf = [];
        $members = [];

        foreach ($components as $index => $component) {
            $members[$index] = $component;

            foreach ($component as $node) {
                $compOf[$node] = $index;
            }
        }

        $dag = [];

        foreach ($graph->edges as $edge) {
            $from = $compOf[$edge->parentId] ?? null;
            $to = $compOf[$edge->childId] ?? null;

            if ($from === null || $to === null || $from === $to) {
                continue;
            }

            $dag[$from][$to] = true;
        }

        foreach ($dag as $from => $targets) {
            $dag[$from] = array_map('intval', array_keys($targets));
            sort($dag[$from]);
        }

        return ['compOf' => $compOf, 'members' => $members, 'dag' => $dag];
    }

    /**
     * Longest chain of edges in the condensation DAG.
     *
     * @param  array{compOf: array<int, int>, members: array<int, list<int>>, dag: array<int, list<int>>}  $condensation
     */
    public function longestPath(array $condensation): int
    {
        $memo = [];

        $visit = function (int $component) use (&$visit, &$memo, $condensation): int {
            if (isset($memo[$component])) {
                return $memo[$component];
            }

            $best = 0;

            foreach ($condensation['dag'][$component] ?? [] as $next) {
                $best = max($best, 1 + $visit($next));
            }

            return $memo[$component] = $best;
        };

        $max = 0;

        foreach (array_keys($condensation['members']) as $component) {
            $max = max($max, $visit($component));
        }

        return $max;
    }
}

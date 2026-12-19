<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Graph;

final class DependencyGraph
{
    /** @var array<int, list<int>> */
    private array $children = [];

    /** @var array<int, list<int>> */
    private array $parents = [];

    /**
     * @param  array<int, GraphNode>  $nodes
     * @param  list<GraphEdge>  $edges
     */
    public function __construct(
        public readonly array $nodes,
        public readonly array $edges,
        public readonly int $danglingEdges = 0,
    ) {
        $children = [];
        $parents = [];

        foreach ($edges as $edge) {
            $children[$edge->parentId][$edge->childId] = true;
            $parents[$edge->childId][$edge->parentId] = true;
        }

        foreach ($children as $id => $set) {
            $this->children[$id] = array_map('intval', array_keys($set));
            sort($this->children[$id]);
        }

        foreach ($parents as $id => $set) {
            $this->parents[$id] = array_map('intval', array_keys($set));
            sort($this->parents[$id]);
        }
    }

    /**
     * @return list<int>
     */
    public function childrenOf(int $id): array
    {
        return $this->children[$id] ?? [];
    }

    /**
     * @return list<int>
     */
    public function parentsOf(int $id): array
    {
        return $this->parents[$id] ?? [];
    }

    public function hasPath(int $from, int $to): bool
    {
        $seen = [];
        $stack = [$from];

        while ($stack !== []) {
            $current = array_pop($stack);

            if ($current === $to) {
                return true;
            }

            if (isset($seen[$current])) {
                continue;
            }

            $seen[$current] = true;

            foreach ($this->childrenOf($current) as $child) {
                $stack[] = $child;
            }
        }

        return false;
    }
}

<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Graph;

final class GraphPayload
{
    public const JSON_OPTIONS = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

    /**
     * @param  array<int, int>  $blastRadius
     * @param  array{compOf: array<int, int>, members: array<int, list<int>>, dag: array<int, list<int>>}  $condensation
     * @return array<string, mixed>
     */
    public function toArray(DependencyGraph $graph, GraphMetrics $metrics, array $blastRadius, array $condensation, int $dangling): array
    {
        $components = $condensation['compOf'];
        $nodes = [];

        foreach ($graph->nodes as $node) {
            $nodes[] = [
                'id' => $node->id,
                'label' => $node->label,
                'sysName' => $node->sysName,
                'up' => $node->up,
                'ignored' => $node->ignored,
                'group' => $node->pollerGroup,
                'location' => $node->location,
                'in' => count($graph->parentsOf($node->id)),
                'out' => count($graph->childrenOf($node->id)),
                'component' => $components[$node->id] ?? 0,
                'blast' => $blastRadius[$node->id] ?? 0,
            ];
        }

        return [
            'nodes' => $nodes,
            'edges' => array_map(fn (GraphEdge $edge): array => [$edge->parentId, $edge->childId], $graph->edges),
            'metrics' => [
                'nodeCount' => $metrics->nodeCount,
                'edgeCount' => $metrics->edgeCount,
                'componentCount' => $metrics->componentCount,
                'isolatedCount' => $metrics->isolatedCount,
                'cycleComponentCount' => $metrics->cycleComponentCount,
                'maxDepth' => $metrics->maxDepth,
                'topParents' => $metrics->topParents,
                'topChildren' => $metrics->topChildren,
                'components' => $metrics->components,
            ],
            'dangling' => $dangling,
            'generatedAt' => date(DATE_ATOM),
        ];
    }
}

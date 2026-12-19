<?php

use NimbusSage\LibrenmsDependencyExplorer\Graph\DependencyGraph;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphEdge;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphNode;
use NimbusSage\LibrenmsDependencyExplorer\Graph\MetricsCalculator;

function node(int $id): GraphNode
{
    return new GraphNode($id, "device-$id", "sys-$id", true, false, 0, 1, 'loc');
}

function graph(array $ids, array $edges): DependencyGraph
{
    $nodes = [];
    foreach ($ids as $id) {
        $nodes[$id] = node($id);
    }

    return new DependencyGraph($nodes, array_map(fn (array $e) => new GraphEdge($e[0], $e[1]), $edges));
}

it('reports zeros for an empty graph', function () {
    $metrics = (new MetricsCalculator())->calculate(graph([], []));

    expect($metrics->nodeCount)->toBe(0)
        ->and($metrics->edgeCount)->toBe(0)
        ->and($metrics->componentCount)->toBe(0)
        ->and($metrics->isolatedCount)->toBe(0)
        ->and($metrics->topParents)->toBe([]);
});

it('counts isolated nodes as components', function () {
    $metrics = (new MetricsCalculator())->calculate(graph([1, 2, 3], []));

    expect($metrics->componentCount)->toBe(3)
        ->and($metrics->isolatedCount)->toBe(3);
});

it('counts separate components', function () {
    $metrics = (new MetricsCalculator())->calculate(graph([1, 2, 3, 4], [[1, 2], [3, 4]]));

    expect($metrics->componentCount)->toBe(2)
        ->and($metrics->components)->toBe([
            ['id' => 1, 'size' => 2],
            ['id' => 3, 'size' => 2],
        ]);
});

it('finds the biggest parents', function () {
    $metrics = (new MetricsCalculator())->calculate(graph([1, 2, 3, 4, 5], [[1, 2], [1, 3], [1, 4], [1, 5]]));

    expect($metrics->topParents[0])->toBe(['id' => 1, 'label' => 'device-1', 'count' => 4]);
});

it('finds the biggest children', function () {
    $metrics = (new MetricsCalculator())->calculate(graph([1, 2, 3, 4, 5], [[2, 1], [3, 1], [4, 1], [5, 1]]));

    expect($metrics->topChildren[0])->toBe(['id' => 1, 'label' => 'device-1', 'count' => 4]);
});

it('does not double count duplicate edges', function () {
    $metrics = (new MetricsCalculator())->calculate(graph([1, 2], [[1, 2], [1, 2]]));

    expect($metrics->topParents[0]['count'])->toBe(1)
        ->and($metrics->topChildren[0]['count'])->toBe(1);
});

it('treats a self loop as connected and not isolated', function () {
    $metrics = (new MetricsCalculator())->calculate(graph([1], [[1, 1]]));

    expect($metrics->isolatedCount)->toBe(0)
        ->and($metrics->componentCount)->toBe(1);
});

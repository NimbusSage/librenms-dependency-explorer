<?php

use NimbusSage\LibrenmsDependencyExplorer\Graph\DependencyGraph;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphBuilder;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphEdge;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphFilters;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphNode;

function device(int $id, ?string $hostname = null, bool $status = true, bool $ignored = false, ?int $group = 0, ?int $location = 1): array
{
    return [
        'id' => $id,
        'hostname' => $hostname ?? "device-$id",
        'sysName' => "sys-$id",
        'status' => $status,
        'ignored' => $ignored,
        'poller_group' => $group,
        'location_id' => $location,
        'location' => $location === null ? null : "location-$location",
    ];
}

it('deduplicates edges', function () {
    $graph = (new GraphBuilder())->build([device(1), device(2)], [[1, 2], [1, 2]], new GraphFilters());

    expect($graph->edges)->toHaveCount(1);
});

it('drops dangling edges and counts them', function () {
    $graph = (new GraphBuilder())->build([device(1)], [[1, 99]], new GraphFilters());

    expect($graph->edges)->toBe([])
        ->and($graph->danglingEdges)->toBe(1);
});

it('does not count filtered-out edges as dangling', function () {
    $graph = (new GraphBuilder())->build(
        [device(1), device(2, status: false)],
        [[1, 2]],
        new GraphFilters(status: 'up'),
    );

    expect($graph->danglingEdges)->toBe(0)
        ->and($graph->edges)->toBe([]);
});

it('keeps self loops', function () {
    $graph = (new GraphBuilder())->build([device(1)], [[1, 1]], new GraphFilters());

    expect($graph->edges)->toHaveCount(1)
        ->and($graph->childrenOf(1))->toBe([1])
        ->and($graph->parentsOf(1))->toBe([1]);
});

it('applies node filters to edges', function () {
    $graph = (new GraphBuilder())->build(
        [device(1, status: true), device(2, status: false)],
        [[1, 2]],
        new GraphFilters(status: 'up'),
    );

    expect(array_keys($graph->nodes))->toBe([1])
        ->and($graph->edges)->toBe([]);
});

it('filters by poller group and location', function () {
    $devices = [device(1, group: 1, location: 1), device(2, group: 2, location: 2)];
    $builder = new GraphBuilder();

    expect(array_keys($builder->build($devices, [], new GraphFilters(pollerGroup: 1))->nodes))->toBe([1])
        ->and(array_keys($builder->build($devices, [], new GraphFilters(locationId: 2))->nodes))->toBe([2]);
});

it('excludes ignored devices when asked', function () {
    $graph = (new GraphBuilder())->build([device(1, ignored: true), device(2)], [], new GraphFilters(includeIgnored: false));

    expect(array_keys($graph->nodes))->toBe([2]);
});

it('returns sorted unique neighbours', function () {
    $graph = new DependencyGraph(
        [1 => new GraphNode(1, 'a', 'a', true, false, 0, 1, 'x'), 2 => new GraphNode(2, 'b', 'b', true, false, 0, 1, 'x'), 3 => new GraphNode(3, 'c', 'c', true, false, 0, 1, 'x')],
        [new GraphEdge(1, 3), new GraphEdge(1, 2), new GraphEdge(1, 2)],
    );

    expect($graph->childrenOf(1))->toBe([2, 3])
        ->and($graph->parentsOf(2))->toBe([1]);
});

it('finds paths and terminates on cycles', function () {
    $graph = new DependencyGraph(
        [1 => new GraphNode(1, 'a', 'a', true, false, 0, 1, 'x'), 2 => new GraphNode(2, 'b', 'b', true, false, 0, 1, 'x'), 3 => new GraphNode(3, 'c', 'c', true, false, 0, 1, 'x')],
        [new GraphEdge(1, 2), new GraphEdge(2, 1), new GraphEdge(2, 3)],
    );

    expect($graph->hasPath(1, 3))->toBeTrue()
        ->and($graph->hasPath(3, 1))->toBeFalse()
        ->and($graph->hasPath(1, 1))->toBeTrue();
});

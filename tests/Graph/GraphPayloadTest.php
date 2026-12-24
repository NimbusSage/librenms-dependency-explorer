<?php

use NimbusSage\LibrenmsDependencyExplorer\Graph\BlastRadius;
use NimbusSage\LibrenmsDependencyExplorer\Graph\Condensation;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphPayload;
use NimbusSage\LibrenmsDependencyExplorer\Graph\MetricsCalculator;

it('serializes nodes, edges and metrics', function () {
    $graph = chainGraph([1, 2, 3], [[1, 2]]);
    $metrics = (new MetricsCalculator())->calculate($graph);
    $blast = (new BlastRadius())->compute($graph, (new Condensation())->build($graph));

    $payload = (new GraphPayload())->toArray($graph, $metrics, $blast, 2);

    expect($payload['nodes'][0])->toMatchArray([
        'id' => 1,
        'label' => 'device-1',
        'in' => 0,
        'out' => 1,
        'component' => 1,
        'blast' => 1,
    ])
        ->and(array_column($payload['nodes'], 'component', 'id'))->toBe([1 => 1, 2 => 1, 3 => 2])
        ->and($payload['edges'])->toBe([[1, 2]])
        ->and($payload['dangling'])->toBe(2)
        ->and($payload['metrics']['nodeCount'])->toBe(3)
        ->and($payload['metrics']['maxDepth'])->toBe(1)
        ->and($payload['generatedAt'])->not->toBe('');
});

it('escapes device strings in the JSON output', function () {
    $graph = chainGraph([1], []);
    // replace the label with a hostile one
    $nodes = $graph->nodes;
    $nodes[1] = new \NimbusSage\LibrenmsDependencyExplorer\Graph\GraphNode(1, '<script>alert(1)</script>', null, true, false, 0, 1, 'x');
    $graph = new \NimbusSage\LibrenmsDependencyExplorer\Graph\DependencyGraph($nodes, []);

    $payload = (new GraphPayload())->toArray($graph, (new MetricsCalculator())->calculate($graph), [1 => 0], 0);
    $json = json_encode($payload, GraphPayload::JSON_OPTIONS);

    expect($json)->toContain('\u003Cscript')
        ->and($json)->not->toContain('<script>');
});

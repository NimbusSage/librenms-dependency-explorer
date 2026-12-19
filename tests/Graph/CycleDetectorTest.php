<?php

use NimbusSage\LibrenmsDependencyExplorer\Graph\CycleDetector;

it('finds no cycles in a chain', function () {
    expect((new CycleDetector())->cycles(chainGraph([1, 2, 3], [[1, 2], [2, 3]])))->toBe([]);
});

it('finds a two node cycle', function () {
    $cycles = (new CycleDetector())->cycles(chainGraph([1, 2], [[1, 2], [2, 1]]));

    expect($cycles)->toBe([[1, 2]]);
});

it('finds a self loop', function () {
    expect((new CycleDetector())->cycles(chainGraph([1], [[1, 1]])))->toBe([[1]]);
});

it('splits components around a cycle', function () {
    $detector = new CycleDetector();
    $graph = chainGraph([1, 2, 3, 4], [[1, 2], [2, 3], [3, 1], [3, 4]]);

    expect($detector->cycles($graph))->toBe([[1, 2, 3]])
        ->and($detector->stronglyConnectedComponents($graph))->toHaveCount(2);
});

it('survives a large ring', function () {
    $ids = range(1, 2000);
    $edges = [];
    for ($i = 1; $i <= 2000; $i++) {
        $edges[] = [$i, $i === 2000 ? 1 : $i + 1];
    }

    $cycles = (new CycleDetector())->cycles(chainGraph($ids, $edges));

    expect($cycles)->toHaveCount(1)
        ->and($cycles[0])->toHaveCount(2000);
});

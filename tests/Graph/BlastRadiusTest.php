<?php

use NimbusSage\LibrenmsDependencyExplorer\Graph\BlastRadius;
use NimbusSage\LibrenmsDependencyExplorer\Graph\Condensation;

function blast(array $ids, array $edges): array
{
    $graph = chainGraph($ids, $edges);

    return (new BlastRadius())->compute($graph, (new Condensation())->build($graph));
}

it('measures a chain', function () {
    expect(blast([1, 2, 3], [[1, 2], [2, 3]]))->toBe([1 => 2, 2 => 1, 3 => 0]);
});

it('measures a cycle', function () {
    expect(blast([1, 2, 3], [[1, 2], [2, 1], [2, 3]]))->toBe([1 => 2, 2 => 2, 3 => 0]);
});

it('counts a diamond once', function () {
    expect(blast([1, 2, 3, 4], [[1, 2], [1, 3], [2, 4], [3, 4]]))->toBe([1 => 3, 2 => 1, 3 => 1, 4 => 0]);
});

it('counts every device inside a descendant cycle', function () {
    expect(blast([1, 2, 3], [[1, 2], [2, 3], [3, 2]]))->toBe([1 => 2, 2 => 1, 3 => 1]);
});

it('keeps separate components independent', function () {
    expect(blast([1, 2, 3, 4], [[1, 2], [3, 4]]))->toBe([1 => 1, 2 => 0, 3 => 1, 4 => 0]);
});

it('does not double count duplicate edges', function () {
    expect(blast([1, 2], [[1, 2], [1, 2]]))->toBe([1 => 1, 2 => 0]);
});

it('handles a long chain without exhausting memory', function () {
    $ids = range(1, 5000);
    $edges = [];
    for ($i = 1; $i < 5000; $i++) {
        $edges[] = [$i, $i + 1];
    }

    $result = blast($ids, $edges);

    expect($result[1])->toBe(4999)
        ->and($result[5000])->toBe(0);
});

it('stays small when most devices have no relationships', function () {
    $edges = [];
    for ($i = 1; $i <= 328; $i++) {
        $edges[] = [$i, $i + 1];
    }

    $graph = chainGraph(range(1, 26000), $edges);
    $condensation = (new Condensation())->build($graph);

    memory_reset_peak_usage();
    $before = memory_get_usage();
    $result = (new BlastRadius())->compute($graph, $condensation);
    $used = memory_get_peak_usage() - $before;

    expect($result)->toHaveCount(26000)
        ->and($result[1])->toBe(328)
        ->and($result[328])->toBe(1)
        ->and($result[329])->toBe(0)
        ->and($result[26000])->toBe(0)
        ->and($used)->toBeLessThan(16 * 1024 * 1024);
});

it('counts a cycle that has no other relationships', function () {
    expect(blast([1, 2, 3], [[1, 2], [2, 1]]))->toBe([1 => 1, 2 => 1, 3 => 0]);
});

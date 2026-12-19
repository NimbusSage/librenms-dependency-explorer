<?php

use NimbusSage\LibrenmsDependencyExplorer\Graph\Condensation;

it('measures a chain', function () {
    $condensation = (new Condensation())->build(chainGraph([1, 2, 3], [[1, 2], [2, 3]]));

    expect((new Condensation())->longestPath($condensation))->toBe(2);
});

it('measures a diamond once', function () {
    $condensation = (new Condensation())->build(chainGraph([1, 2, 3, 4], [[1, 2], [1, 3], [2, 4], [3, 4]]));

    expect((new Condensation())->longestPath($condensation))->toBe(2);
});

it('takes the maximum across disjoint chains', function () {
    $condensation = (new Condensation())->build(chainGraph([1, 2, 3, 4, 5], [[1, 2], [3, 4], [4, 5]]));

    expect((new Condensation())->longestPath($condensation))->toBe(2);
});

it('treats a cycle as one level', function () {
    $condensation = (new Condensation())->build(chainGraph([1, 2, 3], [[1, 2], [2, 1], [2, 3]]));

    expect((new Condensation())->longestPath($condensation))->toBe(1);
});

it('returns zero for an empty graph', function () {
    $condensation = (new Condensation())->build(chainGraph([], []));

    expect((new Condensation())->longestPath($condensation))->toBe(0);
});

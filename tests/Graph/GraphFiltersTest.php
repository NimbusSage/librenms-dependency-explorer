<?php

use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphFilters;

it('defaults an empty query', function () {
    $filters = GraphFilters::fromArray([]);

    expect($filters->pollerGroup)->toBeNull()
        ->and($filters->locationId)->toBeNull()
        ->and($filters->status)->toBe('all')
        ->and($filters->includeIgnored)->toBeTrue();
});

it('casts numeric filters', function () {
    $filters = GraphFilters::fromArray(['poller_group' => '2', 'location_id' => '5', 'status' => 'up', 'include_ignored' => '0']);

    expect($filters->pollerGroup)->toBe(2)
        ->and($filters->locationId)->toBe(5)
        ->and($filters->status)->toBe('up')
        ->and($filters->includeIgnored)->toBeFalse();
});

it('falls back for an unknown status', function () {
    expect(GraphFilters::fromArray(['status' => 'sideways'])->status)->toBe('all');
});

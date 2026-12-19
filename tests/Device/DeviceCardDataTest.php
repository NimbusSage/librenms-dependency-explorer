<?php

use NimbusSage\LibrenmsDependencyExplorer\Device\DeviceCardData;

it('summarizes parent and child names', function () {
    $card = (new DeviceCardData(
        ['core-1', 'core-2', 'core-3', 'core-4', 'core-5', 'core-6'],
        ['edge-1'],
        'https://example.test/plugin',
    ))->toArray();

    expect($card['title'])->toBe('Dependencies')
        ->and($card['parentCount'])->toBe(6)
        ->and($card['childCount'])->toBe(1)
        ->and($card['parents'])->toHaveCount(5)
        ->and($card['children'])->toBe(['edge-1'])
        ->and($card['url'])->toBe('https://example.test/plugin');
});

it('handles a device without dependencies', function () {
    $card = (new DeviceCardData([], [], 'https://example.test/plugin'))->toArray();

    expect($card['parentCount'])->toBe(0)
        ->and($card['parents'])->toBe([]);
});

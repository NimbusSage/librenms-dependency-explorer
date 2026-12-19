<?php

use NimbusSage\LibrenmsDependencyExplorer\Settings\SettingsData;

it('uses the documented defaults', function () {
    $settings = SettingsData::fromArray([]);

    expect($settings->defaultLayout)->toBe('dagre')
        ->and($settings->collapseLeaves)->toBeFalse()
        ->and($settings->maxNodes)->toBe(2000)
        ->and($settings->enableDeviceCard)->toBeTrue()
        ->and($settings->allowEdits)->toBeTrue();
});

it('reads plugin settings as strings', function () {
    $settings = SettingsData::fromArray([
        'default_layout' => 'fcose',
        'collapse_leaves' => '1',
        'max_nodes' => '500',
        'enable_device_card' => '0',
        'allow_edits' => '0',
    ]);

    expect($settings->defaultLayout)->toBe('fcose')
        ->and($settings->collapseLeaves)->toBeTrue()
        ->and($settings->maxNodes)->toBe(500)
        ->and($settings->enableDeviceCard)->toBeFalse()
        ->and($settings->allowEdits)->toBeFalse();
});

it('rejects an unknown layout', function () {
    expect(SettingsData::fromArray(['default_layout' => 'spiral'])->defaultLayout)->toBe('dagre');
});

<?php

use Illuminate\Database\Capsule\Manager;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Facade;
use NimbusSage\LibrenmsDependencyExplorer\Graph\EloquentGraphRepository;

// The column names below are LibreNMS's own. A wrong name only shows up against a real table.
beforeEach(function () {
    $capsule = new Manager();
    $capsule->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
    $capsule->getContainer()->instance('db', $capsule->getDatabaseManager());
    Facade::clearResolvedInstances();
    Facade::setFacadeApplication($capsule->getContainer());

    $db = $capsule->getConnection();
    $schema = $db->getSchemaBuilder();
    $schema->create('locations', function (Blueprint $table): void {
        $table->id();
        $table->string('location');
    });
    $schema->create('devices', function (Blueprint $table): void {
        $table->id('device_id');
        $table->string('hostname');
        $table->string('sysName')->nullable();
        $table->boolean('status');
        $table->boolean('ignore')->default(false);
        $table->boolean('disabled')->default(false);
        $table->integer('poller_group')->default(0);
        $table->integer('location_id')->nullable();
    });
    $schema->create('device_relationships', function (Blueprint $table): void {
        $table->integer('parent_device_id');
        $table->integer('child_device_id');
    });

    $db->table('locations')->insert(['id' => 7, 'location' => 'Ridge']);
    $db->table('devices')->insert([
        ['hostname' => 'core', 'sysName' => null, 'status' => 1, 'ignore' => 0, 'disabled' => 0, 'location_id' => 7],
        ['hostname' => 'edge', 'sysName' => 'edge.example.net', 'status' => 1, 'ignore' => 1, 'disabled' => 1, 'location_id' => null],
    ]);
    $db->table('device_relationships')->insert(['parent_device_id' => 1, 'child_device_id' => 2]);
});

afterEach(fn () => Facade::setFacadeApplication(null));

it('reads devices from the LibreNMS tables', function () {
    [$core, $edge] = (new EloquentGraphRepository())->devices();

    expect($core)->toMatchArray(['hostname' => 'core', 'status' => true, 'ignored' => false, 'location' => 'Ridge'])
        ->and($edge)->toMatchArray(['hostname' => 'edge', 'status' => false, 'ignored' => true, 'location' => null]);
});

it('reads relationships as parent and child ids', function () {
    expect((new EloquentGraphRepository())->relationships())->toBe([[1, 2]]);
});

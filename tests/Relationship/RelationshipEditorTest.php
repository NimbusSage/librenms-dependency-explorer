<?php

use NimbusSage\LibrenmsDependencyExplorer\Relationship\RelationshipException;
use NimbusSage\LibrenmsDependencyExplorer\Relationship\RelationshipEditor;
use NimbusSage\LibrenmsDependencyExplorer\Relationship\RelationshipRepository;

final class FakeRelationshipRepository implements RelationshipRepository
{
    /** @var list<array{0:int,1:int}> */
    public array $edges = [];

    /** @var list<array{0:int,1:int}> */
    public array $removed = [];

    public bool $usedTransaction = false;

    /** @param list<int> $ids */
    public function __construct(private readonly array $ids)
    {
    }

    public function devices(): array
    {
        return array_map(fn (int $id): array => [
            'id' => $id,
            'hostname' => "device-$id",
            'sysName' => "sys-$id",
            'status' => true,
            'ignored' => false,
            'poller_group' => 0,
            'location_id' => 1,
            'location' => 'loc',
        ], $this->ids);
    }

    public function relationships(): array
    {
        return $this->edges;
    }

    public function add(int $parentId, int $childId): void
    {
        $pair = [$parentId, $childId];

        if (! in_array($pair, $this->edges, true)) {
            $this->edges[] = $pair;
        }
    }

    public function remove(int $parentId, int $childId): void
    {
        $this->removed[] = [$parentId, $childId];
        $this->edges = array_values(array_filter($this->edges, fn (array $edge): bool => $edge !== [$parentId, $childId]));
    }

    public function transaction(array $deviceIds, callable $callback): void
    {
        $this->usedTransaction = true;
        $callback();
    }
}

it('adds a relationship inside a transaction', function () {
    $repository = new FakeRelationshipRepository([1, 2]);
    (new RelationshipEditor($repository))->add(1, 2);

    expect($repository->edges)->toBe([[1, 2]])
        ->and($repository->usedTransaction)->toBeTrue();
});

it('is idempotent for an existing relationship', function () {
    $repository = new FakeRelationshipRepository([1, 2]);
    $editor = new RelationshipEditor($repository);
    $editor->add(1, 2);
    $editor->add(1, 2);

    expect($repository->edges)->toBe([[1, 2]]);
});

it('rejects a device as its own parent', function () {
    (new RelationshipEditor(new FakeRelationshipRepository([1])))->add(1, 1);
})->throws(RelationshipException::class);

it('rejects a direct cycle', function () {
    $repository = new FakeRelationshipRepository([1, 2]);
    $repository->edges = [[2, 1]];

    (new RelationshipEditor($repository))->add(1, 2);
})->throws(RelationshipException::class);

it('rejects a long cycle', function () {
    $repository = new FakeRelationshipRepository([1, 2, 3, 4]);
    $repository->edges = [[2, 3], [3, 4], [4, 1]];

    (new RelationshipEditor($repository))->add(1, 2);
})->throws(RelationshipException::class);

it('accepts a diamond', function () {
    $repository = new FakeRelationshipRepository([1, 2, 3, 4]);
    $repository->edges = [[1, 2], [1, 3], [2, 4]];
    (new RelationshipEditor($repository))->add(3, 4);

    expect($repository->edges)->toHaveCount(4);
});

it('removes a relationship even when it does not exist', function () {
    $repository = new FakeRelationshipRepository([1, 2]);
    (new RelationshipEditor($repository))->remove(1, 2);

    expect($repository->removed)->toBe([[1, 2]]);
});

it('rejects a missing device', function () {
    (new RelationshipEditor(new FakeRelationshipRepository([1])))->add(1, 99);
})->throws(RelationshipException::class);

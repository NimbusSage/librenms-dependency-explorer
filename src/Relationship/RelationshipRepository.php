<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Relationship;

use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphRepository;

interface RelationshipRepository extends GraphRepository
{
    public function add(int $parentId, int $childId): void;

    public function remove(int $parentId, int $childId): void;

    /**
     * Run the callback in a transaction that has locked the given device rows.
     *
     * @param  list<int>  $deviceIds
     */
    public function transaction(array $deviceIds, callable $callback): void;
}

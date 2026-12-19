<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Relationship;

use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphBuilder;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphFilters;

final readonly class RelationshipEditor
{
    public function __construct(private RelationshipRepository $repository)
    {
    }

    /**
     * @throws RelationshipException
     */
    public function add(int $parentId, int $childId): void
    {
        $this->repository->transaction([$parentId, $childId], function () use ($parentId, $childId): void {
            if ($parentId === $childId) {
                throw new RelationshipException('parent_id', 'A device cannot be its own parent.');
            }

            $devices = $this->repository->devices();
            $ids = array_column($devices, 'id');

            if (! in_array($parentId, $ids, true) || ! in_array($childId, $ids, true)) {
                throw new RelationshipException('parent_id', 'Unknown device.');
            }

            $graph = (new GraphBuilder())->build($devices, $this->repository->relationships(), new GraphFilters());

            if ($graph->hasPath($childId, $parentId)) {
                throw new RelationshipException('parent_id', 'This would create a dependency loop.');
            }

            $this->repository->add($parentId, $childId);
        });
    }

    public function remove(int $parentId, int $childId): void
    {
        $this->repository->remove($parentId, $childId);
    }
}

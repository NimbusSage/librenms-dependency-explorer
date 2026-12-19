<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Relationship;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use NimbusSage\LibrenmsDependencyExplorer\Graph\EloquentGraphRepository;

final class EloquentRelationshipRepository implements RelationshipRepository
{
    public function devices(): array
    {
        return (new EloquentGraphRepository())->devices();
    }

    public function relationships(): array
    {
        return (new EloquentGraphRepository())->relationships();
    }

    public function add(int $parentId, int $childId): void
    {
        DB::table('device_relationships')->insertOrIgnore([
            'parent_device_id' => $parentId,
            'child_device_id' => $childId,
        ]);
    }

    public function remove(int $parentId, int $childId): void
    {
        DB::table('device_relationships')
            ->where('parent_device_id', $parentId)
            ->where('child_device_id', $childId)
            ->delete();
    }

    public function transaction(array $deviceIds, callable $callback): void
    {
        // A global lock: two edits on disjoint rows can still close a cycle together.
        $lock = Cache::lock('dependency-explorer:edit', 30);

        if (! $lock->get()) {
            throw new RelationshipException('parent_id', 'Another dependency edit is running. Try again.');
        }

        try {
            DB::transaction(function () use ($deviceIds, $callback): void {
                DB::table('devices')->whereIn('device_id', $deviceIds)->lockForUpdate()->get();
                $callback();
            });
        } finally {
            $lock->release();
        }
    }
}

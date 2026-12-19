<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Graph;

final readonly class GraphEdge
{
    public function __construct(
        public int $parentId,
        public int $childId,
    ) {
    }
}

<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Graph;

final readonly class GraphMetrics
{
    /**
     * @param  list<array{id:int,label:string,count:int}>  $topParents
     * @param  list<array{id:int,label:string,count:int}>  $topChildren
     * @param  list<array{id:int,size:int}>  $components
     */
    public function __construct(
        public int $nodeCount,
        public int $edgeCount,
        public int $componentCount,
        public int $isolatedCount,
        public int $cycleComponentCount,
        public int $maxDepth,
        public array $topParents,
        public array $topChildren,
        public array $components,
    ) {
    }
}

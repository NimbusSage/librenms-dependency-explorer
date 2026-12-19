<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Graph;

final readonly class GraphNode
{
    public function __construct(
        public int $id,
        public string $label,
        public ?string $sysName,
        public bool $up,
        public bool $ignored,
        public ?int $pollerGroup,
        public ?int $locationId,
        public ?string $location,
    ) {
    }
}

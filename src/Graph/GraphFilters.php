<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Graph;

final readonly class GraphFilters
{
    public function __construct(
        public ?int $pollerGroup = null,
        public ?int $locationId = null,
        public string $status = 'all',
        public bool $includeIgnored = true,
    ) {
    }

    public function matches(GraphNode $node): bool
    {
        if ($this->pollerGroup !== null && $node->pollerGroup !== $this->pollerGroup) {
            return false;
        }

        if ($this->locationId !== null && $node->locationId !== $this->locationId) {
            return false;
        }

        if (! $this->includeIgnored && $node->ignored) {
            return false;
        }

        return match ($this->status) {
            'up' => $node->up,
            'down' => ! $node->up,
            default => true,
        };
    }
}

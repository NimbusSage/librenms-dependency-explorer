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

    /**
     * @param  array<string, mixed>  $query
     */
    public static function fromArray(array $query): self
    {
        $status = $query['status'] ?? 'all';

        return new self(
            isset($query['poller_group']) && is_numeric($query['poller_group']) ? (int) $query['poller_group'] : null,
            isset($query['location_id']) && is_numeric($query['location_id']) ? (int) $query['location_id'] : null,
            in_array($status, ['all', 'up', 'down'], true) ? (string) $status : 'all',
            filter_var($query['include_ignored'] ?? true, FILTER_VALIDATE_BOOLEAN),
        );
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

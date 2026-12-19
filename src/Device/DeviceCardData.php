<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Device;

final readonly class DeviceCardData
{
    /**
     * @param  list<string>  $parents
     * @param  list<string>  $children
     */
    public function __construct(
        private array $parents,
        private array $children,
        private string $url,
        private int $limit = 5,
    ) {
    }

    /**
     * @return array{title: string, parentCount: int, childCount: int, parents: list<string>, children: list<string>, url: string}
     */
    public function toArray(): array
    {
        return [
            'title' => 'Dependencies',
            'parentCount' => count($this->parents),
            'childCount' => count($this->children),
            'parents' => array_slice($this->parents, 0, $this->limit),
            'children' => array_slice($this->children, 0, $this->limit),
            'url' => $this->url,
        ];
    }
}

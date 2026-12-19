<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Settings;

final readonly class SettingsData
{
    public const LAYOUTS = ['dagre', 'fcose', 'concentric'];

    public function __construct(
        public string $defaultLayout = 'dagre',
        public bool $collapseLeaves = false,
        public int $maxNodes = 2000,
        public bool $enableDeviceCard = true,
        public bool $allowEdits = true,
    ) {
    }

    /**
     * @param  array<string, mixed>  $settings
     * @param  array<string, mixed>  $defaults
     */
    public static function fromArray(array $settings, array $defaults = []): self
    {
        $layout = (string) ($settings['default_layout'] ?? $defaults['default_layout'] ?? 'dagre');

        return new self(
            in_array($layout, self::LAYOUTS, true) ? $layout : 'dagre',
            filter_var($settings['collapse_leaves'] ?? $defaults['collapse_leaves'] ?? false, FILTER_VALIDATE_BOOLEAN),
            max(1, (int) ($settings['max_nodes'] ?? $defaults['max_nodes'] ?? 2000)),
            filter_var($settings['enable_device_card'] ?? $defaults['enable_device_card'] ?? true, FILTER_VALIDATE_BOOLEAN),
            filter_var($settings['allow_edits'] ?? $defaults['allow_edits'] ?? true, FILTER_VALIDATE_BOOLEAN),
        );
    }
}

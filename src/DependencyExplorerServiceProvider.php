<?php

namespace NimbusSage\LibrenmsDependencyExplorer;

use Illuminate\Support\ServiceProvider;
use LibreNMS\Interfaces\Plugins\Hooks\DeviceOverviewHook;
use LibreNMS\Interfaces\Plugins\Hooks\MenuEntryHook;
use LibreNMS\Interfaces\Plugins\Hooks\SettingsHook;
use LibreNMS\Interfaces\Plugins\PluginManagerInterface;
use NimbusSage\LibrenmsDependencyExplorer\Graph\EloquentGraphRepository;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphRepository;
use NimbusSage\LibrenmsDependencyExplorer\Hooks\DeviceOverview;
use NimbusSage\LibrenmsDependencyExplorer\Hooks\MenuEntry;
use NimbusSage\LibrenmsDependencyExplorer\Relationship\EloquentRelationshipRepository;
use NimbusSage\LibrenmsDependencyExplorer\Relationship\RelationshipRepository;
use NimbusSage\LibrenmsDependencyExplorer\Hooks\Settings;

final class DependencyExplorerServiceProvider extends ServiceProvider
{
    public const PLUGIN_NAME = 'dependency-explorer';

    public function register(): void
    {
        $this->app->bind(GraphRepository::class, EloquentGraphRepository::class);
        $this->app->bind(RelationshipRepository::class, EloquentRelationshipRepository::class);
    }

    public function boot(PluginManagerInterface $pluginManager): void
    {
        $pluginManager->publishHook(self::PLUGIN_NAME, MenuEntryHook::class, MenuEntry::class);
        $pluginManager->publishHook(self::PLUGIN_NAME, SettingsHook::class, Settings::class);
        $pluginManager->publishHook(self::PLUGIN_NAME, DeviceOverviewHook::class, DeviceOverview::class);

        if (! $pluginManager->pluginEnabled(self::PLUGIN_NAME)) {
            return;
        }

        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', self::PLUGIN_NAME);
        $this->mergeConfigFrom(__DIR__ . '/../config/dependency-explorer.php', self::PLUGIN_NAME);
    }
}

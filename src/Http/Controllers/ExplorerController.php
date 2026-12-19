<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use LibreNMS\Interfaces\Plugins\PluginManagerInterface;
use NimbusSage\LibrenmsDependencyExplorer\DependencyExplorerServiceProvider;
use NimbusSage\LibrenmsDependencyExplorer\Settings\SettingsData;

final class ExplorerController
{
    public function __invoke(Request $request, PluginManagerInterface $manager): View
    {
        $settings = SettingsData::fromArray(
            $manager->getSettings(DependencyExplorerServiceProvider::PLUGIN_NAME),
            (array) config('dependency-explorer', []),
        );

        return view('dependency-explorer::explorer', [
            'title' => 'Dependency Explorer',
            'dataUrl' => route('dependency-explorer.data'),
            'cssUrl' => route('dependency-explorer.asset', ['asset' => 'app.css']),
            'jsUrl' => route('dependency-explorer.asset', ['asset' => 'app.js']),
            'canEdit' => ($request->user()?->can('admin') ?? false) && $settings->allowEdits,
            'maxNodes' => $settings->maxNodes,
            'settings' => $settings,
            'selectedNode' => (int) $request->query('node', '0'),
        ]);
    }
}

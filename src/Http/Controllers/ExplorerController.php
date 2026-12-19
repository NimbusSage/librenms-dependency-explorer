<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class ExplorerController
{
    public function __invoke(Request $request): View
    {
        return view('dependency-explorer::explorer', [
            'title' => 'Dependency Explorer',
            'dataUrl' => route('dependency-explorer.data'),
            'cssUrl' => route('dependency-explorer.asset', ['asset' => 'app.css']),
            'jsUrl' => route('dependency-explorer.asset', ['asset' => 'app.js']),
            'canEdit' => $request->user()?->can('admin') ?? false,
            'maxNodes' => (int) config('dependency-explorer.max_nodes', 2000),
            'selectedNode' => (int) $request->query('node', '0'),
        ]);
    }
}

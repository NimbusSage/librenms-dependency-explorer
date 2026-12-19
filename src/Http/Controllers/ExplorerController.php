<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Http\Controllers;

use Illuminate\Contracts\View\View;

final class ExplorerController
{
    public function __invoke(): View
    {
        return view('dependency-explorer::explorer', [
            'title' => 'Dependency Explorer',
        ]);
    }
}

<?php

use NimbusSage\LibrenmsDependencyExplorer\Hooks\MenuEntry;

it('renders the menu view', function () {
    $hook = new MenuEntry();

    expect($hook->handle('dependency-explorer'))->toBe(['dependency-explorer::menu', []]);
});

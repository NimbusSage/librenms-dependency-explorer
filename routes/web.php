<?php

use Illuminate\Support\Facades\Route;
use NimbusSage\LibrenmsDependencyExplorer\Http\Controllers\AssetController;
use NimbusSage\LibrenmsDependencyExplorer\Http\Controllers\ExplorerController;

Route::middleware(['web', 'auth'])->prefix('plugin/dependency-explorer')->name('dependency-explorer.')->group(function (): void {
    Route::get('explorer', ExplorerController::class)->name('page');
    Route::get('assets/{asset}', AssetController::class)
        ->where('asset', 'app\.(js|css)')
        ->name('asset');
});

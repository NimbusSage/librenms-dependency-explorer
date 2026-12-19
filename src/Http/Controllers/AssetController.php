<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class AssetController
{
    public function __invoke(string $asset): BinaryFileResponse
    {
        $path = __DIR__ . '/../../../dist/' . $asset;

        if (! in_array($asset, ['app.js', 'app.css'], true) || ! is_file($path)) {
            throw new NotFoundHttpException();
        }

        return response()->file($path, [
            'Content-Type' => str_ends_with($asset, '.css') ? 'text/css' : 'application/javascript',
            'Cache-Control' => 'public, max-age=0, must-revalidate',
            'ETag' => '"' . md5_file($path) . '"',
        ]);
    }
}

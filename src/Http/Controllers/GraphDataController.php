<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Http\Controllers;

use Illuminate\Http\JsonResponse;
use NimbusSage\LibrenmsDependencyExplorer\Graph\BlastRadius;
use NimbusSage\LibrenmsDependencyExplorer\Graph\Condensation;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphBuilder;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphPayload;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphRepository;
use NimbusSage\LibrenmsDependencyExplorer\Graph\MetricsCalculator;
use NimbusSage\LibrenmsDependencyExplorer\Http\Requests\GraphDataRequest;

final class GraphDataController
{
    public function __invoke(GraphDataRequest $request, GraphRepository $repository): JsonResponse
    {
        $graph = (new GraphBuilder())->build($repository->devices(), $repository->relationships(), $request->filters());
        $condensation = (new Condensation())->build($graph);
        $metrics = (new MetricsCalculator())->calculate($graph, $condensation);
        $blast = (new BlastRadius())->compute($graph, $condensation);
        $payload = (new GraphPayload())->toArray($graph, $metrics, $blast, $condensation, $graph->danglingEdges);

        return response()
            ->json($payload, 200, [], GraphPayload::JSON_OPTIONS)
            ->header('Cache-Control', 'no-store');
    }
}

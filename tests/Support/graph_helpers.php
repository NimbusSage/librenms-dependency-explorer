<?php

use NimbusSage\LibrenmsDependencyExplorer\Graph\DependencyGraph;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphEdge;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphNode;

/**
 * @param  list<int>  $ids
 * @param  list<array{0:int,1:int}>  $edges
 */
function chainGraph(array $ids, array $edges): DependencyGraph
{
    $nodes = [];
    foreach ($ids as $id) {
        $nodes[$id] = new GraphNode($id, "device-$id", "sys-$id", true, false, 0, 1, 'loc');
    }

    return new DependencyGraph($nodes, array_map(fn (array $e) => new GraphEdge($e[0], $e[1]), $edges));
}

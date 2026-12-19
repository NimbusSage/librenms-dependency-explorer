<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Graph;

final class GraphBuilder
{
    /**
     * @param  list<array{id:int,hostname:string,sysName:?string,status:bool,ignored:bool,poller_group:?int,location_id:?int,location:?string}>  $devices
     * @param  list<array{0:int,1:int}>  $edges  parent, child
     */
    public function build(array $devices, array $edges, GraphFilters $filters): DependencyGraph
    {
        $allIds = [];

        foreach ($devices as $device) {
            $allIds[$device['id']] = true;
        }

        $nodes = [];

        foreach ($devices as $device) {
            $node = new GraphNode(
                $device['id'],
                $device['hostname'],
                $device['sysName'],
                $device['status'],
                $device['ignored'],
                $device['poller_group'],
                $device['location_id'],
                $device['location'],
            );

            if ($filters->matches($node)) {
                $nodes[$node->id] = $node;
            }
        }

        $seen = [];
        $graphEdges = [];
        $dangling = 0;

        foreach ($edges as [$parent, $child]) {
            $key = "$parent:$child";

            if (isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;

            if (! isset($allIds[$parent], $allIds[$child])) {
                $dangling++;

                continue;
            }

            if (! isset($nodes[$parent], $nodes[$child])) {
                continue;
            }

            $graphEdges[] = new GraphEdge($parent, $child);
        }

        return new DependencyGraph($nodes, $graphEdges, $dangling);
    }
}

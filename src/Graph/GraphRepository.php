<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Graph;

interface GraphRepository
{
    /**
     * @return list<array{id:int,hostname:string,sysName:?string,status:bool,ignored:bool,poller_group:?int,location_id:?int,location:?string}>
     */
    public function devices(): array;

    /**
     * @return list<array{0:int,1:int}>
     */
    public function relationships(): array;
}

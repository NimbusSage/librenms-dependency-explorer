<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Graph;

use Illuminate\Support\Facades\DB;

final class EloquentGraphRepository implements GraphRepository
{
    public function devices(): array
    {
        return array_values(DB::table('devices')
            ->leftJoin('locations', 'locations.id', '=', 'devices.location_id')
            ->select([
                'devices.device_id',
                'devices.hostname',
                'devices.sysName',
                'devices.status',
                'devices.ignore',
                'devices.disabled',
                'devices.poller_group',
                'devices.location_id',
                'locations.location',
            ])
            ->orderBy('devices.hostname')
            ->get()
            ->map(fn (object $device): array => [
                'id' => (int) $device->device_id,
                'hostname' => (string) $device->hostname,
                'sysName' => $device->sysName !== null ? (string) $device->sysName : null,
                'status' => (int) $device->status === 1 && (int) $device->disabled === 0,
                'ignored' => (int) $device->ignore === 1,
                'poller_group' => $device->poller_group !== null ? (int) $device->poller_group : null,
                'location_id' => $device->location_id !== null ? (int) $device->location_id : null,
                'location' => $device->location !== null ? (string) $device->location : null,
            ])
            ->all());
    }

    public function relationships(): array
    {
        return array_values(DB::table('device_relationships')
            ->select(['parent_device_id', 'child_device_id'])
            ->orderBy('parent_device_id')
            ->orderBy('child_device_id')
            ->get()
            ->map(fn (object $row): array => [(int) $row->parent_device_id, (int) $row->child_device_id])
            ->all());
    }
}

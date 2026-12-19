<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Hooks;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use LibreNMS\Interfaces\Plugins\Hooks\DeviceOverviewHook;
use NimbusSage\LibrenmsDependencyExplorer\Device\DeviceCardData;

final class DeviceOverview implements DeviceOverviewHook
{
    /**
     * @param  array<string, mixed>  $settings
     */
    public function authorize(mixed $user, mixed $device, array $settings = []): bool
    {
        return $user !== null && $device !== null
            && filter_var($settings['enable_device_card'] ?? true, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * @param  array<string, mixed>  $settings
     */
    public function handle(string $pluginName, array $settings, mixed $device): View
    {
        $deviceId = (int) data_get($device, 'device_id');

        $parents = $this->names('child_device_id', 'parent_device_id', $deviceId);
        $children = $this->names('parent_device_id', 'child_device_id', $deviceId);

        $card = new DeviceCardData(
            $parents,
            $children,
            route('dependency-explorer.page', ['node' => $deviceId]),
        );

        return view("$pluginName::device-overview", $card->toArray());
    }

    /**
     * @return list<string>
     */
    private function names(string $filterColumn, string $matchColumn, int $deviceId): array
    {
        return DB::table('device_relationships as r')
            ->join('devices as d', "d.device_id", '=', "r.$matchColumn")
            ->where("r.$filterColumn", $deviceId)
            ->orderBy('d.hostname')
            ->pluck('d.hostname')
            ->map(fn (mixed $name): string => (string) $name)
            ->all();
    }
}

# Developer notes

Environment facts gathered against LibreNMS master on 2026-12-19. Re-check on the
target release before changing anything here.

## Plugin surface

- Hook interfaces (`vendor/librenms/plugin-interfaces/src/Hooks/`): `DeviceOverviewHook`, `MenuEntryHook`, `PortTabHook`, `SettingsHook`, `SinglePageHook`. They are marker interfaces; `authorize()` and `handle()` are resolved by name through Laravel's container.
- `PluginManager::publishHook()` registers a hook and `pluginEnabled()` gates boot. Every call gets `pluginName` and `settings` injected.
- Settings are a JSON array on `plugins.settings`, edited in Plugin Admin and posted as `settings[key]` to the `plugin.update` route.
- Hook arguments are matched by name first, then injected by type. Only `Illuminate\Contracts\Auth\Authenticatable` resolves to the signed-in user. `App\Models\User` resolves to a new, empty user without roles, and an untyped argument throws.
- Device overview hooks are called with `['device' => $device]` from `OverviewController`. A local hook's `authorize(User $user, Device $device)` and `data(Device $device)` are the reference shape.

## Administration

- `Gate::define('admin', fn (User $user) => $user->hasRole('admin'))` in `app/Providers/AppServiceProvider.php:353`.
- Core's dependency editor (`DeviceDependencyController`) authorizes with `device.update` per device, not `admin`. This plugin is deliberately stricter for edits (admin only) because that is the product decision.

## Schema

- The ignore flag on `devices` is the column `ignore`. The payload calls it `ignored`.
- `tests/Integration` runs against LibreNMS's migrated schema in the `librenms` CI job, on the pinned commit and on master.

## Device relationships

- `App\Models\DeviceRelationship` is a `Pivot` on `device_relationships`, observed by `DeviceRelationshipObserver`.
- `Device::parents()` is `belongsToMany(self::class, 'device_relationships', 'child_device_id', 'parent_device_id')`; `Device::children()` is the reverse.
- The observer keeps `devices.max_depth` and standalone flags in sync through `updateMaxDepth()` and `validateStandalone()`.
- Core's editor only rejects a device as its own parent. It does not detect longer cycles. The explorer validates cycles server-side before writing.
- `Device::$display` is the display name; `displayName()` is deprecated and `name()` falls back to the hostname.

## Decisions

- Read relationships through the pivot/relations where possible, and fall back to `DB::table('device_relationships')` if the model changes.
- The graph payload is computed in PHP from one devices query and one relationships query.
- Edits use a transaction with row locks and a reachability check.

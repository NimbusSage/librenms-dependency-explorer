## 1.0.1 (2026-12-24)

- Fixed device data failing to load because the query read a database column that does not exist in current LibreNMS.
- Fixed a server error on every device overview page while the plugin was enabled. The fix applies to admin and non-admin users.
- Fixed a server error on the plugin settings page. Admins can now open the page and save settings.
- Fixed high memory usage when loading device data on large installs. Tested with 26,000 devices at PHP's default 128 MB memory limit.
- Fixed the Graph and Table tabs not working and the graph not rendering. The page used markup for a different Bootstrap version than the one LibreNMS ships.
- "Collapse leaves" now hides only the outer layer of devices. Previously it could hide a whole tree.
- The Component column in the table now shows the number of the connected component a device belongs to. Previously it showed an internal index.

## 1.0.0 (2026-12-19)

First release.

- Summary strip with device, relationship, component, cycle, depth, and isolation counts
- Interactive graph with hierarchy, organic, and hubs-first layouts
- Search highlighting, leaf collapsing, and PNG/SVG export
- Sortable table with blast radius per device
- Inspector panel with inline relationship editing and loop prevention
- Device overview card with parent/child counts
- Configurable node limit with automatic table fallback
- All assets bundled locally, no CDN

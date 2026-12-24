# Dependency Explorer for LibreNMS

LibreNMS stores parent/child relationships between devices in a table called `device_relationships`. If you have more than a handful of entries in it, the table alone stops telling you much. You can't see which device is a single point of failure, where the loops are, or how deep the tree actually goes.

Dependency Explorer is a version 2 LibreNMS plugin that reads that table and turns it into something you can actually reason about: a summary strip, an interactive graph, and a sortable table. All assets are bundled and served by the plugin itself, with no CDN calls.

## Features

**Summary strip**

The strip across the top counts devices, relationships, connected components, cycles, maximum depth, and isolated devices, and names the biggest parent. That alone tells you the shape of things before you touch the graph.

**Interactive graph**

The graph renders the dependency tree with three layout modes: hierarchy, organic, and hubs-first. You can search and highlight devices, collapse leaf nodes to reduce clutter, and export the result as PNG or SVG. When the node count exceeds a configurable limit, the plugin falls back to the table view instead of trying to render a graph that would not be useful.

**Sortable table**

Every device gets a row showing its parent count, child count, component membership, and blast radius. Blast radius is the number of other devices downstream of that device, computed safely across cycles. It counts every downstream device, including those that have another parent.

**Inspector panel**

Click a device in the graph or the table and the inspector lists its parents and children. Admins can add or remove a parent directly from the panel. The server rejects any change that would create a dependency loop.

**Device overview card**

A card on the LibreNMS device overview page shows each device's parent and child counts with a link straight into the explorer.

## Requirements

- PHP 8.2 or newer
- LibreNMS with the version 2 plugin system
- `librenms/plugin-interfaces` 1.0 or newer

## Install

Install through the LibreNMS plugin system:

```bash
./lnms plugin:add nimbussage/librenms-dependency-explorer
```

Then enable it in Plugin Admin. That's it. The plugin registers its routes, assets, and hooks on its own.

For more on the version 2 plugin system, see the [LibreNMS plugin documentation](https://docs.librenms.org/Extensions/Plugin-System).

## Configure

Settings live in **Plugin Admin** (Overview > Plugins > Plugin Admin), under `dependency-explorer`. The bundled `config/dependency-explorer.php` only supplies their defaults:

- `default_layout`: which graph layout loads first (`dagre`, `fcose`, or `concentric`). Defaults to `dagre` (hierarchy).
- `collapse_leaves`: whether leaf nodes start collapsed. Defaults to `false`.
- `max_nodes`: the node count above which the plugin shows the table instead of the graph. Defaults to `2000`.
- `enable_device_card`: show or hide the card on the device overview page. Defaults to `true`.
- `allow_edits`: enable or disable relationship editing for admins. Defaults to `true`.

## Security

Any authenticated LibreNMS user can view the explorer. Adding and removing relationships requires the LibreNMS admin role.

All JavaScript and CSS assets are bundled with the plugin and served locally. Nothing is loaded from a CDN or any external source.

## Development

Run the PHP tests and static analysis:

```bash
composer test
```

This runs Pint, PHPStan, and Pest. For the JavaScript side:

```bash
npm test
```

This runs Vitest.

## License

MIT. See the LICENSE file.

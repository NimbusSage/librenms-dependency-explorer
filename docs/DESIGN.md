# Design: Dependency Explorer

## Intent

Make the LibreNMS device dependency table legible at scale: see the shape, the
hubs, the cycles and the blast radius, then fix relationships in place.

## Non-goals

- Replacing core's Device Dependencies page for bulk edits.
- Rendering an unbounded graph; there is a node limit with a table fallback.
- Storing any of its own data. The plugin reads `device_relationships` and writes
  nothing but the relationships an admin edits.
- Supporting LibreNMS versions older than the latest monthly release family.

## Constraints

- Version 2 LibreNMS plugin: Composer package, `librenms/plugin-interfaces`, hooks.
- Viewing is open to every authenticated user; edits need the admin role.
- Assets are bundled and committed; no CDN and no install-time build.
- Device strings are untrusted and always inserted with `textContent`.

## Architecture

- `GraphBuilder` normalizes devices and relationships into `DependencyGraph`
  (adjacency, deduped edges, dangling counter, filters).
- `CycleDetector` runs iterative Kosaraju; `Condensation` collapses SCCs into a
  DAG; `MetricsCalculator` reports components, degrees, cycles and depth.
- `BlastRadius` computes descendant counts per SCC with packed bitsets, so a
  5,000 node chain stays in a few megabytes.
- `GraphPayload` emits the compact JSON; `GraphDataController` serves it.
- `RelationshipEditor` validates self, existence and cycles inside a transaction
  that locks both device rows; `RelationshipController` converts domain errors
  to validation errors.
- The frontend is Cytoscape.js plus dagre/fcose, with a summary strip, table,
  inspector and pure helpers (`collapse.js`) that Vitest covers.

## Decisions

- One plugin page with graph and table tabs, plus a device overview card.
- The inspector posts normal HTML forms, so editing works without extra JS state.
- Search highlights rather than hides, so context stays visible.
- The graph is capped; the table always has every device.
- Edits are stricter than core's editor (admin instead of `device.update`) by
  product choice.

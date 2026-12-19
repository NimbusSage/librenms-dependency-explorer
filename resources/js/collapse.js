/**
 * Hide leaf nodes so a large topology stays readable.
 *
 * A node is a leaf when it has exactly one kept neighbour, is not part of a
 * two node cycle and has no self loop. Repeat until nothing changes.
 *
 * @param {Array<{id: number|string}>} nodes
 * @param {Array<[number|string, number|string]>} edges
 * @returns {{nodes: Array<object>, edges: Array<Array>, hidden: number}}
 */
export function collapseLeaves(nodes, edges) {
    const kept = new Set(nodes.map((node) => node.id));
    const neighbours = new Map(nodes.map((node) => [node.id, new Set()]));
    const directed = new Set(edges.map(([a, b]) => `${a}:${b}`));

    for (const [a, b] of edges) {
        neighbours.get(a)?.add(b);
        neighbours.get(b)?.add(a);
    }

    const keptNeighbours = (id) => [...neighbours.get(id)].filter((n) => kept.has(n));

    let changed = true;

    while (changed) {
        changed = false;
        const toRemove = [];

        for (const id of [...kept]) {
            const ns = keptNeighbours(id);

            if (neighbours.get(id).has(id) || ns.length !== 1) {
                continue;
            }

            const [only] = ns;

            if (directed.has(`${only}:${id}`) && directed.has(`${id}:${only}`)) {
                continue; // two node cycle: keep both
            }

            toRemove.push(id);
        }

        for (const id of toRemove) {
            kept.delete(id);
            changed = true;
        }
    }

    return {
        nodes: nodes.filter((node) => kept.has(node.id)),
        edges: edges.filter(([a, b]) => kept.has(a) && kept.has(b)),
        hidden: nodes.length - kept.size,
    };
}

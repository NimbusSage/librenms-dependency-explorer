/**
 * Hide leaf nodes so a large topology stays readable.
 *
 * A node is a leaf when it has exactly one neighbour, is not part of a two node
 * cycle and has no self loop. This is a single pass: repeating it would eat a
 * plain tree from the outside in until nothing is left to draw.
 *
 * @param {Array<{id: number|string}>} nodes
 * @param {Array<[number|string, number|string]>} edges
 * @returns {{nodes: Array<object>, edges: Array<Array>, hidden: number}}
 */
export function collapseLeaves(nodes, edges) {
    const neighbours = new Map(nodes.map((node) => [node.id, new Set()]));
    const directed = new Set(edges.map(([a, b]) => `${a}:${b}`));

    for (const [a, b] of edges) {
        neighbours.get(a)?.add(b);
        neighbours.get(b)?.add(a);
    }

    const isLeaf = (id) => {
        const [only, ...others] = neighbours.get(id) ?? [];

        return only !== undefined && others.length === 0 && only !== id
            && !(directed.has(`${only}:${id}`) && directed.has(`${id}:${only}`));
    };

    // Two leaves that only have each other are a whole component: keep both.
    const kept = new Set(nodes.map((node) => node.id).filter((id) => {
        const [only] = neighbours.get(id) ?? [];

        return !isLeaf(id) || isLeaf(only);
    }));

    return {
        nodes: nodes.filter((node) => kept.has(node.id)),
        edges: edges.filter(([a, b]) => kept.has(a) && kept.has(b)),
        hidden: nodes.length - kept.size,
    };
}

/**
 * Index the payload by device id. Every key is a string, because Cytoscape
 * hands node ids back as strings while the JSON edges are numbers.
 *
 * @param {{nodes: Array<object>, edges: Array<Array<number>>}} payload
 * @returns {{nodes: Map<string, object>, parents: Map<string, string[]>, children: Map<string, string[]>}}
 */
export function buildIndex(payload) {
    const nodes = new Map(payload.nodes.map((node) => [String(node.id), node]));
    const parents = new Map();
    const children = new Map();

    for (const [parent, child] of payload.edges) {
        const p = String(parent);
        const c = String(child);

        if (!children.has(p)) {
            children.set(p, []);
        }

        if (!parents.has(c)) {
            parents.set(c, []);
        }

        children.get(p).push(c);
        parents.get(c).push(p);
    }

    return { nodes, parents, children };
}

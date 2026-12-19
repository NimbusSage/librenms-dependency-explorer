import { describe, expect, it } from 'vitest';
import { collapseLeaves } from '../../resources/js/collapse.js';

describe('collapseLeaves', () => {
    it('hides leaves but keeps hubs and edges between kept nodes', () => {
        const nodes = [{ id: 1 }, { id: 2 }, { id: 3 }];
        const edges = [[1, 2], [1, 3]];

        const out = collapseLeaves(nodes, edges);

        expect(out.nodes.map((n) => n.id)).toEqual([1]);
        expect(out.edges).toEqual([]);
    });

    it('keeps a node with one parent and one child', () => {
        const out = collapseLeaves([{ id: 1 }, { id: 2 }, { id: 3 }], [[1, 2], [2, 3]]);

        expect(out.nodes.map((n) => n.id)).toEqual([2]);
    });

    it('never collapses a two node cycle', () => {
        const out = collapseLeaves([{ id: 1 }, { id: 2 }], [[1, 2], [2, 1]]);

        expect(out.nodes.map((n) => n.id)).toEqual([1, 2]);
    });

    it('keeps a node with a self loop', () => {
        const out = collapseLeaves([{ id: 1 }], [[1, 1]]);

        expect(out.nodes.map((n) => n.id)).toEqual([1]);
    });
});

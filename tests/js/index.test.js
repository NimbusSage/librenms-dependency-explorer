import { describe, expect, it } from 'vitest';
import { buildIndex } from '../../resources/js/index.js';

describe('buildIndex', () => {
    it('keys nodes and edges consistently as strings', () => {
        const index = buildIndex({
            nodes: [{ id: 1, label: 'a' }, { id: 2, label: 'b' }],
            edges: [[1, 2]],
        });

        expect(index.nodes.get('1').label).toBe('a');
        expect(index.parents.get('2')).toEqual(['1']);
        expect(index.children.get('1')).toEqual(['2']);
    });

    it('survives a node whose id arrives as a string', () => {
        const index = buildIndex({ nodes: [{ id: '5', label: 'x' }], edges: [] });

        expect(index.nodes.get('5').label).toBe('x');
    });
});

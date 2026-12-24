import { collapseLeaves } from './collapse.js';
import { highlight } from './filters.js';
import { createGraph } from './graph.js';
import { buildIndex } from './index.js';
import { renderInspector } from './inspector.js';
import { filterTable, makeSortable, renderTable } from './table.js';

/**
 * Boot the explorer: fetch the payload, fill the summary, the graph, the table
 * and the inspector, and wire the toolbar.
 */
export async function bootExplorer(root) {
    const response = await fetch(root.dataset.url, { headers: { Accept: 'application/json' } });

    if (!response.ok) {
        throw new Error(`Request failed: ${response.status}`);
    }

    const payload = await response.json();
    const index = buildIndex(payload);
    const inspector = document.querySelector('#inspector');
    const editOptions = {
        canEdit: root.dataset.canEdit === '1',
        editUrl: root.dataset.editUrl ?? '',
        csrf: root.dataset.csrf ?? '',
    };
    const onSelect = (node) => renderInspector(inspector, node, index, editOptions);

    fillSummary(payload.metrics);

    if (payload.dangling > 0) {
        const note = document.querySelector('#dangling-note');

        if (note) {
            note.textContent = `${payload.dangling} relationship rows point at devices that no longer exist and were ignored.`;
            note.classList.remove('hidden');
        }
    }

    let graph = null;
    const graphContainer = document.querySelector('#graph');
    const fallback = document.querySelector('#graph-fallback');
    const maxNodes = Number(root.dataset.maxNodes);

    if (payload.nodes.length > maxNodes) {
        graphContainer.classList.add('hidden');
        fallback.textContent = `${payload.nodes.length} devices is above the rendering limit (${maxNodes}). Use the table view or raise the limit in the plugin settings.`;
        fallback.classList.remove('hidden');
    } else {
        graph = createGraph(graphContainer, payload, { onSelect, layout: root.dataset.layout ?? 'dagre' });

        const selected = Number(root.dataset.selectedNode);
        if (selected > 0) {
            graph.select(selected);
        }
    }

    const tbody = document.querySelector('#dependency-table tbody');
    renderTable(tbody, payload, (id) => (graph ? graph.select(id) : onSelect(index.nodes.get(String(id)))));

    const tableSearch = document.querySelector('#table-search');
    makeSortable(document.querySelector('#dependency-table'));
    tableSearch?.addEventListener('input', () => filterTable(tbody, tableSearch.value));

    const graphSearch = document.querySelector('#graph-search');
    graphSearch?.addEventListener('input', () => graph && highlight(graph.cy, graphSearch.value));

    document.querySelector('#graph-layout')?.addEventListener('change', (event) => graph?.setLayout(event.target.value));
    document.querySelector('#graph-fit')?.addEventListener('click', () => graph?.fit());
    document.querySelector('#graph-export')?.addEventListener('click', () => graph?.exportPng());
    document.querySelector('#graph-export-svg')?.addEventListener('click', () => graph?.exportSvg());
    const collapse = document.querySelector('#collapse-leaves');

    if (collapse?.checked && graph) {
        graph.setHidden(collapseLeaves(payload.nodes, payload.edges));
    }

    collapse?.addEventListener('change', (event) => {
        graph?.setHidden(event.target.checked ? collapseLeaves(payload.nodes, payload.edges) : null);
    });

    return payload;
}

/**
 * @param {object} metrics
 */
export function fillSummary(metrics) {
    const values = {
        devices: metrics.nodeCount,
        links: metrics.edgeCount,
        components: metrics.componentCount,
        cycles: metrics.cycleComponentCount,
        depth: metrics.maxDepth,
        isolated: metrics.isolatedCount,
        hub: metrics.topParents[0] ? `${metrics.topParents[0].label} (${metrics.topParents[0].count})` : 'none',
    };

    for (const [key, value] of Object.entries(values)) {
        const element = document.querySelector(`[data-metric="${key}"]`);

        if (element) {
            element.textContent = String(value);
        }
    }
}

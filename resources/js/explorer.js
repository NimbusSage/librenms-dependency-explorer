import { filterTable, renderTable } from './table.js';

/**
 * Boot the explorer shell: fetch the payload, fill the summary and the table.
 */
export async function bootExplorer(root) {
    const url = root.dataset.url;
    const response = await fetch(url, { headers: { Accept: 'application/json' } });

    if (!response.ok) {
        throw new Error(`Request failed: ${response.status}`);
    }

    const payload = await response.json();
    fillSummary(payload.metrics);
    renderTable(document.querySelector('#dependency-table tbody'), payload, (id) => {
        document.querySelector(`#dependency-table tr[data-id="${id}"]`)?.scrollIntoView({ block: 'center' });
    });

    const tableSearch = document.querySelector('#table-search');
    tableSearch?.addEventListener('input', () => filterTable(document.querySelector('#dependency-table tbody'), tableSearch.value));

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

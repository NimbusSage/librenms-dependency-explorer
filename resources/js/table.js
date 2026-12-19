/**
 * Render the dependency table. All device strings go through textContent.
 *
 * @param {HTMLTableSectionElement} tbody
 * @param {{nodes: Array<object>}} payload
 * @param {(id: number) => void} onSelect
 */
export function renderTable(tbody, payload, onSelect) {
    tbody.replaceChildren();

    const rows = [...payload.nodes].sort((a, b) => a.label.localeCompare(b.label));

    for (const node of rows) {
        const tr = document.createElement('tr');
        tr.dataset.id = String(node.id);
        tr.classList.toggle('table-danger', !node.up);
        tr.style.cursor = 'pointer';
        tr.addEventListener('click', () => onSelect(node.id));

        for (const value of [node.label, node.in, node.out, node.component, node.blast]) {
            const td = document.createElement('td');
            td.textContent = String(value);
            if (typeof value === 'number') {
                td.className = 'text-end';
            }
            tr.appendChild(td);
        }

        tbody.appendChild(tr);
    }
}

/**
 * Hide table rows that do not match the term.
 *
 * @param {HTMLTableSectionElement} tbody
 * @param {string} term
 */
export function filterTable(tbody, term) {
    const needle = term.trim().toLowerCase();

    for (const row of tbody.rows) {
        row.style.display = needle === '' || row.textContent.toLowerCase().includes(needle) ? '' : 'none';
    }
}

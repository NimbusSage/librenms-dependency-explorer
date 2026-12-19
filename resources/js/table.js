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

/**
 * Make the table headers sort their column on click.
 *
 * @param {HTMLTableElement} table
 */
export function makeSortable(table) {
    const headers = [...table.querySelectorAll('thead th')];
    const tbody = table.querySelector('tbody');

    headers.forEach((header, index) => {
        header.style.cursor = 'pointer';
        let direction = 1;

        header.addEventListener('click', () => {
            const rows = [...tbody.rows].sort((a, b) => {
                const av = a.cells[index]?.textContent ?? '';
                const bv = b.cells[index]?.textContent ?? '';
                const an = Number(av);
                const bn = Number(bv);
                const comparison = !Number.isNaN(an) && !Number.isNaN(bn) ? an - bn : av.localeCompare(bv);

                return comparison * direction;
            });

            direction *= -1;
            rows.forEach((row) => tbody.appendChild(row));
        });
    });
}

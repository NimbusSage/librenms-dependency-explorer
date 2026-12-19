/**
 * Fill the inspector panel for one node.
 *
 * @param {HTMLElement} panel
 * @param {object} node
 * @param {{nodes: Map<number, object>, parents: Map<number, number[]>, children: Map<number, number[]>}} index
 */
export function renderInspector(panel, node, index) {
    panel.replaceChildren();

    const header = document.createElement('div');
    header.className = 'card-header';
    header.textContent = node.label;
    panel.appendChild(header);

    const body = document.createElement('div');
    body.className = 'card-body';

    const status = document.createElement('span');
    status.className = `badge ${node.up ? 'bg-success' : 'bg-danger'}`;
    status.textContent = node.up ? 'up' : 'down';
    body.appendChild(status);

    if (node.ignored) {
        const ignored = document.createElement('span');
        ignored.className = 'badge bg-secondary ms-1';
        ignored.textContent = 'ignored';
        body.appendChild(ignored);
    }

    const facts = document.createElement('dl');
    facts.className = 'row small mt-3 mb-2';
    for (const [label, value] of [
        ['sysName', node.sysName ?? 'none'],
        ['location', node.location ?? 'none'],
        ['poller group', node.group ?? 'none'],
        ['parents', node.in],
        ['children', node.out],
        ['blast radius', node.blast],
        ['component', node.component],
    ]) {
        const dt = document.createElement('dt');
        dt.className = 'col-5 text-muted fw-normal';
        dt.textContent = label;
        const dd = document.createElement('dd');
        dd.className = 'col-7 mb-1';
        dd.textContent = String(value);
        facts.append(dt, dd);
    }
    body.appendChild(facts);

    list(body, 'Parents', index.parents.get(node.id) ?? [], index.nodes);
    list(body, 'Children', index.children.get(node.id) ?? [], index.nodes);

    panel.appendChild(body);
}

function list(body, title, ids, nodes) {
    const heading = document.createElement('h6');
    heading.className = 'mt-3';
    heading.textContent = `${title} (${ids.length})`;
    body.appendChild(heading);

    if (ids.length === 0) {
        const empty = document.createElement('div');
        empty.className = 'text-muted small';
        empty.textContent = 'None';
        body.appendChild(empty);

        return;
    }

    const ul = document.createElement('ul');
    ul.className = 'list-unstyled small mb-0';

    for (const id of ids.slice(0, 10)) {
        const li = document.createElement('li');
        li.textContent = nodes.get(id)?.label ?? `#${id}`;
        ul.appendChild(li);
    }

    if (ids.length > 10) {
        const more = document.createElement('li');
        more.className = 'text-muted';
        more.textContent = `and ${ids.length - 10} more`;
        ul.appendChild(more);
    }

    body.appendChild(ul);
}

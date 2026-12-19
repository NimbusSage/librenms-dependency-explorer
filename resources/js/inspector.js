/**
 * Fill the inspector panel for one node.
 *
 * @param {HTMLElement} panel
 * @param {object} node
 * @param {{nodes: Map<number, object>, parents: Map<number, number[]>, children: Map<number, number[]>}} index
 * @param {{canEdit?: boolean, editUrl?: string, csrf?: string}} options
 */
export function renderInspector(panel, node, index, options = {}) {
    const { canEdit = false, editUrl = '', csrf = '' } = options;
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

    const parents = index.parents.get(node.id) ?? [];
    const children = index.children.get(node.id) ?? [];

    list(body, 'Parents', parents, index.nodes, (id) => removeForm(id, node.id, editUrl, csrf), canEdit);
    list(body, 'Children', children, index.nodes);
    addForm(body, node, index, parents, editUrl, csrf, canEdit);

    panel.appendChild(body);
}

function list(body, title, ids, nodes, removeButton = null, canEdit = false) {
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
        li.className = 'd-flex justify-content-between align-items-center py-1';
        const name = document.createElement('span');
        name.textContent = nodes.get(id)?.label ?? `#${id}`;
        li.appendChild(name);

        if (canEdit && removeButton) {
            li.appendChild(removeButton(id));
        }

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

function addForm(body, node, index, parents, editUrl, csrf, canEdit) {
    if (!canEdit) {
        return;
    }

    const candidates = [...index.nodes.values()]
        .filter((candidate) => candidate.id !== node.id && !parents.includes(candidate.id))
        .sort((a, b) => a.label.localeCompare(b.label));

    const form = document.createElement('form');
    form.method = 'post';
    form.action = editUrl;
    form.className = 'mt-3';

    form.append(hidden('_token', csrf), hidden('action', 'add'), hidden('child_id', node.id));

    const select = document.createElement('select');
    select.className = 'form-select form-select-sm mb-2';
    select.name = 'parent_id';
    select.required = true;
    const placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = 'Add a parent...';
    select.appendChild(placeholder);

    for (const candidate of candidates) {
        const option = document.createElement('option');
        option.value = String(candidate.id);
        option.textContent = candidate.label;
        select.appendChild(option);
    }

    const button = document.createElement('button');
    button.className = 'btn btn-sm btn-primary w-100';
    button.type = 'submit';
    button.textContent = 'Add parent';

    form.append(select, button);
    body.appendChild(form);
}

function removeForm(parentId, childId, editUrl, csrf) {
    const form = document.createElement('form');
    form.method = 'post';
    form.action = editUrl;
    form.append(hidden('_token', csrf), hidden('action', 'remove'), hidden('parent_id', parentId), hidden('child_id', childId));

    const button = document.createElement('button');
    button.className = 'btn btn-sm btn-outline-danger ms-2';
    button.type = 'submit';
    button.textContent = 'Remove';
    form.appendChild(button);

    return form;
}

function hidden(name, value) {
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = name;
    input.value = String(value);

    return input;
}

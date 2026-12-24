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
    const id = String(node.id);
    panel.replaceChildren();

    const header = document.createElement('div');
    header.className = 'panel-heading';
    header.textContent = node.label;
    panel.appendChild(header);

    const body = document.createElement('div');
    body.className = 'panel-body';

    const status = document.createElement('span');
    status.className = `label ${node.up ? 'label-success' : 'label-danger'}`;
    status.textContent = node.up ? 'up' : 'down';
    body.appendChild(status);

    if (node.ignored) {
        const ignored = document.createElement('span');
        ignored.className = 'label label-default';
        ignored.textContent = 'ignored';
        body.append(' ', ignored);
    }

    const facts = document.createElement('dl');
    facts.className = 'dependency-facts';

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
        dt.className = 'text-muted';
        dt.textContent = label;
        const dd = document.createElement('dd');
        dd.textContent = String(value);
        facts.append(dt, dd);
    }

    body.appendChild(facts);

    const parents = index.parents.get(id) ?? [];
    const children = index.children.get(id) ?? [];

    list(body, 'Parents', parents, index.nodes, (parentId) => removeForm(parentId, id, editUrl, csrf), canEdit);
    list(body, 'Children', children, index.nodes, (childId) => removeForm(id, childId, editUrl, csrf), canEdit);
    addForm(body, id, index, parents, editUrl, csrf, canEdit);

    panel.appendChild(body);
}

function list(body, title, ids, nodes, removeButton = null, canEdit = false) {
    const heading = document.createElement('h5');
    heading.textContent = `${title} (${ids.length})`;
    body.appendChild(heading);

    if (ids.length === 0) {
        const empty = document.createElement('div');
        empty.className = 'text-muted';
        empty.textContent = 'None';
        body.appendChild(empty);

        return;
    }

    const ul = document.createElement('ul');
    ul.className = 'list-unstyled dependency-links';

    for (const id of ids.slice(0, 10)) {
        const li = document.createElement('li');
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

function addForm(body, id, index, parents, editUrl, csrf, canEdit) {
    if (!canEdit) {
        return;
    }

    const candidates = [...index.nodes.values()]
        .filter((candidate) => String(candidate.id) !== id && !parents.includes(String(candidate.id)))
        .sort((a, b) => a.label.localeCompare(b.label));

    const form = document.createElement('form');
    form.method = 'post';
    form.action = editUrl;

    form.append(hidden('_token', csrf), hidden('action', 'add'), hidden('child_id', id));

    const select = document.createElement('select');
    select.className = 'form-control input-sm';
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
    button.className = 'btn btn-sm btn-primary btn-block';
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
    button.className = 'btn btn-xs btn-danger';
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

import cytoscape from 'cytoscape';
import dagre from 'cytoscape-dagre';
import fcose from 'cytoscape-fcose';
import svg from 'cytoscape-svg';

cytoscape.use(dagre);
cytoscape.use(fcose);
cytoscape.use(svg);

const size = (element) => 18 + Math.min(26, Math.max(element.data('in'), element.data('out')) * 3);

const layoutOptions = (name) => {
    if (name === 'fcose') {
        return { name, animate: false, quality: 'default', randomize: true, nodeSeparation: 80, nodeDimensionsIncludeLabels: true };
    }

    if (name === 'concentric') {
        return {
            name,
            animate: false,
            concentric: (node) => Math.max(node.data('in'), node.data('out')),
            levelWidth: () => 2,
            minNodeSpacing: 30,
            nodeDimensionsIncludeLabels: true,
        };
    }

    return { name: 'dagre', animate: false, rankDir: 'TB', nodeSep: 24, rankSep: 70, edgeSep: 12, nodeDimensionsIncludeLabels: true };
};

const elementsFor = (payload, hidden) => {
    const allowed = hidden === null ? null : new Set(hidden.nodes.map((node) => node.id));
    const nodes = payload.nodes
        .filter((node) => allowed === null || allowed.has(node.id))
        .map((node) => ({ data: { ...node, id: String(node.id) } }));
    const ids = new Set(nodes.map((node) => node.data.id));
    const edges = payload.edges
        .filter(([parent, child]) => ids.has(String(parent)) && ids.has(String(child)))
        .map(([parent, child]) => ({ data: { id: `e${parent}-${child}`, source: String(parent), target: String(child) } }));

    return [...nodes, ...edges];
};

/**
 * Create the Cytoscape canvas.
 *
 * @param {HTMLElement} container
 * @param {object} payload
 * @param {{layout?: string, onSelect?: (node: object) => void, hidden?: object|null}} options
 */
export function createGraph(container, payload, options = {}) {
    const onSelect = options.onSelect ?? (() => {});
    let hidden = options.hidden ?? null;
    let currentLayout = options.layout ?? 'dagre';

    const text = getComputedStyle(container).color;

    const cy = cytoscape({
        container,
        elements: elementsFor(payload, hidden),
        wheelSensitivity: 0.2,
        style: [
            {
                selector: 'node',
                style: {
                    label: 'data(label)',
                    'font-size': 9,
                    color: text,
                    'text-valign': 'bottom',
                    'text-margin-y': 4,
                    'min-zoomed-font-size': 6,
                    'background-color': (element) => (element.data('up') ? '#43b581' : '#c0392b'),
                    width: size,
                    height: size,
                    'border-width': 1,
                    'border-color': text,
                    'border-opacity': 0.3,
                },
            },
            {
                selector: 'node:selected',
                style: { 'border-width': 3, 'border-color': '#5c9ded', 'border-opacity': 1 },
            },
            {
                selector: 'edge',
                style: {
                    width: 1,
                    'line-color': '#7d8896',
                    'target-arrow-color': '#7d8896',
                    'target-arrow-shape': 'triangle',
                    'arrow-scale': 0.7,
                    'curve-style': 'bezier',
                    opacity: 0.7,
                },
            },
        ],
        layout: layoutOptions(options.layout ?? 'dagre'),
    });

    cy.on('tap', 'node', (event) => onSelect(event.target.data()));

    return {
        cy,
        setLayout(name) {
            currentLayout = name;
            cy.layout(layoutOptions(name)).run();
        },
        setHidden(nextHidden) {
            hidden = nextHidden;
            cy.elements().remove();
            cy.add(elementsFor(payload, hidden));
            cy.layout(layoutOptions(currentLayout)).run();
        },
        select(id) {
            const node = cy.getElementById(String(id));

            if (node.nonempty()) {
                cy.elements().unselect();
                node.select();
                cy.animate({ center: { eles: node }, zoom: Math.max(cy.zoom(), 0.8) }, { duration: 200 });
                onSelect(node.data());
            }
        },
        fit() {
            cy.fit(undefined, 40);
        },
        exportPng() {
            download(cy.png({ full: true, scale: 2 }), 'dependency-graph.png');
        },
        exportSvg() {
            const blob = new Blob([cy.svg({ full: true, scale: 1 })], { type: 'image/svg+xml' });
            download(URL.createObjectURL(blob), 'dependency-graph.svg');
        },
    };
}

function download(href, filename) {
    const link = document.createElement('a');
    link.href = href;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    link.remove();
}

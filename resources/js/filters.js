/**
 * Search highlighting: dim everything that does not match.
 *
 * @param {import('cytoscape').Core} cy
 * @param {string} term
 */
export function highlight(cy, term) {
    const needle = term.trim().toLowerCase();

    cy.batch(() => {
        cy.nodes().forEach((node) => {
            const haystack = `${node.data('label')} ${node.data('sysName') ?? ''}`.toLowerCase();
            const match = needle === '' || haystack.includes(needle);

            node.style('opacity', match ? 1 : 0.12);
            node.connectedEdges().style('opacity', match ? 0.7 : 0.06);
        });
    });
}

/*
 * On phones tables are shown as cards (see .table-cards in app.css). Each cell needs the name of
 * its column, taken from the table heading. Livewire re-renders drop the attribute, so the
 * labels are restored whenever the page changes.
 */
const labelTableCells = () => {
    document.querySelectorAll('.table-cards table').forEach((table) => {
        const headings = [...table.querySelectorAll('thead th')].map((th) => (th.querySelector('.sr-only') ? '' : th.textContent.trim()));

        table.querySelectorAll(':scope > tbody > tr').forEach((row) => {
            [...row.cells].forEach((cell, index) => {
                const label = index > 0 && cell.colSpan === 1 ? headings[index] : '';

                if (label && cell.dataset.label !== label) {
                    cell.dataset.label = label;
                }
            });
        });
    });
};

document.addEventListener('DOMContentLoaded', () => {
    labelTableCells();

    new MutationObserver(labelTableCells).observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['data-label'] });
});

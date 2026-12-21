const syncoraTableSnapshots = new WeakMap();

function captureTableSnapshot(table) {
    if (!table || syncoraTableSnapshots.has(table)) return;

    const headerCells = Array.from(table.querySelectorAll('thead tr:first-child th, thead tr:first-child td'));
    const skipIndexes = new Set();
    const headers = [];

    headerCells.forEach((cell, index) => {
        const hasCheckbox = cell.querySelector('input[type="checkbox"]') !== null;
        const text = (cell.textContent || '').replace(/\s+/g, ' ').trim();
        if (hasCheckbox || text === '' || /^actions?$/i.test(text)) {
            skipIndexes.add(index);
        } else {
            headers.push(text);
        }
    });

    const rows = [];
    table.querySelectorAll('tbody tr').forEach(tr => {
        const cells = Array.from(tr.querySelectorAll('td, th'));
        if (cells.length === 0) return;
        const rowValues = [];
        cells.forEach((cell, index) => {
            if (!skipIndexes.has(index)) {
                const exportAttr = cell.getAttribute('data-export');
                const rawText = exportAttr !== null ? exportAttr : (cell.textContent || '');
                const value = rawText.replace(/\s+/g, ' ').trim();
                rowValues.push(value);
            }
        });
        if (rowValues.length > 0) {
            rows.push(rowValues);
        }
    });

    syncoraTableSnapshots.set(table, { headers, rows });
}

function escapeCsvValue(value) {
    const str = String(value == null ? '' : value);
    if (/[",\r\n]/.test(str)) {
        return '"' + str.replace(/"/g, '""') + '"';
    }
    return str;
}

function exportTableAsCsv(table, fileBaseName) {
    let snapshot = syncoraTableSnapshots.get(table);
    if (!snapshot) {
        captureTableSnapshot(table);
        snapshot = syncoraTableSnapshots.get(table);
    }
    if (!snapshot || snapshot.headers.length === 0) return;

    const lines = [];
    lines.push(snapshot.headers.map(escapeCsvValue).join(','));
    snapshot.rows.forEach(row => {
        lines.push(row.map(escapeCsvValue).join(','));
    });

    const csvContent = '\uFEFF' + lines.join('\r\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = (fileBaseName || 'export') + '.csv';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    setTimeout(() => URL.revokeObjectURL(url), 1000);
}

window.addEventListener('DOMContentLoaded', event => {
    // Simple-DataTables
    // https://github.com/fiduswriter/Simple-DataTables/wiki

    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        captureTableSnapshot(datatablesSimple);
        if (typeof simpleDatatables !== 'undefined') {
            new simpleDatatables.DataTable(datatablesSimple,{
                searchable: true,
                perPage: 10,
                perPageSelect: [10, 25, 50, 100]
            });
        }
    }
});

document.addEventListener('click', function (e) {

    const exportBtn = e.target.closest('.table-card a.select[href="#"]');
    if (exportBtn) {
        const label = (exportBtn.textContent || '').trim().toLowerCase();
        if (label.includes('export') || label.includes('csv')) {
            e.preventDefault();
            const card = exportBtn.closest('.table-card');
            const table = card ? card.querySelector('table') : document.getElementById('datatablesSimple');
            if (table) {
                const heading = card ? card.querySelector('.table-head h3') : null;
                const slug = heading
                    ? heading.textContent.trim().toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '')
                    : 'export';
                exportTableAsCsv(table, slug || 'export');
            }
            return;
        }
    }

    const btn = e.target.closest('.more-btn');

    if (btn) {
        e.preventDefault();
        e.stopPropagation();

        // Close other menus
        document.querySelectorAll('.more-wrap.open').forEach(function(el) {
            if (el !== btn.closest('.more-wrap')) {
                el.classList.remove('open');
            }
        });

        btn.closest('.more-wrap').classList.toggle('open');
        return;
    }

    // Close all menus when clicking outside
    document.querySelectorAll('.more-wrap.open').forEach(function(el) {
        el.classList.remove('open');
    });
});


/* profile-list.js
 * Profile list: DataTables setup, type filter, table/card view and delete confirmation.
 */

$(function () {
    'use strict';

    const tableEl = document.getElementById('profileTable');

    if (!tableEl) {
        return;
    }

    /* ---------- DataTable initialization ---------- */

    const table = $('#profileTable').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        order: [[0, 'asc']],
        dom: '<"dt-top"lf>rt<"dt-bottom"ip>',
        autoWidth: false,

        columnDefs: [
            { orderable: false, targets: -1 },
            { responsivePriority: 1, targets: 0 },
            { responsivePriority: 2, targets: -1 },
            { responsivePriority: 3, targets: 1 },
            { responsivePriority: 4, targets: 3 }
        ],

        language: {
            search: '',
            searchPlaceholder: 'Search name, PAN, GST, mobile…',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_–_END_ of _TOTAL_ profiles',
            infoEmpty: 'No profiles to show',
            infoFiltered: '(filtered from _MAX_)',
            emptyTable: 'No profiles yet. Use “New profile” to add the first one.',
            zeroRecords: 'No profiles match your search. Try a different keyword or clear the filter.',
            paginate: {
                previous: 'Prev',
                next: 'Next'
            }
        }
    });

    $('.dataTables_filter input')
        .attr('aria-label', 'Search profiles');

    /* ---------- Profile type filter ---------- */

    $('#typeFilter').on('change', function () {
        table.column(1).search(this.value).draw();
    });

    /* ---------- Table / Card view ---------- */

    const cardView = document.createElement('div');

    cardView.id = 'cardView';
    cardView.className =
        'gap-4 border-t border-stone-200 bg-stone-50 p-4 sm:grid-cols-2 xl:grid-cols-3';

    cardView.style.display = 'none';

    $('.dt-bottom').before(cardView);

    function createElement(tag, className, text) {
        const element = document.createElement(tag);

        if (className) {
            element.className = className;
        }

        if (text !== undefined) {
            element.textContent = text;
        }

        return element;
    }

    function buildCard(row) {
        const cells = row.cells;

        const card = createElement(
            'article',
            'rounded-lg border border-stone-200 bg-white p-4'
        );

        /* Card header */

        const header = createElement(
            'div',
            'flex items-start justify-between gap-3'
        );

        const titleContainer = createElement('div', 'min-w-0');

        const profileName = cells[0].children[0]?.textContent ?? '';
        const profileCode = cells[0].children[1]?.textContent ?? '';

        titleContainer.append(
            createElement(
                'h3',
                'truncate text-sm font-semibold text-stone-900',
                profileName
            ),
            createElement(
                'p',
                'font-mono text-xs text-stone-400',
                profileCode
            )
        );

        const type = cells[1].firstElementChild
            ? cells[1].firstElementChild.cloneNode(true)
            : createElement('span', '', cells[1].textContent.trim());

        type.classList.add('shrink-0', 'text-xs', 'text-stone-600');

        header.append(titleContainer, type);

        /* Card details */

        const details = createElement(
            'dl',
            'mt-3 grid grid-cols-[5rem_1fr] gap-x-3 gap-y-1.5 text-[13px]'
        );

        const fields = [
            ['Location', 2],
            ['Mobile', 3],
            ['Email', 4],
            ['TDS', 5],
            ['PAN', 6],
            ['GST', 7]
        ];

        fields.forEach(([label, index]) => {
            details.append(
                createElement('dt', 'text-stone-500', label),
                createElement(
                    'dd',
                    'min-w-0 break-words text-stone-800',
                    cells[index].textContent.trim()
                )
            );
        });

        /* Card actions */
        const actions = createElement(
            'div',
            'mt-3 flex justify-end gap-1 border-t border-stone-100 pt-2'
        );
        const editLink = cells[8].querySelector('a');
        const deleteButton = cells[8].querySelector('[data-delete-profile-id]');

        if (editLink) {
            actions.append(editLink.cloneNode(true));
        }
        if (deleteButton) {
            const deleteCopy = deleteButton.cloneNode(true);
            deleteCopy.addEventListener('click', function () {
                deleteButton.click();
            });
            actions.append(deleteCopy);
        }

        card.append(header, details, actions);

        return card;
    }

    function renderCards() {
        cardView.replaceChildren();

        const rows = table.rows({
            page: 'current'
        }).nodes().toArray();

        if (rows.length === 0) {
            const info = table.page.info();

            const message = info.recordsTotal === 0
                ? 'No profiles yet. Use “New profile” to add the first one.'
                : 'No profiles match your search. Try a different keyword or clear the filter.';

            cardView.append(
                createElement(
                    'p',
                    'col-span-full py-10 text-center text-sm text-stone-500',
                    message
                )
            );

            return;
        }

        rows.forEach(function (row) {
            cardView.append(buildCard(row));
        });
    }

    let currentView = 'table';

    function setView(nextView) {
        if (nextView !== 'table' && nextView !== 'card') {
            return;
        }

        currentView = nextView;

        try {
            localStorage.setItem('profileView', nextView);
        } catch (error) {
            // Storage may be unavailable. The view still works.
        }

        document.querySelectorAll('[data-view]').forEach(function (button) {
            button.setAttribute(
                'aria-pressed',
                String(button.dataset.view === nextView)
            );
        });

        tableEl.style.display = nextView === 'card' ? 'none' : '';
        cardView.style.display = nextView === 'card' ? 'grid' : 'none';

        if (nextView === 'card') {
            renderCards();
        } else {
            table.columns.adjust();
            table.responsive.recalc();
        }
    }

    table.on('draw', function () {
        if (currentView === 'card') {
            renderCards();
        }
    });

    document.querySelectorAll('[data-view]').forEach(function (button) {
        button.addEventListener('click', function () {
            setView(this.dataset.view);
        });
    });

    let savedView = null;

    try {
        savedView = localStorage.getItem('profileView');
    } catch (error) {
        // Use the default view.
    }

    const initialView = savedView ||
        (window.innerWidth < 640 ? 'card' : 'table');

    setView(initialView);

    /* ---------- Delete confirmation ---------- */

    const dialog = document.getElementById('confirmDlg');
    const dialogName = document.getElementById('dlgName');

    let pendingProfileId = null;

    if (!dialog || !dialogName) {
        return;
    }

    /*
     * Event delegation handles delete buttons in both:
     * 1. The original DataTable rows.
     * 2. Responsive child rows.
     */
    $('#profileTable tbody').on('click', '[data-delete-profile-id]', function () {
        pendingProfileId = this.dataset.deleteProfileId;

        dialogName.textContent = this.dataset.profileName || 'this profile';

        if (!dialog.open) {
            dialog.showModal();
        }
    });

    dialog.addEventListener('close', function () {
        if (dialog.returnValue === 'confirm' && pendingProfileId) {
            /*
             * Database deletion is not connected yet.
             * Do not remove the row or show a success message here.
             */
            if (typeof window.toast === 'function') {
                window.toast(
                    'Delete endpoint is not connected yet.',
                    'info'
                );
            } else {
                alert('Delete endpoint is not connected yet.');
            }
        }

        pendingProfileId = null;
        dialog.returnValue = '';
    });
});

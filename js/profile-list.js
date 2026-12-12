/* Profile list: DataTables setup, type filter, delete confirmation. */
$(function () {
  'use strict';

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
      paginate: { previous: 'Prev', next: 'Next' }
    }
  });

  $('.dataTables_filter input').attr('aria-label', 'Search profiles');

  /* Type filter (column 1) */
  $('#typeFilter').on('change', function () {
    table.column(1).search(this.value).draw();
  });

  /* ---------- Table / Card view ----------
     The DataTable stays the single source of truth (search, filter, sort, paging).
     Card view only re-draws the rows of the CURRENT page as cards after every draw. */
  const tableEl = document.getElementById('profileTable');
  const cardView = document.createElement('div');
  cardView.id = 'cardView';
  cardView.className = 'gap-4 border-t border-stone-200 bg-stone-50 p-4 sm:grid-cols-2 xl:grid-cols-3';
  cardView.style.display = 'none';
  $('.dt-bottom').before(cardView);

  function el(tag, cls, text) {
    const node = document.createElement(tag);
    if (cls) node.className = cls;
    if (text !== undefined) node.textContent = text;
    return node;
  }

  function buildCard(tr) {
    const c = tr.cells;                                   // 0 name+code, 1 type, 2 location, 3 mobile, 4 email, 5 TDS, 6 PAN, 7 GST, 8 actions
    const card = el('article', 'rounded-lg border border-stone-200 bg-white p-4');

    const head = el('div', 'flex items-start justify-between gap-3');
    const title = el('div', 'min-w-0');
    title.append(el('h3', 'truncate text-sm font-semibold text-stone-900', c[0].children[0].textContent),
                 el('p', 'font-mono text-xs text-stone-400', c[0].children[1].textContent));
    const type = c[1].firstElementChild.cloneNode(true);  // coloured dot + "Party" / "Broker"
    type.classList.add('shrink-0', 'text-xs', 'text-stone-600');
    head.append(title, type);

    const list = el('dl', 'mt-3 grid grid-cols-[5rem_1fr] gap-x-3 gap-y-1.5 text-[13px]');
    [['Location', 2], ['Mobile', 3], ['Email', 4], ['TDS', 5], ['PAN', 6], ['GST', 7]].forEach(([label, i]) => {
      list.append(el('dt', 'text-stone-500', label), el('dd', 'min-w-0 break-words text-stone-800', c[i].textContent.trim()));
    });

    const actions = el('div', 'mt-3 flex justify-end gap-1 border-t border-stone-100 pt-2');
    const edit = c[8].querySelector('a').cloneNode(true);
    const origDelete = c[8].querySelector('[data-delete]');
    const del = origDelete.cloneNode(true);
    del.addEventListener('click', () => origDelete.click());   // reuse the table's delete + confirm flow
    actions.append(edit, del);

    card.append(head, list, actions);
    return card;
  }

  function renderCards() {
    cardView.replaceChildren();
    const rows = table.rows({ page: 'current' }).nodes().toArray();
    if (!rows.length) {
      const none = table.page.info().recordsTotal === 0
        ? 'No profiles yet. Use “New profile” to add the first one.'
        : 'No profiles match your search. Try a different keyword or clear the filter.';
      cardView.append(el('p', 'col-span-full py-10 text-center text-sm text-stone-500', none));
      return;
    }
    rows.forEach((tr) => cardView.append(buildCard(tr)));
  }

  let view = 'table';
  function setView(next) {
    view = next;
    try { localStorage.setItem('profileView', next); } catch (e) {}
    document.querySelectorAll('[data-view]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.view === next)));
    tableEl.style.display = next === 'card' ? 'none' : '';
    cardView.style.display = next === 'card' ? 'grid' : 'none';
    if (next === 'card') renderCards();
    else { table.columns.adjust(); table.responsive.recalc(); }
  }

  table.on('draw', () => { if (view === 'card') renderCards(); });
  document.querySelectorAll('[data-view]').forEach((b) => b.addEventListener('click', () => setView(b.dataset.view)));

  let saved = null;
  try { saved = localStorage.getItem('profileView'); } catch (e) {}
  const start = saved || (window.innerWidth < 640 ? 'card' : 'table');   // phones default to cards
  if (start === 'card') setView('card');

  /* Delete with confirmation */
  const dlg = document.getElementById('confirmDlg');
  let pendingRow = null;

  $('#profileTable tbody').on('click', '[data-delete]', function () {
    pendingRow = table.row($(this).closest('tr'));
    // In responsive child rows the button lives in a detail row: resolve to its parent row
    if (!pendingRow.length) pendingRow = table.row($(this).closest('tr').prev());
    document.getElementById('dlgName').textContent = this.dataset.name;
    dlg.showModal();
  });

  dlg.addEventListener('close', () => {
    if (dlg.returnValue === 'confirm' && pendingRow) {
      // TODO: call the delete endpoint (dal/deleteProfile) here before removing the row
      pendingRow.remove().draw(false);
      window.toast('Profile deleted', 'success');
    }
    dlg.returnValue = '';
    pendingRow = null;
  });
});
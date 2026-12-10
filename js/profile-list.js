/* Profile list: DataTables 3 — checkboxes, search, sorting, paging, column picker, responsive, table/cards view. */

// ---------- 1. Table / Cards view button ----------
// (CardView from DataTables is a paid "Plus" extension, so this small free version is used instead.)
let view = 'table';
let table;                                              // assigned below

const viewButton = {
  text: 'Cards',                                        // button label = what you get when you click it
  action: (e, dt, node, config) => setView(view === 'table' ? 'card' : 'table'),
};

// ---------- 2. The DataTable ----------
table = new DataTable('#profileTable', {
  responsive: { details: { target: 1 } },               // the + button for hidden columns sits in the Profile cell
  select: { style: 'multi', selector: 'td:first-child' },  // click a row's checkbox to select it
  pageLength: 10,
  lengthMenu: [5, 10, 25, 50],
  order: [[1, 'asc']],                                  // start sorted by Profile, A to Z

  columnDefs: [
    { targets: 0, orderable: false, render: DataTable.render.select() },   // column 0 = checkboxes (header one = select all)
    { targets: -1, orderable: false },                  // Action column can't be sorted
    { targets: [0, 1], responsivePriority: 1 },         // lower number = hidden last on small screens
    { targets: -1, responsivePriority: 2 },
    { targets: 2, responsivePriority: 3 },
    { targets: 4, responsivePriority: 4 }
  ],

  layout: {
    topStart: { buttons: [
      { extend: 'colvis', text: 'Columns', columns: [1, 2, 3, 4, 5, 6, 7, 8] },   // show / hide columns
      viewButton
    ] },
    topEnd: 'search',
    bottomStart: ['pageLength', 'info'],
    bottomEnd: 'paging'
  },

  language: {
    search: '',
    searchPlaceholder: 'Search name, PAN, GST, mobile…',
    emptyTable: 'No profiles yet.',
    zeroRecords: 'No profiles match your search.'
  }
});

// ---------- 3. Party / Broker filter (API: search one column) ----------
document.getElementById('typeFilter').addEventListener('change', (e) => {
  table.column(2).search(e.target.value).draw();
});

// ---------- 4. Cards view (built from the rows DataTables is currently showing) ----------
const tableRow = table.table().node().closest('.dt-layout-row');   // the row that holds the <table>
const cardView = document.createElement('div');
cardView.id = 'cardView';
cardView.className = 'gap-4 py-4 sm:grid-cols-2 xl:grid-cols-3';
cardView.style.display = 'none';
tableRow.after(cardView);

function el(tag, cls, text) {
  const node = document.createElement(tag);
  if (cls) node.className = cls;
  if (text !== undefined) node.textContent = text;
  return node;
}

// Cards are built from the row DATA (not the on-screen cells), so they still work when the Columns button hides a column.
function buildCard(rowData) {
  const c = rowData.map((html) => { const box = document.createElement('div'); box.innerHTML = html; return box; });
  // 1 profile, 2 type, 3 location, 4 mobile, 5 email, 6 TDS, 7 PAN, 8 GST, 9 action
  const card = el('article', 'rounded-lg border border-stone-200 bg-white p-4');

  const head = el('div', 'flex items-start justify-between gap-3');
  head.append(c[1].firstElementChild, c[2].firstElementChild);

  const list = el('dl', 'mt-3 grid grid-cols-[5rem_1fr] gap-x-3 gap-y-1.5 text-[13px]');
  [['Location', 3], ['Mobile', 4], ['Email', 5], ['TDS', 6], ['PAN', 7], ['GST', 8]].forEach(([label, i]) => {
    list.append(el('dt', 'text-stone-500', label), el('dd', 'min-w-0 break-words text-stone-800', c[i].textContent.trim().replace(/\s+/g, ' ')));
  });

  const actions = el('div', 'mt-3 flex justify-end border-t border-stone-100 pt-2');
  actions.append(c[9].firstElementChild);

  card.append(head, list, actions);
  return card;
}

function renderCards() {
  cardView.replaceChildren();
  const rows = table.rows({ page: 'current' }).data().toArray();
  if (!rows.length) {
    cardView.append(el('p', 'col-span-full py-10 text-center text-sm text-stone-500', 'No profiles match your search.'));
    return;
  }
  rows.forEach((rowData) => cardView.append(buildCard(rowData)));
}

function setView(next) {
  view = next;
  try { localStorage.setItem('profileView', next); } catch (e) {}
  tableRow.style.display = next === 'card' ? 'none' : '';
  cardView.style.display = next === 'card' ? 'grid' : 'none';
  table.button(1).text(next === 'card' ? 'Table' : 'Cards');
  if (next === 'card') renderCards();
  else { table.columns.adjust(); table.responsive.recalc(); }
}

table.on('draw', () => { if (view === 'card') renderCards(); });

let saved = null;
try { saved = localStorage.getItem('profileView'); } catch (e) {}
const start = saved || (window.innerWidth < 640 ? 'card' : 'table');     // phones start in cards
if (start === 'card') setView('card');
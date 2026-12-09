/* Shared UI behaviour: sidebar (collapse + mobile drawer), profile menu, toasts. */
(function () {
  'use strict';
  const root = document.documentElement;
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('overlay');

  /* Desktop collapse (remembered) */
  document.getElementById('collapseBtn')?.addEventListener('click', () => {
    const next = root.dataset.collapsed !== 'true';
    root.dataset.collapsed = String(next);
    try { localStorage.setItem('sb', next ? '1' : '0'); } catch (e) {}
  });

  /* Mobile drawer */
  function openDrawer() {
    sidebar.classList.remove('-translate-x-full');
    overlay.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
  }
  function closeDrawer() {
    sidebar.classList.add('-translate-x-full');
    overlay.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }
  document.getElementById('drawerOpen')?.addEventListener('click', openDrawer);
  document.getElementById('drawerClose')?.addEventListener('click', closeDrawer);
  overlay?.addEventListener('click', closeDrawer);
  window.matchMedia('(min-width: 1024px)').addEventListener('change', (m) => { if (m.matches) closeDrawer(); });

  /* Profile menu */
  const btn = document.getElementById('userBtn');
  const menu = document.getElementById('userMenu');
  function setMenu(open) {
    menu.classList.toggle('hidden', !open);
    btn.setAttribute('aria-expanded', String(open));
  }
  btn?.addEventListener('click', (e) => { e.stopPropagation(); setMenu(menu.classList.contains('hidden')); });
  document.addEventListener('click', (e) => { if (!menu.contains(e.target)) setMenu(false); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { setMenu(false); closeDrawer(); } });

  /* Toasts: window.toast(message, 'success' | 'error') */
  window.toast = function (message, type) {
    const box = document.getElementById('toasts');
    const ok = type !== 'error';
    const el = document.createElement('div');
    el.setAttribute('role', ok ? 'status' : 'alert');
    el.className = 'pointer-events-auto flex items-start gap-3 rounded-md border bg-white px-4 py-3 text-sm shadow-lg ' +
      (ok ? 'border-brand-200 text-stone-800' : 'border-red-200 text-stone-800');
    el.innerHTML = '<span class="mt-1 h-2 w-2 shrink-0 rounded-full ' + (ok ? 'bg-brand-600' : 'bg-red-500') + '"></span><span></span>';
    el.lastChild.textContent = message;
    box.appendChild(el);
    setTimeout(() => el.remove(), 4000);
  };
})();
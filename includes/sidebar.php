<?php
/** includes/sidebar.php — navigation only. Add / rename menu items in the $nav array. */
$active = basename($_SERVER['PHP_SELF']);
$nav = [
    'Masters' => [
        ['profile-form.php', 'Profile Form',    'user'],
        ['profile-list.php', 'Profile List',    'users'],
        ['#',                'Item Master',     'cube'],
        ['#',                'Ledger Accounts', 'book'],
    ],
    'Transactions' => [
        ['#', 'Purchase Entry', 'document'],
        ['#', 'Sales Entry',    'document'],
    ],
];
$hideC = 'lg:group-data-[collapsed=true]/sb:hidden';
?>
<div id="overlay" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>
<aside id="sidebar" aria-label="Main navigation"
  class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-ink text-stone-300 transition-all duration-200 lg:translate-x-0 lg:group-data-[collapsed=true]/sb:w-[68px]">
  <div class="flex h-14 shrink-0 items-center gap-3 border-b border-white/10 px-4">
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded bg-gold text-sm font-semibold text-ink">TB</span>
    <span class="<?= $hideC ?> truncate text-[15px] font-semibold text-white">Tradebook</span>
    <button id="drawerClose" class="ml-auto rounded p-1 text-stone-400 hover:text-white lg:hidden" aria-label="Close menu"><?= icon('x') ?></button>
  </div>
  <nav class="flex-1 overflow-y-auto overflow-x-hidden px-3 py-4">
    <?php $first = true; foreach ($nav as $group => $items): ?>
      <?php if (!$first): ?><div class="my-3 hidden border-t border-white/10 lg:group-data-[collapsed=true]/sb:block"></div><?php endif; $first = false; ?>
      <p class="<?= $hideC ?> mb-1.5 mt-3 px-3 text-xs font-medium text-stone-500 first:mt-0"><?= e($group) ?></p>
      <ul class="space-y-0.5">
        <?php foreach ($items as [$href, $label, $ic]): $on = $href === $active; ?>
        <li>
          <a href="<?= e($href) ?>" title="<?= e($label) ?>" <?= $on ? 'aria-current="page"' : '' ?>
             class="flex items-center gap-3 rounded-md px-3 py-2 text-sm transition lg:group-data-[collapsed=true]/sb:justify-center <?= $on ? 'bg-white/10 text-white shadow-[inset_2px_0_0_#d9a441]' : 'text-stone-400 hover:bg-white/5 hover:text-white' ?>">
            <?= icon($ic) ?><span class="<?= $hideC ?> truncate"><?= e($label) ?></span>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
    <?php endforeach; ?>
  </nav>
  <div class="<?= $hideC ?> border-t border-white/10 px-5 py-3 text-xs text-stone-500">v1.0 · Financial Year 2026–27</div>
</aside>
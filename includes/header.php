<?php

/**
 * includes/header.php — top bar. Also opens the content wrapper and <main>
 * (closed in includes/footer.php).  Expects: $pageTitle, optional $crumb.
 */
$crumb = $crumb ?? 'Masters';
$pageTitle = $pageTitle ?? '';

// Get logged-in user details from PHP session.
$loggedInUsername = trim((string)($_SESSION['username'] ?? 'Guest'));
$loggedInRole = trim((string)($_SESSION['role'] ?? ''));

// Generate initials for the user avatar.
$nameParts = preg_split('/[\s._-]+/', $loggedInUsername, -1, PREG_SPLIT_NO_EMPTY);

if (count($nameParts) >= 2) {
  $userInitials = strtoupper(
    substr($nameParts[0], 0, 1) .
      substr($nameParts[1], 0, 1)
  );
} else {
  $userInitials = strtoupper(substr($loggedInUsername, 0, 2));
}
?>
<div class="flex min-h-full flex-col transition-[padding] duration-200 lg:pl-64 lg:group-data-[collapsed=true]/sb:pl-[68px]">
  <header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-stone-200 bg-white px-4 sm:px-6">
    <button id="drawerOpen" class="-ml-1.5 rounded-md p-1.5 text-stone-600 hover:bg-stone-100 lg:hidden" aria-label="Open menu"><?= icon('bars') ?></button>
    <button id="collapseBtn" class="-ml-1.5 hidden rounded-md p-1.5 text-stone-500 hover:bg-stone-100 hover:text-stone-800 lg:inline-flex" aria-label="Collapse sidebar" title="Collapse / expand sidebar">
      <span class="inline-flex transition-transform lg:group-data-[collapsed=true]/sb:rotate-180"><?= icon('collapse') ?></span>
    </button>
    <div class="min-w-0">
      <p class="hidden text-xs text-stone-500 sm:block"><?= e($crumb) ?> / <?= e($pageTitle) ?></p>
      <h1 class="truncate text-base font-semibold leading-tight text-stone-900 sm:text-[17px]"><?= e($pageTitle) ?></h1>
    </div>
    <div class="relative ml-auto">

      <!-- Logged-in user button -->
      <button
        id="userBtn"
        class="flex items-center gap-2.5 rounded-md p-1 pr-2 hover:bg-stone-100"
        aria-haspopup="true"
        aria-expanded="false">

        <!-- User initials -->
        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-600 text-xs font-semibold text-white">
          <?= e($userInitials) ?>
        </span>

        <!-- Username and role -->
        <span class="hidden text-left leading-tight sm:block">
          <span class="block text-[13px] font-medium text-stone-900">
            <?= e($loggedInUsername) ?>
          </span>

          <span class="block text-xs text-stone-500">
            <?= e($loggedInRole) ?>
          </span>
        </span>

      </button>

      <!-- User dropdown -->
      <div
        id="userMenu"
        class="absolute right-0 top-full z-30 mt-2 hidden w-56 rounded-md border border-stone-200 bg-white py-1 shadow-lg"
        role="menu">

        <!-- Logged-in user information -->
        <div class="border-b border-stone-100 px-4 py-2.5">

          <p class="text-sm font-medium text-stone-900">
            <?= e($loggedInUsername) ?>
          </p>

          <p class="truncate text-xs text-stone-500">
            <?= e($loggedInRole) ?>
          </p>

        </div>

        <a
          href="#"
          class="flex items-center gap-2.5 px-4 py-2 text-sm text-stone-700 hover:bg-stone-50"
          role="menuitem">
          <?= icon('user', 'h-4 w-4') ?>
          My account
        </a>

        <a
          href="#"
          class="flex items-center gap-2.5 px-4 py-2 text-sm text-stone-700 hover:bg-stone-50"
          role="menuitem">
          <?= icon('logout', 'h-4 w-4') ?>
          Sign out
        </a>

      </div>

    </div>
  </header>
  <main class="flex-1 px-4 pt-5 sm:px-6 sm:pt-6 lg:px-8">
<?php
/**
 * login.php — standalone sign-in page (no sidebar / header / footer).
 * Reuses includes/head.php + includes/components.php (field(), icon(), e(), BTN_PRIMARY).
 * Frontend only for now: posts to login.php, no JS, no validation yet.
 */
$pageTitle = 'Sign in';
require __DIR__ . '/includes/head.php';
?>
<div>
<main class="grid min-h-screen lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
  <!-- Brand panel (laptop and larger) -->
  <section class="relative hidden items-center overflow-hidden bg-ink p-12 text-stone-300 lg:flex xl:p-16" aria-hidden="true">
    <!-- ledger-line texture, Tailwind arbitrary values (no custom CSS) -->
    <div class="pointer-events-none absolute inset-0 opacity-[0.07] [background-image:repeating-linear-gradient(to_bottom,transparent_0,transparent_39px,#fff_39px,#fff_40px)]"></div>
    <div class="pointer-events-none absolute inset-y-0 left-16 w-px bg-gold/40 xl:left-20"></div>

    <div class="relative max-w-md pl-8 xl:pl-10">
      <h2 class="text-3xl font-semibold leading-tight text-white xl:text-4xl">Every party, purchase and sale in one book.</h2>
      <p class="mt-4 text-[15px] leading-relaxed text-stone-400">Keep profiles, items and ledgers in order, and know where each account stands.</p>
    </div>

    <p class="absolute bottom-6 left-12 text-xs text-stone-500 xl:left-16">v1.0 · Financial Year 2026–27</p>
  </section>

  <!-- Form panel: logo + name sit just above "Sign in", whole block centred on screen -->
  <section class="flex min-h-screen flex-col bg-white px-4 py-8 sm:px-8">
    <div class="flex flex-1 items-center justify-center">
      <div class="w-full max-w-sm">

        <div class="mb-8 flex items-center gap-3">
          <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded bg-gold text-sm font-semibold text-ink">TB</span>
          <span class="text-lg font-semibold text-stone-900">Tradebook</span>
        </div>

        <h1 class="text-xl font-semibold text-stone-900 sm:text-2xl">Sign in</h1>
        <p class="mt-1 text-sm text-stone-500">Enter your details to open your books.</p>

        <form id="loginForm" method="post" action="login.php" novalidate class="mt-6 space-y-4">
          <?php
            field('Username', 'username', ['placeholder' => 'Enter your username','autocomplete' => 'username','maxlength' => 50 ]);
            field('Password', 'password', ['type' => 'password', 'rule' => 'password', 'placeholder' => 'Enter your password', 'autocomplete' => 'current-password', 'maxlength' => 100]);
          ?>

          <div class="flex flex-wrap items-center justify-between gap-2">
            <label class="inline-flex cursor-pointer items-center gap-2 text-[13px] text-stone-700">
              <input type="checkbox" name="remember" value="1" class="h-4 w-4 cursor-pointer accent-brand-600">
              Keep me signed in
            </label>
            <a href="#" class="rounded text-[13px] font-medium text-brand-700 hover:text-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600">Forgot password?</a>
          </div>

          <button type="submit" class="<?= BTN_PRIMARY ?> w-full"><?= icon('check', 'h-4 w-4') ?>Sign in</button>
        </form>

        <p class="mt-8 text-xs text-stone-500">Need access? Ask your administrator to create your account.</p>
      </div>
    </div>
  </section>
<?php
$extraFoot = '<script src="js/login.js"></script>';
require __DIR__ . '/includes/footer.php';
?>
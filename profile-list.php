<?php
/**
 * Profile list — DataTables 3 demo (static data, no database).
 * Later: replace demoProfiles() with getProfiles() (dal/dal_profile.php). Same array shape, nothing else changes.
 */
require_once __DIR__ . '/dal/dal_demo.php';

$pageTitle = 'Profile List';
$profiles  = demoProfiles();

/** "Shree Ganesh Traders" -> "SG" */
function initials(string $name): string
{
    preg_match_all('/(?<![\p{L}\p{M}])\p{L}/u', $name, $m);
    return strtoupper(implode('', array_slice($m[0], 0, 2)));
}

// DataTables 3.1.7 (core, no jQuery) + Responsive 4.1.1 + Select 4.1.1 + Buttons 4.1.4 (column visibility)
$cdn = 'https://cdn.jsdelivr.net/npm/';
$extraHead = '
  <link rel="stylesheet" href="' . $cdn . 'datatables.net-dt@3.1.7/css/dataTables.dataTables.min.css">
  <link rel="stylesheet" href="' . $cdn . 'datatables.net-responsive-dt@4.1.1/css/responsive.dataTables.min.css">
  <link rel="stylesheet" href="' . $cdn . 'datatables.net-select-dt@4.1.1/css/select.dataTables.min.css">
  <link rel="stylesheet" href="' . $cdn . 'datatables.net-buttons-dt@4.1.4/css/buttons.dataTables.min.css">';
$extraFoot = '
  <script src="' . $cdn . 'datatables.net@3.1.7/js/dataTables.min.js"></script>
  <script src="' . $cdn . 'datatables.net-responsive@4.1.1/js/dataTables.responsive.min.js"></script>
  <script src="' . $cdn . 'datatables.net-select@4.1.1/js/dataTables.select.min.js"></script>
  <script src="' . $cdn . 'datatables.net-buttons@4.1.4/js/dataTables.buttons.min.js"></script>
  <script src="' . $cdn . 'datatables.net-buttons@4.1.4/js/buttons.colVis.min.js"></script>
  <script src="js/profile-list.js"></script>';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/sidebar.php';
require __DIR__ . '/includes/header.php';
?>
<div class="mx-auto max-w-7xl">
  <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-3">
      <label for="typeFilter" class="text-[13px] font-medium text-stone-700">Profile type</label>
      <select id="typeFilter" class="<?= INPUT_CLS ?> h-10 w-40">
        <option value="">All types</option>
        <option value="Party">Party</option>
        <option value="Broker">Broker</option>
      </select>
    </div>
    <a href="profile-form.php" class="<?= BTN_PRIMARY ?>"><?= icon('plus', 'h-4 w-4') ?>New profile</a>
  </div>

  <div class="rounded-lg border border-stone-200 bg-white p-4">
    <!-- 1. A plain HTML table. DataTables adds checkboxes, search, sorting, paging, column picker and responsive behaviour. -->
    <table id="profileTable" class="display w-full">
      <thead>
        <tr>
          <th></th><th>Profile</th><th>Type</th><th>Location</th><th>Mobile</th><th>Email</th><th>TDS</th><th>PAN</th><th>GST</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($profiles as $p):
          $moreM = count($p['mobiles']) - 1;
          $moreE = count($p['emails']) - 1;
          $party = $p['profile_type'] === 'Party'; ?>
        <tr>
          <td></td>
          <td>
            <div class="flex items-center gap-3">
              <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-50 text-xs font-semibold text-brand-700 ring-1 ring-brand-200"><?= e(initials($p['profile_name'])) ?></span>
              <div class="min-w-0"><div class="font-medium text-stone-900"><?= e($p['profile_name']) ?></div><div class="font-mono text-xs text-stone-400"><?= e($p['code']) ?></div></div>
            </div>
          </td>
          <td><span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 <?= $party ? 'bg-brand-50 text-brand-700 ring-brand-200' : 'bg-amber-50 text-amber-700 ring-amber-200' ?>"><?= e($p['profile_type']) ?></span></td>
          <td><div class="text-stone-900"><?= e($p['perm_city']) ?></div><div class="text-xs text-stone-500"><?= e($p['perm_state']) ?></div></td>
          <td><?= e($p['mobiles'][0] ?? '') ?><?= $moreM > 0 ? ' <span class="rounded bg-stone-100 px-1.5 py-0.5 text-xs text-stone-500">+' . $moreM . '</span>' : '' ?></td>
          <td><?= e($p['emails'][0] ?? '') ?><?= $moreE > 0 ? ' <span class="rounded bg-stone-100 px-1.5 py-0.5 text-xs text-stone-500">+' . $moreE . '</span>' : '' ?></td>
          <td><span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 <?= $p['tds'] ? 'bg-brand-50 text-brand-700 ring-brand-200' : 'bg-stone-50 text-stone-500 ring-stone-200' ?>"><?= $p['tds'] ? 'Yes' : 'No' ?></span></td>
          <td class="font-mono text-[13px]"><?= e($p['pan']) ?></td>
          <td class="font-mono text-[13px]"><?= $p['gst'] !== '' ? e($p['gst']) : '<span class="text-stone-400">—</span>' ?></td>
          <td><a href="profile-form.php?id=<?= (int)$p['id'] ?>" title="Edit" aria-label="Edit <?= e($p['profile_name']) ?>" class="inline-flex h-8 w-8 items-center justify-center rounded-md text-stone-500 hover:bg-stone-100 hover:text-brand-700"><?= icon('pencil', 'h-4 w-4') ?></a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
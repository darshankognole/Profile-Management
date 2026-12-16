<?php
require_once __DIR__ . '/dal/dal_profile.php';

$pageTitle = 'Profile List';
$profiles  = [];
$dbError   = '';

try {
    $profiles = getProfiles();
} catch (Throwable $e) {
    error_log('profile-list: ' . $e->getMessage());
    $dbError = 'Could not load profiles. Please check the database connection and profile table.';
}

$extraHead = '
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">';

$extraFoot = '
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="js/profile-list.js"></script>';

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/sidebar.php';
require __DIR__ . '/includes/header.php';
?>

<div class="mx-auto max-w-7xl">

    <?php if ($dbError !== ''): ?>
        <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            <?= e($dbError) ?>
        </div>
    <?php endif; ?>

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

        <div class="flex items-center gap-3">
            <label for="typeFilter" class="text-[13px] font-medium text-stone-700">
                Profile type
            </label>

            <select id="typeFilter" class="<?= INPUT_CLS ?> h-10 w-40">
                <option value="">All types</option>
                <option value="Party">Party</option>
                <option value="Broker">Broker</option>
            </select>
        </div>

        <div class="flex items-center gap-3">

            <div class="inline-flex rounded-md border border-stone-300 bg-white p-0.5"
                 role="group"
                 aria-label="View mode">

                <button
                    type="button"
                    data-view="table"
                    aria-pressed="true"
                    class="inline-flex h-8 items-center gap-1.5 rounded px-3 text-[13px] font-medium text-stone-600 transition hover:bg-stone-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 aria-pressed:bg-brand-600 aria-pressed:text-white aria-pressed:hover:bg-brand-600">
                    <?= icon('table', 'h-4 w-4') ?>
                    Table
                </button>

                <button
                    type="button"
                    data-view="card"
                    aria-pressed="false"
                    class="inline-flex h-8 items-center gap-1.5 rounded px-3 text-[13px] font-medium text-stone-600 transition hover:bg-stone-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 aria-pressed:bg-brand-600 aria-pressed:text-white aria-pressed:hover:bg-brand-600">
                    <?= icon('grid', 'h-4 w-4') ?>
                    Cards
                </button>

            </div>

            <a href="profile-form.php" class="<?= BTN_PRIMARY ?>">
                <?= icon('plus', 'h-4 w-4') ?>
                New profile
            </a>

        </div>
    </div>

    <div class="rounded-lg border border-stone-200 bg-white">

        <table id="profileTable" class="w-full" width="100%">

            <thead>
                <tr>
                    <th>Profile</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>TDS</th>
                    <th>PAN</th>
                    <th>GST</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($profiles as $profile):

                    $mobiles = $profile['mobiles'] ?? [];
                    $emails  = $profile['emails'] ?? [];

                    $more_mobiles = max(0, count($mobiles) - 1);
                    $more_emails  = max(0, count($emails) - 1);

                    $profile_id   = (int)$profile['profile_id'];
                    $profile_name = $profile['profile_name'] ?? '';
                    $profile_type = $profile['profile_type'] ?? '';

                ?>

                    <tr>

                        <td>
                            <div class="font-medium text-stone-900">
                                <?= e($profile_name) ?>
                            </div>

                            <div class="font-mono text-xs text-stone-400">
                                <?= e($profile['code'] ?? '') ?>
                            </div>
                        </td>

                        <td>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="h-1.5 w-1.5 rounded-full <?= $profile_type === 'Party' ? 'bg-brand-600' : 'bg-gold' ?>"></span>
                                <?= e($profile_type) ?>
                            </span>
                        </td>

                        <td>
                            <?= e($profile['perm_city'] ?? '') ?>,
                            <?= e($profile['perm_state'] ?? '') ?>
                        </td>

                        <td>
                            <?= e($mobiles[0] ?? '') ?>

                            <?php if ($more_mobiles > 0): ?>
                                <span class="text-xs text-stone-400">
                                    +<?= $more_mobiles ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?= e($emails[0] ?? '') ?>

                            <?php if ($more_emails > 0): ?>
                                <span class="text-xs text-stone-400">
                                    +<?= $more_emails ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="<?= !empty($profile['tds']) ? 'font-medium text-brand-700' : 'text-stone-500' ?>">
                            <?= !empty($profile['tds']) ? 'Yes' : 'No' ?>
                        </td>

                        <td class="font-mono text-[13px]">
                            <?= e($profile['pan'] ?? '') ?>
                        </td>

                        <td class="font-mono text-[13px]">
                            <?php if (!empty($profile['gst'])): ?>
                                <?= e($profile['gst']) ?>
                            <?php else: ?>
                                <span class="text-stone-400">—</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <div class="flex justify-end gap-1">

                                <a
                                    href="profile-form.php?profile_id=<?= $profile_id ?>"
                                    title="Edit"
                                    aria-label="Edit <?= e($profile_name) ?>"
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-md text-stone-500 hover:bg-stone-100 hover:text-brand-700">
                                    <?= icon('pencil', 'h-4 w-4') ?>
                                </a>

                                <button
                                    type="button"
                                    data-delete-profile-id="<?= $profile_id ?>"
                                    data-profile-name="<?= e($profile_name) ?>"
                                    title="Delete"
                                    aria-label="Delete <?= e($profile_name) ?>"
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-md text-stone-500 hover:bg-red-50 hover:text-red-600">
                                    <?= icon('trash', 'h-4 w-4') ?>
                                </button>

                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>
    </div>
</div>

<dialog id="confirmDlg"
        class="w-[calc(100%-2rem)] max-w-md rounded-lg border border-stone-200 bg-white p-0 text-stone-800 shadow-xl backdrop:bg-black/40">

    <form method="dialog">

        <div class="p-5">
            <h2 class="text-base font-semibold text-stone-900">
                Delete this profile?
            </h2>

            <p class="mt-2 text-sm text-stone-600">
                <span id="dlgName" class="font-medium"></span>
                will be removed permanently. This action cannot be undone.
            </p>
        </div>

        <div class="flex justify-end gap-2 border-t border-stone-200 bg-stone-50 px-5 py-3">

            <button value="cancel" class="<?= BTN_SECONDARY ?>">
                Cancel
            </button>

            <button
                value="confirm"
                class="inline-flex h-10 items-center justify-center rounded-md bg-red-600 px-4 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2">
                Delete profile
            </button>

        </div>

    </form>
</dialog>

<?php require __DIR__ . '/includes/footer.php'; ?>
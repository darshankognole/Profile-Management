<?php
// require_once __DIR__ . '/dal/dal_profile.php';

$editId  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$profile = [];                       // read by field() in includes/components.php
$loadError = '';
// if ($editId > 0) {
//     try {
//         $profile = getProfileById($editId) ?? [];
//         if (!$profile) $loadError = 'That profile was not found. You are creating a new one.';
//     } catch (Throwable $e) {
//         error_log('profile-form: ' . $e->getMessage());
//         $loadError = 'Could not load the profile (database unavailable).';
//     }
// }
if (!$profile) $editId = 0;
$pageTitle = $editId ? 'Edit Profile' : 'New Profile';

// $states  = PROFILE_STATES;
$states  = [
    'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat',
    'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh',
    'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab',
    'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand',
    'West Bengal', 'Andaman and Nicobar Islands', 'Chandigarh',
    'Dadra and Nagar Haveli and Daman and Diu', 'Delhi', 'Jammu and Kashmir', 'Ladakh',
    'Lakshadweep', 'Puducherry',
];;
$mobiles = $profile['mobiles'] ?? [''];
$emails  = $profile['emails']  ?? [''];
if (!$mobiles) $mobiles = [''];
if (!$emails)  $emails  = [''];
$tdsOn   = !empty($profile['tds']);

$extraFoot = '<script src="js/profile-form.js"></script>';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/sidebar.php';
require __DIR__ . '/includes/header.php';
?>
<?php if ($loadError): ?>
<div class="mx-auto mb-4 max-w-5xl rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert"><?= e($loadError) ?></div>
<?php endif; ?>
<form id="profileForm" method="post" action="profile-form.php" novalidate class="mx-auto max-w-5xl">
  <input type="hidden" id="profile_id" name="profile_id" value="<?= (int)$editId ?>">
  <div class="space-y-5">

    <?php sectionOpen('Profile information', 'Who this profile is and how it is classified.'); ?>
      <div class="grid gap-4 sm:grid-cols-2">
        <?php
        field('Profile type', 'profile_type', ['type' => 'select', 'options' => ['Party', 'Broker']]);
        field('Profile name', 'profile_name', ['rule' => 'name', 'placeholder' => 'Name as per PAN / registration', 'maxlength' => 100]);
        ?>
      </div>
    <?php sectionClose(); ?>

    <?php sectionOpen('Address information', 'Permanent address is mandatory. Temporary address can reuse it.'); ?>
      <h3 class="mb-3 text-sm font-medium text-stone-900">Permanent address</h3>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <?php
        field('Address', 'perm_address', ['type' => 'textarea', 'rule' => 'address', 'span' => 'sm:col-span-2 lg:col-span-4', 'placeholder' => 'House / building, street, area', 'maxlength' => 250]);
        field('PIN code', 'perm_pin', ['rule' => 'pin', 'digits' => true, 'maxlength' => 6, 'inputmode' => 'numeric', 'placeholder' => '6 digits']);
        field('City', 'perm_city', ['rule' => 'location', 'maxlength' => 50]);
        field('District', 'perm_district', ['rule' => 'location', 'maxlength' => 50]);
        field('State', 'perm_state', ['type' => 'select', 'options' => $states]);
        ?>
      </div>

      <div class="my-6 flex flex-wrap items-center justify-between gap-3 border-t border-stone-200 pt-5">
        <h3 class="text-sm font-medium text-stone-900">Temporary address</h3>
        <label class="inline-flex cursor-pointer items-center gap-2 text-[13px] text-stone-700">
          <input type="checkbox" id="sameAddress" name="same_address" value="1" class="h-4 w-4 cursor-pointer accent-brand-600">
          Same as permanent address
        </label>
      </div>
      <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <?php
        field('Address', 'temp_address', ['type' => 'textarea', 'rule' => 'address', 'span' => 'sm:col-span-2 lg:col-span-4', 'placeholder' => 'House / building, street, area', 'maxlength' => 250]);
        field('PIN code', 'temp_pin', ['rule' => 'pin', 'digits' => true, 'maxlength' => 6, 'inputmode' => 'numeric', 'placeholder' => '6 digits']);
        field('City', 'temp_city', ['rule' => 'location', 'maxlength' => 50]);
        field('District', 'temp_district', ['rule' => 'location', 'maxlength' => 50]);
        field('State', 'temp_state', ['type' => 'select', 'options' => $states]);
        ?>
      </div>
    <?php sectionClose(); ?>

    <?php sectionOpen('Contact information', 'At least one mobile number and one email. Add more if needed (up to 5 each).'); ?>
      <div class="grid gap-8 lg:grid-cols-2">
        <?php foreach (['mobile' => ['Mobile numbers', $mobiles, 'Add mobile number'], 'email' => ['Email addresses', $emails, 'Add email address']] as $kind => [$title, $vals, $addLabel]): ?>
        <div>
          <div class="mb-1.5 flex items-center justify-between">
            <span class="text-[13px] font-medium text-stone-700"><?= $title ?> <span class="text-red-600" aria-hidden="true">*</span></span>
            <span class="text-xs text-stone-400" data-count="<?= $kind ?>"></span>
          </div>
          <div class="space-y-3" data-list="<?= $kind ?>">
            <?php foreach ($vals as $i => $v) contactRow($kind, (string)$v, $i > 0); ?>
          </div>
          <button type="button" data-add="<?= $kind ?>" class="mt-3 inline-flex items-center gap-1.5 rounded-md px-1 py-1 text-[13px] font-medium text-brand-700 hover:text-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 disabled:cursor-not-allowed disabled:text-stone-400">
            <?= icon('plus', 'h-4 w-4') ?><?= $addLabel ?>
          </button>
          <template id="tpl-<?= $kind ?>"><?php contactRow($kind, '', true); ?></template>
        </div>
        <?php endforeach; ?>
      </div>
    <?php sectionClose(); ?>

    <?php sectionOpen('Tax information', 'Used for TDS deduction and invoicing.'); ?>
      <div class="mb-5 flex items-center justify-between gap-4 rounded-md border border-stone-200 bg-stone-50 px-4 py-3">
        <div>
          <p class="text-sm font-medium text-stone-900">TDS applicable</p>
          <p class="text-xs text-stone-500">Deduct tax at source on payments to this profile.</p>
        </div>
        <label class="flex cursor-pointer items-center gap-3">
          <span id="tdsLabel" class="w-8 text-right text-sm font-medium text-stone-700"><?= $tdsOn ? 'Yes' : 'No' ?></span>
          <input type="checkbox" id="tds" name="tds" value="1" role="switch" class="peer sr-only" <?= $tdsOn ? 'checked' : '' ?>>
          <span class="relative h-6 w-11 rounded-full bg-stone-300 transition-colors after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:bg-brand-600 peer-checked:after:translate-x-5 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-600 peer-focus-visible:ring-offset-2"></span>
        </label>
      </div>
      <div class="grid gap-4 sm:grid-cols-2">
        <?php
        field('PAN number', 'pan', ['rule' => 'pan', 'maxlength' => 10, 'upper' => true, 'placeholder' => 'ABCDE1234F', 'hint' => 'Format: 5 letters, 4 digits, 1 letter']);
        field('GST number', 'gst', ['rule' => 'gst', 'required' => false, 'maxlength' => 15, 'upper' => true, 'placeholder' => '27ABCDE1234F1Z5', 'hint' => '15-character GSTIN. A valid GSTIN fills the PAN automatically.']);
        ?>
      </div>
    <?php sectionClose(); ?>
  </div>

  <div class="sticky bottom-0 z-10 -mx-4 mt-6 flex flex-col-reverse gap-2 border-t border-stone-200 bg-white px-4 py-3 sm:-mx-6 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:-mx-8 lg:px-8">
    <p class="text-xs text-stone-500"><span class="text-red-600">*</span> Required fields</p>
    <div class="flex flex-col-reverse gap-2 sm:flex-row">
      <a href="profile-list.php" class="<?= BTN_SECONDARY ?>">Cancel</a>
      <button type="reset" class="<?= BTN_SECONDARY ?>">Reset</button>
      <button type="submit" id="submitBtn" class="<?= BTN_PRIMARY ?>"><?= icon('check', 'h-4 w-4') ?><span id="submitLabel">Save profile</span></button>
    </div>
  </div>
</form>

<pre id="output" class="mx-auto mt-6 max-w-5xl overflow-x-auto rounded-md border border-stone-200 bg-stone-50 p-4 text-xs text-stone-800 hidden"></pre>
<?php require __DIR__ . '/includes/footer.php'; ?>
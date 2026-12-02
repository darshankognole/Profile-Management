
<?php
/**
 * Reusable Form Checkbox Component
 *
 * Optional:
 * $checkboxId
 * $checkboxName
 * $checkboxValue
 * $checkboxLabel
 * $checkboxChecked
 * $checkboxClass
 * $checkboxAttributes
 * $checkboxErrorId
 */

$checkboxId = $checkboxId ?? '';
$checkboxName = $checkboxName ?? '';
$checkboxValue = $checkboxValue ?? '1';
$checkboxLabel = $checkboxLabel ?? '';
$checkboxChecked = $checkboxChecked ?? false;
$checkboxClass = $checkboxClass ?? '';
$checkboxAttributes = $checkboxAttributes ?? [];
$checkboxErrorId = $checkboxErrorId ?? '';

$defaultClass = 'w3-check';

$finalClass = trim($defaultClass . ' ' . $checkboxClass);
?>

<label>

    <input
        type="checkbox"
        class="<?php echo htmlspecialchars($finalClass, ENT_QUOTES, 'UTF-8'); ?>"
        <?php if ($checkboxId !== ''): ?>
            id="<?php echo htmlspecialchars($checkboxId, ENT_QUOTES, 'UTF-8'); ?>"
        <?php endif; ?>
        <?php if ($checkboxName !== ''): ?>
            name="<?php echo htmlspecialchars($checkboxName, ENT_QUOTES, 'UTF-8'); ?>"
        <?php endif; ?>
        value="<?php echo htmlspecialchars((string)$checkboxValue, ENT_QUOTES, 'UTF-8'); ?>"
        <?php echo $checkboxChecked ? 'checked' : ''; ?>

        <?php foreach ($checkboxAttributes as $attribute => $value): ?>
            <?php if ($value === true): ?>
                <?php echo htmlspecialchars($attribute, ENT_QUOTES, 'UTF-8'); ?>
            <?php elseif ($value !== false && $value !== null): ?>
                <?php echo htmlspecialchars($attribute, ENT_QUOTES, 'UTF-8'); ?>="<?php echo htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?>"
            <?php endif; ?>
        <?php endforeach; ?>
    >

    <?php echo htmlspecialchars($checkboxLabel, ENT_QUOTES, 'UTF-8'); ?>

</label>

<?php if ($checkboxErrorId !== ''): ?>
    <div
        class="w3-text-red w3-small w3-hide"
        id="<?php echo htmlspecialchars($checkboxErrorId, ENT_QUOTES, 'UTF-8'); ?>">
    </div>
<?php endif; ?>

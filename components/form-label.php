
<?php
/**
 * Reusable Form Label Component
 *
 * Required:
 * $labelText
 *
 * Optional:
 * $labelFor
 * $labelRequired
 * $labelClass
 */

$labelText = $labelText ?? '';
$labelFor = $labelFor ?? '';
$labelRequired = $labelRequired ?? false;
$labelClass = $labelClass ?? '';

$finalClass = trim($labelClass);
?>

<label
    <?php if ($labelFor !== ''): ?>
        for="<?php echo htmlspecialchars($labelFor, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>
    <?php if ($finalClass !== ''): ?>
        class="<?php echo htmlspecialchars($finalClass, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>>

    <b>
        <?php echo htmlspecialchars($labelText, ENT_QUOTES, 'UTF-8'); ?>

        <?php if ($labelRequired): ?>
            <span class="w3-text-red" aria-hidden="true">*</span>
        <?php endif; ?>
    </b>

</label>

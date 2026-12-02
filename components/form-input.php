
<?php
/**
 * Reusable Form Input Component
 *
 * Optional:
 * $inputId
 * $inputName
 * $inputType
 * $inputValue
 * $inputPlaceholder
 * $inputClass
 * $inputAttributes
 * $inputHint
 * $inputErrorId
 */

$inputId = $inputId ?? '';
$inputName = $inputName ?? '';
$inputType = $inputType ?? 'text';
$inputValue = $inputValue ?? null;
$inputPlaceholder = $inputPlaceholder ?? '';
$inputClass = $inputClass ?? '';
$inputAttributes = $inputAttributes ?? [];
$inputHint = $inputHint ?? '';
$inputErrorId = $inputErrorId ?? '';

$defaultClass = 'w3-input w3-border w3-round-large';

$finalClass = trim($defaultClass . ' ' . $inputClass);
?>

<input
    type="<?php echo htmlspecialchars($inputType, ENT_QUOTES, 'UTF-8'); ?>"
    class="<?php echo htmlspecialchars($finalClass, ENT_QUOTES, 'UTF-8'); ?>"
    <?php if ($inputId !== ''): ?>
        id="<?php echo htmlspecialchars($inputId, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>
    <?php if ($inputName !== ''): ?>
        name="<?php echo htmlspecialchars($inputName, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>
    <?php if ($inputValue !== null): ?>
        value="<?php echo htmlspecialchars((string)$inputValue, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>
    <?php if ($inputPlaceholder !== ''): ?>
        placeholder="<?php echo htmlspecialchars($inputPlaceholder, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>

    <?php foreach ($inputAttributes as $attribute => $value): ?>
        <?php if ($value === true): ?>
            <?php echo htmlspecialchars($attribute, ENT_QUOTES, 'UTF-8'); ?>
        <?php elseif ($value !== false && $value !== null): ?>
            <?php echo htmlspecialchars($attribute, ENT_QUOTES, 'UTF-8'); ?>="<?php echo htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?>"
        <?php endif; ?>
    <?php endforeach; ?>
>

<?php if ($inputHint !== ''): ?>
    <div class="w3-small w3-text-grey">
        <?php echo htmlspecialchars($inputHint, ENT_QUOTES, 'UTF-8'); ?>
    </div>
<?php endif; ?>

<?php if ($inputErrorId !== ''): ?>
    <div
        class="w3-text-red w3-small w3-hide"
        id="<?php echo htmlspecialchars($inputErrorId, ENT_QUOTES, 'UTF-8'); ?>">
    </div>
<?php endif; ?>

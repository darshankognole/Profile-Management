
<?php
/**
 * Reusable Form Textarea Component
 *
 * Optional:
 * $textareaId
 * $textareaName
 * $textareaValue
 * $textareaPlaceholder
 * $textareaRows
 * $textareaClass
 * $textareaAttributes
 * $textareaErrorId
 */

$textareaId = $textareaId ?? '';
$textareaName = $textareaName ?? '';
$textareaValue = $textareaValue ?? '';
$textareaPlaceholder = $textareaPlaceholder ?? '';
$textareaRows = $textareaRows ?? 3;
$textareaClass = $textareaClass ?? '';
$textareaAttributes = $textareaAttributes ?? [];
$textareaErrorId = $textareaErrorId ?? '';

$defaultClass = 'w3-input w3-border w3-round-large';

$finalClass = trim($defaultClass . ' ' . $textareaClass);
?>

<textarea
    class="<?php echo htmlspecialchars($finalClass, ENT_QUOTES, 'UTF-8'); ?>"
    rows="<?php echo (int)$textareaRows; ?>"
    <?php if ($textareaId !== ''): ?>
        id="<?php echo htmlspecialchars($textareaId, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>
    <?php if ($textareaName !== ''): ?>
        name="<?php echo htmlspecialchars($textareaName, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>
    <?php if ($textareaPlaceholder !== ''): ?>
        placeholder="<?php echo htmlspecialchars($textareaPlaceholder, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>

    <?php foreach ($textareaAttributes as $attribute => $value): ?>
        <?php if ($value === true): ?>
            <?php echo htmlspecialchars($attribute, ENT_QUOTES, 'UTF-8'); ?>
        <?php elseif ($value !== false && $value !== null): ?>
            <?php echo htmlspecialchars($attribute, ENT_QUOTES, 'UTF-8'); ?>="<?php echo htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?>"
        <?php endif; ?>
    <?php endforeach; ?>
><?php echo htmlspecialchars($textareaValue, ENT_QUOTES, 'UTF-8'); ?></textarea>

<?php if ($textareaErrorId !== ''): ?>
    <div
        class="w3-text-red w3-small w3-hide"
        id="<?php echo htmlspecialchars($textareaErrorId, ENT_QUOTES, 'UTF-8'); ?>">
    </div>
<?php endif; ?>

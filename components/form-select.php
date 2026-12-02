
<?php
/**
 * Reusable Form Select Component
 *
 * Required:
 * $selectOptions
 *
 * Optional:
 * $selectId
 * $selectName
 * $selectClass
 * $selectPlaceholder
 * $selectValue
 * $selectAttributes
 * $selectErrorId
 */

$selectId = $selectId ?? '';
$selectName = $selectName ?? '';
$selectClass = $selectClass ?? '';
$selectPlaceholder = $selectPlaceholder ?? '';
$selectValue = $selectValue ?? '';
$selectOptions = $selectOptions ?? [];
$selectAttributes = $selectAttributes ?? [];
$selectErrorId = $selectErrorId ?? '';

$defaultClass = 'w3-input w3-border w3-round-large';

$finalClass = trim($defaultClass . ' ' . $selectClass);
?>

<select
    class="<?php echo htmlspecialchars($finalClass, ENT_QUOTES, 'UTF-8'); ?>"
    <?php if ($selectId !== ''): ?>
        id="<?php echo htmlspecialchars($selectId, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>
    <?php if ($selectName !== ''): ?>
        name="<?php echo htmlspecialchars($selectName, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>

    <?php foreach ($selectAttributes as $attribute => $value): ?>
        <?php if ($value === true): ?>
            <?php echo htmlspecialchars($attribute, ENT_QUOTES, 'UTF-8'); ?>
        <?php elseif ($value !== false && $value !== null): ?>
            <?php echo htmlspecialchars($attribute, ENT_QUOTES, 'UTF-8'); ?>="<?php echo htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?>"
        <?php endif; ?>
    <?php endforeach; ?>
>

    <?php if ($selectPlaceholder !== ''): ?>
        <option value="">
            <?php echo htmlspecialchars($selectPlaceholder, ENT_QUOTES, 'UTF-8'); ?>
        </option>
    <?php endif; ?>

    <?php foreach ($selectOptions as $value => $label): ?>

        <option
            value="<?php echo htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?>"
            <?php echo ((string)$selectValue === (string)$value) ? 'selected' : ''; ?>>

            <?php echo htmlspecialchars((string)$label, ENT_QUOTES, 'UTF-8'); ?>

        </option>

    <?php endforeach; ?>

</select>

<?php if ($selectErrorId !== ''): ?>
    <div
        class="w3-text-red w3-small w3-hide"
        id="<?php echo htmlspecialchars($selectErrorId, ENT_QUOTES, 'UTF-8'); ?>">
    </div>
<?php endif; ?>

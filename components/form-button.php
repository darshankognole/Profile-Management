
<?php
/**
 * Reusable Form Button Component
 *
 * Optional:
 * $buttonId
 * $buttonType
 * $buttonText
 * $buttonClass
 * $buttonAttributes
 */

$buttonId = $buttonId ?? '';
$buttonType = $buttonType ?? 'button';
$buttonText = $buttonText ?? 'Button';
$buttonClass = $buttonClass ?? '';
$buttonAttributes = $buttonAttributes ?? [];

$defaultClass = 'w3-button w3-blue w3-hover-blue w3-round';

$finalClass = trim($defaultClass . ' ' . $buttonClass);
?>

<button
    type="<?php echo htmlspecialchars($buttonType, ENT_QUOTES, 'UTF-8'); ?>"
    class="<?php echo htmlspecialchars($finalClass, ENT_QUOTES, 'UTF-8'); ?>"
    <?php if ($buttonId !== ''): ?>
        id="<?php echo htmlspecialchars($buttonId, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>

    <?php foreach ($buttonAttributes as $attribute => $value): ?>
        <?php if ($value === true): ?>
            <?php echo htmlspecialchars($attribute, ENT_QUOTES, 'UTF-8'); ?>
        <?php elseif ($value !== false && $value !== null): ?>
            <?php echo htmlspecialchars($attribute, ENT_QUOTES, 'UTF-8'); ?>="<?php echo htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?>"
        <?php endif; ?>
    <?php endforeach; ?>
>

    <?php echo htmlspecialchars($buttonText, ENT_QUOTES, 'UTF-8'); ?>

</button>

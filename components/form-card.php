
<?php
/**
 * Reusable Form Card Component
 *
 * Optional:
 * $cardId
 * $cardClass
 * $cardContent
 */

$cardId = $cardId ?? '';
$cardClass = $cardClass ?? '';
$cardContent = $cardContent ?? '';

$defaultClass = 'w3-white w3-card w3-round-large w3-padding-large w3-margin-bottom';

$finalClass = trim($defaultClass . ' ' . $cardClass);
?>

<div
    <?php if ($cardId !== ''): ?>
        id="<?php echo htmlspecialchars($cardId, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>
    class="<?php echo htmlspecialchars($finalClass, ENT_QUOTES, 'UTF-8'); ?>">

    <?php echo $cardContent; ?>

</div>

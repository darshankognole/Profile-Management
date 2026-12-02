
<?php
/**
 * Reusable Form Group Component
 *
 * Optional:
 * $groupId
 * $groupClass
 * $groupContent
 */

$groupId = $groupId ?? '';
$groupClass = $groupClass ?? '';
$groupContent = $groupContent ?? '';

$defaultClass = 'w3-half w3-mobile w3-margin-bottom';

$finalClass = trim($defaultClass . ' ' . $groupClass);
?>

<div
    <?php if ($groupId !== ''): ?>
        id="<?php echo htmlspecialchars($groupId, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>
    class="<?php echo htmlspecialchars($finalClass, ENT_QUOTES, 'UTF-8'); ?>">

    <?php echo $groupContent; ?>

</div>

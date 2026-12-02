
<?php
/**
 * Reusable Form Section Component
 *
 * Required:
 * $sectionTitle
 *
 * Optional:
 * $sectionId
 * $sectionNumber
 * $sectionContent
 * $sectionClass
 */

$sectionId = $sectionId ?? '';
$sectionTitle = $sectionTitle ?? 'Section Title';
$sectionNumber = $sectionNumber ?? '';
$sectionContent = $sectionContent ?? '';

$sectionClass = $sectionClass ?? '';

$headingId = $sectionId !== ''
    ? 'h-' . $sectionId
    : 'form-section-heading';

$defaultClass = 'w3-white w3-card w3-round-large w3-padding-large w3-margin-bottom';

$finalClass = trim($defaultClass . ' ' . $sectionClass);
?>

<section
    <?php if ($sectionId !== ''): ?>
        id="<?php echo htmlspecialchars($sectionId, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>
    class="<?php echo htmlspecialchars($finalClass, ENT_QUOTES, 'UTF-8'); ?>"
    aria-labelledby="<?php echo htmlspecialchars($headingId, ENT_QUOTES, 'UTF-8'); ?>">

    <h2
        id="<?php echo htmlspecialchars($headingId, ENT_QUOTES, 'UTF-8'); ?>"
        class="w3-large w3-text-dark-grey w3-border-bottom w3-border-light-grey w3-padding-16 w3-margin-bottom">

        <b>
            <?php if ($sectionNumber !== ''): ?>
                <?php echo htmlspecialchars($sectionNumber, ENT_QUOTES, 'UTF-8'); ?>.
            <?php endif; ?>

            <?php echo htmlspecialchars($sectionTitle, ENT_QUOTES, 'UTF-8'); ?>
        </b>

    </h2>

    <?php echo $sectionContent; ?>

</section>


<?php
/**
 * Reusable Form Radio Component
 *
 * Required:
 * $radioOptions
 *
 * Optional:
 * $radioName
 * $radioSelected
 * $radioClass
 * $radioDirection
 * $radioAttributes
 */

$radioName = $radioName ?? '';
$radioSelected = $radioSelected ?? '';
$radioOptions = $radioOptions ?? [];
$radioClass = $radioClass ?? '';
$radioDirection = $radioDirection ?? 'w3-margin-right';
$radioAttributes = $radioAttributes ?? [];

?>

<div>

    <?php foreach ($radioOptions as $value => $label): ?>

        <label class="<?php echo htmlspecialchars($radioDirection, ENT_QUOTES, 'UTF-8'); ?>">

            <input
                type="radio"
                class="w3-radio <?php echo htmlspecialchars($radioClass, ENT_QUOTES, 'UTF-8'); ?>"
                name="<?php echo htmlspecialchars($radioName, ENT_QUOTES, 'UTF-8'); ?>"
                value="<?php echo htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?>"
                <?php echo ((string)$radioSelected === (string)$value) ? 'checked' : ''; ?>

                <?php foreach ($radioAttributes as $attribute => $attributeValue): ?>
                    <?php if ($attributeValue === true): ?>
                        <?php echo htmlspecialchars($attribute, ENT_QUOTES, 'UTF-8'); ?>
                    <?php elseif ($attributeValue !== false && $attributeValue !== null): ?>
                        <?php echo htmlspecialchars($attribute, ENT_QUOTES, 'UTF-8'); ?>="<?php echo htmlspecialchars((string)$attributeValue, ENT_QUOTES, 'UTF-8'); ?>"
                    <?php endif; ?>
                <?php endforeach; ?>
            >

            <?php echo htmlspecialchars((string)$label, ENT_QUOTES, 'UTF-8'); ?>

        </label>

    <?php endforeach; ?>

</div>

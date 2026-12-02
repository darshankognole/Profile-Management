
<?php
/**
 * Reusable Form Switch Component
 *
 * Optional:
 * $switchId
 * $switchLabel
 * $switchName
 * $switchValue
 * $switchChecked
 * $switchNoText
 * $switchYesText
 * $switchClass
 */

$switchId = $switchId ?? 'formSwitch';
$switchLabel = $switchLabel ?? 'Is applicable?';
$switchName = $switchName ?? 'switch_value';
$switchValue = $switchValue ?? 'yes';
$switchChecked = $switchChecked ?? false;
$switchNoText = $switchNoText ?? 'No';
$switchYesText = $switchYesText ?? 'Yes';
$switchClass = $switchClass ?? '';

$buttonClass = trim(
    'w3-button w3-round-xxlarge w3-padding-small w3-grey w3-hover-grey ' . $switchClass
);

?>

<div class="w3-margin-bottom">

    <div id="<?php echo htmlspecialchars($switchId, ENT_QUOTES, 'UTF-8'); ?>Label">
        <b><?php echo htmlspecialchars($switchLabel, ENT_QUOTES, 'UTF-8'); ?></b>
    </div>

    <div class="w3-margin-top">

        <span
            id="<?php echo htmlspecialchars($switchId, ENT_QUOTES, 'UTF-8'); ?>NoLabel"
            class="<?php echo $switchChecked ? 'w3-text-grey' : 'w3-text-green'; ?> w3-margin-right">

            <?php echo htmlspecialchars($switchNoText, ENT_QUOTES, 'UTF-8'); ?>

        </span>

        <button
            type="button"
            id="<?php echo htmlspecialchars($switchId, ENT_QUOTES, 'UTF-8'); ?>"
            role="switch"
            aria-checked="<?php echo $switchChecked ? 'true' : 'false'; ?>"
            aria-labelledby="<?php echo htmlspecialchars($switchId, ENT_QUOTES, 'UTF-8'); ?>Label"
            class="<?php echo htmlspecialchars($buttonClass, ENT_QUOTES, 'UTF-8'); ?>">
        </button>

        <span
            id="<?php echo htmlspecialchars($switchId, ENT_QUOTES, 'UTF-8'); ?>YesLabel"
            class="<?php echo $switchChecked ? 'w3-text-green' : 'w3-text-grey'; ?> w3-margin-left">

            <?php echo htmlspecialchars($switchYesText, ENT_QUOTES, 'UTF-8'); ?>

        </span>

        <input
            type="hidden"
            name="<?php echo htmlspecialchars($switchName, ENT_QUOTES, 'UTF-8'); ?>"
            id="<?php echo htmlspecialchars($switchId, ENT_QUOTES, 'UTF-8'); ?>Value"
            value="<?php echo htmlspecialchars($switchChecked ? $switchValue : 'no', ENT_QUOTES, 'UTF-8'); ?>">

    </div>

</div>

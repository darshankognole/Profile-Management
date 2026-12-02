
<?php
// ======================================================
// Reusable component loader
// ======================================================
function renderComponent(string $file, array $data = []): void
{
    extract($data);
    include __DIR__ . '/components/' . $file;
}

// ======================================================
// Reusable form component helpers
// ======================================================
function renderLabel(string $text, string $for, bool $required = false): void
{
    renderComponent('form-label.php', [
        'labelText' => $text,
        'labelFor' => $for,
        'labelRequired' => $required
    ]);
}

function renderInput(
    string $id,
    string $name,
    string $type,
    string $placeholder,
    array $attributes = [],
    string $hint = '',
    string $errorId = ''
): void {
    renderComponent('form-input.php', [
        'inputId' => $id,
        'inputName' => $name,
        'inputType' => $type,
        'inputPlaceholder' => $placeholder,
        'inputClass' => 'w3-input w3-border w3-round',
        'inputAttributes' => $attributes,
        'inputHint' => $hint,
        'inputErrorId' => $errorId
    ]);
}

function renderSelect(
    string $id,
    string $name,
    array $options = [],
    string $placeholder = '',
    array $attributes = [],
    string $extraClass = '',
    string $errorId = ''
): void {
    renderComponent('form-select.php', [
        'selectId' => $id,
        'selectName' => $name,
        'selectClass' => trim('w3-input w3-border w3-round ' . $extraClass),
        'selectPlaceholder' => $placeholder,
        'selectOptions' => $options,
        'selectAttributes' => $attributes,
        'selectErrorId' => $errorId
    ]);
}

function renderTextarea(
    string $id,
    string $name,
    string $placeholder,
    array $attributes = [],
    string $errorId = ''
): void {
    renderComponent('form-textarea.php', [
        'textareaId' => $id,
        'textareaName' => $name,
        'textareaPlaceholder' => $placeholder,
        'textareaRows' => $attributes['rows'] ?? 3,
        'textareaClass' => 'w3-input w3-border w3-round',
        'textareaAttributes' => $attributes,
        'textareaErrorId' => $errorId
    ]);
}

function renderCheckbox(
    string $id,
    string $name,
    string $label,
    array $attributes = [],
    string $value = 'yes'
): void {
    renderComponent('form-checkbox.php', [
        'checkboxId' => $id,
        'checkboxName' => $name,
        'checkboxValue' => $value,
        'checkboxLabel' => $label,
        'checkboxClass' => 'w3-check',
        'checkboxAttributes' => $attributes
    ]);
}

function renderGroup(string $content, string $class = 'w3-half w3-mobile w3-margin-bottom'): void
{
    renderComponent('form-group.php', [
        'groupClass' => $class,
        'groupContent' => $content
    ]);
}

function renderSection(
    string $id,
    string $title,
    int $number,
    string $content
): void {
    renderComponent('form-section.php', [
        'sectionId' => $id,
        'sectionTitle' => $title,
        'sectionNumber' => $number,
        'sectionContent' => $content
    ]);
}

function renderButton(
    string $id,
    string $text,
    string $class,
    string $type = 'button'
): void {
    renderComponent('form-button.php', [
        'buttonId' => $id,
        'buttonType' => $type,
        'buttonText' => $text,
        'buttonClass' => $class
    ]);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register Profile</title>

    <!-- W3.CSS -->
    <link rel="stylesheet"
          href="https://www.w3schools.com/w3css/4/w3.css">
</head>

<body class="w3-light-grey">

<main class="w3-content w3-margin-top w3-margin-bottom w3-padding">

    <h1 class="w3-xlarge w3-text-dark-grey">Register Profile</h1>

    <p class="w3-text-grey">
        Fields marked
        <span class="w3-text-red" aria-hidden="true">*</span>
        are required.
    </p>

    <!-- Error summary -->
    <div id="errorSummary"
         class="w3-panel w3-pale-red w3-leftbar w3-border-red w3-round w3-hide"
         tabindex="-1"
         aria-labelledby="errorSummaryTitle">

        <h2 id="errorSummaryTitle" class="w3-large"></h2>
        <ul id="errorList"></ul>
    </div>

    <form id="profileForm" novalidate>

        <!-- ==================================================
             1. PROFILE INFORMATION
        =================================================== -->

        <?php
        ob_start();
        ?>

        <div class="w3-row-padding">

            <?php
            ob_start();
            renderLabel('Profile Type', 'profileType', true);

            renderSelect(
                'profileType',
                'profile_type',
                [
                    'party' => 'Party',
                    'broker' => 'Broker'
                ],
                'Select profile type',
                [
                    'data-rule' => 'select',
                    'data-label' => 'profile type',
                    'aria-describedby' => 'profileType-err',
                    'required' => true
                ],
                '',
                'profileType-err'
            );
            $field = ob_get_clean();

            renderGroup($field);
            ?>

            <?php
            ob_start();
            renderLabel('Profile Name', 'profileName', true);

            renderInput(
                'profileName',
                'profile_name',
                'text',
                'Enter profile name',
                [
                    'maxlength' => 100,
                    'autocomplete' => 'organization',
                    'data-rule' => 'name',
                    'data-label' => 'profile name',
                    'aria-describedby' => 'profileName-err',
                    'required' => true
                ],
                '',
                'profileName-err'
            );
            $field = ob_get_clean();

            renderGroup($field);
            ?>

        </div>

        <?php
        $content = ob_get_clean();

        renderSection(
            'h-profile',
            'Profile Information',
            1,
            $content
        );
        ?>


        <!-- ==================================================
             2. ADDRESS INFORMATION
        =================================================== -->

        <?php
        ob_start();
        ?>

        <!-- Permanent Address -->
        <div role="group" aria-labelledby="permLegend">

            <div id="permLegend"
                 class="w3-text-grey w3-margin-bottom">
                <b>Permanent Address</b>
            </div>

            <div class="w3-row-padding">

                <div class="w3-col w3-margin-bottom">

                    <?php
                    renderLabel('Address', 'permanent_address', true);

                    renderTextarea(
                        'permanent_address',
                        'permanent_address',
                        'House / building, street, area',
                        [
                            'rows' => 3,
                            'maxlength' => 250,
                            'autocomplete' => 'street-address',
                            'data-rule' => 'address',
                            'data-label' => 'permanent address',
                            'aria-describedby' => 'permanent_address-err',
                            'required' => true
                        ],
                        'permanent_address-err'
                    );
                    ?>

                </div>

            </div>

            <div class="w3-row-padding">

                <?php
                // Permanent PIN
                ob_start();
                renderLabel('PIN Code', 'permanent_pin', true);

                renderInput(
                    'permanent_pin',
                    'permanent_pin',
                    'text',
                    '6 digits',
                    [
                        'inputmode' => 'numeric',
                        'maxlength' => 6,
                        'autocomplete' => 'postal-code',
                        'data-rule' => 'pin',
                        'data-digits' => 1,
                        'data-label' => 'permanent PIN code',
                        'aria-describedby' => 'permanent_pin-hint permanent_pin-err',
                        'required' => true
                    ],
                    '',
                    'permanent_pin-err'
                );

                echo '<div class="w3-small w3-text-grey" id="permanent_pin-hint" aria-live="polite"></div>';
                $field = ob_get_clean();

                renderGroup($field, 'w3-quarter w3-mobile w3-margin-bottom');


                // Permanent City
                ob_start();
                renderLabel('City', 'permanent_city', true);

                renderInput(
                    'permanent_city',
                    'permanent_city',
                    'text',
                    'Enter city',
                    [
                        'maxlength' => 50,
                        'autocomplete' => 'address-level2',
                        'data-rule' => 'location',
                        'data-label' => 'permanent city',
                        'aria-describedby' => 'permanent_city-err',
                        'required' => true
                    ],
                    '',
                    'permanent_city-err'
                );
                $field = ob_get_clean();

                renderGroup($field, 'w3-quarter w3-mobile w3-margin-bottom');


                // Permanent District
                ob_start();
                renderLabel('District', 'permanent_district', true);

                renderInput(
                    'permanent_district',
                    'permanent_district',
                    'text',
                    'Enter district',
                    [
                        'maxlength' => 50,
                        'data-rule' => 'location',
                        'data-label' => 'permanent district',
                        'aria-describedby' => 'permanent_district-err',
                        'required' => true
                    ],
                    '',
                    'permanent_district-err'
                );
                $field = ob_get_clean();

                renderGroup($field, 'w3-quarter w3-mobile w3-margin-bottom');


                // Permanent State
                ob_start();
                renderLabel('State', 'permanent_state', true);

                renderSelect(
                    'permanent_state',
                    'permanent_state',
                    [],
                    '',
                    [
                        'autocomplete' => 'address-level1',
                        'data-rule' => 'select',
                        'data-label' => 'permanent state',
                        'aria-describedby' => 'permanent_state-err',
                        'required' => true
                    ],
                    'state-select',
                    'permanent_state-err'
                );
                $field = ob_get_clean();

                renderGroup($field, 'w3-quarter w3-mobile w3-margin-bottom');
                ?>

            </div>

        </div>

        <hr>

        <!-- Temporary Address -->
        <div role="group" aria-labelledby="tempLegend">

            <div id="tempLegend"
                 class="w3-text-grey w3-margin-bottom">
                <b>Temporary Address</b>
            </div>

            <div class="w3-row-padding">

                <div class="w3-col w3-margin-bottom">
                    <?php
                    renderCheckbox(
                        'sameAsPermanent',
                        '',
                        'Same as permanent address'
                    );
                    ?>
                </div>

            </div>

            <div class="w3-row-padding">

                <div class="w3-col w3-margin-bottom">

                    <?php
                    renderLabel('Address', 'temporary_address', true);

                    renderTextarea(
                        'temporary_address',
                        'temporary_address',
                        'House / building, street, area',
                        [
                            'rows' => 3,
                            'maxlength' => 250,
                            'data-rule' => 'address',
                            'data-label' => 'temporary address',
                            'aria-describedby' => 'temporary_address-err',
                            'required' => true
                        ],
                        'temporary_address-err'
                    );
                    ?>

                </div>

            </div>

            <div class="w3-row-padding">

                <?php
                // Temporary PIN
                ob_start();
                renderLabel('PIN Code', 'temporary_pin', true);

                renderInput(
                    'temporary_pin',
                    'temporary_pin',
                    'text',
                    '6 digits',
                    [
                        'inputmode' => 'numeric',
                        'maxlength' => 6,
                        'data-rule' => 'pin',
                        'data-digits' => 1,
                        'data-label' => 'temporary PIN code',
                        'aria-describedby' => 'temporary_pin-hint temporary_pin-err',
                        'required' => true
                    ],
                    '',
                    'temporary_pin-err'
                );

                echo '<div class="w3-small w3-text-grey" id="temporary_pin-hint" aria-live="polite"></div>';
                $field = ob_get_clean();

                renderGroup($field, 'w3-quarter w3-mobile w3-margin-bottom');


                // Temporary City
                ob_start();
                renderLabel('City', 'temporary_city', true);

                renderInput(
                    'temporary_city',
                    'temporary_city',
                    'text',
                    'Enter city',
                    [
                        'maxlength' => 50,
                        'data-rule' => 'location',
                        'data-label' => 'temporary city',
                        'aria-describedby' => 'temporary_city-err',
                        'required' => true
                    ],
                    '',
                    'temporary_city-err'
                );
                $field = ob_get_clean();

                renderGroup($field, 'w3-quarter w3-mobile w3-margin-bottom');


                // Temporary District
                ob_start();
                renderLabel('District', 'temporary_district', true);

                renderInput(
                    'temporary_district',
                    'temporary_district',
                    'text',
                    'Enter district',
                    [
                        'maxlength' => 50,
                        'data-rule' => 'location',
                        'data-label' => 'temporary district',
                        'aria-describedby' => 'temporary_district-err',
                        'required' => true
                    ],
                    '',
                    'temporary_district-err'
                );
                $field = ob_get_clean();

                renderGroup($field, 'w3-quarter w3-mobile w3-margin-bottom');


                // Temporary State
                ob_start();
                renderLabel('State', 'temporary_state', true);

                renderSelect(
                    'temporary_state',
                    'temporary_state',
                    [],
                    '',
                    [
                        'data-rule' => 'select',
                        'data-label' => 'temporary state',
                        'aria-describedby' => 'temporary_state-err',
                        'required' => true
                    ],
                    'state-select',
                    'temporary_state-err'
                );
                $field = ob_get_clean();

                renderGroup($field, 'w3-quarter w3-mobile w3-margin-bottom');
                ?>

            </div>

        </div>

        <?php
        $content = ob_get_clean();

        renderSection(
            'h-address',
            'Address Information',
            2,
            $content
        );
        ?>


        <!-- ==================================================
             3. CONTACT INFORMATION
        =================================================== -->

        <?php
        ob_start();
        ?>

        <div role="group"
             aria-labelledby="mobileLegend"
             class="w3-margin-bottom">

            <div id="mobileLegend" class="w3-margin-bottom">
                <b>
                    Mobile Numbers
                    <span class="w3-text-red" aria-hidden="true">*</span>
                </b>
            </div>

            <!-- JavaScript dynamically creates mobile fields here -->
            <div id="mobileContainer"></div>

            <?php
            renderButton(
                'addMobileBtn',
                '+ Add Mobile Number',
                'w3-button w3-pale-blue w3-text-blue w3-hover-blue w3-round'
            );
            ?>

            <span class="w3-text-grey w3-margin-left"
                  id="mobileCount"
                  aria-live="polite"></span>

        </div>

        <hr>

        <div role="group" aria-labelledby="emailLegend">

            <div id="emailLegend" class="w3-margin-bottom">
                <b>
                    Email Addresses
                    <span class="w3-text-red" aria-hidden="true">*</span>
                </b>
            </div>

            <!-- JavaScript dynamically creates email fields here -->
            <div id="emailContainer"></div>

            <?php
            renderButton(
                'addEmailBtn',
                '+ Add Email Address',
                'w3-button w3-pale-blue w3-text-blue w3-hover-blue w3-round'
            );
            ?>

            <span class="w3-text-grey w3-margin-left"
                  id="emailCount"
                  aria-live="polite"></span>

        </div>

        <?php
        $content = ob_get_clean();

        renderSection(
            'h-contact',
            'Contact Information',
            3,
            $content
        );
        ?>


        <!-- ==================================================
             4. TAX INFORMATION
        =================================================== -->

        <?php
        ob_start();
        ?>

        <div class="w3-margin-bottom">

            <div id="tdsLabel">
                <b>Is TDS applicable?</b>
            </div>

            <div class="w3-margin-top">

                <span id="tdsNoLabel"
                      class="w3-text-green w3-margin-right">
                    No
                </span>

                <!-- Keep this markup unchanged for script.js -->
                <button type="button"
                        id="tdsSwitch"
                        role="switch"
                        aria-checked="false"
                        aria-labelledby="tdsLabel"
                        class="w3-button w3-round-xxlarge w3-padding-small w3-grey w3-hover-grey">
                </button>

                <span id="tdsYesLabel"
                      class="w3-text-grey w3-margin-left">
                    Yes
                </span>

                <input type="hidden"
                       name="tds_applicable"
                       id="tdsApplicableValue"
                       value="no">

            </div>

        </div>

        <hr>

        <div class="w3-margin-bottom">

            <?php
            renderLabel('GST Number (optional)', 'gstNumber');

            renderInput(
                'gstNumber',
                'gst_number',
                'text',
                '15-character GSTIN',
                [
                    'maxlength' => 15,
                    'autocomplete' => 'off',
                    'spellcheck' => 'false',
                    'data-rule' => 'gst',
                    'data-upper' => 1,
                    'data-label' => 'GST number',
                    'aria-describedby' => 'gstNumber-err'
                ],
                '',
                'gstNumber-err'
            );
            ?>

        </div>

        <div>

            <?php
            renderLabel('PAN Number', 'panNumber', true);

            renderInput(
                'panNumber',
                'pan_number',
                'text',
                'e.g. ABCDE1234F',
                [
                    'maxlength' => 10,
                    'autocomplete' => 'off',
                    'spellcheck' => 'false',
                    'data-rule' => 'pan',
                    'data-upper' => 1,
                    'data-label' => 'PAN number',
                    'aria-describedby' => 'panHelp panNumber-err',
                    'required' => true
                ],
                '',
                'panNumber-err'
            );
            ?>

            <div class="w3-small w3-text-grey" id="panHelp">
                Enter PAN manually if there is no GST number.
            </div>

        </div>

        <?php
        $content = ob_get_clean();

        renderSection(
            'h-tax',
            'Tax Information',
            4,
            $content
        );
        ?>


        <!-- ==================================================
             5. CONSENT
        =================================================== -->

        <?php
        ob_start();
        ?>

        <?php
        renderCheckbox(
            'consent',
            'consent',
            'I confirm these details are correct and agree to their use for registering this profile.',
            [
                'data-rule' => 'checked',
                'data-label' => 'consent',
                'data-required-msg' => 'Tick the box to give your consent.',
                'aria-describedby' => 'consent-err',
                'required' => true
            ]
        );
        ?>

        <span class="w3-text-red" aria-hidden="true">*</span>

        <div class="w3-text-red w3-small w3-hide"
             id="consent-err"></div>

        <?php
        $content = ob_get_clean();

        renderSection(
            'h-consent',
            'Consent',
            5,
            $content
        );
        ?>


        <!-- ==================================================
             FORM ACTIONS
        =================================================== -->

        <?php
        ob_start();
        ?>

        <div id="status" role="status" aria-live="polite"></div>

        <div class="w3-right-align">

            <?php
            renderButton(
                'resetBtn',
                'Reset',
                'w3-button w3-white w3-border w3-hover-light-grey w3-round'
            );

            renderButton(
                'submitBtn',
                'Submit',
                'w3-button w3-blue w3-hover-blue w3-round',
                'submit'
            );
            ?>

        </div>

        <?php
        $cardContent = ob_get_clean();

        renderComponent('form-card.php', [
            'cardClass' => 'w3-white w3-card w3-round-large w3-padding-large w3-margin-bottom',
            'cardContent' => $cardContent
        ]);
        ?>

    </form>


    <!-- ==================================================
         SUBMITTED PROFILE OUTPUT
    =================================================== -->

    <section class="w3-white w3-card w3-round-large w3-padding-large w3-margin-bottom w3-hide"
             id="outputSection"
             aria-labelledby="outputTitle">

        <h2 id="outputTitle"
            class="w3-large w3-text-dark-grey w3-border-bottom w3-border-light-grey w3-padding-16 w3-margin-bottom"
            tabindex="-1">

            <b>Submitted Profile Information</b>

        </h2>

        <div class="w3-responsive" id="profileOutput"></div>

    </section>

</main>


<!-- ======================================================
     RESET CONFIRMATION MODAL
======================================================= -->

<div id="resetModal"
     class="w3-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="resetTitle">

    <div class="w3-modal-content w3-card-4 w3-round-large w3-padding-large">

        <h2 id="resetTitle" class="w3-large">
            <b>Reset the form?</b>
        </h2>

        <p>All entered details will be cleared.</p>

        <div class="w3-right-align">

            <?php
            renderButton(
                'resetCancel',
                'Keep editing',
                'w3-button w3-white w3-border w3-round'
            );

            renderButton(
                'resetConfirm',
                'Reset form',
                'w3-button w3-red w3-round'
            );
            ?>

        </div>

    </div>

</div>


<!-- Existing JavaScript - no changes required -->
<script src="script.js" defer></script>

</body>
</html>

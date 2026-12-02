<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Profile</title>
    <!-- Production tip: download w3.css and serve it from your own server instead of the CDN. -->
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="index.css">
</head>

<body class="w3-light-grey">

<main class="w3-content w3-margin-top w3-margin-bottom w3-padding">

    <h1 class="w3-xlarge w3-text-dark-grey">Register Profile</h1>
    <p class="w3-text-grey">Fields marked <span class="w3-text-red" aria-hidden="true">*</span> are required.</p>

    <!-- Error summary (shown after a failed submit) -->
    <div id="errorSummary" class="w3-panel w3-pale-red w3-leftbar w3-border-red w3-round w3-hide" tabindex="-1" aria-labelledby="errorSummaryTitle">
        <h2 id="errorSummaryTitle" class="w3-large"></h2>
        <ul id="errorList"></ul>
    </div>

    <form id="profileForm" novalidate>

        <!-- 1. Profile Information -->
        <section class="w3-white w3-card w3-round-large w3-padding-large w3-margin-bottom" aria-labelledby="h-profile">
            <h2 id="h-profile" class="w3-large w3-text-dark-grey w3-border-bottom w3-border-light-grey w3-padding-16 w3-margin-bottom"><b>1. Profile Information</b></h2>

            <div class="w3-row-padding">
                <div class="w3-half w3-mobile w3-margin-bottom">
                    <label for="profileType"><b>Profile Type <span class="w3-text-red" aria-hidden="true">*</span></b></label>
                    <select class="w3-input w3-border w3-round" id="profileType" name="profile_type"
                        data-rule="select" data-label="profile type" aria-describedby="profileType-err" required>
                        <option value="">Select profile type</option>
                        <option value="party">Party</option>
                        <option value="broker">Broker</option>
                    </select>
                    <div class="w3-text-red w3-small w3-hide" id="profileType-err"></div>
                </div>

                <div class="w3-half w3-mobile w3-margin-bottom">
                    <label for="profileName"><b>Profile Name <span class="w3-text-red" aria-hidden="true">*</span></b></label>
                    <input type="text" class="w3-input w3-border w3-round" id="profileName" name="profile_name"
                        placeholder="Enter profile name" maxlength="100" autocomplete="organization"
                        data-rule="name" data-label="profile name" aria-describedby="profileName-err" required>
                    <div class="w3-text-red w3-small w3-hide" id="profileName-err"></div>
                </div>
            </div>
        </section>

        <!-- 2. Address Information -->
        <section class="w3-white w3-card w3-round-large w3-padding-large w3-margin-bottom" aria-labelledby="h-address">
            <h2 id="h-address" class="w3-large w3-text-dark-grey w3-border-bottom w3-border-light-grey w3-padding-16 w3-margin-bottom"><b>2. Address Information</b></h2>

            <!-- Permanent -->
            <div role="group" aria-labelledby="permLegend">
                <div id="permLegend" class="w3-text-grey w3-margin-bottom"><b>Permanent Address</b></div>

                <div class="w3-row-padding">
                    <div class="w3-col w3-margin-bottom">
                        <label for="permanent_address"><b>Address <span class="w3-text-red" aria-hidden="true">*</span></b></label>
                        <textarea class="w3-input w3-border w3-round" id="permanent_address" name="permanent_address"
                            rows="3" maxlength="250" placeholder="House / building, street, area" autocomplete="street-address"
                            data-rule="address" data-label="permanent address" aria-describedby="permanent_address-err" required></textarea>
                        <div class="w3-text-red w3-small w3-hide" id="permanent_address-err"></div>
                    </div>
                </div>

                <div class="w3-row-padding">
                    <div class="w3-quarter w3-mobile w3-margin-bottom">
                        <label for="permanent_pin"><b>PIN Code <span class="w3-text-red" aria-hidden="true">*</span></b></label>
                        <input type="text" class="w3-input w3-border w3-round" id="permanent_pin" name="permanent_pin"
                            inputmode="numeric" maxlength="6" placeholder="6 digits" autocomplete="postal-code"
                            data-rule="pin" data-digits="1" data-label="permanent PIN code"
                            aria-describedby="permanent_pin-hint permanent_pin-err" required>
                        <div class="w3-small w3-text-grey" id="permanent_pin-hint" aria-live="polite"></div>
                        <div class="w3-text-red w3-small w3-hide" id="permanent_pin-err"></div>
                    </div>
                    <div class="w3-quarter w3-mobile w3-margin-bottom">
                        <label for="permanent_city"><b>City <span class="w3-text-red" aria-hidden="true">*</span></b></label>
                        <input type="text" class="w3-input w3-border w3-round" id="permanent_city" name="permanent_city"
                            maxlength="50" placeholder="Enter city" autocomplete="address-level2"
                            data-rule="location" data-label="permanent city" aria-describedby="permanent_city-err" required>
                        <div class="w3-text-red w3-small w3-hide" id="permanent_city-err"></div>
                    </div>
                    <div class="w3-quarter w3-mobile w3-margin-bottom">
                        <label for="permanent_district"><b>District <span class="w3-text-red" aria-hidden="true">*</span></b></label>
                        <input type="text" class="w3-input w3-border w3-round" id="permanent_district" name="permanent_district"
                            maxlength="50" placeholder="Enter district"
                            data-rule="location" data-label="permanent district" aria-describedby="permanent_district-err" required>
                        <div class="w3-text-red w3-small w3-hide" id="permanent_district-err"></div>
                    </div>
                    <div class="w3-quarter w3-mobile w3-margin-bottom">
                        <label for="permanent_state"><b>State <span class="w3-text-red" aria-hidden="true">*</span></b></label>
                        <select class="w3-input w3-border w3-round state-select" id="permanent_state" name="permanent_state"
                            autocomplete="address-level1" data-rule="select" data-label="permanent state"
                            aria-describedby="permanent_state-err" required></select>
                        <div class="w3-text-red w3-small w3-hide" id="permanent_state-err"></div>
                    </div>
                </div>
            </div>

            <hr>

            <!-- Temporary -->
            <div role="group" aria-labelledby="tempLegend">
                <div id="tempLegend" class="w3-text-grey w3-margin-bottom"><b>Temporary Address</b></div>

                <div class="w3-row-padding">
                    <div class="w3-col w3-margin-bottom">
                        <label><input type="checkbox" class="w3-check" id="sameAsPermanent"> Same as permanent address</label>
                    </div>
                </div>

                <div class="w3-row-padding">
                    <div class="w3-col w3-margin-bottom">
                        <label for="temporary_address"><b>Address <span class="w3-text-red" aria-hidden="true">*</span></b></label>
                        <textarea class="w3-input w3-border w3-round" id="temporary_address" name="temporary_address"
                            rows="3" maxlength="250" placeholder="House / building, street, area"
                            data-rule="address" data-label="temporary address" aria-describedby="temporary_address-err" required></textarea>
                        <div class="w3-text-red w3-small w3-hide" id="temporary_address-err"></div>
                    </div>
                </div>

                <div class="w3-row-padding">
                    <div class="w3-quarter w3-mobile w3-margin-bottom">
                        <label for="temporary_pin"><b>PIN Code <span class="w3-text-red" aria-hidden="true">*</span></b></label>
                        <input type="text" class="w3-input w3-border w3-round" id="temporary_pin" name="temporary_pin"
                            inputmode="numeric" maxlength="6" placeholder="6 digits"
                            data-rule="pin" data-digits="1" data-label="temporary PIN code"
                            aria-describedby="temporary_pin-hint temporary_pin-err" required>
                        <div class="w3-small w3-text-grey" id="temporary_pin-hint" aria-live="polite"></div>
                        <div class="w3-text-red w3-small w3-hide" id="temporary_pin-err"></div>
                    </div>
                    <div class="w3-quarter w3-mobile w3-margin-bottom">
                        <label for="temporary_city"><b>City <span class="w3-text-red" aria-hidden="true">*</span></b></label>
                        <input type="text" class="w3-input w3-border w3-round" id="temporary_city" name="temporary_city"
                            maxlength="50" placeholder="Enter city"
                            data-rule="location" data-label="temporary city" aria-describedby="temporary_city-err" required>
                        <div class="w3-text-red w3-small w3-hide" id="temporary_city-err"></div>
                    </div>
                    <div class="w3-quarter w3-mobile w3-margin-bottom">
                        <label for="temporary_district"><b>District <span class="w3-text-red" aria-hidden="true">*</span></b></label>
                        <input type="text" class="w3-input w3-border w3-round" id="temporary_district" name="temporary_district"
                            maxlength="50" placeholder="Enter district"
                            data-rule="location" data-label="temporary district" aria-describedby="temporary_district-err" required>
                        <div class="w3-text-red w3-small w3-hide" id="temporary_district-err"></div>
                    </div>
                    <div class="w3-quarter w3-mobile w3-margin-bottom">
                        <label for="temporary_state"><b>State <span class="w3-text-red" aria-hidden="true">*</span></b></label>
                        <select class="w3-input w3-border w3-round state-select" id="temporary_state" name="temporary_state"
                            data-rule="select" data-label="temporary state" aria-describedby="temporary_state-err" required></select>
                        <div class="w3-text-red w3-small w3-hide" id="temporary_state-err"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Contact Information -->
        <section class="w3-white w3-card w3-round-large w3-padding-large w3-margin-bottom" aria-labelledby="h-contact">
            <h2 id="h-contact" class="w3-large w3-text-dark-grey w3-border-bottom w3-border-light-grey w3-padding-16 w3-margin-bottom"><b>3. Contact Information</b></h2>

            <div role="group" aria-labelledby="mobileLegend" class="w3-margin-bottom">
                <div id="mobileLegend" class="w3-margin-bottom"><b>Mobile Numbers <span class="w3-text-red" aria-hidden="true">*</span></b></div>
                <div id="mobileContainer"></div>
                <button type="button" class="w3-button w3-pale-blue w3-text-blue w3-hover-blue w3-round" id="addMobileBtn">+ Add Mobile Number</button>
                <span class="w3-text-grey w3-margin-left" id="mobileCount" aria-live="polite"></span>
            </div>

            <hr>

            <div role="group" aria-labelledby="emailLegend">
                <div id="emailLegend" class="w3-margin-bottom"><b>Email Addresses <span class="w3-text-red" aria-hidden="true">*</span></b></div>
                <div id="emailContainer"></div>
                <button type="button" class="w3-button w3-pale-blue w3-text-blue w3-hover-blue w3-round" id="addEmailBtn">+ Add Email Address</button>
                <span class="w3-text-grey w3-margin-left" id="emailCount" aria-live="polite"></span>
            </div>
        </section>

        <!-- 4. Tax Information -->
        <section class="w3-white w3-card w3-round-large w3-padding-large w3-margin-bottom" id="tdsSection" aria-labelledby="h-tax">
            <h2 id="h-tax" class="w3-large w3-text-dark-grey w3-border-bottom w3-border-light-grey w3-padding-16 w3-margin-bottom"><b>4. Tax Information</b></h2>

            <div class="w3-margin-bottom">
                <div id="tdsLabel"><b>Is TDS applicable?</b></div>
                <div class="w3-margin-top">
                    <span id="tdsNoLabel" class="w3-text-green w3-margin-right">No</span>
                    <button type="button" id="tdsSwitch" role="switch" aria-checked="false" aria-labelledby="tdsLabel"
                        class="w3-button w3-round-xxlarge w3-padding-small w3-grey w3-hover-grey"></button>
                    <span id="tdsYesLabel" class="w3-text-grey w3-margin-left">Yes</span>
                    <input type="hidden" name="tds_applicable" id="tdsApplicableValue" value="no">
                </div>
            </div>

            <hr>

            <div class="w3-margin-bottom">
                <label for="gstNumber"><b>GST Number (optional)</b></label>
                <input type="text" class="w3-input w3-border w3-round" id="gstNumber" name="gst_number"
                    placeholder="15-character GSTIN" maxlength="15" autocomplete="off" spellcheck="false"
                    data-rule="gst" data-upper="1" data-label="GST number" aria-describedby="gstNumber-err">
                <div class="w3-text-red w3-small w3-hide" id="gstNumber-err"></div>
            </div>

            <div>
                <label for="panNumber"><b>PAN Number <span class="w3-text-red" aria-hidden="true">*</span></b></label>
                <input type="text" class="w3-input w3-border w3-round" id="panNumber" name="pan_number"
                    placeholder="e.g. ABCDE1234F" maxlength="10" autocomplete="off" spellcheck="false"
                    data-rule="pan" data-upper="1" data-label="PAN number" aria-describedby="panHelp panNumber-err" required>
                <div class="w3-small w3-text-grey" id="panHelp">Enter PAN manually if there is no GST number.</div>
                <div class="w3-text-red w3-small w3-hide" id="panNumber-err"></div>
            </div>
        </section>

        <!-- 5. Consent -->
        <section class="w3-white w3-card w3-round-large w3-padding-large w3-margin-bottom" aria-labelledby="h-consent">
            <h2 id="h-consent" class="w3-large w3-text-dark-grey w3-border-bottom w3-border-light-grey w3-padding-16 w3-margin-bottom"><b>5. Consent</b></h2>
            <label>
                <input type="checkbox" class="w3-check" id="consent" name="consent" value="yes"
                    data-rule="checked" data-label="consent" data-required-msg="Tick the box to give your consent."
                    aria-describedby="consent-err" required>
                I confirm these details are correct and agree to their use for registering this profile.
                <span class="w3-text-red" aria-hidden="true">*</span>
            </label>
            <div class="w3-text-red w3-small w3-hide" id="consent-err"></div>
        </section>

        <!-- Form actions -->
        <div class="w3-white w3-card w3-round-large w3-padding-large w3-margin-bottom">
            <div id="status" role="status" aria-live="polite"></div>
            <div class="w3-right-align">
                <button type="button" id="resetBtn" class="w3-button w3-white w3-border w3-hover-light-grey w3-round">Reset</button>
                <button type="submit" id="submitBtn" class="w3-button w3-blue w3-hover-blue w3-round">Submit</button>
            </div>
        </div>

    </form>

    <!-- Submitted profile output -->
    <section class="w3-white w3-card w3-round-large w3-padding-large w3-margin-bottom w3-hide" id="outputSection" aria-labelledby="outputTitle">
        <h2 id="outputTitle" class="w3-large w3-text-dark-grey w3-border-bottom w3-border-light-grey w3-padding-16 w3-margin-bottom" tabindex="-1"><b>Submitted Profile Information</b></h2>
        <div class="w3-responsive" id="profileOutput"></div>
    </section>

</main>

<!-- Reset confirmation (W3.CSS modal) -->
<div id="resetModal" class="w3-modal" role="dialog" aria-modal="true" aria-labelledby="resetTitle">
    <div class="w3-modal-content w3-card-4 w3-round-large w3-padding-large">
        <h2 id="resetTitle" class="w3-large"><b>Reset the form?</b></h2>
        <p>All entered details will be cleared.</p>
        <div class="w3-right-align">
            <button type="button" id="resetCancel" class="w3-button w3-white w3-border w3-round">Keep editing</button>
            <button type="button" id="resetConfirm" class="w3-button w3-red w3-round">Reset form</button>
        </div>
    </div>
</div>

<script src="script.js" defer></script>
</body>
</html>
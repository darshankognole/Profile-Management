const profileApp = Vue.createApp({
    data() {
        return {
            profileTypeOptions: [
                { value: "Party", label: "Party" },
                { value: "Broker", label: "Broker" }
            ]
        };
    },
    template: `
        <div>
            <div id="errorSummary" class="w3-panel w3-pale-red w3-border w3-border-red w3-round w3-hide"
                 role="alert" tabindex="-1">
                <h4 id="errorSummaryTitle" class="w3-text-red"></h4>
                <ul id="errorList"></ul>
            </div>

            <form id="profileForm" novalidate autocomplete="on">

                <form-section section-id="profile-information" section-title="Profile Information" section-number="1">
                    <div class="w3-row-padding">
                        <form-group>
                            <form-label label-text="Profile Type" label-for="profileType" :required="true" />
                            <form-select
                                select-id="profileType" select-name="profile_type"
                                :options="profileTypeOptions" placeholder="Select profile type"
                                :select-attributes="{ required: true, 'data-rule': 'select', 'data-label': 'profile type' }" />
                        </form-group>
                        <form-group>
                            <form-label label-text="Profile Name" label-for="profileName" :required="true" />
                            <form-input
                                input-id="profileName" input-name="profile_name"
                                input-placeholder="Enter profile name"
                                :input-attributes="{ maxlength: 100, autocomplete: 'organization', required: true, 'data-rule': 'name', 'data-label': 'profile name' }" />
                        </form-group>
                    </div>
                </form-section>

                <form-section section-id="address-information" section-title="Address Information" section-number="2">
                    <h4 class="w3-text-dark-grey"><b>Permanent Address</b></h4>
                    <div class="w3-row-padding">
                        <form-group group-class="w3-col s12 w3-margin-bottom">
                            <form-label label-text="Address" label-for="permanent_address" :required="true" />
                            <form-textarea textarea-id="permanent_address" textarea-name="permanent_address"
                                textarea-placeholder="House no., street, area, landmark" :rows="3"
                                :textarea-attributes="{ maxlength: 250, required: true, 'data-rule': 'address', 'data-label': 'permanent address' }" />
                        </form-group>
                    </div>
                    <div class="w3-row-padding">
                        <form-group group-class="w3-col s12 m6 l3 w3-margin-bottom">
                            <form-label label-text="PIN Code" label-for="permanent_pin" :required="true" />
                            <form-input input-id="permanent_pin" input-name="permanent_pin" input-placeholder="6-digit PIN code"
                                :show-hint="true"
                                :input-attributes="{ maxlength: 6, inputmode: 'numeric', autocomplete: 'postal-code', required: true, 'data-digits': '1', 'data-rule': 'pin', 'data-label': 'permanent PIN code' }" />
                        </form-group>
                        <form-group group-class="w3-col s12 m6 l3 w3-margin-bottom">
                            <form-label label-text="City" label-for="permanent_city" :required="true" />
                            <form-input input-id="permanent_city" input-name="permanent_city" input-placeholder="Enter city"
                                :input-attributes="{ maxlength: 50, required: true, 'data-rule': 'location', 'data-label': 'permanent city' }" />
                        </form-group>
                        <form-group group-class="w3-col s12 m6 l3 w3-margin-bottom">
                            <form-label label-text="District" label-for="permanent_district" :required="true" />
                            <form-input input-id="permanent_district" input-name="permanent_district" input-placeholder="Enter district"
                                :input-attributes="{ maxlength: 50, required: true, 'data-rule': 'location', 'data-label': 'permanent district' }" />
                        </form-group>
                        <form-group group-class="w3-col s12 m6 l3 w3-margin-bottom">
                            <form-label label-text="State" label-for="permanent_state" :required="true" />
                            <form-select select-id="permanent_state" select-name="permanent_state"
                                placeholder="Select state" select-class="w3-select w3-border w3-round-large state-select"
                                :select-attributes="{ required: true, 'data-rule': 'select', 'data-label': 'permanent state' }" />
                        </form-group>
                    </div>

                    <hr>

                    <h4 class="w3-text-dark-grey"><b>Temporary Address</b></h4>
                    <form-checkbox checkbox-id="sameAsPermanent" checkbox-name="same_as_permanent"
                        checkbox-label="Same as permanent address" :checkbox-value="1" />
                    <div class="w3-row-padding">
                        <form-group group-class="w3-col s12 w3-margin-bottom">
                            <form-label label-text="Address" label-for="temporary_address" />
                            <form-textarea textarea-id="temporary_address" textarea-name="temporary_address"
                                textarea-placeholder="House no., street, area, landmark" :rows="3"
                                :textarea-attributes="{ maxlength: 250, 'data-rule': 'address', 'data-label': 'temporary address' }" />
                        </form-group>
                    </div>
                    <div class="w3-row-padding">
                        <form-group group-class="w3-col s12 m6 l3 w3-margin-bottom">
                            <form-label label-text="PIN Code" label-for="temporary_pin" />
                            <form-input input-id="temporary_pin" input-name="temporary_pin" input-placeholder="6-digit PIN code"
                                :show-hint="true"
                                :input-attributes="{ maxlength: 6, inputmode: 'numeric', 'data-digits': '1', 'data-rule': 'pin', 'data-label': 'temporary PIN code' }" />
                        </form-group>
                        <form-group group-class="w3-col s12 m6 l3 w3-margin-bottom">
                            <form-label label-text="City" label-for="temporary_city" />
                            <form-input input-id="temporary_city" input-name="temporary_city" input-placeholder="Enter city"
                                :input-attributes="{ maxlength: 50, 'data-rule': 'location', 'data-label': 'temporary city' }" />
                        </form-group>
                        <form-group group-class="w3-col s12 m6 l3 w3-margin-bottom">
                            <form-label label-text="District" label-for="temporary_district" />
                            <form-input input-id="temporary_district" input-name="temporary_district" input-placeholder="Enter district"
                                :input-attributes="{ maxlength: 50, 'data-rule': 'location', 'data-label': 'temporary district' }" />
                        </form-group>
                        <form-group group-class="w3-col s12 m6 l3 w3-margin-bottom">
                            <form-label label-text="State" label-for="temporary_state" />
                            <form-select select-id="temporary_state" select-name="temporary_state"
                                placeholder="Select state" select-class="w3-select w3-border w3-round-large state-select"
                                :select-attributes="{ 'data-rule': 'select', 'data-label': 'temporary state' }" />
                        </form-group>
                    </div>
                </form-section>

                <form-section section-id="contact-information" section-title="Contact Information" section-number="3">
                    <div class="w3-row-padding">
                        <div class="w3-col s12 m6 w3-margin-bottom">
                            <div class="w3-row w3-margin-bottom">
                                <b class="w3-text-dark-grey">Mobile Numbers <span class="w3-text-red" aria-hidden="true">*</span></b>
                                <span id="mobileCount" class="w3-tag w3-light-grey w3-round w3-right">1 of 5</span>
                            </div>
                            <div id="mobileContainer"></div>
                            <button type="button" id="addMobileBtn" class="w3-button w3-border w3-round-large">+ Add Mobile</button>
                        </div>
                        <div class="w3-col s12 m6 w3-margin-bottom">
                            <div class="w3-row w3-margin-bottom">
                                <b class="w3-text-dark-grey">Email Addresses <span class="w3-text-red" aria-hidden="true">*</span></b>
                                <span id="emailCount" class="w3-tag w3-light-grey w3-round w3-right">1 of 5</span>
                            </div>
                            <div id="emailContainer"></div>
                            <button type="button" id="addEmailBtn" class="w3-button w3-border w3-round-large">+ Add Email</button>
                        </div>
                    </div>
                </form-section>

                <form-section section-id="tax-information" section-title="Tax Information" section-number="4">
                    <div class="w3-row-padding">
                        <form-group group-class="w3-col s12 w3-margin-bottom">
                            <form-switch switch-label="TDS Applicable" />
                        </form-group>
                    </div>
                    <div class="w3-row-padding">
                        <form-group>
                            <form-label label-text="GST Number (optional)" label-for="gstNumber" />
                            <form-input input-id="gstNumber" input-name="gst_number" input-placeholder="e.g. 27ABCDE1234F1Z5"
                                :input-attributes="{ maxlength: 15, autocapitalize: 'characters', 'data-upper': '1', 'data-rule': 'gst', 'data-label': 'GST number' }" />
                        </form-group>
                        <form-group>
                            <form-label label-text="PAN Number" label-for="panNumber" :required="true" />
                            <form-input input-id="panNumber" input-name="pan_number" input-placeholder="e.g. ABCDE1234F"
                                help-id="panHelp" help-text="Enter PAN manually if there is no GST number."
                                :input-attributes="{ maxlength: 10, autocapitalize: 'characters', required: true, 'data-upper': '1', 'data-rule': 'pan', 'data-label': 'PAN number' }" />
                        </form-group>
                    </div>
                </form-section>

                <div id="status" role="status" aria-live="polite"></div>

                <div class="w3-row w3-margin-bottom">
                    <div class="w3-right">
                        <form-button button-id="resetBtn" button-text="Reset"
                            button-class="w3-button w3-white w3-border w3-round-large w3-margin-right" />
                        <form-button button-id="submitBtn" button-type="submit" button-text="Submit"
                            button-class="w3-button w3-blue w3-hover-indigo w3-round-large" />
                    </div>
                </div>
            </form>

            <div id="outputSection" class="w3-white w3-card w3-round-large w3-padding-large w3-margin-bottom w3-hide">
                <h3 id="outputTitle" tabindex="-1" class="w3-large">Submitted Profile</h3>
                <div id="profileOutput" class="w3-responsive"></div>
            </div>

            <div id="resetModal" class="w3-modal" aria-hidden="true">
                <div class="w3-modal-content w3-card-4 w3-animate-top w3-round-large" role="dialog" aria-modal="true" aria-labelledby="resetTitle">
                    <div class="w3-container w3-padding">
                        <h3 id="resetTitle">Reset Form?</h3>
                        <p>Are you sure you want to clear all entered information?</p>
                        <div class="w3-right w3-padding">
                            <button type="button" id="resetCancel" class="w3-button w3-light-grey w3-round">Cancel</button>
                            <button type="button" id="resetConfirm" class="w3-button w3-red w3-round">Reset</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `
});

[
    ["form-button", window.FormButton],
    ["form-card", window.FormCard],
    ["form-checkbox", window.FormCheckbox],
    ["form-group", window.FormGroup],
    ["form-input", window.FormInput],
    ["form-label", window.FormLabel],
    ["form-radio", window.FormRadio],
    ["form-section", window.FormSection],
    ["form-select", window.FormSelect],
    ["form-switch", window.FormSwitch],
    ["form-textarea", window.FormTextarea]
].forEach(([name, component]) => profileApp.component(name, component));

profileApp.mount("#profileApp");

if (typeof window.initProfileForm === "function") {
    window.initProfileForm();
} else {
    console.error("js/profile.js did not load, so window.initProfileForm is missing.");
}
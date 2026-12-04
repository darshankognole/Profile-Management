window.FormSwitch = {
    props: {
        switchLabel: { type: String, default: "TDS Applicable" },
        switchName: { type: String, default: "tds_applicable" },
        noText: { type: String, default: "No" },
        yesText: { type: String, default: "Yes" }
    },
    template: `
        <div>
            <b class="w3-block w3-text-dark-grey w3-margin-bottom">{{ switchLabel }}</b>
            <span id="tdsNoLabel" class="w3-large w3-text-red"><b>{{ noText }}</b></span>
            <button
                id="tdsSwitch"
                type="button"
                role="switch"
                aria-checked="false"
                :aria-label="switchLabel"
                class="w3-button w3-round-xlarge w3-red w3-hover-red w3-margin-left w3-margin-right"
            ></button>
            <span id="tdsYesLabel" class="w3-large w3-text-grey"><b>{{ yesText }}</b></span>
            <input type="hidden" id="tdsApplicableValue" :name="switchName" value="no">
        </div>
    `
};
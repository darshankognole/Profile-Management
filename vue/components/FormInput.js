window.FormInput = {
    props: {
        inputId: { type: String, required: true },
        inputName: { type: String, required: true },
        inputType: { type: String, default: "text" },
        inputValue: { type: [String, Number], default: "" },
        inputPlaceholder: { type: String, default: "" },
        inputClass: { type: String, default: "w3-input w3-border w3-round-large" },
        inputAttributes: { type: Object, default: () => ({}) },
        showHint: { type: Boolean, default: false },
        helpId: { type: String, default: "" },
        helpText: { type: String, default: "" }
    },
    computed: {
        describedBy() {
            return this.inputId + "-err" + (this.helpId ? " " + this.helpId : "");
        }
    },
    template: `
        <div>
            <input
                :id="inputId"
                :name="inputName"
                :type="inputType"
                :value="inputValue"
                :placeholder="inputPlaceholder"
                :class="inputClass"
                :aria-describedby="describedBy"
                v-bind="inputAttributes"
            >
            <div v-if="showHint" :id="inputId + '-hint'" class="w3-text-grey w3-small" aria-live="polite"></div>
            <div v-if="helpId" :id="helpId" class="w3-text-grey w3-small">{{ helpText }}</div>
            <div :id="inputId + '-err'" class="w3-text-red w3-small w3-hide" aria-live="polite"></div>
        </div>
    `
};
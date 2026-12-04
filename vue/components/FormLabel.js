window.FormLabel = {
    props: {
        labelText: { type: String, required: true },
        labelFor: { type: String, default: "" },
        required: { type: Boolean, default: false },
        labelClass: { type: String, default: "w3-text-dark-grey w3-block" }
    },
    template: `
        <label :for="labelFor || null" :class="labelClass">
            <b>{{ labelText }}</b>
            <span v-if="required" class="w3-text-red" aria-hidden="true"> *</span>
        </label>
    `
};
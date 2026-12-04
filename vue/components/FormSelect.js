window.FormSelect = {
    props: {
        selectId: { type: String, required: true },
        selectName: { type: String, required: true },
        options: { type: Array, default: () => [] },
        selectValue: { type: [String, Number], default: "" },
        placeholder: { type: String, default: "Select an option" },
        selectClass: { type: String, default: "w3-select w3-border w3-round-large" },
        selectAttributes: { type: Object, default: () => ({}) }
    },
    template: `
        <div>
            <select
                :id="selectId"
                :name="selectName"
                :value="selectValue"
                :class="selectClass"
                :aria-describedby="selectId + '-err'"
                v-bind="selectAttributes"
            >
                <option value="">{{ placeholder }}</option>
                <option
                    v-for="(option, index) in options"
                    :key="option.value ?? index"
                    :value="option.value"
                >{{ option.label }}</option>
            </select>
            <div :id="selectId + '-err'" class="w3-text-red w3-small w3-hide" aria-live="polite"></div>
        </div>
    `
};